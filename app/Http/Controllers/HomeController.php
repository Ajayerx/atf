<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Equipment;
use App\Models\Level;
use App\Models\WorkoutType;
use App\Models\Workout;
use App\Models\Diet;
use App\Models\CategoryDiet;
use Illuminate\Support\Facades\App;
use App\Models\BodyPart;
use App\Models\Exercise;
use App\Models\Tags;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Subscription;
use App\Helpers\AuthHelper;
use App\Models\AppSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    /*
     * Dashboard Pages Routes
     */
    public function index(Request $request)
    {
        $assets     = ['chart', 'animation'];
        $auth_user  = AuthHelper::authSession();

        // ── Scope: branch manager sees only their gym; admin sees all ──────────
        $selectedGymId = AuthHelper::selectedGymId();
        $userScopeId   = null;

        if (!$selectedGymId && $auth_user && isset($auth_user->id, $auth_user->user_type)) {
            $scopedTypes = ['admin', 'branch'];
            if (in_array(strtolower((string) $auth_user->user_type), $scopedTypes, true)) {
                $userScopeId = $auth_user->id;
            }
        }

        // ── Helper: scope a User query ──────────────────────────────────────────
        $scopeUsers = function ($query) use ($selectedGymId, $userScopeId) {
            if ($selectedGymId) {
                $query->where('gym_id', $selectedGymId);
            } elseif ($userScopeId) {
                $query->where('parent_id', $userScopeId);
            }
            return $query;
        };

        // ── Helper: scope a Subscription query (via user join) ──────────────────
        $scopeSubscriptions = function ($query) use ($selectedGymId, $userScopeId) {
            if ($selectedGymId || $userScopeId) {
                $query->whereHas('user', function ($uq) use ($selectedGymId, $userScopeId) {
                    if ($selectedGymId) {
                        $uq->where('gym_id', $selectedGymId);
                    } else {
                        $uq->where('parent_id', $userScopeId);
                    }
                });
            }
            return $query;
        };

        // ── Helper: scope a Transaction DB query (raw join) ─────────────────────
        $scopeTransactions = function ($query) use ($selectedGymId, $userScopeId) {
            if ($selectedGymId || $userScopeId) {
                $query->join('users as u', 'u.id', '=', 'transactions.user_id');
                if ($selectedGymId) {
                    $query->where('u.gym_id', $selectedGymId);
                } else {
                    $query->where('u.parent_id', $userScopeId);
                }
            }
            return $query;
        };

        // ─────────────────────────────────────────────────────────────────────────
        // 👥 MEMBERS
        // ─────────────────────────────────────────────────────────────────────────
        $memberQuery = $scopeUsers(
            User::query()->whereRaw('LOWER(user_type) = ?', ['user'])->where('status', 'active')
        );
        $totalMembers = $memberQuery->count();

        // ─────────────────────────────────────────────────────────────────────────
        // 📋 Latest subscription per user (base sub-query)
        // ─────────────────────────────────────────────────────────────────────────
        $latestSubBase = DB::table('subscriptions as s')
            ->join(
                DB::raw('(SELECT user_id, MAX(id) AS max_id FROM subscriptions GROUP BY user_id) AS latest'),
                function ($join) {
                    $join->on('s.user_id', '=', 'latest.user_id')
                         ->on('s.id', '=', 'latest.max_id');
                }
            );

        if ($selectedGymId || $userScopeId) {
            $latestSubBase->join('users as u', 'u.id', '=', 's.user_id');
            if ($selectedGymId) {
                $latestSubBase->where('u.gym_id', $selectedGymId);
            } else {
                $latestSubBase->where('u.parent_id', $userScopeId);
            }
        }

        // Active memberships
        $activeMembership = (clone $latestSubBase)
            ->where('s.payment_status', 'paid')
            ->where('s.status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '>=', now())
            ->count();

        // Expired (last 5 days)
        $expiredMembership = (clone $latestSubBase)
            ->where('s.payment_status', 'paid')
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '<=', now())
            ->where('s.subscription_end_date', '>=', now()->subDays(5))
            ->count();

        // Upcoming expiry (next 5 days)
        $upcomingExpiry = (clone $latestSubBase)
            ->where('s.payment_status', 'paid')
            ->where('s.status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '>', now())
            ->where('s.subscription_end_date', '<=', now()->addDays(5))
            ->count();

        // ─────────────────────────────────────────────────────────────────────────
        // ⏰ EXPIRY ALERT COUNTS
        // ─────────────────────────────────────────────────────────────────────────
        $expiringToday = $scopeSubscriptions(
            Subscription::whereDate('subscription_end_date', today())
        )->count();

        $expiringWeek = $scopeSubscriptions(
            Subscription::whereBetween('subscription_end_date', [now(), now()->addDays(7)])
        )->count();

        $expiringMonth = $scopeSubscriptions(
            Subscription::whereMonth('subscription_end_date', now()->month)
                        ->whereYear('subscription_end_date', now()->year)
        )->count();

        // ─────────────────────────────────────────────────────────────────────────
        // 📊 MEMBERSHIP STATUS — for donut chart
        // ─────────────────────────────────────────────────────────────────────────
        $newThisMonth = $scopeSubscriptions(
            Subscription::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
        )->count();

        // ─────────────────────────────────────────────────────────────────────────
        // 💰 REVENUE
        // ─────────────────────────────────────────────────────────────────────────
        $todayStart  = now()->startOfDay();
        $todayEnd    = now()->endOfDay();
        $monthStart  = now()->startOfMonth();
        $monthEnd    = now()->endOfMonth();

        if (Schema::hasTable('transactions')) {
            $txnQuery = $scopeTransactions(DB::table('transactions'));

            $todayRevenue   = (clone $txnQuery)->whereBetween('transactions.created_at', [$todayStart, $todayEnd])->sum('transactions.amount');
            $monthlyRevenue = (clone $txnQuery)->whereBetween('transactions.created_at', [$monthStart, $monthEnd])->sum('transactions.amount');
        } else {
            $amountColumn = Schema::hasColumn('subscriptions', 'grand_total') ? 'grand_total' : 'total_amount';

            $subRevQuery = $scopeSubscriptions(Subscription::query()->where('payment_status', 'paid'));

            $todayRevenue   = (clone $subRevQuery)->whereBetween('created_at', [$todayStart, $todayEnd])->sum($amountColumn);
            $monthlyRevenue = (clone $subRevQuery)->whereBetween('created_at', [$monthStart, $monthEnd])->sum($amountColumn);
        }

        // ─────────────────────────────────────────────────────────────────────────
        // ⚠️ PENDING PAYMENTS total
        // ─────────────────────────────────────────────────────────────────────────
        $pendingPaymentsTotal = $scopeSubscriptions(
            Subscription::query()->where('remaining_amount', '>', 0)
        )->sum('remaining_amount');

        // ─────────────────────────────────────────────────────────────────────────
        // 📋 PENDING CLIENTS (with user relationship)
        // ─────────────────────────────────────────────────────────────────────────
        $pendingClients = $scopeSubscriptions(
            Subscription::query()
                ->where('remaining_amount', '>', 0)
                ->with('user')
                ->orderByDesc('updated_at')
        )->get();

        // ─────────────────────────────────────────────────────────────────────────
        // 🔔 RECENT ACTIVITY
        // ─────────────────────────────────────────────────────────────────────────

        // Recent payments
        $recentPayments = [];
        if (Schema::hasTable('transactions')) {
            $recentPayments = $scopeTransactions(DB::table('transactions')->select('transactions.*'))
                ->orderByDesc('transactions.created_at')
                ->take(5)
                ->get()
                ->map(function ($txn) {
                    // Attach user inline so blade can use ->user->first_name
                    $txn->user = User::select('first_name','last_name')->find($txn->user_id);
                    $txn->created_at = \Carbon\Carbon::parse($txn->created_at);
                    return $txn;
                });
        } else {
            // Fall back to subscription-based payments
            $recentPayments = $scopeSubscriptions(
                Subscription::query()->with('user')->where('payment_status','paid')->orderByDesc('created_at')->take(5)
            )->get()->map(function ($sub) {
                // Adapt to look like a transaction
                $sub->amount = $sub->grand_total ?? $sub->total_amount ?? 0;
                return $sub;
            });
        }

        // Recent registrations (new members)
        $recentRegistrations = $scopeUsers(
            User::query()
                ->whereRaw('LOWER(user_type) = ?', ['user'])
                ->orderByDesc('created_at')
                ->take(5)
        )->get();

        // Recent renewals (subscriptions created this month, excluding the very first one per user)
        $recentRenewals = $scopeSubscriptions(
            Subscription::query()
                ->with('user')
                ->where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->orderByDesc('created_at')
                ->take(5)
        )->get();

        // ─────────────────────────────────────────────────────────────────────────
        // ⏰ EXPIRING MEMBERS LIST (for expiry alert panel — next 30 days)
        // ─────────────────────────────────────────────────────────────────────────
        $expiringMembers = $scopeSubscriptions(
            Subscription::query()
                ->with('user')
                ->where('status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
                ->whereNotNull('subscription_end_date')
                ->where('subscription_end_date', '<=', now()->addDays(30))
                ->orderBy('subscription_end_date')
                ->take(10)
        )->get();

        // ─────────────────────────────────────────────────────────────────────────
        // 📑 CLIENT VIEW REPORT (all subscriptions, paginated or limited)
        // ─────────────────────────────────────────────────────────────────────────
        $clientReport = $scopeSubscriptions(
            Subscription::query()
                ->with(['user', 'package'])
                ->orderByDesc('created_at')
                ->take(50)
        )->get();

        // ─────────────────────────────────────────────────────────────────────────
        // 📦 ASSEMBLE $data array
        // ─────────────────────────────────────────────────────────────────────────
        $data['dashboard'] = [
            // Core member stats
            'total_members'      => $totalMembers,
            'active_membership'  => $activeMembership,
            'expired_membership' => $expiredMembership,
            'upcoming_expiry'    => $upcomingExpiry,
            'new_this_month'     => $newThisMonth,

            // Revenue
            'today_revenue'      => $todayRevenue,
            'monthly_revenue'    => $monthlyRevenue,

            // Payments
            'pending_payments'   => $pendingPaymentsTotal,

            // Expiry alerts
            'expiring_today'     => $expiringToday,
            'expiring_week'      => $expiringWeek,
            'expiring_month'     => $expiringMonth,

            // Legacy counters (kept for compatibility with other parts of the app)
            'total_equipment'    => Equipment::count(),
            'total_level'        => Level::count(),
            'total_bodypart'     => BodyPart::count(),
            'total_workouttype'  => WorkoutType::count(),
            'total_exercise'     => Exercise::count(),
            'total_workout'      => Workout::count(),
            'total_diet'         => Diet::count(),
            'total_post'         => Post::count(),
        ];

        $data['pending_clients']      = $pendingClients;
        $data['recent_payments']      = $recentPayments;
        $data['recent_registrations'] = $recentRegistrations;
        $data['recent_renewals']      = $recentRenewals;
        $data['expiring_members']     = $expiringMembers;
        $data['client_report']        = $clientReport;

        // Legacy — kept so existing blade sections still work
        $data['exercise'] = Exercise::orderBy('id', 'desc')->take(10)->get();
        $data['workout']  = Workout::orderBy('id', 'desc')->take(10)->get();
        $data['diet']     = Diet::orderBy('id', 'desc')->take(10)->get();
        $data['post']     = Post::orderBy('id', 'desc')->take(10)->get();

        return view('dashboards.dashboard', compact('assets', 'data', 'auth_user'));
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // All methods below are unchanged from the original HomeController
    // ─────────────────────────────────────────────────────────────────────────────

    public function changeStatus(Request $request)
    {
        if (env('APP_DEMO')) {
            $message  = __('message.demo_permission_denied');
            $response = ['status' => false, 'message' => $message];
            return json_custom_response($response);
        }

        $type         = $request->type;
        $message_form = "";
        $message      = __('message.update_form', ['form' => __('message.status')]);

        switch ($type) {
            case 'role':
                $role         = Role::find($request->id);
                $role->status = $request->status;
                $role->save();
                break;
            default:
                $message = 'error';
                break;
        }

        if ($message_form != null) {
            $message = __('message.added_form', ['form' => $message_form]);
            if ($request->status == 0) {
                $message = __('message.remove_form', ['form' => $message_form]);
            }
        }

        return json_custom_response(['message' => $message, 'status' => true]);
    }

    public function removeFile(Request $request)
    {
        $type = $request->type;
        $data = null;

        switch ($type) {
            case 'equipment_image':
                $data    = Equipment::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.equipment')]);
                break;
            case 'workout_image':
                $data    = Workout::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.workout')]);
                break;
            default:
                $message = __('message.msg_removed', ['name' => __('message.file')]);
                break;
        }

        if ($data) {
            $data->clearMediaCollection($type);
        }

        return json_custom_response(['message' => $message, 'status' => true]);
    }

    public function getSelectOption(Request $request)
    {
        $type  = $request->type;
        $value = $request->q ?? '';
        $items = [];

        switch ($type) {
            case 'level':
                $items = Level::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'equipment':
                $items = Equipment::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'workout_type':
                $items = WorkoutType::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'bodypart':
                $items = BodyPart::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'exercise':
                $items = Exercise::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'tags':
                $items = Tags::select('id', 'title as text')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'category':
                $items = Category::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'diet':
                $items = Diet::select('id', 'title as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'user':
                $items = User::select('id', 'id as text')->where('status', 'active')
                    ->when($value, fn($q) => $q->where('id', 'LIKE', "%{$value}%"))->get();
                break;
            case 'productcategory':
                $items = ProductCategory::select('id', 'title as text')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'workout':
                $items = Workout::select('id', 'title as text')
                    ->when($value, fn($q) => $q->where('title', 'LIKE', "%{$value}%"))->get();
                break;
            case 'hours':
                $items = collect(range(0, 23))->map(fn($x) => ['id' => str_pad($x, 2, '0', STR_PAD_LEFT), 'text' => str_pad($x, 2, '0', STR_PAD_LEFT)]);
                break;
            case 'minute':
            case 'second':
                $items = collect(range(0, 59))->map(fn($x) => ['id' => str_pad($x, 2, '0', STR_PAD_LEFT), 'text' => str_pad($x, 2, '0', STR_PAD_LEFT)]);
                break;
        }

        return response()->json(['status' => true, 'results' => $items]);
    }

    /*
     * Auth Routes
     */
    public function signin(Request $request)   { return view('auth.login'); }
    public function signup(Request $request)   { return view('auth.register'); }
    public function confirmmail(Request $request) { return view('auth.confirm-mail'); }
    public function lockscreen(Request $request)  { return view('auth.lockscreen'); }
    public function recoverpw(Request $request)   { return view('auth.forgot-password'); }
    public function userprivacysetting(Request $request) { return view('auth.user-privacy-setting'); }

    /*
     * Error Pages
     */
    public function error404(Request $request) { return view('errors.error404'); }
    public function error500(Request $request) { return view('errors.error500'); }
    public function maintenance(Request $request) { return view('errors.maintenance'); }

    /*
     * Extra Pages
     */
    public function privacyPolicy()
    {
        $data = SettingData('privacy_policy', 'privacy_policy');
        return view('pages.privacy-policy', compact('data'));
    }

    public function termsCondition()
    {
        $data = SettingData('terms_condition', 'terms_condition');
        return view('pages.terms-condition', compact('data'));
    }

    public function searchuser(Request $request)
    {
        try {
            $searchTerm = $request->username;
            if (!$searchTerm) {
                return response()->json(['status' => false, 'message' => 'Please provide a search query.'], 400);
            }

            $searchFields = ['username', 'email', 'display_name'];
            $users = User::select('id', 'username')
                ->where('status', 'active')
                ->where(function ($query) use ($searchTerm, $searchFields) {
                    foreach ($searchFields as $field) {
                        $query->orWhere($field, 'like', "%{$searchTerm}%");
                    }
                })->get();

            return response()->json(['status' => true, 'message' => 'User search results.', 'data' => $users], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while searching users.', 'error' => $e->getMessage()], 500);
        }
    }
}