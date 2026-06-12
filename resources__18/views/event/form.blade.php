<x-app-layout :assets="$assets ?? []">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div>

        <?php $id = $id ?? null; ?>
        @if(isset($id))
        {!! Form::model($data, [ 'route' => ['events.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data' ]) !!}
        @else
        {!! Form::open(['route' => ['events.store'], 'method' => 'post', 'enctype' => 'multipart/form-data' ]) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('events.index') }} " class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>
                    <style>
                        .button-block {
                            background-color: #f16a1b;
                            height: 50px;
                            padding-top: 15px;
                            color: #fff;
                        }
                    </style>
                    <div class="card-body">

                        <div class="row form-row">

                            <div class="form-group col-md-4">
                                {{ Form::label('title', __('message.title').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('title', old('title'),[ 'placeholder' => __('message.title'),'class' =>'form-control','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('price', __('message.price').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::number('price', old('price'),[ 'placeholder' => __('message.price'),'class' =>'form-control','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('start_time', __('message.start_time').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::time('start_time', old('start_time'),[ 'placeholder' => __('message.start_time'),'class' =>'form-control','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('end_time', __('message.end_time').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::time('end_time', old('end_time'),[ 'placeholder' => __('message.end_time'),'class' =>'form-control','required']) }}
                            </div>


                            <div class="form-group col-md-4">
                                Gym<span class="text-danger">*</span>
                                <select class="gym_id form-control" name="gym_id">
                                    @foreach($gym_list as $key => $value)
                                    <option value="{{$key}}" <?php if (isset($data->gym_id) && $data->gym_id == $key) {
                                                                    echo "selected";
                                                                } ?>>{{$value}}</option>
                                    @endforeach
                                </select>

                            </div>

                            @if(isset($id))
                            <div class="form-group col-md-4">
                            {{ Form::label('date', __('message.date').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                            {{ Form::text('date', old('date'),[ 'placeholder' => __('message.date'), 'class' =>'datepicker form-control', 'required']) }}
                            </div>
                            @else
                            <div class="form-group col-md-4">
                                {{ Form::label('dates', __('message.date') . ' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                <input type="text" id="multi-date-picker" name="date" class="form-control" placeholder="{{ __('message.date') }}" min="{{ date('Y-m-d') }}" value="{{ old('date') }}" required readonly>
                            </div>
                            @endif

                            <div class="form-group col-md-4">
                                Trainer<span class="text-danger">*</span>
                                <select class="trainer_id form-control" name="trainer_id">
                                    @foreach($trainer_list as $key => $value)
                                    <option value="{{$key}}" <?php if (isset($data->trainer_id) && $data->trainer_id == $key) {
                                                                    echo "selected";
                                                                } ?>>{{$value}}</option>
                                    @endforeach
                                </select>

                            </div>


                            <div class="form-group col-md-4">
                                Category<span class="text-danger">*</span>
                                <select class="category_id form-control" name="category_id">
                                    @foreach($category_list as $key => $value)
                                    <option value="{{$key}}" <?php if (isset($data->category_id) && $data->category_id == $key) {
                                                                    echo "selected";
                                                                } ?>>{{$value}}</option>
                                    @endforeach
                                </select>

                            </div>


                            <div class="form-group col-md-4">
                                {{ Form::label('description', __('message.description').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('description', old('description'),[ 'placeholder' => __('message.description'),'class' =>'form-control','required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('max_seat', __('message.max_seat').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::number('max_seat', old('max_seat'),[ 'placeholder' => __('message.max_seat'),'class' =>'form-control','required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('location', __('message.location').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('location', old('location'),[ 'placeholder' => __('message.location'),'class' =>'form-control','required']) }}
                            </div>





                        </div>
                        <hr>
                        {{ Form::submit( __('message.save'), ['class'=>'btn btn-md btn-primary float-end']) }}
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr('#multi-date-picker', {
            dateFormat: 'Y-m-d', // Format for selected dates
            minDate: 'today', // Disable past dates
            mode: 'multiple', // Enable multiple date selection
            defaultDate: [], // Set default selected dates if needed
            monthSelectorType: 'dropdown', // Use dropdown for month selection
            yearSelectorType: 'dropdown', // Use dropdown for year selection
            allowInput: true, // Allow manual input
            locale: {
                firstDayOfWeek: 1 // Set the first day of the week (Monday)
            }
        });
    });
</script>