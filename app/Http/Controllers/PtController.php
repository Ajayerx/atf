<?php

namespace App\Http\Controllers;

use App\DataTables\PtDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\PtRequest;
use App\Models\Gym;
use App\Models\Pt;

class PtController extends Controller
{
    public function index(PtDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.pt')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = '<a href="' . route('pt.create') . '" class="btn btn-sm btn-primary" role="button">' .
            __('message.add_form_title', ['form' => __('message.pt')]) . '</a>';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.pt')]);
        $selectedGymId = AuthHelper::selectedGymId();

        $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('pt.form', compact('pageTitle', 'gym_list'));
    }

    public function store(PtRequest $request)
    {
        $payload = $request->validated();
        $selectedGymId = AuthHelper::selectedGymId();

        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        Pt::create($payload);

        return redirect()->route('pt.index')->withSuccess(__('message.save_form', ['form' => __('message.pt')]));
    }

    public function show($id)
    {
        Pt::findOrFail($id);
    }

    public function edit($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $data = Pt::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);

        $pageTitle = __('message.update_form_title', ['form' => __('message.pt')]);
        $gym_list = Gym::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('id', $selectedGymId);
            })
            ->pluck('title', 'id')
            ->all();

        return view('pt.form', compact('data', 'id', 'pageTitle', 'gym_list'));
    }

    public function update(PtRequest $request, $id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $pt = Pt::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);

        $payload = $request->validated();
        if ($selectedGymId) {
            $payload['gym_id'] = $selectedGymId;
        }

        $pt->fill($payload)->update();

        return redirect()->route('pt.index')->withSuccess(__('message.update_form', ['form' => __('message.pt')]));
    }

    public function destroy($id)
    {
        $selectedGymId = AuthHelper::selectedGymId();
        $pt = Pt::query()
            ->when($selectedGymId, function ($query) use ($selectedGymId) {
                return $query->where('gym_id', $selectedGymId);
            })
            ->findOrFail($id);

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.pt')]);

        if ($pt != '') {
            $pt->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.pt')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }
}
