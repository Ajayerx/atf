<?php

namespace App\DataTables;

use App\Models\User;
use App\Models\Subscription;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;
use Auth;
use Carbon\Carbon;

class UsersDataTable extends DataTable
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
            ->editColumn('userProfile.age', function($query) {
                return $query->userProfile->age ?? '-';
            })

            ->addColumn('assignParentData.first_name', function ($branch) {
                return $branch->assignParentData ? $branch->assignParentData->first_name : '-';
            })

            ->addColumn('createdBy.first_name', function ($branch) {
                return $branch->createdBy ? $branch->createdBy->first_name : '-';
            })

            ->editColumn('user_type', function ($branch) {
                return $branch->user_type ? $branch->user_type : '-';
            })
            
            ->addColumn('punch', function ($branch) { 
                return '<span class="btn badge bg-success d-inline-flex align-items-center Bayometric" userID="'.$branch->id.'">
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                            <path d="M14 11c0-2.21-1.79-4-4-4s-4 1.79-4 4v2"></path>
                            <path d="M10 17v2"></path>
                            <path d="M16 11v2a6 6 0 0 1-6 6"></path>
                            <path d="M8 13a2 2 0 1 1 4 0v4"></path>
                            <path d="M12 7a4 4 0 0 1 4 4v1"></path>
                            <path d="M6 11v1a6 6 0 0 0 6 6"></path>
                          </svg>
                          Bayometric
                        </span>
                        ';
            })
            
            ->editColumn('status', function($query) {
                $status = 'warning';
                switch ($query->status) {
                    case 'active':
                        $status = 'primary';
                        break;
                    case 'inactive':
                        $status = 'danger';
                        break;
                    case 'banned':
                        $status = 'dark';
                        break;
                }
                return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            })
            ->filterColumn('userProfile.age', function($query, $keyword) {
                return $query->orWhereHas('userProfile', function($q) use($keyword) {
                    $q->where('age', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('action', 'users.action','users.action2')
            ->rawColumns(['action','status','punch']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        $now = Carbon::now(); // Get the current date and time

        if(isset($_GET['type']) && $_GET['type']=='active')
        {
            $user_ids = Subscription::where('subscription_end_date', '>', $now)->pluck('user_id')->toArray();
        }else if(isset($_GET['type']) && $_GET['type']=='inactive') {
            $user_ids = Subscription::where('subscription_end_date', '<', $now)->pluck('user_id')->toArray();
        }else{
            $user_ids = User::all()->pluck('id')->toArray();
        }

        
        if(Auth::user()->user_type=='Trainer')
        {
            $model = User::where('user_type','=','User')->whereIn('id',$user_ids)->where('trainer_id','=',Auth::user()->id)->with('userProfile','assignParentData','createdBy')->orderBy('id','DESC');
        }else if(Auth::user()->user_type=='Manager')
        {
            $model = User::where('user_type','=','User')->whereIn('id',$user_ids)->where('parent_id','=',Auth::user()->id)->with('userProfile','assignParentData','createdBy')->orderBy('id','DESC');
        }else{
            $model = User::where('user_type','=','User')->whereIn('id',$user_ids)->with('userProfile','assignParentData','createdBy')->orderBy('id','DESC');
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
        return [
            ['data' => 'id', 'name' => 'id', 'title' =>  __('message.id')],
            ['data' => 'display_name', 'name' => 'display_name', 'title' => __('message.name')],
            ['data' => 'phone_number', 'name' => 'phone_number', 'title' => __('message.phone_number')],
            ['data' => 'email', 'name' => 'email', 'title' => __('message.email')],
            ['data' => 'userProfile.age', 'name' => 'userProfile.age', 'title' => __('message.age'), 'orderable' => false],
            ['data' => 'assignParentData.first_name', 'name' => 'parent_id', 'title' => __('message.assign_to')],
            ['data' => 'createdBy.first_name', 'name' => 'created_by', 'title' => __('message.created_by')],
            ['data' => 'user_type', 'name' => 'user_type', 'title' => __('message.role')],
              ['data' => 'punch', 'name' => 'punch', 'title' =>'Punch'],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')], 
            

            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->title(__('message.action'))
                  ->searchable(false)
                  ->width(60)
                  ->addClass('text-center hide-search'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Users_' . date('YmdHis');
    }
}
