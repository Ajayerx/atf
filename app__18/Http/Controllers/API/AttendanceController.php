<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Diet;
use App\Http\Resources\DietResource;
use App\Http\Resources\DietDetailResource;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function save_attendance(Request $request)
    {
         $data = [
                'user_id'   => $request->user_id,
                'gym_id'   => $request->gym_id,
                'date'   => date('Y-m-d'),
            ];
            
            Attendance::create($data);
       
        $response = [
            'message'          => 'success',
            'data'          => $data
        ];
        
        return json_custom_response($response);
    }

    public function get_attendance(Request $request)
    {
            
        $data = Attendance::where('user_id','=',$request->user_id)->get();
       
        $response = [
            'message'          => 'success',
            'data'          => $data
        ];
        
        return json_custom_response($response);
    }

 
}
