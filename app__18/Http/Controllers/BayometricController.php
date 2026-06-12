<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Equipment;
use App\Models\Level;
use App\Models\WorkoutType;
use App\Models\Workout;
use App\Models\Diet;
use App\Models\CategoryDiet;
use Illuminate\Support\Facades\App;
use App\Models\BodyPart;
use App\Models\Exercise;
use App\Models\Tags;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Helpers\AuthHelper;
use App\Models\AppSetting;

class BayometricController extends Controller
{
    /*
     * Dashboard Pages Routs
     */
    public function bayometric(Request $request) { 

        
        $EnrollUserCardNo = request('userID');
        $curl             = curl_init();

        $postData = [
            "DeviceCode"         => 1,
            "DeviceUniqueId"     => "0A2D8CED595AB760",
            "DeviceIpAddress"    => "54.187.2.68",
            "DevicePortNo"       => 4000,
            "DevicePassword"     => "1234",
            "EnrollUserCardNo"   => $EnrollUserCardNo
        ]; 
        $data = http_build_query($postData);  
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://45.114.50.252:82/api/Device/EnrollUserInfoByFinger?'.$data,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true, // POST method
            CURLOPT_POSTFIELDS => $data, // send post data
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/x-www-form-urlencoded"
            ),
        ));

        $response = curl_exec($curl);

        if(curl_errno($curl)){
            echo "cURL Error: " . curl_error($curl); 
        }

        curl_close($curl);

        echo $response; 


    } 
}
