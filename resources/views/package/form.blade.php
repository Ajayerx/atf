@push('scripts')
    <script>
        (function($) {
            $(document).ready(function(){
                tinymceEditor('.tinymce-description',' ',function (ed) {
                }, 450)

            });
        })(jQuery);
    </script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div>
        <?php $id = $id ?? null;?>
        @if(isset($id))
            {!! Form::model($data, [ 'route' => ['package.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data' ]) !!}
        @else
            {!! Form::open(['route' => ['package.store'], 'method' => 'package', 'enctype' => 'multipart/form-data' ]) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('package.index') }} " class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ Form::label('packagetype_id', 'Package Category <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('packagetype_id', $package_type_list, old('packagetype_id', $data->packagetype_id ?? null), [
                                        'class' => 'select2js form-group packagetype',
                                        'data-placeholder' => 'Package Category',
                                        'required'
                                    ])
                                }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('name', 'Package Name <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('name', old('name'),[ 'placeholder' => 'e.g. 12 Sessions PT or Yoga Monthly','class' =>'form-control','required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('gym_id', 'Branch <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('gym_id', $gym_list, old('gym_id'), [
                                        'class' => 'select2js form-group gym',
                                        'data-placeholder' => 'Branch',
                                        'required'
                                    ])
                                }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('duration_unit', 'Duration Unit <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::select('duration_unit', [
                                        'daily' => 'Date',
                                        'monthly' => 'Month',
                                        'yearly' => 'Year'
                                    ], old('duration_unit'), ['class' =>'form-control select2js','required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('duration', 'Duration (Value) <span class="text-danger">*</span>', ['class'=>'form-control-label'],false) }}
                                {{ Form::number('duration', old('duration'), [ 'class' => 'form-control', 'min' => 1, 'step' => 1, 'required', 'placeholder' => 'e.g. 1 or 12' ]) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('price', 'Price (₹) <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                {{ Form::number('price', old('price'), ['class' => 'form-control',  'min' => 0, 'step' => 'any', 'required', 'placeholder' => 'Price' ]) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('package_type', 'Package Type <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('package_type',[ 'single_user' => 'Single User' ], old('package_type', 'single_user'), [ 'class' =>'form-control select2js','required']) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ Form::label('status', 'Status <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('status',[ 'active' => __('message.active'), 'inactive' => __('message.inactive') ], old('status'), [ 'class' =>'form-control select2js','required']) }}
                            </div>

                            <div class="form-group col-md-12">
                                {{ Form::label('description', 'Description', ['class' => 'form-control-label']) }}
                                {{ Form::textarea('description', null, ['class'=> 'form-control tinymce-description' , 'placeholder'=> 'Enter package details, inclusions, and terms...' ]) }}
                            </div>
                        </div>
                        {{ Form::submit('Create Package', ['class'=>'btn btn-md btn-primary']) }}
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</x-app-layout>
