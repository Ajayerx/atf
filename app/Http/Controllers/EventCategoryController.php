<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\EventCategoryDataTable;
use App\Models\EventCategory;
use App\Helpers\AuthHelper;

use App\Http\Requests\EventCategoryRequest;

class EventCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(EventCategoryDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.eventcategory')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('eventcategory-add') ? '<a href="'.route('eventcategory.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.eventcategory')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.eventcategory')]);

        return view('eventcategory.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EventCategoryRequest $request)
    {
        $eventcategory = EventCategory::create($request->all());

        storeMediaFile($eventcategory, $request->eventcategory_image, 'eventcategory_image'); 

        return redirect()->route('eventcategory.index')->withSuccess(__('message.save_form', ['form' => __('message.eventcategory')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = EventCategory::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = EventCategory::findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.eventcategory') ]);

        return view('eventcategory.form', compact('data','id','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EventCategoryRequest $request, $id)
    {
        $eventcategory = EventCategory::findOrFail($id);

        // eventcategory data...
        $eventcategory->fill($request->all())->update();

        // Save eventcategory image...
        if (isset($request->eventcategory_image) && $request->eventcategory_image != null) {
            $eventcategory->clearMediaCollection('eventcategory_image');
            $eventcategory->addMediaFromRequest('eventcategory_image')->toMediaCollection('eventcategory_image');
        }

        if(auth()->check()){
            return redirect()->route('eventcategory.index')->withSuccess(__('message.update_form',['form' => __('message.eventcategory')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.eventcategory') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $eventcategory = EventCategory::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.eventcategory')]);

        if($eventcategory != '') {
            $eventcategory->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.eventcategory')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
