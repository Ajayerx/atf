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
     * Dashboard Pages Routs
     */
    public function index(Request $request)
    {
        $assets = ['chart', 'animation'];
        $auth_user = AuthHelper::authSession();

        $memberQuery = User::query()
            ->whereRaw('LOWER(user_type) = ?', ['user'])
            ->where('status', 'active');

        $userScopeId = null;
        if ($auth_user && isset($auth_user->id, $auth_user->user_type)) {
            $scopedTypes = ['admin', 'branch'];
            if (in_array(strtolower((string) $auth_user->user_type), $scopedTypes, true)) {
                $userScopeId = $auth_user->id;
                $memberQuery->where('parent_id', $userScopeId);
            }
        }

        $data['dashboard']['total_members'] = $memberQuery->count();

        $latestSubscriptionPerUser = DB::table('subscriptions as s')
            ->join(DB::raw('(SELECT user_id, MAX(id) AS max_id FROM subscriptions GROUP BY user_id) AS latest'), function ($join) {
                $join->on('s.user_id', '=', 'latest.user_id')
                    ->on('s.id', '=', 'latest.max_id');
            })
            ->when($userScopeId, function ($q) use ($userScopeId) {
                return $q->join('users as u', 'u.id', '=', 's.user_id')->where('u.parent_id', $userScopeId);
            });

        $data['dashboard']['active_membership'] = (clone $latestSubscriptionPerUser)
            ->where('s.payment_status', 'paid')
            ->where('s.status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '>=', now())
            ->count();

        $fiveDaysAgo = now()->subDays(5);

        $data['dashboard']['expired_membership'] = (clone $latestSubscriptionPerUser)
            ->where('s.payment_status', 'paid')
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '<=', now())
            ->where('s.subscription_end_date', '>=', $fiveDaysAgo)
            ->count();

        $fiveDaysAhead = now()->addDays(5);

        $data['dashboard']['upcoming_expiry'] = (clone $latestSubscriptionPerUser)
            ->where('s.payment_status', 'paid')
            ->where('s.status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
            ->whereNotNull('s.subscription_end_date')
            ->where('s.subscription_end_date', '>', now())
            ->where('s.subscription_end_date', '<=', $fiveDaysAhead)
            ->count();

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        if (Schema::hasTable('transactions')) {
            $transactionQuery = DB::table('transactions')
                ->when($userScopeId, function ($q) use ($userScopeId) {
                    return $q->join('users as u', 'u.id', '=', 'transactions.user_id')->where('u.parent_id', $userScopeId);
                });

            $data['dashboard']['today_revenue'] = (clone $transactionQuery)
                ->whereBetween('transactions.created_at', [$todayStart, $todayEnd])
                ->sum('transactions.amount');

            $data['dashboard']['monthly_revenue'] = (clone $transactionQuery)
                ->whereBetween('transactions.created_at', [$monthStart, $monthEnd])
                ->sum('transactions.amount');
        } else {
            $amountColumn = Schema::hasColumn('subscriptions', 'grand_total') ? 'grand_total' : 'total_amount';

            $subscriptionRevenueQuery = Subscription::query()
                ->where('payment_status', 'paid')
                ->when($userScopeId, function ($q) use ($userScopeId) {
                    return $q->whereHas('user', function ($uq) use ($userScopeId) {
                        $uq->where('parent_id', $userScopeId);
                    });
                });

            $data['dashboard']['today_revenue'] = (clone $subscriptionRevenueQuery)
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->sum($amountColumn);

            $data['dashboard']['monthly_revenue'] = (clone $subscriptionRevenueQuery)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum($amountColumn);
        }

        $data['dashboard'] = [
            'total_equipment'   => Equipment::count(),
            'total_level'       => Level::count(),
            'total_bodypart'    => BodyPart::count(),
            'total_workouttype' => WorkoutType::count(),
            'total_exercise'    => Exercise::count(),
            'total_workout'     => Workout::count(),
            'total_diet'        => Diet::count(),
            'total_post'        => Post::count(),
            'total_members'     => $data['dashboard']['total_members'] ?? 0,
            'active_membership' => $data['dashboard']['active_membership'] ?? 0,
            'expired_membership'=> $data['dashboard']['expired_membership'] ?? 0,
            'upcoming_expiry'   => $data['dashboard']['upcoming_expiry'] ?? 0,
            'today_revenue'     => $data['dashboard']['today_revenue'] ?? 0,
            'monthly_revenue'   => $data['dashboard']['monthly_revenue'] ?? 0,
        ];

        $data['exercise'] = Exercise::orderBy('id', 'desc')->take(10)->get();
        $data['workout'] = Workout::orderBy('id', 'desc')->take(10)->get();
        $data['diet'] = Diet::orderBy('id', 'desc')->take(10)->get();
        $data['post'] = Post::orderBy('id', 'desc')->take(10)->get();

        return view('dashboards.dashboard', compact('assets', 'data', 'auth_user'));
    }

    public function changeStatus(Request $request)
    {
        if (env('APP_DEMO')) {
            $message = __('message.demo_permission_denied');
            $response = [
                'status'    => false,
                'message'   => $message
            ];
            return json_custom_response($response);
        }

        $type = $request->type;
        $message_form = "";
        $message = __('message.update_form', ['form' => __('message.status')]);
        switch ($type) {
            case 'role':
                $role = Role::find($request->id);
                $role->status = $request->status;
                $role->save();
                break;
            default:
                $message = 'error';
                break;
        }

        if ($message_form != null) {
            $message =  __('message.added_form', ['form' => $message_form]);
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
                $data = Equipment::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.equipment')]);
                break;
            case 'workout_image':
                $data = Workout::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.workout')]);
                break;
            case 'categorydiet_image':
                $data = CategoryDiet::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.categorydiet')]);
                break;
            case 'diet_image':
                $data = Diet::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.diet')]);
                break;
            case 'category_image':
                $data = Category::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.category')]);
                break;
            case 'level_image':
                $data = Level::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.level')]);
                break;
            case 'bodypart_image':
                $data = BodyPart::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.bodypart')]);
                break;
            case 'exercise_image':
                $data = Exercise::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.exercise')]);
                break;
            case 'exercise_video':
                $data = Exercise::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.exercise')]);
                break;
            case 'post_image':
                $data = Post::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.post')]);
                break;
            case 'productcategory_image':
                $data = ProductCategory::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.productcategory')]);
                break;
            case 'product_image':
                $data = Product::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.product')]);
                break;
            default:
                $data = AppSetting::find($request->id);
                $message = __('message.msg_removed', ['name' => __('message.image')]);
                break;
        }

        if ($data != null) {
            $data->clearMediaCollection($type);
        }

        $response = [
            'status' => true,
            'id' => $request->id,
            'image' => getSingleMedia($data, $type),
            'preview' => $type . "_preview",
            'message' => $message
        ];
        return json_custom_response($response);
    }

    public function changeLanguage($locale)
    {
        App::setLocale($locale);
        session()->put('locale', $locale);
        return redirect()->back();
    }

    public function getAjaxList(Request $request)
    {
        $items = array();
        $value = $request->q;

        switch ($request->type) {
            case 'permission':
                $items = Permission::select('id', 'name as text')->whereNull('parent_id');
                if ($value != '') {
                    $items->where('name', 'LIKE', $value . '%');
                }
                $items = $items->get();
                break;
            case 'categorydiet':
                $items = CategoryDiet::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'level':
                $items = Level::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'equipment':
                $items = Equipment::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'workout_type':
                $items = WorkoutType::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'bodypart':
                $items = BodyPart::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'exercise':
                $items = Exercise::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'tags':
                $items = Tags::select('id', 'title as text');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'category':
                $items = Category::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'diet':
                $items = Diet::select('id', 'title as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'user':
                $items = User::select('id', 'id as text')->where('status', 'active');
                if ($value != '') {
                    $items->where('id', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'productcategory':
                $items = ProductCategory::select('id', 'title as text');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'workout':
                $items = Workout::select('id', 'title as text');
                if ($value != '') {
                    $items->where('title', 'LIKE', '%' . $value . '%');
                }
                $items = $items->get();
                break;
            case 'hours':
                $data = [];
                for ($x = 0; $x < 24; $x++) {

                    $val = $x < 10 ? '0' . $x : $x;
                    $data[] = [
                        'id' => $val,
                        'text' => $val,
                    ];
                }
                $items = $data;
                break;

            case 'minute':
                $data = [];
                for ($x = 0; $x < 60; $x++) {
                    $val = $x < 10 ? '0' . $x : $x;
                    $data[] = [
                        'id' => $val,
                        'text' => $val,
                    ];
                }
                $items = $data;
                break;

            case 'second':
                $data = [];
                for ($x = 0; $x < 60; $x++) {
                    $val = $x < 10 ? '0' . $x : $x;
                    $data[] = [
                        'id' => $val,
                        'text' => $val,
                    ];
                }
                $items = $data;
                break;
            default:
                break;
        }

        return response()->json(['status' => true, 'results' => $items]);
    }

    /*
     * Auth Routs
     */
    public function signin(Request $request)
    {
        return view('auth.login');
    }
    public function signup(Request $request)
    {
        return view('auth.register');
    }
    public function confirmmail(Request $request)
    {
        return view('auth.confirm-mail');
    }
    public function lockscreen(Request $request)
    {
        return view('auth.lockscreen');
    }
    public function recoverpw(Request $request)
    {
        return view('auth.forgot-password');
    }
    public function userprivacysetting(Request $request)
    {
        return view('auth.user-privacy-setting');
    }

    /*
     * Error Page Routs
     */

    public function error404(Request $request)
    {
        return view('errors.error404');
    }

    public function error500(Request $request)
    {
        return view('errors.error500');
    }
    public function maintenance(Request $request)
    {
        return view('errors.maintenance');
    }

    /*
     * Extra Page Routs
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
                return response()->json([
                    'status' => false,
                    'message' => 'Please provide a search query.'
                ], 400);
            }           
            $searchFields = ['username', 'email', 'display_name'];
    
            $users = User::select('id', 'username')->where('status', 'active')->where(function ($query) use ($searchTerm, $searchFields) {
                foreach ($searchFields as $field) {
                    $query->orWhere($field, 'like', "%{$searchTerm}%");
                }
            })->get();
    
            return response()->json([
                'status' => true,
                'message' => 'User search results.',
                'data' => $users
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while searching users.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
