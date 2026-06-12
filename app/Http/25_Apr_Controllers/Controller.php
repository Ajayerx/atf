<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use DB;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    function add_agent_in_user()
    {
        $agent_list = Agent::select('id','agent_id')->whereNotNull('agent_id')->get()->toArray();
        foreach($agent_list as $key => $value)
        {
            $obj = [
                'agent_id'=>$value->id,
                    ];

            User::create($obj);
            echo "success"; echo "<br>";
        }
    }

    function update_agaent($table)
    {
        $agent_list = User::select('id','agent_id')->whereNotNull('agent_id')->get()->toArray();
        foreach($agent_list as $key => $value)
        {
            DB::table($table)->where('agent_id','=',$value->agent_id)->update(['agent_id'=>$value->id]);
            
            echo $table;echo "-success"; 
        }
    }
}
