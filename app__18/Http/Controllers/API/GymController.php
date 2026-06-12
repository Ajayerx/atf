<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gym;

use DB;

class GymController extends Controller
{
    public function gym_list(Request $request)
    {
        $gym_list = Gym::all();
      
        $response = [
            'status'    => 'success',
            'data'          => $gym_list,
        ];
        
        return json_custom_response($response);
    }

    
}
