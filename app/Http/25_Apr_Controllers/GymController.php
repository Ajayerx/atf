<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\GymDataTable;
use App\Models\Gym;
use App\Helpers\AuthHelper;

use App\Http\Requests\GymRequest;

class GymController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GymDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.gym')] );
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('gym-add') ? '<a href="'.route('gym.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', [ 'form' => __('message.gym')]).'</a>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.gym')]);

        return view('gym.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(GymRequest $request)
    {
        $gym = Gym::create($request->all());

        storeMediaFile($gym,$request->gym_image, 'gym_image'); 

        return redirect()->route('gym.index')->withSuccess(__('message.save_form', ['form' => __('message.gym')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Gym::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Gym::findOrFail($id);
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.gym') ]);

        return view('gym.form', compact('data','id','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GymRequest $request, $id)
    {
        $gym = Gym::findOrFail($id);

        // gym data...
        $gym->fill($request->all())->update();

        // Save gym image...
        if (isset($request->gym_image) && $request->gym_image != null) {
            $gym->clearMediaCollection('gym_image');
            $gym->addMediaFromRequest('gym_image')->toMediaCollection('gym_image');
        }

        if(auth()->check()){
            return redirect()->route('gym.index')->withSuccess(__('message.update_form',['form' => __('message.gym')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.gym') ] ));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $gym = Gym::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.gym')]);

        if($gym != '') {
            $gym->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.gym')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
