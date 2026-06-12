<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\DataTables\AdminDataTable;
use App\Models\Transaction;
use App\Models\Subscription;
use App\Models\Booking;
// use App\Models\AssignWorkout;
// use App\Models\Diet;
// use App\Models\Workout;
// use App\Helpers\AuthHelper;
use App\Models\User;
use App\Models\Gym;
// use App\Models\ModelHasRole;
// use App\Http\Requests\UserRequest;
// use App\DataTables\SubscriptionDataTable;


// use App\PDFGenerate;
// use PDF;

use Auth;


class InvoiceController extends Controller
{
 
    public function view_invoice($subscription_id,$user_id)
    {

        // $pdf = PDF::loadView('invoice');
        
        // return $pdf->download('disney.pdf');

        $data['pageTitle'] = 'Invoice';
        $data['transaction_detail'] = Transaction::where('user_id', $user_id)->where('subscription_id','=',$subscription_id)->get();
        $data['subscription_detail'] = Subscription::with(['user', 'package'])->where('id', $subscription_id)->first();
        $data['user_detail'] = User::where('id', $user_id)->first();
        // echo "<pre>";print_r($data['user_detail']);die();
        //  $pdf = PDF::loadView('invoice',$data);
        
        // return $pdf->download(date('Y-m-d').'_invoice.pdf');

        if(isset($data['user_detail']->gym_id) && !empty($data['user_detail']->gym_id))
        {
            $data['gym_name'] = Gym::where('id','=',$data['user_detail']->gym_id)->pluck('title')->first(); 
            $data['gym_data'] = Gym::where('id','=',$data['user_detail']->gym_id)->first();         

        }else{
            $data['gym_name'] = '';             
            $data['gym_data'] = [];             
        }

        if(isset($data['user_detail']->gym_id) && !empty($data['user_detail']->gym_id))
        {
            $heading = Gym::where('id','=',$data['user_detail']->gym_id)->where('title','like', '%Patia%')->pluck('title')->first(); 

            if(isset($heading) && !empty($heading)) 
            {
                $data['invoice_heading'] = 'BA FITNESS CENTER PVT. LTD';    
                $data['branch_gst_no'] = '21AAJCB4404H1Z6';
            }else{
                $data['invoice_heading'] = 'BKB HEALTH CENTER PVT. LTD';
                $data['branch_gst_no'] = '21AAICB5806G1Z1';
            }
        }else{
            $data['invoice_heading'] = 'BKB HEALTH CENTER PVT. LTD';             
        }

        return view('invoice',$data);
    }


     public function view_single_invoice($subscription_id,$user_id,$transaction_id)
    {

        // $pdf = PDF::loadView('invoice');
        
        // return $pdf->download('disney.pdf');

        $data['pageTitle'] = 'Invoice';
        $data['transaction_detail'] = Transaction::where('id','=',$transaction_id)->where('user_id', $user_id)->get();
        $data['subscription_detail'] = Subscription::with(['user', 'package'])->where('id', $subscription_id)->first();
        $data['user_detail'] = User::where('id', $user_id)->first();

        //  $pdf = PDF::loadView('invoice',$data);
        
        // return $pdf->download(date('Y-m-d').'_invoice.pdf');

        if(isset(Auth::User()->gym_id) && !empty(Auth::User()->gym_id))
        {
            $data['gym_name'] = Gym::where('id','=',Auth::User()->gym_id)->pluck('title')->first(); 
        }else{
            $data['gym_name'] = '';             
        }

        return view('single_invoice',$data);
    }


    public function view_class_booking_invoice($id)
    {
        // $pdf = PDF::loadView('invoice');
        
        // return $pdf->download('disney.pdf');

        $data['pageTitle'] = 'Invoice';
        $booking_detail = Booking::with(['class','user'])->where('id', $id)->first();

        $data['booking_detail'] = $booking_detail;
        $data['user_detail'] = User::where('id', $booking_detail->user_id)->first();

        $data['transaction_detail'] = Transaction::where('user_id','=',$booking_detail->user_id)->where('class_id','=',$booking_detail->class_id)->orderBy('id','DESC')->limit(1)->get();

        return view('class-booking/class-invoice',$data);
    }

    public function view_event_booking_invoice($id)
    {
        // $pdf = PDF::loadView('invoice');
        
        // return $pdf->download('disney.pdf');

        $data['pageTitle'] = 'Invoice';
        $booking_detail = Booking::with(['event','user'])->where('id', $id)->first();

        $data['booking_detail'] = $booking_detail;
        $data['user_detail'] = User::where('id', $booking_detail->user_id)->first();

        $data['transaction_detail'] = Transaction::where('user_id','=',$booking_detail->user_id)->where('event_id','=',$booking_detail->event_id)->orderBy('id','DESC')->limit(1)->get();

        return view('event-booking/event-invoice',$data);
    }
  
}
