<?php

namespace App\DataTables;

use App\Models\User;
use App\Models\Subscription;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

use App\Traits\DataTableTrait;
use App\Helpers\AuthHelper;
use Auth;

use Carbon\Carbon;

class SubscriptionDataTable extends DataTable
{
    use DataTableTrait;
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {

        return datatables()
            ->eloquent($query)

            ->editColumn('status', function($query) {
                $status = 'warning';
                switch ($query->status) {
                    case 'active':
                        $status = 'primary';
                        break;
                    case 'inactive':
                        $status = 'warning';
                        break;
                }
                return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            })
            // ->addColumn('total_amount', function($total_amount){             
            //     $amount = getPriceFormat($total_amount->grand_total);
            //     return $amount;
            // })
            ->addColumn('settlement_amount', function($settlement_amount){             
                $amount = getPriceFormat($settlement_amount->settlement_amount);
                return $amount;
            })
            ->addColumn('final_amount', function($final_amount){             
                $amount = getPriceFormat($final_amount->final_amount);
                return $amount;
            })
             ->addColumn('remaining_amount', function($remaining_amount){             
                $amount = getPriceFormat($remaining_amount->remaining_amount);
                return $amount;
            })
            ->addColumn('action', function($subscription){
                $user_id = $subscription->user_id;
                $id = $subscription->id;
                $remaining_amount = $subscription->remaining_amount;
                return view('subscription.action',compact('user_id','id','remaining_amount'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action','status'])
            ->setRowClass(function ($subscription) {
                return strtotime($subscription->subscription_end_date) < time() ? 'table-danger' : '';
            });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Subscription $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Subscription $model)
{
    $currentDateTime = Carbon::now();
    $selectedGymId = AuthHelper::selectedGymId();

    $isExpiredFilter = isset($_GET['type']) && in_array($_GET['type'], ['inactive', 'expired']);
    $expiredRange = request('range');

    // ✅ BASE QUERY (NO FILTER BREAK)
    if(Auth::user()->user_type=='Manager')
    {
        $user_id_arr = User::where('user_type','=','User')
            ->where('parent_id','=',Auth::user()->id)
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->pluck('id')
            ->toArray();

       $model = Subscription::query()
    ->whereIn('user_id',$user_id_arr)
    ->when(request('is_payment_due') == 'yes', function($q){
        return $q->where('remaining_amount','>',0);
    })
    ->when(request('is_payment_due') == 'no', function($q){
        return $q->where('remaining_amount','<=',0);
    })
    ->with('user','package')
    ->where('is_delete','=',0)
    ->orderBy('id','desc');

    } else {

        $model = Subscription::query()
    ->when(request('is_payment_due') == 'yes', function($q){
        return $q->where('remaining_amount','>',0);
    })
    ->when(request('is_payment_due') == 'no', function($q){
        return $q->where('remaining_amount','<=',0);
    })
    ->with('user','package')
    ->where('is_delete','=',0)
    ->orderBy('id','desc');
    }

    // ✅ APPLY EXPIRY FILTER ONLY FOR NORMAL PAGES
    if ($this->user_id == null) {

        if ($isExpiredFilter) {
            $model->where('subscription_end_date', '<', $currentDateTime);
        } else {
            $model->where('subscription_end_date', '>=', $currentDateTime);
        }

        // OPTIONAL RANGE FILTER
        if ($isExpiredFilter) {
            if ($expiredRange === 'today') {
                $model->whereDate('subscription_end_date', Carbon::today());
            } elseif ($expiredRange === 'week') {
                $model->whereBetween('subscription_end_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            } elseif ($expiredRange === 'month') {
                $model->whereBetween('subscription_end_date', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth(),
                ]);
            }
        }
    }

    // ✅ PROFILE PAGE → ONLY USER FILTER (NO EXPIRY FILTER)
    if( $this->user_id != null ) {
        $model->where('user_id', $this->user_id);
    }

    // ✅ GYM FILTER
    if ($selectedGymId) {
        $model->whereHas('user', function ($query) use ($selectedGymId) {
            $query->where('gym_id', $selectedGymId);
        });
    }

    return $this->applyScopes($model);
}

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        $columns = [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'user.display_name', 'name' => 'user.display_name', 'title' => __('message.user'), 'orderable' => false],
            ['data' => 'package.name', 'name' => 'package.name', 'title' => __('message.package'), 'orderable' => false],
            // ['data' => 'total_amount', 'name' => 'total_amount', 'title' => __('message.total_amount')],
            ['data' => 'settlement_amount', 'name' => 'settlement_amount', 'title' => __('message.settlement_amount')],
            ['data' => 'final_amount', 'name' => 'final_amount', 'title' => __('message.total_amount')],
            ['data' => 'remaining_amount', 'name' => 'remaining_amount', 'title' => __('message.remaining_amount')],
            ['data' => 'payment_type', 'name' => 'payment_type', 'title' => __('message.payment_type')],
            ['data' => 'subscription_start_date', 'name' => 'subscription_start_date', 'title' => __('message.subscription_start_date')],
            ['data' => 'subscription_end_date', 'name' => 'subscription_end_date', 'title' => __('message.subscription_end_date')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
        ];
        $actionColumn = Column::computed('action')
            ->exportable(false)
            ->printable(false)
            ->title(__('message.action'))
            ->width(60)
            ->addClass('text-center hide-search');
    
        if ($this->user_id != null) {
            return $columns;
        }
        $columns[] = $actionColumn;
        return $columns;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Subscription' . date('YmdHis');
    }
}