<?php

namespace App\DataTables;

use App\Models\User;
use App\Models\Booking;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

use App\Traits\DataTableTrait;
use Auth;

use Carbon\Carbon;

class EventBookingDataTable extends DataTable
{
    use DataTableTrait;
    /**
     * Build DataTable event.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {

        return datatables()
            ->eloquent($query)

            ->addColumn('username', function($eventData){             
                return $eventData->username;
            })

            ->addColumn('event', function($eventData){             
                return $eventData->event ? $eventData->event->title : '';
            })

            ->addColumn('ticket', function($eventData){             
                return $eventData->ticket;
            })

            ->addColumn('date', function($eventData){  
                 return $eventData->event ? $eventData->event->date : '';
            })

            ->addColumn('created_at', function($eventData){             
                return date("d-m-Y", strtotime($eventData->created_at));;
            })

            // ->editColumn('status', function($query) {
            //     $status = 'warning';
            //     switch ($query->status) {
            //         case 'active':
            //             $status = 'primary';
            //             break;
            //         case 'inactive':
            //             $status = 'warning';
            //             break;
            //     }
            //     return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            // })
           
         
            ->addColumn('action', function($eventbooking){
                $event_booking_id = $eventbooking->id;
                $id = $eventbooking->id;
                return view('event-booking.action',compact('event_booking_id','id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action','status']);
            
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Subscription $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Booking $model)
    {
       
        $currentDateTime = Carbon::now();

        if(Auth::user()->user_type=='Manager')
        {
            $user_id_arr = User::where('user_type','=','User')->where('parent_id','=',Auth::user()->id)->pluck('id')->toArray();
            // print_r($user_id_arr);die();
            $model = Booking::query()->with(['event','user'])->whereNotNull('event_id')->where('user_id','=',$user_id_arr)->orderBy('id','desc');
        }else{
            $model = Booking::query()->with(['event','user'])->whereNotNull('event_id')->orderBy('id','desc');
        }

        if( $this->user_id != null ) {
            $model = $model->where('user_id', $this->user_id);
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
            ['data' => 'user.first_name', 'name' => 'user.first_name', 'title' => __('message.user'), 'orderable' => false],
            ['data' => 'event', 'name' => 'event', 'title' => __('message.event'), 'orderable' => false],
            ['data' => 'ticket', 'name' => 'ticket', 'title' => __('message.ticket'), 'orderable' => false],
            ['data' => 'date', 'name' => 'date', 'title' => __('message.eventdate'), 'orderable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.booking_date'), 'orderable' => false],
            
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
        return 'Event-booking' . date('YmdHis');
    }
}