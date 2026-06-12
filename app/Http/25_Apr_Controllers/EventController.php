<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\EventDataTable;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Trainer;
use App\Models\Gym;
use App\Helpers\AuthHelper;

use App\Http\Requests\EventRequest;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(EventDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.event')]);
        $auth_user = AuthHelper::authSession();
        $assets = ['data-table'];

        $headerAction = $auth_user->can('event-add') ? '<a href="' . route('events.create') . '" event="btn btn-sm btn-primary" role="button">' . __('message.add_form_title', ['form' => __('message.event')]) . '</a>' : '';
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
        $pageTitle = __('message.add_form_title', ['form' => __('message.event')]);

        $trainer_list = Trainer::where('user_type', '=', 'Trainer')->get()->pluck('first_name', 'id');

        $gym_list = Gym::all()->pluck('title', 'id');
        $category_list = EventCategory::all()->pluck('title', 'id');



        return view('event.form', compact('pageTitle', 'trainer_list', 'gym_list', 'category_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EventRequest $request)
    {
        $data = $request->all();

        if (isset($data['date']) && is_string($data['date'])) {
            $dates = explode(',', $data['date']);
        } else {
            $dates = [$data['date']];
        }

        foreach ($dates as $date) {
            Event::create([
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
                'location' => $data['location'],
            ]);
        }

        return redirect()->route('events.index')->withSuccess(__('message.save_form', ['form' => __('message.event')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Event::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Event::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.event')]);

        $trainer_list = Trainer::where('user_type', '=', 'Trainer')->get()->pluck('first_name', 'id');

        $gym_list = Gym::all()->pluck('title', 'id');
        $category_list = EventCategory::all()->pluck('title', 'id');


        return view('event.form', compact('data', 'id', 'pageTitle', 'trainer_list', 'gym_list', 'category_list'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EventRequest $request, $id)
    {
        $event = Event::findOrFail($id);

        // event data...
        $event->fill($request->all())->update();

        // Save event image...
        // if (isset($request->event_image) && $request->event_image != null) {
        //     $event->clearMediaCollection('event_image');
        //     $event->addMediaFromRequest('event_image')->toMediaCollection('event_image');
        // }

        if (auth()->check()) {
            return redirect()->route('events.index')->withSuccess(__('message.update_form', ['form' => __('message.event')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.event')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.event')]);

        if ($event != '') {
            Event::where('id', '=', $id)->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.event')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Event::whereIn('id', $ids)->delete();
            return response()->json(['message' => 'Selected rows deleted successfully.']);
        }

        return response()->json(['message' => 'No rows selected.'], 400);
    }
}
