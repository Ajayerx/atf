<x-app-layout :assets="$assets ?? []">
    <div>
        <?php $id = $id ?? null; ?>
        @if(isset($id))
            {!! Form::model($data, ['route' => ['pt-type.update', $id], 'method' => 'patch']) !!}
        @else
            {!! Form::open(['route' => ['pt-type.store'], 'method' => 'post']) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('pt-type.index') }}" class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                {{ Form::label('name', __('message.name').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::text('name', old('name'), ['placeholder' => __('message.name'), 'class' => 'form-control', 'required']) }}
                            </div>

                            <div class="form-group col-md-6">
                                {{ Form::label('branch_id', __('message.pt_type_branch').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::select('branch_id', $branch_list, old('branch_id'), ['class' => 'select2js form-group branch_id', 'data-placeholder' => __('message.select_name', ['select' => __('message.pt_type_branch')]), 'required']) }}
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
