<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\CommentDataTable;
use App\Helpers\AuthHelper;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Http\Requests\CommentRequest;


class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CommentDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.comment')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('comment-add') ? '<a href="'.route('comment.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.comment')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.post')]);
        $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        $selected_posts = Post::select('id', 'title')->get()->pluck('title', 'id');
        return view('comment.form', compact('pageTitle', 'selected_users', 'selected_posts'));
    }

    public function store(CommentRequest $request)
    {
        $data = $request->all();        
        $comment = Comment::create($data);

        return redirect()->route('comment.index')->withSuccess(__('message.save_form', ['form' => __('message.comment')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Comment::findOrFail($id);
    }

    public function edit($id)
    {
        $data = Comment::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.comment')]);
        $selected_users = [];
        if (isset($data->user_id)) {
            $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        }
        $selected_posts = [];
        if (isset($data->post_id)) {
            $selected_posts = Post::select('id', 'title')->get()->pluck('title', 'id');
        }
        return view('comment.form', compact('data', 'id', 'pageTitle','selected_users','selected_posts'));
    }

    public function update(CommentRequest $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $data = $request->all();
        $comment->fill($data)->update();

        if (auth()->check()) {
            return redirect()->route('comment.index')->withSuccess(__('message.update_form', ['form' => __('message.comment')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.comment')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment) {
            $comment->delete();
            $message = __('message.delete_form', ['form' => __('message.comment')]);
            $status = 'success';
        } else {
            $message = __('message.not_found_entry', ['name' => __('message.comment')]);
            $status = 'error';
        }

        if (request()->ajax()) {
            return response()->json(['status' => $status, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }
}