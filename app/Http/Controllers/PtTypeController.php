<?php

namespace App\Http\Controllers;

use App\DataTables\PtTypeDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\PtTypeRequest;
use App\Models\Gym;
use App\Models\PtType;

class PtTypeController extends Controller
{
    public function index(PtTypeDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.pt_type_module')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = '<a href="' . route('pt-type.create') . '" class="btn btn-sm btn-primary" role="button">' .
            __('message.add_form_title', ['form' => __('message.pt_type_module')]) . '</a>';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.pt_type_module')]);
        $selectedGymId = AuthHelper::selectedGymId();

        $branch_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('pt-type.form', compact('pageTitle', 'branch_list'));
    }

    public function store(PtTypeRequest $request)
    {
        PtType::create($request->validated());

        return redirect()->route('pt-type.index')->withSuccess(__('message.save_form', ['form' => __('message.pt_type_module')]));
    }

    public function show($id)
    {
        PtType::findOrFail($id);
    }

    public function edit($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();

        $data = PtType::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('branch_id', $selectedGymId);
            })
            ->findOrFail($id);

        $pageTitle = __('message.update_form_title', ['form' => __('message.pt_type_module')]);
        $branch_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('pt-type.form', compact('data', 'id', 'pageTitle', 'branch_list'));
    }

    public function update(PtTypeRequest $request, $id)
    {
        $selectedGymId = AuthHelper::selectedGymId();

        $ptType = PtType::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('branch_id', $selectedGymId);
            })
            ->findOrFail($id);

        $ptType->fill($request->validated())->update();

        return redirect()->route('pt-type.index')->withSuccess(__('message.update_form', ['form' => __('message.pt_type_module')]));
    }

    public function destroy($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();

        $ptType = PtType::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('branch_id', $selectedGymId);
            })
            ->findOrFail($id);

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.pt_type_module')]);

        if ($ptType != '') {
            $ptType->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.pt_type_module')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }
}
