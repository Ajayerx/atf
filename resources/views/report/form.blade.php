<x-app-layout :assets="$assets ?? []">
    <div>
        <?php $id = $id ?? null; ?>
        @if(isset($id))
        {!! Form::model($data, [ 'route' => ['report.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data' ]) !!}
        @else
        {!! Form::open(['route' => ['report.store'], 'method' => 'post', 'enctype' => 'multipart/form-data' ]) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between pb-3">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('report.index') }} " class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ Form::label('user_id', __('message.user').' <span class="text-danger">*</span>', [ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('user_id', $selected_users, $data->user_id ?? old('user_id'), [
                                        'class' => 'form-control select2js',
                                        'data-placeholder' => __('message.select_name', ['select' => __('message.user')]),
                                        'required' => true, // Marks the field as required
                                    ])
                                }}
                            </div>                            
                            <div class="form-group col-md-4">
                                {{ Form::label('post_id', __('message.post').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('post_id', $selected_posts ?? [], $data->post_id ?? old('post_id'), [
                                        'class' => 'form-group select2js',
                                        'data-placeholder' => __('message.select_name',[ 'select' => __('message.post') ]),
                                        'required' => true,
                                    ])
                                }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('status',__('message.status').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('status',[ '1' => __('Publish'), '0' => __('Unpublish') ], old('status'), [ 'class' => 'form-control select2js','required']) }}
                            </div>                 
                            <div class="form-group col-md-12">
                                {{ Form::label('description',__('message.description').' <span class="text-danger">*</span>', ['class' => 'form-control-label'], false) }}
                                {{ Form::textarea('description', null, ['class'=> 'form-control tinymce-description' , 'placeholder'=> __('message.description') ]) }}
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