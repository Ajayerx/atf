@push('scripts')
@endpush
<x-app-layout :assets="$assets ?? []">
    <div>
        <?php $id = $id ?? null; ?>
        @if(isset($id))
            {!! Form::model($data, ['route' => ['pt.update', $id], 'method' => 'patch']) !!}
        @else
            {!! Form::open(['route' => ['pt.store'], 'method' => 'post']) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('pt.index') }}" class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ Form::label('pt_name', __('message.pt_name').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::text('pt_name', old('pt_name'), ['placeholder' => __('message.pt_name'), 'class' => 'form-control', 'required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('pt_start_date', __('message.pt_start_date').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::date('pt_start_date', old('pt_start_date'), ['class' => 'form-control', 'required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('pt_end_date', __('message.pt_end_date').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::date('pt_end_date', old('pt_end_date'), ['class' => 'form-control', 'required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('price', __('message.price').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::number('price', old('price'), ['class' => 'form-control', 'min' => 0, 'step' => 'any', 'required', 'placeholder' => __('message.price')]) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('gym_id', __('message.gym').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::select('gym_id', $gym_list, old('gym_id'), ['class' => 'select2js form-group gym_id', 'data-placeholder' => __('message.select_name', ['select' => __('message.gym')]), 'required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('pt_type', __('message.pt_type').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::text('pt_type', old('pt_type'), ['placeholder' => __('message.pt_type'), 'class' => 'form-control', 'required']) }}
                            </div>

                            <div class="form-group col-md-12">
                                {{ Form::label('description', __('message.description'), ['class' => 'form-control-label']) }}
                                {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => 4, 'placeholder' => __('message.description')]) }}
                            </div>
                        </div>
                        <hr>
                        {{ Form::submit(__('message.save'), ['class' => 'btn btn-md btn-primary float-end']) }}
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</x-app-layout>
