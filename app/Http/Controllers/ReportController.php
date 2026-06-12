<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\ReportDataTable;
use App\Helpers\AuthHelper;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use App\Http\Requests\ReportRequest;


class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ReportDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.report')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('report-add') ? '<a href="'.route('report.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.report')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.report')]);
        $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        $selected_posts = Post::select('id', 'title')->get()->pluck('title', 'id');
        return view('report.form', compact('pageTitle', 'selected_users', 'selected_posts'));
    }

    public function store(ReportRequest $request)
    {
        $data = $request->all();        
        $report = Report::create($data);

        return redirect()->route('report.index')->withSuccess(__('message.save_form', ['form' => __('message.report')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Report::findOrFail($id);
    }

    public function edit($id)
    {
        $data = Report::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.report')]);
        $selected_users = [];
        if (isset($data->user_id)) {
            $selected_users = User::select('id', 'first_name')->where('user_type', 'User')->get()->pluck('first_name', 'id');
        }
        $selected_posts = [];
        if (isset($data->post_id)) {
            $selected_posts = Post::select('id', 'title')->get()->pluck('title', 'id');
        }
        return view('report.form', compact('data', 'id', 'pageTitle','selected_users','selected_posts'));
    }

    public function update(ReportRequest $request, $id)
    {
        $report = Report::findOrFail($id);

        $data = $request->all();
        $report->fill($data)->update();

        if (auth()->check()) {
            return redirect()->route('report.index')->withSuccess(__('message.update_form', ['form' => __('message.report')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.report')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        if ($report) {
            $report->delete();
            $message = __('message.delete_form', ['form' => __('message.report')]);
            $status = 'success';
        } else {
            $message = __('message.not_found_entry', ['name' => __('message.report')]);
            $status = 'error';
        }

        if (request()->ajax()) {
            return response()->json(['status' => $status, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }
}