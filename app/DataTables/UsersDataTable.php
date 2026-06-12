<?php

namespace App\DataTables;

use App\Models\User;
use App\Models\Subscription;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;
use Auth;
use Carbon\Carbon;

class UsersDataTable extends DataTable
{
    use DataTableTrait;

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
                return '<span class="btn badge bg-success Bayometric" userID="'.$branch->id.'">Biometrics</span>';
            })
            ->editColumn('status', function($query) {
                $status = 'warning';
                if ($query->status == 'active') $status = 'primary';
                elseif ($query->status == 'inactive') $status = 'danger';
                elseif ($query->status == 'banned') $status = 'dark';

                return '<span class="badge bg-'.$status.'">'.$query->status.'</span>';
            })
            ->addColumn('action', 'users.action')
            ->rawColumns(['action','status','punch']);
    }

    public function query()
{
    $now = Carbon::now();
    $authUser = Auth::user();
    $gymId = $authUser->gym_id;

    if(isset($_GET['type']) && $_GET['type']=='active')
    {
        $user_ids = Subscription::where('subscription_end_date', '>', $now)->pluck('user_id')->toArray();
    }
    elseif(isset($_GET['type']) && $_GET['type']=='inactive')
    {
        $user_ids = Subscription::where('subscription_end_date', '<', $now)->pluck('user_id')->toArray();
    }
    else
    {
        $user_ids = User::pluck('id')->toArray();
    }

    // 👑 SUPER ADMIN
    if($authUser->user_type == 'superadmin')
    {
        $model = User::whereIn('id',$user_ids)
            ->with('userProfile','assignParentData','createdBy')
            ->orderBy('id','DESC');
    }
    else
    {
        // 🏋️ GYM USERS + STAFF
        $model = User::whereIn('id',$user_ids)
            ->where('gym_id', $gymId)
            ->whereNotNull('gym_id')
            ->with('userProfile','assignParentData','createdBy')
            ->orderBy('id','DESC');
    }

    return $this->applyScopes($model);
}

    protected function getColumns()
    {
        return [
            ['data' => 'id', 'name' => 'id', 'title' => __('message.id')],
            ['data' => 'display_name', 'name' => 'display_name', 'title' => __('message.name')],
            ['data' => 'phone_number', 'name' => 'phone_number', 'title' => __('message.phone_number')],
            ['data' => 'email', 'name' => 'email', 'title' => __('message.email')],
            ['data' => 'userProfile.age', 'name' => 'userProfile.age', 'title' => __('message.age')],
            ['data' => 'assignParentData.first_name', 'name' => 'parent_id', 'title' => __('message.assign_to')],
            ['data' => 'createdBy.first_name', 'name' => 'created_by', 'title' => __('message.created_by')],
            ['data' => 'user_type', 'name' => 'user_type', 'title' => __('message.role')],
            ['data' => 'punch', 'name' => 'punch', 'title' => 'Punch'],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
        ];
    }

    protected function filename()
    {
        return 'Users_' . date('YmdHis');
    }
}