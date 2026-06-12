<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\PackageTypeDataTable;
use App\Models\PackageType;
use App\Helpers\AuthHelper;

use App\Http\Requests\PackageTypeRequest;

class PackageTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PackageTypeDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.packagetype')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('packagetype-add') ? '<a href="'.route('packagetype.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.packagetype')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.packagetype')]);

        return view('package-type.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PackageTypeRequest $request)
    {
        $PackageType = PackageType::create($request->all());

        storeMediaFile($PackageType,$request->packageType_image, 'packageType_image'); 

        return redirect()->route('packagetype.index')->withSuccess(__('message.save_form', ['form' => __('message.packagetype')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = PackageType::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = PackageType::findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.packagetype') ]);

        return view('package-type.form', compact('data','id','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PackageTypeRequest $request, $id)
    {
        $PackageType = PackageType::findOrFail($id);

        // packageType data...
        $PackageType->fill($request->all())->update();

        // Save packageType image...
        if (isset($request->packageType_image) && $request->packageType_image != null) {
            $PackageType->clearMediaCollection('packageType_image');
            $PackageType->addMediaFromRequest('packageType_image')->toMediaCollection('packageType_image');
        }

        if(auth()->check()){
            return redirect()->route('packagetype.index')->withSuccess(__('message.update_form',['form' => __('message.packagetype')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.packagetype') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $PackageType = PackageType::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.packagetype')]);

        if($PackageType != '') {
            $PackageType->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.packagetype')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
