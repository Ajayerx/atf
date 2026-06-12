<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\EventBookingDataTable;
use App\Models\User;
use App\Models\EventCategory;
use App\Models\Event;
use App\Models\Gym;
use App\Models\Booking;
use App\Models\Transaction;
use App\Helpers\AuthHelper;

use App\Http\Requests\EventBookingRequest;
use view;

class EventBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(EventBookingDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.eventbooking')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('event-add') ? '<a href="'.route('event-booking.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.event_booking')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets','headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.event')]);

        $event_list = Event::all()->pluck('title', 'id');
        $event_category_list = EventCategory::all()->pluck('title', 'id');
        $user_list = User::where('status','=','active')->where('user_type','=','user')->get()->pluck('first_name', 'id');
        $branch_list = Gym::all()->pluck('title', 'id');

        return view('event-booking.form', compact('pageTitle','event_category_list','user_list','event_list','branch_list'));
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
        $boookingData['event_id'] = $request->event_id;
        $boookingData['type'] = 1;
        $boookingData['ticket']  = $request->user_id.rand(1111,9999).time();

        Booking::create($boookingData);


        $trDetail['user_id'] = $request->user_id;
        $trDetail['amount'] = $request->deposit_amount;
        $trDetail['event_id'] = $request->event_id;
        $trDetail['type'] = $request->payment_method;
        $trDetail['transaction_id'] = $request->transaction_id;
        
        Transaction::create($trDetail);

        return redirect()->route('event-booking.index')->withSuccess(__('message.save_form',['form' => __('message.eventbooking')]));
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


    public function get_event_according_category_and_date(Request $request)
    {

        if($request->branch_id != 0)
        {
            $gym_id_arr = Gym::where('id',$request->branch_id)->pluck('id')->toArray();
        }else{
            $gym_id_arr = Gym::all()->pluck('id')->toArray();
        }

        if($request->event_category_id != 0)
        {
            $data = Event::whereDate('date',$request->date)->where('gym_id',$gym_id_arr)->where('category_id','=',$request->event_category_id)->get();
        }else{
            $data = Event::whereDate('date',$request->date)->where('gym_id',$gym_id_arr)->get();
        }

        echo json_encode($data);
    }
    

    public function get_event_detail(Request $request)
    {
        $data = Event::where('id','=',$request->event_id)->first();

        echo json_encode($data);
    }
}
