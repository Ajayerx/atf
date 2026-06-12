<?php

namespace App\DataTables;

use App\Models\Classes;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

use App\Traits\DataTableTrait;

class ClassDataTable extends DataTable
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
            ->addColumn('checkbox', function ($class) {
                return '<input type="checkbox" class="row-select" value="' . $class->id . '">';
            })
            ->editColumn('start_time', function ($class) {
                return $class->start_time ? $class->start_time : '-';
            })
            ->editColumn('end_time', function ($class) {
                return $class->end_time ? $class->end_time : '-';
            })
            ->editColumn('price', function ($class) {
                return $class->price ? $class->price : '-';
            })
            ->addColumn('action', function ($class) {
                $id = $class->id;
                return view('class.action', compact('class', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['checkbox', 'action']);
    }


    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Classes $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Classes $model)
    {
        return $model->newQuery()->orderBy('id', 'desc');
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::computed('checkbox')
                ->exportable(false)
                ->printable(false)
                ->orderable(false)
                ->searchable(false)
                ->title('<input type="checkbox" id="select-all">') // Header checkbox
                ->width(30)
                ->addClass('text-center'),
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'start_time', 'name' => 'start_time', 'title' => __('message.start_time')],
            ['data' => 'end_time', 'name' => 'end_time', 'title' => __('message.end_time')],
            ['data' => 'price', 'name' => 'price', 'title' => __('message.price')],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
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
        return 'class' . date('YmdHis');
    }
}
