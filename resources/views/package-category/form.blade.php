@push('scripts')

    <script>
        (function($) {
            $(document).ready(function(){

                tinymceEditor('.tinymce-description',' ',function (ed) {

                }, 450);
            
        })(jQuery);
    </script>
@endpush
<x-app-layout :assets="$assets ?? []">
    <div>

        <?php $id = $id ?? null;?>
        @if(isset($id))
            {!! Form::model($data, [ 'route' => ['packagecategory.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data' ]) !!}
        @else
            {!! Form::open(['route' => ['packagecategory.store'], 'method' => 'post', 'enctype' => 'multipart/form-data' ]) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('packagecategory.index') }} " class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>
                    <style>
                        .button-block{
                            background-color: #f16a1b;
                            height: 50px;
                            padding-top: 15px;
                            color: #fff;
                        }
                    </style>
                    <div class="card-body">
                       
                        <div class="row form-row">
                            <input type="hidden" name="type" id="type" value="<?php if(isset($data->type) && !empty($data->type)){ echo $data->type; } ?> ">
                            <div class="form-group col-md-4">
                                {{ Form::label('gym_id', 'Branch <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('gym_id', $gym_list, old('gym_id', $data->gym_id ?? null), [
                                        'class' => 'select2js form-group gym',
                                        'data-placeholder' => 'Branch',
                                        'required'
                                    ])
                                }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('title', __('message.title').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('title', old('title'),[ 'placeholder' => __('message.title'),'class' =>'form-control','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('status', __('message.status').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('status',[ 'active' => __('message.active'), 'inactive' => __('message.inactive') ], old('status', $data->status ?? 'active'), [ 'class' =>'form-control select2js','required']) }}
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
