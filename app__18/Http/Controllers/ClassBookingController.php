<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\ClassBookingDataTable;
use App\Models\User;
use App\Models\ClassCategory;
use App\Models\Classes;
use App\Models\Gym;
use App\Models\Booking;
use App\Models\Transaction;
use App\Helpers\AuthHelper;

use App\Http\Requests\ClassBookingRequest;
use view;

class ClassBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ClassBookingDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.classbooking')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('class-add') ? '<a href="'.route('class-booking.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.class_booking')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets','headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.class')]);

        $class_list = Classes::all()->pluck('title', 'id');
        $class_category_list = ClassCategory::all()->pluck('title', 'id');
        $user_list = User::where('status','=','active')->where('user_type','=','user')->get()->pluck('first_name', 'id');

        $branch_list = Gym::all()->pluck('title', 'id');

        return view('class-booking.form', compact('pageTitle','class_category_list','user_list','class_list','branch_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        // echo "<pre>";print_r($request->all());die();
       
        $boookingData['user_id'] = $request->user_id;
        $boookingData['class_id'] = $request->class_id;
        $boookingData['type'] = 0;
        $boookingData['ticket']  = $request->user_id.rand(1111,9999).time();

        Booking::create($boookingData);


        $trDetail['user_id'] = $request->user_id;
        $trDetail['amount'] = $request->deposit_amount;
        $trDetail['class_id'] = $request->class_id;
        $trDetail['type'] = $request->payment_method;
        $trDetail['transaction_id'] = $request->transaction_id;
        
        Transaction::create($trDetail);

        return redirect()->route('class-booking.index')->withSuccess(__('message.save_form',['form' => __('message.classbooking')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Booking::findOrFail($id);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }


    public function get_class_according_category_and_date(Request $request)
    {

        if($request->branch_id != 0)
        {
            $gym_id_arr = Gym::where('id',$request->branch_id)->pluck('id')->toArray();
        }else{
            $gym_id_arr = Gym::all()->pluck('id')->toArray();
        }

        if($request->class_category_id != 0)
        {
            $data = Classes::whereDate('date',$request->date)->where('gym_id',$gym_id_arr)->where('category_id','=',$request->class_category_id)->get();
        }else{
            $data = Classes::whereDate('date',$request->date)->where('gym_id',$gym_id_arr)->get();
        }

        echo json_encode($data);
    }
    

    public function get_class_detail(Request $request)
    {
        $data = Classes::where('id','=',$request->class_id)->first();

        echo json_encode($data);
    }
}
