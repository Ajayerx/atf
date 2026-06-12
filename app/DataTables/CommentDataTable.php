<?php

namespace App\DataTables;

use App\Models\Comment;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

use App\Traits\DataTableTrait;

class CommentDataTable extends DataTable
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
            ->editColumn('status', function ($query) {
                $status = $query->status == 1 ? 'Publish' : 'Unpublish';
                $badge = $query->status == 1 ? 'text-capitalize badge bg-primary' : 'text-capitalize badge bg-warning';
                return '<span class="' . $badge . '">' . $status . '</span>';
            })
            ->addColumn('action', function ($comment) {
                $id = $comment->id;
                return view('comment.action', compact('comment', 'id'))->render();
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn();
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Comment $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Comment $model)
    {
        $query = $model->newQuery()->with(['post', 'user'])->select('comments.*');
        if ($postId = request()->get('post_id')) {
            $query->where('post_id', $postId);
        }

        return $query->orderBy('id', 'desc');
    }

    /**
     * Get columns.
     *
     * @return array
     */ 
    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'post.title', 'name' => 'post.title', 'title' => __('message.post')],            
            ['data' => 'user.first_name', 'name' => 'user.first_name', 'title' => __('message.user')],            
            ['data' => 'comment', 'name' => 'comment', 'title' => __('message.comment')],            
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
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
        return 'comment' . date('YmdHis');
    }
}
