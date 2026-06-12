<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\SubscriptionDataTable;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\Package;
use App\Models\Gym;          // ← needed for gym list
use App\Helpers\AuthHelper;

use App\Http\Requests\SubscriptionRequest;
use view;

class SubscriptionController extends Controller
{
    protected function scopedSubscriptionQuery()
    {
        $selectedGymId = AuthHelper::selectedGymId();

        return Subscription::query()->when($selectedGymId, function ($query) use ($selectedGymId) {
            return $query->whereHas('user', function ($userQuery) use ($selectedGymId) {
                $userQuery->where('gym_id', $selectedGymId);
            });
        });
    }

    /**
     * Build a gym list scoped to the logged-in user.
     *
     * SaaS rules:
     *  - Super-admin / owner  → all gyms (no scope)
     *  - Staff tied to one gym → only their gym
     *
     * The returned collection is used by renew_now (and can be reused
     * in create/edit views) to drive the Gym dropdown.
     */
    protected function scopedGymList()
    {
        $selectedGymId = AuthHelper::selectedGymId();

        return Gym::query()
            ->when($selectedGymId, fn($q) => $q->where('id', $selectedGymId))
            ->get();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(SubscriptionDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.subscription')] );
        $headerAction = '';

        if (request('type') === 'expired') {
            $pageTitle = __('message.expired_membership_list');

            $currentRange = request('range');
            $filterButtons = [
                [
                    'label' => __('message.all'),
                    'url' => route('subscription.index', ['type' => 'expired']),
                    'active' => empty($currentRange),
                ],
                [
                    'label' => __('message.today'),
                    'url' => route('subscription.index', ['type' => 'expired', 'range' => 'today']),
                    'active' => $currentRange === 'today',
                ],
                [
                    'label' => __('message.this_week'),
                    'url' => route('subscription.index', ['type' => 'expired', 'range' => 'week']),
                    'active' => $currentRange === 'week',
                ],
                [
                    'label' => __('message.this_month'),
                    'url' => route('subscription.index', ['type' => 'expired', 'range' => 'month']),
                    'active' => $currentRange === 'month',
                ],
            ];

            $headerAction = collect($filterButtons)->map(function ($button) {
                $className = $button['active'] ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-primary';

                return '<a href="'.$button['url'].'" class="'.$className.'" role="button">'.$button['label'].'</a>';
            })->implode(' ');
        }

        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

       // $headerAction = $auth_user->can('subscription-add') ? '<a href="'.route('subscription.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.subscription')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SubscriptionRequest $request)
    {
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = $this->scopedSubscriptionQuery()->findOrFail($id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remaining_amount($id,$user_id)
    {
        $data['pageTitle'] = 'Remaining Amount';
        $data['user_subscriptions'] = $this->scopedSubscriptionQuery()
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->firstOrFail();
        $data['user_transactions'] = Transaction::where('user_id', $user_id)->where('subscription_id','=',$id)->get();
    
       return view('/subscription/remaining_amount',$data);
    }

    public function pay_remaining_amount(Request $request)
    {
        $subscription_data = $this->scopedSubscriptionQuery()
            ->where('id', $request->id)
            ->where('user_id', $request->user_id)
            ->firstOrFail();

       

        if($request->payment_method=='cash')
        {
            $txn_id = '';
            $transaction_detail = '';
            $type = 'cash';

        }else if($request->payment_method=='online')
        {
            $txn_id             = $request->transaction_id;
            $transaction_detail = $request->transaction_detail;
            $type = 'online';

        }else if($request->payment_method=='partial' )
        {
            $txn_id             = $request->transaction_id ?? '';
            $transaction_detail = $request->transaction_detail ?? '';
            $type = 'partial';
        }

       
        if ($request->payment_method=='partial') 
        {
            $amount_detail['user_id'] = $request->id;
            $amount_detail['amount'] = $request->partial_cash;
            $amount_detail['transaction_id'] = '';
            $amount_detail['subscription_id'] = $subscription_data->id;
            $amount_detail['type'] = 'cash';

            Transaction::create($amount_detail);

            $amount_detail['user_id'] = $request->id;
            $amount_detail['amount'] = $request->partial_online;
            $amount_detail['transaction_id'] = $txn_id;
            $amount_detail['subscription_id'] = $subscription_data->id;
            $amount_detail['type'] = 'online';

            Transaction::create($amount_detail);

            $pay_amount = $request->partial_cash + $request->partial_online;
            
            
        }else{

            $pay_amount = $request->pay_amount;

            $amount_detail['user_id'] = $request->user_id;
            $amount_detail['amount'] = $pay_amount;
            $amount_detail['transaction_id'] = $txn_id;
            $amount_detail['type'] = $type;
            $amount_detail['subscription_id'] = $request->id;
            
            Transaction::create($amount_detail);
        }


        $latest_remaining_amount = $subscription_data->remaining_amount - $pay_amount;
        Subscription::where('id', $subscription_data->id)->update(['remaining_amount'=>$latest_remaining_amount]);

       return redirect('/subscription')->with('success','Amount Pay successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SubscriptionRequest $request, $id)
    {
        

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


    public function transaction_history($id,$user_id)
    {
        $data['pageTitle'] = 'Transaction History';
        $subscription = $this->scopedSubscriptionQuery()
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->firstOrFail();
        $data['user_transactions'] = Transaction::where('user_id', $user_id)->where('subscription_id','=',$id)->get();
        $data['id'] = $id;
        $data['user_id'] = $subscription->user_id;
       
       return view('/subscription/transaction_history',$data);
    }

    /**
     * Show the Renew Now form.
     *
     * Passes $gym_list scoped to the logged-in user so:
     *  - Super-admin sees all gyms and can pick freely
     *  - Gym-2 staff sees only Gym 2 (blade locks the dropdown)
     * Package list is no longer passed here — it loads via AJAX
     * (/get-package-according-gym) when the gym is selected,
     * exactly the same way form.blade works.
     */
    public function renew_now($id, $user_id)
    {
        $data['pageTitle'] = 'Renew Now';

        $data['subscription_detail'] = $this->scopedSubscriptionQuery()
            ->with(['package', 'user'])
            ->where('id', $id)
            ->firstOrFail();

        /*
         * Scoped gym list:
         *  - 1 record  → staff locked to their gym (blade renders a read-only input)
         *  - 2+ records → admin/owner sees full list as a <select>
         */
        $data['gym_list'] = $this->scopedGymList();

        $data['user_id'] = $user_id;

        return view('/subscription/renew_now', $data);
    }

    public function renew_now_api(Request $request)
    {
        // echo "<pre>";print_r($request->all());die();
         $txn_id = '';
        $transaction_detail = '';

        if($request->payment_method=='online')
        {
            $txn_id             = $request->transaction_id;
            $transaction_detail = $request->transaction_detail;
        }
       
        $package_amount = Package::where('id','=',$request->new_package_id)->pluck('price')->first();
      
        $subscriptionData['user_id'] = $request->user_id;
        $subscriptionData['package_id'] = $request->new_package_id;
        $subscriptionData['package_amount'] = $package_amount;
        $subscriptionData['final_amount'] = $request->final_amount;

        $cgst = 0;
        if(isset($request->cgst) && !empty($request->cgst))
        {
            $cgst = $request->cgst;
        }

        $sgst = 0;
        if(isset($request->sgst) && !empty($request->sgst))
        {
            $sgst = $request->sgst;
        }

        $total_gst = $cgst + $sgst;

        $grand_total = $request->final_amount + ($request->final_amount*$total_gst/100); 

        $subscriptionData['grand_total'] = $grand_total;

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
        $subscriptionData['payment_type'] = $request->payment_method;
        $subscriptionData['txn_id'] = $txn_id;
        $subscriptionData['status'] = 'active';

        $subscriptionData['cgst'] = $cgst;
        $subscriptionData['sgst'] = $sgst;
        $subscriptionData['company_name'] = $request->company_name;
        $subscriptionData['gst_number'] = $request->gst_number;
        $subscriptionData['details'] = $request->details;
        $subscriptionData['address'] = $request->address;
        
        $subscription_data = Subscription::create($subscriptionData);

        
// ✅ ONLY deactivate old active subscription
Subscription::where('user_id', $request->user_id)
    ->where('id', '!=', $subscription_data->id)
    ->where('status', 'active')
    ->update(['status' => 'inactive']);

        $amount_detail['user_id'] = $request->user_id;
        // $amount_detail['amount'] = $total_amount;
        $amount_detail['amount'] = $request->deposit_amount;
        $amount_detail['transaction_id'] = $txn_id;
        $amount_detail['subscription_id'] = $subscription_data->id;

        
        Transaction::create($amount_detail);

        return redirect()->route('subscription.index')->withSuccess(__('message.save_form',['form' => __('message.user')]));
    }

    
}