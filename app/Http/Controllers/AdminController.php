<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\AdminDataTable;
use App\Models\Admin;
use App\Models\Subscription;
use App\Models\AssignDiet;
use App\Models\AssignWorkout;
use App\Models\Diet;
use App\Models\Gym;
use App\Models\Workout;
use App\Models\User;
use App\Helpers\AuthHelper;
use App\Models\Role;
use App\Models\ModelHasRole;
use App\Http\Requests\UserRequest;
use App\DataTables\SubscriptionDataTable;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(AdminDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',[ 'form' => __('message.admin') ] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];
        
        $headerAction = $auth_user->can('admin-add') ? '<a href="'.route('admin.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.admin')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.admin')]);
        $roles = Role::where('status', 1)->where('name','=','Admin')->get()->pluck('title', 'name');
        return view('admin.form', compact('pageTitle','roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        $request['password'] = bcrypt($request->password);

        $request['username'] = $request->username ?? stristr($request->email, "@", true) . rand(100,1000);
        $request['display_name'] = $request['first_name']." ".$request['last_name'];
        $admin = Admin::create($request->all());

        storeMediaFile($admin, $request->profile_image, 'profile_image');

        // $admin->assignRole($request->user_type);

        $roleId = Role::where('name','=',$request->user_type)->pluck('id')->first();
        ModelHasRole::create(['role_id'=>$roleId,'model_type'=>'App\Models\User','model_id'=>$admin->id]);

        // Save user Profile data...
        // $admin->userProfile()->create($request->userProfile);

        return redirect()->route('admin.index')->withSuccess(__('message.save_form',['form' => __('message.admin')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(SubscriptionDataTable $dataTable,$id)
    {
        $data = Admin::with('userProfile','roles')->findOrFail($id);
        
        $subscriptions = Subscription::where('user_id', $id)->get();
    
        $profileImage = getSingleMedia($data, 'profile_image');
        return $dataTable->with('user_id',$id)->render('users.profile', compact('data', 'profileImage','subscriptions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Admin::with('userProfile')->findOrFail($id);

        $pageTitle = __('message.update_form_title',[ 'form' => __('message.admin')]);
        
        $profileImage = getSingleMedia($data, 'profile_image');
        $roles = Role::where('status', 1)->where('name','=','Admin')->get()->pluck('title', 'name');

        return view('admin.form', compact('data', 'id', 'profileImage', 'pageTitle', 'roles'));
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
        $admin = Admin::with('userProfile')->findOrFail($id);      
        $request['display_name'] = $request['first_name']." ".$request['last_name'];
        $admin->removeRole($admin->user_type);
        
        // Admin user data..
        $admin->fill($request->all())->update();

        $admin->assignRole($request['user_type']);
        // Save user image...
        if (isset($request->profile_image) && $request->profile_image != null) {
            $admin->clearMediaCollection('profile_image');
            $admin->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
        }

        // user profile data....
        // $admin->userProfile->fill($request->userProfile)->update();

        if(auth()->check()){
            return redirect()->route('admin.index')->withSuccess(__('message.update_form', ['form' => __('message.admin')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.admin')]));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.admin')]);

        if($admin != '') {
            $admin->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.admin')]);

        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'datatable_reload' => 'dataTable_wrapper']);
        }

        return redirect()->back()->with($status,$message);

    }

   public function dailySalesReport(Request $request)
{
    $auth_user = AuthHelper::authSession();

    if (
        !auth()->check() ||
        (!$auth_user->hasRole('Super Admin') && !$auth_user->hasRole('Admin'))
    ) {
        abort(403, __('message.access_denied'));
    }

    // ✅ START + END DATE
    $startDate = $request->input('start_date', now()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    $validated = validator(
        [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'gym_id' => $request->input('gym_id'),
            'user_id' => $request->input('user_id'),
        ],
        [
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'gym_id' => ['nullable', 'integer'],
            'user_id' => ['nullable', 'integer'],
        ]
    )->validate();

    $startDate = $validated['start_date'];
    $endDate = $validated['end_date'];
    $selectedGymId = $validated['gym_id'] ?? null;
    $selectedUserId = $validated['user_id'] ?? null;

    $scopedUsersQuery = User::query()
        ->whereRaw('LOWER(user_type) = ?', ['user']);

    if ($auth_user->hasRole('Admin') && !$auth_user->hasRole('Super Admin')) {
        $scopedUsersQuery->where('parent_id', $auth_user->id);
    }

    $gymOptions = Gym::query()
        ->whereIn('id', (clone $scopedUsersQuery)->whereNotNull('gym_id')->select('gym_id'))
        ->orderBy('title')
        ->pluck('title', 'id')
        ->toArray();

    $userOptions = (clone $scopedUsersQuery)
        ->when($selectedGymId, function ($query) use ($selectedGymId) {
            return $query->where('gym_id', $selectedGymId);
        })
        ->orderByRaw("COALESCE(NULLIF(display_name, ''), CONCAT(first_name, ' ', last_name))")
        ->get()
        ->mapWithKeys(function ($user) {
            $displayName = trim($user->display_name ?: ($user->first_name . ' ' . $user->last_name));
            return [$user->id => $displayName !== '' ? $displayName : $user->email];
        })
        ->toArray();

    // ✅ MAIN QUERY (DATE RANGE)
    $salesQuery = DB::table('transactions')
        ->join('users', 'users.id', '=', 'transactions.user_id')
        ->whereBetween('transactions.created_at', [$startDate, $endDate])
        ->whereRaw('LOWER(users.user_type) = ?', ['user']);

    if ($auth_user->hasRole('Admin') && !$auth_user->hasRole('Super Admin')) {
        $salesQuery->where('users.parent_id', $auth_user->id);
    }

    if ($selectedGymId) {
        $salesQuery->where('users.gym_id', $selectedGymId);
    }

    if ($selectedUserId) {
        $salesQuery->where('users.id', $selectedUserId);
    }

    $salesRows = (clone $salesQuery)
        ->select(
            'users.id as user_id',
            'users.first_name',
            'users.last_name',
            'users.display_name',
            'users.email',
            'users.phone_number',
            'users.gym_id',
            DB::raw('COUNT(transactions.id) as total_transactions'),
            DB::raw('COALESCE(SUM(transactions.amount), 0) as total_amount'),
            DB::raw("COALESCE(SUM(CASE WHEN transactions.type = 'cash' THEN transactions.amount ELSE 0 END), 0) as cash_amount"),
            DB::raw("COALESCE(SUM(CASE WHEN transactions.type = 'online' THEN transactions.amount ELSE 0 END), 0) as online_amount")
        )
        ->groupBy(
            'users.id',
            'users.first_name',
            'users.last_name',
            'users.display_name',
            'users.email',
            'users.phone_number',
            'users.gym_id'
        )
        ->orderByDesc('total_amount')
        ->get()
        ->map(function ($row) {
            $row->other_amount = (float) $row->total_amount - (float) $row->cash_amount - (float) $row->online_amount;
            return $row;
        });

    $summary = [
        'total_users' => $salesRows->count(),
        'total_transactions' => $salesRows->sum('total_transactions'),
        'total_amount' => $salesRows->sum('total_amount'),
        'cash_amount' => $salesRows->sum('cash_amount'),
        'online_amount' => $salesRows->sum('online_amount'),
        'other_amount' => $salesRows->sum('other_amount'),
    ];

    $pageTitle = __('message.daily_sales_report');

    return view('admin.daily-sales-report', compact(
        'pageTitle',
        'startDate',
        'endDate',
        'selectedGymId',
        'selectedUserId',
        'gymOptions',
        'userOptions',
        'salesRows',
        'summary'
    ));
}

    public function assignDietForm(Request $request)
    {
        $admin_id = request('user_id');
        $view = view('admin.assign_diet',compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status'=> true]);
    }

    public function getAssignDietList(Request $request)
    {
        $admin_id = request('user_id');
        $data = Diet::myDiet($admin_id)->orderBy('id', 'desc')->get();
        $view = view('admin.assign-diet-list',compact('user_id', 'data'))->render();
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
        $admin_id = request('user_id');
        $data = Workout::myWorkout($admin_id)->orderBy('id', 'desc')->get();
        $view = view('admin.assign-workout-list',compact('user_id', 'data'))->render();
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
        $admin_id = request('user_id');
        $view = view('admin.assign_workout',compact('user_id'))->render();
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
}
