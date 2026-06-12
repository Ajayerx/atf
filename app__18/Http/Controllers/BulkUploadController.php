<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscription;
use App\Http\Requests\UserRequest;
use Auth;
use Carbon\Carbon;

class BulkUploadController extends Controller
{
   
    public function bulk_upload()
    {
        return view('bulk_upload');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulk_upload_api(Request $request)
    {

        // $packageCollection = Package::all();

        $row = 1;
        if (($handle = fopen($request->csv_file, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) 
            {
                // $num = count($data);
               
               if($row!=1)
               {
                    $insertUser['username'] = $data[1];
                    $insertUser['email'] = $data[1].'@mailinator.com';
                    $insertUser['enrollment_no'] = $data[1];
                    $insertUser['first_name'] = $data[2];
                    $insertUser['dob'] = $data[3];
                    $insertUser['age'] = $data[4];
                    $insertUser['phone_number'] = $data[5];
                    $insertUser['password'] = bcrypt(123456);

                    $user = User::create($insertUser);

                    // storeMediaFile($user, $request->profile_image, 'profile_image');

                    $user->assignRole('User');


                    $subscriptionData['user_id'] = $user->id;

                    // $package_id = $packageCollection->where('name','=',$data[6])->pluck('id')->first();

                    $subscriptionData['package_id'] = 1;

                    $start_date_string = Carbon::createFromFormat('d-m-Y', str_replace('.','',$data[7]));
                    $start_date = $start_date_string->format('Y-m-d');

                    $end_date_string = Carbon::createFromFormat('d-m-Y', str_replace('.','',$data[8]));
                    $end_date = $end_date_string->format('Y-m-d');


                    $subscriptionData['subscription_start_date'] = $start_date;
                    $subscriptionData['subscription_end_date'] = $end_date;

                    Subscription::create($subscriptionData);
                }

                $row++;


            }
            fclose($handle);
        }


   
      
        return redirect()->route('users.index')->withSuccess(__('message.save_form',['form' => __('message.user')]));
    }

  
}
