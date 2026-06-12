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


        return view('users.form', compact('pageTitle','roles','gym_list','trainer_list','package_list'));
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
        $user = User::create($request->all());

        storeMediaFile($user, $request->profile_image, 'profile_image');

        $user->assignRole($request->user_type);

        $txn_id = '';
        $transaction_detail = '';

        if($request->payment_method=='online' )
        {
            $txn_id             = $request->transaction_id;
            $transaction_detail = $request->transaction_detail;
        }

        if($request->payment_method=='partial' )
        {
            $txn_id             = $request->transaction_id ?? '';
            $transaction_detail = $request->transaction_detail ?? '';
        }
       
        $package_amount = Package::where('id','=',$request->package_id)->pluck('price')->first();
      
        $subscriptionData['user_id'] = $user->id;
        $subscriptionData['package_id'] = $request->package_id;
        $subscriptionData['package_amount'] = $package_amount;
        $subscriptionData['settlement_amount'] = $request->settlement_amount;

        $subscriptionData['grand_total'] = $request->settlement_amount; 
        $grand_total = $request->settlement_amount; 

        $remaining_amount = $grand_total - $request->deposit_amount;
        
        $subscriptionData['remaining_amount'] = $remaining_amount;


        if(isset($request->transaction_id) && !empty($request->transaction_id))
        {
            $subscriptionData['payment_status'] = 'paid';
        }else{
            $subscriptionData['payment_status'] = 'pending';
        }
        $subscriptionData['subscription_start_date'] = $request->subscription_start_date;
        $subscriptionData['subscription_end_date'] = $request->subscription_end_date;
        $subscriptionData['payment_method'] = $request->payment_method;
        $subscriptionData['txn_id'] = $txn_id;
         $subscriptionData['status'] = 'active';
        // $subscriptionData['transaction_detail'] = $transaction_detail;

        $subscriptionData['company_name'] = $request->company_name;
        $subscriptionData['gst_number'] = $request->gst_number;
        $subscriptionData['details'] = $request->details;
        $subscriptionData['address'] = $request->address;

        $subscription_data = Subscription::create($subscriptionData);



        if ($request->payment_method=='partial') 
        {
            $amount_detail['user_id'] = $user->id;
            $amount_detail['amount'] = $request->partial_cash;
            $amount_detail['transaction_id'] = '';
            $amount_detail['subscription_id'] = $subscription_data->id;
            $amount_detail['type'] = 'cash';

            Transaction::create($amount_detail);

            $amount_detail['user_id'] = $user->id;
            $amount_detail['amount'] = $request->partial_online;
            $amount_detail['transaction_id'] = $txn_id;
            $amount_detail['subscription_id'] = $subscription_data->id;
            $amount_detail['type'] = 'online';

            Transaction::create($amount_detail);
            
            
        }else{
            $amount_detail['user_id'] = $user->id;
            $amount_detail['amount'] = $request->deposit_amount;
            $amount_detail['transaction_id'] = $txn_id;
            $amount_detail['subscription_id'] = $subscription_data->id;

            Transaction::create($amount_detail);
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
    public function show(SubscriptionDataTable $dataTable,$id)
    {

        $data = User::with('userProfile','roles')->findOrFail($id);

        $data['metrics'] = [
            ['title' => __('Followers'), 'value' => Followers::where('user_id', $data->id)->count()],
            ['title' => __('Following'), 'value' => Following::where('user_id', $data->id)->count()],
            ['title' => __('Post'), 'value' => Post::where('user_id', $data->id)->count()],
            ['title' => __('Bookmark'), 'value' => Bookmark::where('user_id', $data->id)->count()],
            ['title' => __('View'), 'value' => View::where('user_id', $data->id)->count()],
            ['title' => __('Share'), 'value' => Share::where('user_id', $data->id)->count()],
        ];
        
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
        $data = User::with('userProfile')->findOrFail($id);

        $pageTitle = __('message.update_form_title',[ 'form' => __('message.user')]);
        
        $profileImage = getSingleMedia($data, 'profile_image');

        $roles = Role::where('status', 1)->where('name','=','User')->get()->pluck('title', 'name');


        // $branch_list = User::where('status','=','active')->where('user_type','=','branch')->get()->pluck('first_name', 'id');
          $gym_list = Gym::select('title', 'id')->get();
        $trainer_list = User::where('status','=','active')->where('user_type','=','trainer')->get()->pluck('first_name', 'id');

        $package_list = Package::select('id','name','duration')->get();


        return view('users.form', compact('data', 'id', 'profileImage', 'pageTitle', 'roles','gym_list','trainer_list','package_list'));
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

    
}
