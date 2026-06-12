<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\ClassCategoryDataTable;
use App\Models\ClassCategory;
use App\Helpers\AuthHelper;

use App\Http\Requests\ClassCategoryRequest;

class ClassCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ClassCategoryDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.classcategory')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('classcategory-add') ? '<a href="'.route('classcategory.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.classcategory')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.classcategory')]);

        return view('classcategory.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClassCategoryRequest $request)
    {
        $classcategory = ClassCategory::create($request->all());

        storeMediaFile($classcategory, $request->classcategory_image, 'classcategory_image'); 

        return redirect()->route('classcategory.index')->withSuccess(__('message.save_form', ['form' => __('message.classcategory')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = ClassCategory::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = ClassCategory::findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.classcategory') ]);

        return view('classcategory.form', compact('data','id','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ClassCategoryRequest $request, $id)
    {
        $classcategory = ClassCategory::findOrFail($id);

        // classcategory data...
        $classcategory->fill($request->all())->update();

        // Save classcategory image...
        if (isset($request->classcategory_image) && $request->classcategory_image != null) {
            $classcategory->clearMediaCollection('classcategory_image');
            $classcategory->addMediaFromRequest('classcategory_image')->toMediaCollection('classcategory_image');
        }

        if(auth()->check()){
            return redirect()->route('classcategory.index')->withSuccess(__('message.update_form',['form' => __('message.classcategory')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.classcategory') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $classcategory = ClassCategory::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.classcategory')]);

        if($classcategory != '') {
            $classcategory->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.classcategory')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
