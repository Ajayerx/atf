<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\PackageDataTable;
use App\Models\Package;
use App\Models\Gym;
use App\Models\PackageCategory;
use App\Helpers\AuthHelper;

use App\Http\Requests\PackageRequest;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PackageDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.package')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('package-add') ? '<a href="'.route('package.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.package')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.package')]);

        $package_type_list = PackageCategory::all()->pluck('title', 'id');
        $selectedGymId = AuthHelper::selectedGymId();

        $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title','id')
            ->all();

        return view('package.form', compact('pageTitle','package_type_list','gym_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PackageRequest $request)
    {
        $payload = $request->all();
        $selectedGymId = AuthHelper::selectedGymId();
        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        $package = Package::create($payload);

        storeMediaFile($package,$request->package_image, 'package_image'); 

        return redirect()->route('package.index')->withSuccess(__('message.save_form', ['form' => __('message.package')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $data = Package::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $data = Package::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.package') ]);

        $package_type_list = PackageCategory::all()->pluck('title', 'id');
        
         $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title','id')
            ->all();

        return view('package.form', compact('data','id','pageTitle','package_type_list','gym_list'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PackageRequest $request, $id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $package = Package::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);
        $payload = $request->all();
        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        // package data...
        $package->fill($payload)->update();

        // Save package image...
        if (isset($request->package_image) && $request->package_image != null) {
            $package->clearMediaCollection('package_image');
            $package->addMediaFromRequest('package_image')->toMediaCollection('package_image');
        }

        if(auth()->check()){
            return redirect()->route('package.index')->withSuccess(__('message.update_form',['form' => __('message.package')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.package') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $package = Package::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.package')]);

        if($package != '') {
            $package->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.package')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
    
    public function get_package_according_gym(Request $request)
    {
        $gym_id = AuthHelper::selectedGymId() ?: $request->gym_id;
       
        $data = Package::with('packageType:id,title')
            ->where('gym_id','=',$gym_id)
            ->where('status', 'active')
            ->get();

        $categorizedPackages = [
            'pt' => $this->filterPackagesByCategoryKeywords($data, ['pt', 'personal training'])->values(),
            'extra' => $this->filterPackagesByCategoryKeywords($data, ['extra class', 'extra classes', 'yoga', 'zumba', 'hiit'])->values(),
            'other' => $this->filterPackagesByCategoryKeywords($data, ['other service', 'other services', 'package'])->values(),
            'main' => $data->values(),
        ];
        
        return response()->json(['status' => true,  'data' => $data, 'categorized_packages' => $categorizedPackages]);
    }

    private function filterPackagesByCategoryKeywords($packages, array $keywords)
    {
        return $packages->filter(function ($package) use ($keywords) {
            $title = strtolower($package->packageType->title ?? '');
            if ($title === '') {
                return false;
            }

            foreach ($keywords as $keyword) {
                if (str_contains($title, strtolower($keyword))) {
                    return true;
                }
            }

            return false;
        });
    }
}
