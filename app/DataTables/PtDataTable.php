<?php

namespace App\DataTables;

use App\Helpers\AuthHelper;
use App\Models\Pt;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PtDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('pt_start_date', function ($pt) {
                return optional($pt->pt_start_date)->format('Y-m-d');
            })
            ->editColumn('pt_end_date', function ($pt) {
                return optional($pt->pt_end_date)->format('Y-m-d');
            })
            ->addColumn('price', function ($pt) {
                return getPriceFormat($pt->price);
            })
            ->addColumn('gym.title', function ($pt) {
                return $pt->gym ? $pt->gym->title : '-';
            })
            ->addColumn('action', function ($pt) {
                $id = $pt->id;
                return view('pt.action', compact('pt', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(Pt $model)
    {
        $selectedGymId = AuthHelper::selectedGymId();

        return $model->newQuery()
            ->with('gym')
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            });
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'pt_name', 'name' => 'pt_name', 'title' => __('message.pt_name')],
            ['data' => 'pt_start_date', 'name' => 'pt_start_date', 'title' => __('message.pt_start_date')],
            ['data' => 'pt_end_date', 'name' => 'pt_end_date', 'title' => __('message.pt_end_date')],
            ['data' => 'price', 'name' => 'price', 'title' => __('message.price')],
            ['data' => 'gym.title', 'name' => 'gym_id', 'title' => __('message.gym')],
            ['data' => 'pt_type', 'name' => 'pt_type', 'title' => __('message.pt_type')],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
                ->width(60)
                ->addClass('text-center hide-search'),
        ];
    }

    protected function filename()
    {
        return 'PT' . date('YmdHis');
    }
}
