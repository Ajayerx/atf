<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\StaffDataTable;
use App\Models\Staff;
use App\Models\Subscription;
use App\Models\AssignDiet;
use App\Models\AssignWorkout;
use App\Models\Diet;
use App\Models\Workout;
use App\Helpers\AuthHelper;
use App\Models\Role;
use App\Models\User;
use App\Models\Gym;
use App\Models\Designation;
use App\Models\ModelHasRole;
use App\Http\Requests\UserRequest;
use App\DataTables\SubscriptionDataTable;
use Auth;


class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(StaffDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',[ 'form' => __('message.staff') ] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];
        
        $headerAction = $auth_user->can('staff-add') ? '<a href="'.route('staffs.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.staff')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.staff')]);
        $roles = Role::where('status', 1)->whereNotIn('name',['Super Admin','Manager','Admin','User','Trainer'])->get()->pluck('title', 'name');

        $branch_list = User::where('status', 'active')->whereIn('user_type', ['Manager', 'manager'])->get()->pluck('first_name', 'id');

         $gym_list = Gym::all()->pluck('title', 'id');

        $designation_list = Designation::all()->pluck('title', 'id');

       
        return view('staffs.form', compact('pageTitle','roles','branch_list','designation_list','gym_list'));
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

        $request->merge(["created_by"=>Auth::User()->id]);

        $staff = Staff::create($request->all());

        storeMediaFile($staff, $request->profile_image, 'profile_image');

        // $staff->assignRole($request->user_type);
        $roleId = Role::where('name','=',$request->user_type)->pluck('id')->first();
        ModelHasRole::create(['role_id'=>$roleId,'model_type'=>'App\Models\User','model_id'=>$staff->id]);

        // Save user Profile data...
        // $staff->userProfile()->create($request->userProfile);

        return redirect()->route('staffs.index')->withSuccess(__('message.save_form',['form' => __('message.staff')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(SubscriptionDataTable $dataTable,$id)
    {
        $data = Staff::with('userProfile','roles')->findOrFail($id);
        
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
        $data = Staff::with('userProfile')->findOrFail($id);

        $pageTitle = __('message.update_form_title',[ 'form' => __('message.staff')]);
        
        $profileImage = getSingleMedia($data, 'profile_image');
        $roles = Role::where('status', 1)->whereNotIn('name',['Super Admin','Manager','Admin','User','Trainer'])->get()->pluck('title', 'name');

        $designation_list = Designation::all()->pluck('title', 'id');
        $branch_list = User::where('status', 'active')->whereIn('user_type', ['Manager', 'manager'])->get()->pluck('first_name', 'id');
          $gym_list = Gym::all()->pluck('title', 'id');

        return view('staffs.form', compact('data', 'id', 'profileImage', 'pageTitle', 'roles','designation_list','branch_list','gym_list'));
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
        $staff = Staff::with('userProfile')->findOrFail($id);      
        $request['display_name'] = $request['first_name']." ".$request['last_name'];
        $staff->removeRole($staff->user_type);
        
        // staff user data..
        $staff->fill($request->all())->update();

        $staff->assignRole($request['user_type']);
        // Save user image...
        if (isset($request->profile_image) && $request->profile_image != null) {
            $staff->clearMediaCollection('profile_image');
            $staff->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
        }

        // user profile data....
        // $staff->userProfile->fill($request->userProfile)->update();

        if(auth()->check()){
            return redirect()->route('staffs.index')->withSuccess(__('message.update_form', ['form' => __('message.staff')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.staff')]));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.staff')]);

        if($staff != '') {
            $staff->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.staff')]);

        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'datatable_reload' => 'dataTable_wrapper']);
        }

        return redirect()->back()->with($status,$message);

    }

    public function assignDietForm(Request $request)
    {
        $staff_id = request('user_id');
        $view = view('staffs.assign_diet',compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status'=> true]);
    }

    public function getAssignDietList(Request $request)
    {
        $staff_id = request('user_id');
        $data = Diet::myDiet($staff_id)->orderBy('id', 'desc')->get();
        $view = view('staffs.assign-diet-list',compact('user_id', 'data'))->render();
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
        $staff_id = request('user_id');
        $data = Workout::myWorkout($staff_id)->orderBy('id', 'desc')->get();
        $view = view('staffs.assign-workout-list',compact('user_id', 'data'))->render();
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
        $staff_id = request('user_id');
        $view = view('staffs.assign_workout',compact('user_id'))->render();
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

    public function get_manager_according_gym(Request $request)
    {
        $gym_id = $request->gym_id;
       
        $data = Branch::where('gym_id','=',$gym_id)->where('user_type','=','Manager')->get();
        
        return response()->json(['status' => true,  'data' => $data]);
    }
}
