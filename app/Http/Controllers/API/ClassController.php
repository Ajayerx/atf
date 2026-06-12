<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\Booking;
use App\Models\ClassCategory;
use App\Models\Transaction;
use Illuminate\Database\QueryException;

use DB;
use Carbon\Carbon;

class ClassController extends Controller
{
    public function class_category_list(Request $request)
    {
        $class_category_list = ClassCategory::with('media')->get();
      
        $response = [
            'status'    => 'success',
            'data'          => $class_category_list,
        ];
        
        return json_custom_response($response);
    }

    public function class_list(Request $request)
    {
        if(isset($request->date) && !empty($request->date))
        {
             $class_list = Classes::with('trainer')->where('category_id','=',$request->category_id)->where('gym_id','=',$request->gym_id)->whereDate('date', '=', $request->date)->get();
      
            $response = [
                'status'    => 'success',
                'data'          => $class_list,
            ];
            
            return json_custom_response($response);
        }else{
             $response = [
                'status'    => 'error',
                'message'          => 'Date is required',
            ];
            
            return json_custom_response($response);
        }
       
    }

    public function assign_user_to_class(Request $request)
    {
        $user_id = auth()->id();

        $exist = Booking::where('user_id','=',$user_id)->where('class_id','=',$request->class_id)->where('type','=',0)->first();

        if(isset($exist->id) && !empty($exist->id))
        {
             $response = [
                'status'    => '400',
                'message'   => 'already booked by you.',
            ];
            
            return json_custom_response($response);
        }else{
            $data['user_id']     =auth()->id();
            $data['class_id']     =$request->class_id;
            $data['type']     ='0';
            $data['ticket']     =auth()->id().rand(1111,9999).time();
            try {
                $id = DB::table('bookings')->insertGetId($data);
            } catch (QueryException  $e) {
            } // Suppress exceptions...

            $transaction['user_id'] = auth()->id();
            $transaction['class_id'] = $request->class_id;
            $transaction['amount'] = $request->amount;
            $transaction['transaction_id'] = $request->razorpay_payment_id;
            $transaction['order_id'] = $request->razorpay_order_id;

            Transaction::insert($transaction);
          
            $response = [
                'status'    => 'success',
                'data'          => isset($id),
                'ticket'          => $data['ticket'],
                'id' => isset($id) ? $id : null,
            ];
            
        return json_custom_response($response);
        } 
       
    }

    public function is_assign_this_user(Request $request)
    {
        $user_id = auth()->id();

        $exist = Booking::where('user_id','=',$user_id)->where('class_id','=',$request->class_id)->where('type','=',0)->first();

        if(isset($exist->id) && !empty($exist->id))
        {
             $response = [
                'status'    => 'success',
                'data'   => true,
            ];
            
            return json_custom_response($response);
        }else{
            $response = [
                'status'    => 'error',
                'data'          => false
            ];
            
            return json_custom_response($response);
        } 
       
    }

    public function class_detail(Request $request)
    {
     
            $class_detail = Classes::with('trainer','category','gym')->where('id','=',$request->id)->first();

            $total_join = DB::table('bookings')->where('class_id','=',$request->id)->count();

            $remaining_seat = $class_detail->max_seat - $total_join;
            $response = [
                'status'    => 'success',
                'data'          => $class_detail,
                'remaining_seat'=>$remaining_seat
            ];
            
            return json_custom_response($response);
     
       
    }

    public function class_booking_list(Request $request)
    {
        $user_id = auth()->id();

        $booking_list = Booking::with('class')->where('user_id','=',$user_id)->where('type','=',0)->get();

        $response = [
            'status'    => 'success',
            'data'          => $booking_list
        ];
        
        return json_custom_response($response);
       
    }

    function get_current_month_class_list(Request $request)
    {
     
        $res = [];
        if(isset($request->month))
        {
             list($month, $year) = explode('-', $request->month);

            // Create Carbon instances for the start and end of the month
            $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endOfMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();

            // Retrieve records for the specified month
            $records = Classes::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                        ->selectRaw('DATE(created_at) as date')
                        ->distinct()
                        ->get();

            foreach ($records as $date) 
            {
                $date_arr = explode('-',$date->date);
                $res[] = $date_arr[2]; // Outputs the date part of created_at
            }
        }
       

        // Process the records (e.g., return them, display them, etc.)

        $response = [
            'status'    => 'success',
            'data'          => $res
        ];
        
        return json_custom_response($response);
    }
}
