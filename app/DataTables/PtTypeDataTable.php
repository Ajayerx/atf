<?php

namespace App\DataTables;

use App\Helpers\AuthHelper;
use App\Models\PtType;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PtTypeDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('branch', function ($ptType) {
                return optional($ptType->gym)->title ?: '-';
            })
            ->addColumn('action', function ($ptType) {
                $id = $ptType->id;

                return view('pt-type.action', compact('ptType', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(PtType $model)
    {
        $selectedGymId = AuthHelper::selectedGymId();

        return $model->newQuery()
            ->with('gym')
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('branch_id', $selectedGymId);
            });
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'branch', 'name' => 'gym.title', 'title' => __('message.pt_type_branch')],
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
        return 'PtType' . date('YmdHis');
    }
}
