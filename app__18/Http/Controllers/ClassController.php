<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\ClassDataTable;
use App\Models\Classes;
use App\Models\ClassCategory;
use App\Models\Trainer;
use App\Models\Gym;
use App\Helpers\AuthHelper;

use App\Http\Requests\ClassRequest;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ClassDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.class')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('class-add') ? '<a href="' . route('class.create') . '" class="btn btn-sm btn-primary" role="button">' . __('message.add_form_title', ['form' => __('message.class')]) . '</a>' : '';
        $headerActionDelete = $auth_user->can('class-delete') ? '<button id="delete-selected" class="btn btn-danger">Delete Selected</button>' : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction', 'headerActionDelete'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.class')]);

        $trainer_list = Trainer::where('user_type', '=', 'Trainer')->get()->pluck('first_name', 'id');

        $gym_list = Gym::all()->pluck('title', 'id');
        $category_list = ClassCategory::all()->pluck('title', 'id');



        return view('class.form', compact('pageTitle', 'trainer_list', 'gym_list', 'category_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(ClassRequest $request)
    // {
    //     dd($request->all());
    //     $class = Classes::create($request->all());
    //     return redirect()->route('class.index')->withSuccess(__('message.save_form', ['form' => __('message.class')]));
    // }

    public function store(ClassRequest $request)
    {
        $data = $request->all();

        if (isset($data['date']) && is_string($data['date'])) {
            $dates = explode(',', $data['date']);
        } else {
            $dates = [$data['date']];
        }

        foreach ($dates as $date) {
            Classes::create([
                'title' => $data['title'],
                'price' => $data['price'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'gym_id' => $data['gym_id'],
                'date' => $date,
                'trainer_id' => $data['trainer_id'],
                'category_id' => $data['category_id'],
                'description' => $data['description'],
                'max_seat' => $data['max_seat'],
            ]);
        }

        return redirect()->route('class.index')->withSuccess(__('message.save_form', ['form' => __('message.class')]));
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Classes::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Classes::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.class')]);

        $trainer_list = Trainer::where('user_type', '=', 'Trainer')->get()->pluck('first_name', 'id');

        $gym_list = Gym::all()->pluck('title', 'id');
        $category_list = ClassCategory::all()->pluck('title', 'id');


        return view('class.form', compact('data', 'id', 'pageTitle', 'trainer_list', 'gym_list', 'category_list'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ClassRequest $request, $id)
    {
        $class = Classes::findOrFail($id);

        // class data...
        $class->fill($request->all())->update();

        // Save class image...
        // if (isset($request->class_image) && $request->class_image != null) {
        //     $class->clearMediaCollection('class_image');
        //     $class->addMediaFromRequest('class_image')->toMediaCollection('class_image');
        // }

        if (auth()->check()) {
            return redirect()->route('class.index')->withSuccess(__('message.update_form', ['form' => __('message.class')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.class')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $classes = Classes::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.class')]);

        if ($classes != '') {
            Classes::where('id', '=', $id)->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.class')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    public function deleteSeleted(Request $request)
    {
        $ids = $request->input('ids'); // Array of IDs

        if (!empty($ids)) {
            Classes::whereIn('id', $ids)->delete(); // Bulk delete
            return response()->json(['message' => 'Selected rows deleted successfully.']);
        }

        return response()->json(['message' => 'No rows selected for deletion.'], 400);
    }
}
