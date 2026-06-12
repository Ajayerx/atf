<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\DesignationDataTable;
use App\Models\Designation;
use App\Helpers\AuthHelper;

use App\Http\Requests\DesignationRequest;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(DesignationDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.designation')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('designation-add') ? '<a href="'.route('designation.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.designation')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.designation')]);

        return view('designation.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DesignationRequest $request)
    {
        $designation = Designation::create($request->all());

        // storeMediaFile($designation,$request->designation_image, 'designation_image'); 

        return redirect()->route('designation.index')->withSuccess(__('message.save_form', ['form' => __('message.designation')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Designation::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Designation::findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.designation') ]);

        return view('designation.form', compact('data','id','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DesignationRequest $request, $id)
    {
        $designation = Designation::findOrFail($id);

        // designation data...
        $designation->fill($request->all())->update();

        // Save designation image...
        if (isset($request->designation_image) && $request->designation_image != null) {
            $designation->clearMediaCollection('designation_image');
            $designation->addMediaFromRequest('designation_image')->toMediaCollection('designation_image');
        }

        if(auth()->check()){
            return redirect()->route('designation.index')->withSuccess(__('message.update_form',['form' => __('message.designation')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.designation') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $designation = Designation::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.designation')]);

        if($designation != '') {
            $designation->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.designation')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
