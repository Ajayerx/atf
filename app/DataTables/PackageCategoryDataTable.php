<?php

namespace App\DataTables;

use App\Models\PackageCategory;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class PackageCategoryDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('branch.title', function ($query) {
                return $query->branch ? $query->branch->title : '-';
            })
            ->editColumn('status', function ($query) {
                $statusValue = $query->status ?: 'inactive';
                $status = 'warning';
                switch ($statusValue) {
                    case 'active':
                        $status = 'primary';
                        break;
                    case 'inactive':
                        $status = 'warning';
                        break;
                }
                return '<span class="text-capitalize badge bg-' . $status . '">' . $statusValue . '</span>';
            })
            ->addColumn('action', function ($packageCategory) {
                $id = $packageCategory->id;
                return view('package-category.action', compact('packageCategory', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status']);
    }

    public function query(PackageCategory $model)
    {
        return $model->newQuery()->with('branch');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'branch.title', 'name' => 'branch.title', 'title' => __('message.gym')],
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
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
        return 'PackageCategory' . date('YmdHis');
    }
}
