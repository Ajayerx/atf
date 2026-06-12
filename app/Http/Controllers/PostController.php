<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\PostDataTable;
use App\Helpers\AuthHelper;
use App\Models\Post;
use App\Models\Tags;
use App\Models\Category;
use App\Models\User;

use App\Http\Requests\PostRequest;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PostDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.post')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('post-add') ? '<a href="'.route('post.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.post')]).'</a>' : '';
        // $headerAction = '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.post')]);
        $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        return view('post.form', compact('pageTitle', 'selected_users'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostRequest $request)
    {
        $data = $request->all();
        $data['hashtag_id'] = json_encode($request->hashtag_id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/post'), $imageName);
            $data['image'] = 'storage/post/' . $imageName; 
        }
        if ($request->hasFile('video')) {
            $image = $request->file('video');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/post'), $imageName);
            $data['video'] = 'storage/post/' . $imageName; 
        }
        $post = Post::create($data);

        return redirect()->route('post.index')->withSuccess(__('message.save_form', ['form' => __('message.post')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Post::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Post::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.post')]);
        $selected_tags = [];
        if (isset($data->hashtag_id)) {
            $selected_tags = Tags::get()->mapWithKeys(function ($item) {
                return [$item->id => $item->title];
            });
        }
        $selected_category = [];
        if (isset($data->category_id)) {
            $selected_category = Category::get()->mapWithKeys(function ($item) {
                return [$item->id => $item->title];
            });
        }
        $selected_users = [];
        if (isset($data->user_id)) {
            $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        }

        return view('post.form', compact('data', 'id', 'pageTitle','selected_tags','selected_category','selected_users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PostRequest $request, $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->all();
        $data['hashtag_id'] = json_encode($request->hashtag_id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/post'), $imageName);
            $data['image'] = 'storage/post/' . $imageName; 
        }
        if ($request->hasFile('video')) {
            $image = $request->file('video');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/post'), $imageName);
            $data['video'] = 'storage/post/' . $imageName; 
        }
        $post->fill($data)->update();

        if (auth()->check()) {
            return redirect()->route('post.index')->withSuccess(__('message.update_form', ['form' => __('message.post')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.post')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.post')]);

        if ($post != '') {
            $post->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.post')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    public function storeTag(PostRequest $request)
    {
        $tags = Tags::create($request->all());
        return redirect()->route('post.create')->withSuccess(__('message.save_form', ['form' => __('message.tags')]));

    }

}
