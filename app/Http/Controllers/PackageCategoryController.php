<?php

namespace App\Http\Controllers;

use App\DataTables\PackageCategoryDataTable;
use App\Models\PackageCategory;
use App\Models\Gym;
use App\Helpers\AuthHelper;
use App\Http\Requests\PackageCategoryRequest;

class PackageCategoryController extends Controller
{
    public function index(PackageCategoryDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.packagetype')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('packagetype-add')
            ? '<a href="' . route('packagecategory.create') . '" class="btn btn-sm btn-primary" role="button">' . __('message.add_form_title', ['form' => __('message.packagetype')]) . '</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.packagetype')]);
        $selectedGymId = AuthHelper::selectedGymId();
        $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('package-category.form', compact('pageTitle', 'gym_list'));
    }

    public function store(PackageCategoryRequest $request)
    {
        $payload = $request->all();
        $selectedGymId = AuthHelper::selectedGymId();
        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        $packageCategory = PackageCategory::create($payload);

        storeMediaFile($packageCategory, $request->packageType_image, 'packageType_image');

        return redirect()->route('packagecategory.index')->withSuccess(__('message.save_form', ['form' => __('message.packagetype')]));
    }

    public function show($id)
    {
        PackageCategory::findOrFail($id);
    }

    public function edit($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $data = PackageCategory::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.packagetype')]);
        $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('package-category.form', compact('data', 'id', 'pageTitle', 'gym_list'));
    }

    public function update(PackageCategoryRequest $request, $id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $packageCategory = PackageCategory::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);

        $payload = $request->all();
        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        $packageCategory->fill($payload)->update();

        if (isset($request->packageType_image) && $request->packageType_image != null) {
            $packageCategory->clearMediaCollection('packageType_image');
            $packageCategory->addMediaFromRequest('packageType_image')->toMediaCollection('packageType_image');
        }

        if (auth()->check()) {
            return redirect()->route('packagecategory.index')->withSuccess(__('message.update_form', ['form' => __('message.packagetype')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.packagetype')]));
    }

    public function destroy($id)
    {
        $packageCategory = PackageCategory::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.packagetype')]);

        if ($packageCategory != '') {
            $packageCategory->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.packagetype')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }
}
