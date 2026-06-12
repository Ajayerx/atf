<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\UsersDataTable;
use App\Models\User;
use App\Models\Subscription;
use App\Models\AssignDiet;
use App\Models\AssignWorkout;
use App\Models\Diet;
use App\Models\Workout;
use App\Helpers\AuthHelper;
use App\Models\Role;
use App\Models\Gym;
use App\Models\Followers;
use App\Models\Following;
use App\Models\Post;
use App\Models\Bookmark;
use App\Models\View;
use App\Models\Share;
use App\Http\Requests\UserRequest;
use App\DataTables\SubscriptionDataTable;
use App\Models\Package;
use App\Models\Transaction;
use Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(UsersDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',[ 'form' => __('message.user') ] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        // Existing Add User Button
        $addUserButton = $auth_user->can('user-add') ? '<a href="'.route('users.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.user')]).'</a>' : '';

        // New Button (Example: "Active  Users" button)
        $activeUsersButton = '<a href="'.route('users.index',['type'=>'active']).'" class="btn btn-sm btn-primary" role="button">Active Users</a>';

        // New Button (Example: "Inactive  Users" button)
        $inactiveUsersButton = '<a href="'.route('users.index',['type'=>'inactive']).'" class="btn btn-sm btn-primary" role="button">Inactive Users</a>';

        // Combine the buttons
        $headerAction = $activeUsersButton . ' ' .$inactiveUsersButton . ' '. $addUserButton;
            
        //$headerAction = $auth_user->can('user-add') ? '<a href="'.route('users.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.user')]).'</a>' : '';
      
        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.user')]);
        $roles = Role::where('status', 1)->where('name','=','User')->get()->pluck('title', 'name');

        // $branch_list = User::where('status','=','active')->where('user_type','=','branch')->get()->pluck('first_name', 'id');
           $gym_list = Gym::select('title', 'id')->get();
        $trainer_list = User::where('status','=','active')->where('user_type','=','trainer')->get()->pluck('first_name', 'id');

       $package_list = Package::select('id','name','duration','price')->get();
       $categorized_package_list = $this->getCategorizedPackages();


        return view('users.form', compact('pageTitle','roles','gym_list','trainer_list','package_list','categorized_package_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {

        // echo "<pre>";print_r($request->all());die();
        $request['password'] = bcrypt($request->password);

        $request['username'] = $request->username ?? stristr($request->email, "@", true) . rand(100,1000);
        $request['display_name'] = $request['first_name']." ".$request['last_name'];
        $request->merge(["created_by"=>Auth::User()->id]);
        $request->merge(["parent_id"=>Auth::User()->id]);

        $userPayload = $request->only([
            'username', 'password', 'status', 'user_type', 'first_name', 'last_name', 'phone_number',
            'email', 'gender', 'dob', 'marital_status', 'gym_id', 'trainer_id',
        ]);
        $userPayload['height_cm'] = $request->filled('height_cm') ? $request->height_cm : null;
        $userPayload['display_name'] = $request['display_name'];
        $userPayload['created_by'] = Auth::User()->id;
        $userPayload['parent_id'] = Auth::User()->id;
        $userPayload['registration_date'] = $this->normalizeRegistrationDate($request->input('registration_date'));

        $user = User::create($userPayload);

        storeMediaFile($user, $request->profile_image, 'profile_image');

        $user->assignRole($request->user_type);

        $mainFull = (float) (Package::where('id', '=', $request->package_id)->value('price') ?? 0);
        $ptFull = $request->filled('pt_package')
            ? (float) (Package::where('id', '=', $request->pt_package)->value('price') ?? 0)
            : 0.0;
        $classFull = $request->filled('extra_class_type')
            ? (float) (Package::where('id', '=', $request->extra_class_type)->value('price') ?? 0)
            : 0.0;
        $serviceFull = $request->filled('other_service_type')
            ? (float) (Package::where('id', '=', $request->other_service_type)->value('price') ?? 0)
            : 0.0;

        $mSettle = $this->numericOrZero($request->input('main_settlement_amount'));
        $pSettle = $this->numericOrZero($request->input('pt_settlement_amount'));
        $cSettle = $this->numericOrZero($request->input('class_settlement_amount'));
        $sSettle = $this->numericOrZero($request->input('service_settlement_amount'));
        $totalSettle = $mSettle + $pSettle + $cSettle + $sSettle;
        if ($totalSettle <= 0) {
            $totalSettle = $this->numericOrZero($request->input('settlement_amount'));
        }

        $totalFull = $mainFull + $ptFull + $classFull + $serviceFull;
        if ($totalFull <= 0) {
            $totalFull = $mainFull;
        }

        $mainDeposit = $this->numericOrZero($request->input('main_deposit_amount'));
        $ptDeposit = $this->numericOrZero($request->input('pt_deposit_amount'));
        $classDeposit = $this->numericOrZero($request->input('class_deposit_amount'));
        $serviceDeposit = $this->numericOrZero($request->input('service_deposit_amount'));
        $totalDeposit = $mainDeposit + $ptDeposit + $classDeposit + $serviceDeposit;
        if ($totalDeposit <= 0) {
            $totalDeposit = $this->numericOrZero($request->input('deposit_amount'));
        }

        $packageData = [
            'main' => $this->buildLinePayload(
                $request->package_id,
                $mainFull,
                $mSettle,
                $request->subscription_start_date,
                $request->subscription_end_date,
                $request->input('main_payment_method'),
                $mainDeposit,
                $request->input('main_transaction_id'),
                $request->input('main_transaction_detail'),
                $request->input('main_partial_cash'),
                $request->input('main_partial_online'),
                $request->input('main_cheque_number'),
                $request->input('main_cheque_bank'),
                $request->input('main_cheque_date'),
                'Main Gym Package'
            ),
            'pt' => $ptFull > 0 ? $this->buildLinePayload(
                $request->input('pt_package'),
                $ptFull,
                $pSettle,
                $request->input('pt_start_date'),
                $request->input('pt_end_date'),
                $request->input('pt_payment_method'),
                $ptDeposit,
                $request->input('pt_transaction_id'),
                $request->input('pt_transaction_detail'),
                $request->input('pt_partial_cash'),
                $request->input('pt_partial_online'),
                $request->input('pt_cheque_number'),
                $request->input('pt_cheque_bank'),
                $request->input('pt_cheque_date'),
                'Personal Training (PT)'
            ) : null,
            'extra_class' => $classFull > 0 ? $this->buildLinePayload(
                $request->input('extra_class_type'),
                $classFull,
                $cSettle,
                $request->input('extra_class_start_date'),
                $request->input('extra_class_end_date'),
                $request->input('class_payment_method'),
                $classDeposit,
                $request->input('class_transaction_id'),
                $request->input('class_transaction_detail'),
                $request->input('class_partial_cash'),
                $request->input('class_partial_online'),
                $request->input('class_cheque_number'),
                $request->input('class_cheque_bank'),
                $request->input('class_cheque_date'),
                'Extra Classes (Yoga / Zumba / HIIT)'
            ) : null,
            'other_service' => $serviceFull > 0 ? $this->buildLinePayload(
                $request->input('other_service_type'),
                $serviceFull,
                $sSettle,
                $request->input('other_service_start_date'),
                $request->input('other_service_end_date'),
                $request->input('service_payment_method'),
                $serviceDeposit,
                $request->input('service_transaction_id'),
                $request->input('service_transaction_detail'),
                $request->input('service_partial_cash'),
                $request->input('service_partial_online'),
                $request->input('service_cheque_number'),
                $request->input('service_cheque_bank'),
                $request->input('service_cheque_date'),
                'Other Services / Packages'
            ) : null,
        ];

        $txn_id = $request->input('main_transaction_id')
            ?? $request->transaction_id
            ?? $request->input('pt_transaction_id')
            ?? '';

        $subscriptionData['user_id'] = $user->id;
        $subscriptionData['package_id'] = $request->package_id;
        $subscriptionData['package_amount'] = $totalFull;
        $subscriptionData['settlement_amount'] = $totalSettle;
        $subscriptionData['grand_total'] = $totalSettle;
        $subscriptionData['final_amount'] = $this->numericOrZero($request->input('final_amount')) ?: $totalSettle;

        $remaining_amount = $totalSettle - $totalDeposit;
        $subscriptionData['remaining_amount'] = $remaining_amount;

        if ($totalDeposit <= 0) {
            $subscriptionData['payment_status'] = 'pending';
        } elseif ($totalDeposit + 0.009 >= $totalSettle) {
            $subscriptionData['payment_status'] = 'paid';
        } else {
            $subscriptionData['payment_status'] = 'partial';
        }

        $subscriptionData['subscription_start_date'] = $request->subscription_start_date;
        $subscriptionData['subscription_end_date'] = $request->subscription_end_date;
        $subscriptionData['payment_type'] = $request->input('main_payment_method') ?: $request->payment_method;
        $subscriptionData['txn_id'] = $txn_id;
        $subscriptionData['status'] = 'active';
        $subscriptionData['package_data'] = $packageData;

        $subscriptionData['company_name'] = $request->company_name;
        $subscriptionData['gst_number'] = $request->gst_number;
        $subscriptionData['details'] = $request->details;
        $subscriptionData['address'] = $request->address;

        $subscription_data = Subscription::create($subscriptionData);

        $sid = $subscription_data->id;
        $uid = $user->id;

        if ($packageData['main'] && $mainFull > 0) {
            $this->createTransactionsForLine(
                $uid,
                $sid,
                $packageData['main']['label'],
                (string) $request->input('main_payment_method', ''),
                $mainDeposit,
                $request->input('main_transaction_id'),
                $this->numericOrZero($request->input('main_partial_cash')),
                $this->numericOrZero($request->input('main_partial_online'))
            );
        }

        if ($packageData['pt']) {
            $this->createTransactionsForLine(
                $uid,
                $sid,
                $packageData['pt']['label'],
                (string) $request->input('pt_payment_method', ''),
                $ptDeposit,
                $request->input('pt_transaction_id'),
                $this->numericOrZero($request->input('pt_partial_cash')),
                $this->numericOrZero($request->input('pt_partial_online'))
            );
        }

        if ($packageData['extra_class']) {
            $this->createTransactionsForLine(
                $uid,
                $sid,
                $packageData['extra_class']['label'],
                (string) $request->input('class_payment_method', ''),
                $classDeposit,
                $request->input('class_transaction_id'),
                $this->numericOrZero($request->input('class_partial_cash')),
                $this->numericOrZero($request->input('class_partial_online'))
            );
        }

        if ($packageData['other_service']) {
            $this->createTransactionsForLine(
                $uid,
                $sid,
                $packageData['other_service']['label'],
                (string) $request->input('service_payment_method', ''),
                $serviceDeposit,
                $request->input('service_transaction_id'),
                $this->numericOrZero($request->input('service_partial_cash')),
                $this->numericOrZero($request->input('service_partial_online'))
            );
        }

        // Save user Profile data...
        // $user->userProfile()->create($request->userProfile);

        return redirect()->route('users.index')->withSuccess(__('message.save_form',['form' => __('message.user')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function show(SubscriptionDataTable $dataTable, $id)
{
    $data = User::with('userProfile', 'roles')->findOrFail($id);

    $totalPaid = Transaction::where('user_id', $id)->sum('amount');
    $activeSubCount = Subscription::where('user_id', $id)->where('status', 'active')->count();
    $expiredSubCount = Subscription::where('user_id', $id)
        ->where(function($q) use ($id) {
            $q->where('status', 'inactive')
              ->orWhere('subscription_end_date', '<', now());
        })->count();

    $data['metrics'] = [
        ['title' => 'Total Paid',    'value' => '₹' . number_format($totalPaid, 0)],
        ['title' => 'Active Plans',  'value' => $activeSubCount],
        ['title' => 'Expired Plans', 'value' => $expiredSubCount],
        ['title' => 'Member Since',  'value' => $data->registration_date
            ? \Carbon\Carbon::parse($data->registration_date)->format('M Y') : '—'],
    ];

    $subscriptions = Subscription::with('package')
        ->where('user_id', $id)
        ->orderByDesc('id')
        ->get();

    $activeMembership = $subscriptions
        ->where('status', 'active')
        ->sortByDesc('id')
        ->first();

    $subscription = $activeMembership;

    $extraPackages = $subscriptions->flatMap(function ($sub) {
        $pd = (array) ($sub->package_data ?? []);
        $rows = [];
        $extraKeys = ['pt', 'extra_class', 'other_service'];
        $labels = [
            'pt'            => 'Personal Training (PT)',
            'extra_class'   => 'Extra Classes',
            'other_service' => 'Other Services',
        ];
        foreach ($extraKeys as $key) {
            $line = $pd[$key] ?? null;
            if (!is_array($line) || empty($line)) continue;
            $rows[] = [
                'group'             => $labels[$key],
                'package_name'      => $line['label'] ?? '-',
                'start_date'        => $line['start_date'] ?? null,
                'end_date'          => $line['end_date'] ?? null,
                'payment_method'    => $line['payment_method'] ?? '-',
                'settlement_amount' => (float)($line['settlement_amount'] ?? 0),
                'subscription_id'   => $sub->id,
                'status'            => (!empty($line['end_date']) && \Carbon\Carbon::parse($line['end_date'])->isPast())
                                        ? 'expired' : 'active',
            ];
        }
        return $rows;
    })->values();

    $expiredMemberships = $subscriptions->filter(function ($sub) {
        return $sub->status === 'inactive'
            || ($sub->subscription_end_date
                && \Carbon\Carbon::parse($sub->subscription_end_date)->isPast());
    })->values();

    $paymentHistory = Transaction::where('user_id', $id)
        ->orderByDesc('id')
        ->get();

    $historyLabels = [
        'pt'            => 'Personal Training (PT)',
        'extra_class'   => 'Extra Classes (Yoga / Zumba / HIIT)',
        'other_service' => 'Other Services / Packages',
    ];

    $userHistory = $subscriptions->flatMap(function ($subscription) use ($historyLabels) {
        $packageData = (array)($subscription->package_data ?? []);
        $rows = [];
        foreach ($historyLabels as $key => $label) {
            $line = $packageData[$key] ?? null;
            if (!is_array($line) || empty($line)) continue;
            $rows[] = [
                'group'             => $label,
                'package_name'      => $line['label'] ?? '-',
                'start_date'        => $line['start_date'] ?? null,
                'end_date'          => $line['end_date'] ?? null,
                'payment_method'    => $line['payment_method'] ?? '-',
                'settlement_amount' => (float)($line['settlement_amount'] ?? 0),
                'subscription_id'   => $subscription->id,
            ];
        }
        return $rows;
    })->values();

    $profileImage = getSingleMedia($data, 'profile_image');

    return $dataTable->with('user_id', $id)->render('users.profile', compact(
        'data', 'profileImage', 'subscriptions',
        'activeMembership', 'expiredMemberships', 'extraPackages',
        'userHistory', 'paymentHistory', 'subscription'
    ));
}


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = User::with('userProfile')->findOrFail($id);

        $pageTitle = __('message.update_form_title',[ 'form' => __('message.user')]);
        
        $profileImage = getSingleMedia($data, 'profile_image');

        $roles = Role::where('status', 1)->where('name','=','User')->get()->pluck('title', 'name');


        // $branch_list = User::where('status','=','active')->where('user_type','=','branch')->get()->pluck('first_name', 'id');
          $gym_list = Gym::select('title', 'id')->get();
        $trainer_list = User::where('status','=','active')->where('user_type','=','trainer')->get()->pluck('first_name', 'id');

        $package_list = Package::select('id','name','duration','price')->get();
        $categorized_package_list = $this->getCategorizedPackages();


        return view('users.form', compact('data', 'id', 'profileImage', 'pageTitle', 'roles','gym_list','trainer_list','package_list','categorized_package_list'));
    }

    private function getCategorizedPackages($gymId = null)
    {
        $packages = Package::query()
            ->with('packageType:id,title')
            ->when($gymId, function ($query) use ($gymId) {
                return $query->where('gym_id', $gymId);
            })
            ->where('status', 'active')
            ->get();

        $empty = collect();

        return [
            'pt' => $this->filterPackagesByCategoryKeywords($packages, ['pt', 'personal training']),
            'extra' => $this->filterPackagesByCategoryKeywords($packages, ['extra class', 'extra classes', 'yoga', 'zumba', 'hiit']),
            'other' => $this->filterPackagesByCategoryKeywords($packages, ['other service', 'other services', 'package']),
            'main' => $packages,
        ];
    }

    private function filterPackagesByCategoryKeywords($packages, array $keywords)
    {
        return $packages->filter(function ($package) use ($keywords) {
            $title = strtolower($package->packageType->title ?? '');
            if ($title === '') {
                return false;
            }

            foreach ($keywords as $keyword) {
                if (str_contains($title, strtolower($keyword))) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, $id)
    {
        $user = User::with('userProfile')->findOrFail($id);      
        $request['display_name'] = $request['first_name']." ".$request['last_name'];
        $user->removeRole($user->user_type);
        
        // User user data..
        $user->fill($request->all())->update();

        $user->assignRole($request['user_type']);
        // Save user image...
        if (isset($request->profile_image) && $request->profile_image != null) {
            $user->clearMediaCollection('profile_image');
            $user->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
        }

        // user profile data....
        // $user->userProfile->fill($request->userProfile)->update();

        if(auth()->check()){
            return redirect()->route('users.index')->withSuccess(__('message.update_form', ['form' => __('message.user')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.user')]));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.user')]);

        if($user != '') {
            $user->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.user')]);

        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'datatable_reload' => 'dataTable_wrapper']);
        }

        return redirect()->back()->with($status,$message);

    }

    public function assignDietForm(Request $request)
    {
        $user_id = request('user_id');
        $view = view('users.assign_diet',compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status'=> true]);
    }

    public function getAssignDietList(Request $request)
    {
        $user_id = request('user_id');
        $data = Diet::myDiet($user_id)->orderBy('id', 'desc')->get();
        $view = view('users.assign-diet-list',compact('user_id', 'data'))->render();
        return response()->json([ 'data' => $view, 'status' => true ]);
    }
 
    public function assignDietSave(Request $request)
    {
        $data = $request->all();
        unset($data['_token']);
        AssignDiet::updateOrCreate([ 'user_id' => request('user_id'), 'diet_id' => request('diet_id') ]);
        
        $message = __('message.assigndiet');

        return response()->json(['status' => true, 'type' => 'diet', 'event' => 'norefresh', 'message' => $message]);
    }

    public function getAssignWorkoutList(Request $request)
    {
        $user_id = request('user_id');
        $data = Workout::myWorkout($user_id)->orderBy('id', 'desc')->get();
        $view = view('users.assign-workout-list',compact('user_id', 'data'))->render();
        return response()->json([ 'data' => $view, 'status' => true ]);
    }

    public function getAssignPostList(Request $request)
    {
        $user_id = request('user_id');
        $data = Post::where('user_id', $user_id)->orderBy('id', 'desc')->get();
        $view = view('users.assign-post-list',compact('user_id', 'data'))->render();
        return response()->json([ 'data' => $view, 'status' => true ]);
    }

    public function assignDietDestroy(Request $request)
    {
        $assigndiet = AssignDiet::where('user_id', $request->user_id )->where('diet_id', $request->diet_id )->first();

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.assigndiet')]);
        if($assigndiet != '') {
            $assigndiet->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.assigndiet')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'type' => 'diet', 'event' => 'norefresh']);
        }

        return redirect()->back()->with($status,$message);
    }

    public function assignWorkoutForm(Request $request)
    {
        $user_id = request('user_id');
        $view = view('users.assign_workout',compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status'=> true]);
    }
    public function assignWorkoutSave(Request $request)
    {
        $data = $request->all();
        unset($data['_token']);
        AssignWorkout::updateOrCreate([ 'user_id' => request('user_id'), 'workout_id' => request('workout_id') ]);
        
        $message = __('message.assignworkout');

        return response()->json(['status' => true,  'type' => 'workout', 'event' => 'norefresh', 'message' => $message]);
    }

    public function assignWorkoutDestroy(Request $request)
    {
        $assignworkout = AssignWorkout::where('user_id', $request->user_id )->where('workout_id', $request->workout_id )->first();

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.assignworkout')]);
        if($assignworkout != '') {
            $assignworkout->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.assignworkout')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'type' => 'workout', 'event' => 'norefresh']);
        }

        return redirect()->back()->with($status,$message);
    }

    private function normalizeRegistrationDate(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        try {
            return Carbon::createFromFormat('d/m/Y', trim($value))->format('Y-m-d');
        } catch (\Throwable $e) {
            try {
                return Carbon::parse($value)->format('Y-m-d');
            } catch (\Throwable $e2) {
                return null;
            }
        }
    }

    private function numericOrZero($value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        return (float) $value;
    }

    private function buildLinePayload(
        $packageId,
        float $fullPrice,
        float $settlementAmount,
        $startDate,
        $endDate,
        $paymentMethod,
        float $depositAmount,
        $transactionId,
        $transactionDetail,
        $partialCash,
        $partialOnline,
        $chequeNumber,
        $chequeBank,
        $chequeDate,
        string $fallbackLabel
    ): array {
        $pkg = $packageId ? Package::find($packageId) : null;
        $label = $pkg ? $pkg->name : $fallbackLabel;

        return [
            'package_id' => $packageId,
            'label' => $label,
            'full_price' => $fullPrice,
            'settlement_amount' => $settlementAmount,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => $paymentMethod,
            'deposit_amount' => $depositAmount,
            'transaction_id' => $transactionId,
            'transaction_detail' => $transactionDetail,
            'partial_cash' => $this->numericOrZero($partialCash),
            'partial_online' => $this->numericOrZero($partialOnline),
            'cheque_number' => $chequeNumber,
            'cheque_bank' => $chequeBank,
            'cheque_date' => $chequeDate,
        ];
    }

    private function createTransactionsForLine(
        int $userId,
        int $subscriptionId,
        string $description,
        string $paymentMethod,
        float $deposit,
        $txnId,
        float $partialCash,
        float $partialOnline
    ): void {
        $paymentMethod = $paymentMethod ?? '';

        if ($paymentMethod === 'partial') {
            if ($partialCash > 0) {
                Transaction::create([
                    'user_id' => $userId,
                    'subscription_id' => $subscriptionId,
                    'amount' => $partialCash,
                    'transaction_id' => '',
                    'type' => 'cash',
                    'description' => $description,
                ]);
            }
            if ($partialOnline > 0) {
                Transaction::create([
                    'user_id' => $userId,
                    'subscription_id' => $subscriptionId,
                    'amount' => $partialOnline,
                    'transaction_id' => $txnId ?? '',
                    'type' => 'online',
                    'description' => $description,
                ]);
            }

            return;
        }

        if ($deposit <= 0) {
            return;
        }

        if ($paymentMethod === 'online') {
            Transaction::create([
                'user_id' => $userId,
                'subscription_id' => $subscriptionId,
                'amount' => $deposit,
                'transaction_id' => $txnId ?? '',
                'type' => 'online',
                'description' => $description,
            ]);

            return;
        }

        Transaction::create([
            'user_id' => $userId,
            'subscription_id' => $subscriptionId,
            'amount' => $deposit,
            'transaction_id' => $txnId ?? '',
            'type' => 'cash',
            'description' => $description,
        ]);
    }
}
