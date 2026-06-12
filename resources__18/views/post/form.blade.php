@push('scripts')
<script>
    (function($) {
        $(document).ready(function() {
            toggleInputs();

            $('select[name="type"]').on('change', function() {
                toggleInputs();
            });

            function toggleInputs() {
                var selectedType = $('select[name="type"]').val();

                if (selectedType == '1') { // Video
                    $('input[name="image"]').closest('.form-group').hide();
                    $('input[name="video"]').closest('.form-group').show();
                } else if (selectedType == '2') { // Image
                    $('input[name="video"]').closest('.form-group').hide();
                    $('input[name="image"]').closest('.form-group').show();
                }
            }

            $('input[name="image"]').on('change', function(event) {
                const imagePreview = document.getElementById('imagePreview');
                imagePreview.src = ''; // Clear previous preview

                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block'; // Ensure visibility
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }
            });

            $('input[name="video"]').on('change', function(event) {
                const videoPreview = document.getElementById('videoPreview');
                const videoElement = videoPreview.querySelector('source');
                videoElement.src = ''; // Clear previous preview
                videoPreview.load();

                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        videoElement.src = e.target.result;
                        videoPreview.load(); // Load the video
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }
            });

            tinymceEditor('.tinymce-description', ' ', function(ed) {}, 450);

            document.addEventListener("DOMContentLoaded", function() {
                const modalElement = document.getElementById("addHashtagModal");
                const modalInstance = new bootstrap.Modal(modalElement);

                document.getElementById("addHashtagBtn").addEventListener("click", function() {
                    modalInstance.show();
                });
            });
        });
    })(jQuery);
</script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div>
        <?php $id = $id ?? null; ?>
        <?php $data = $data ?? new \App\Models\Post; ?>
        @if(isset($id))
        {!! Form::model($data, [ 'route' => ['post.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data' ]) !!}
        @else
        {!! Form::open(['route' => ['post.store'], 'method' => 'post', 'enctype' => 'multipart/form-data' ]) !!}
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between pb-3">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('post.index') }} " class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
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
                                {{ Form::label('title', __('message.title').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false ) }}
                                {{ Form::text('title', old('title'),[ 'placeholder' => __('message.title'),'class' =>'form-control','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('type',__('message.type').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('type',[ '2' => __('Image'), '1' => __('Video') ], old('status'), [ 'class' => 'form-control select2js','required']) }}
                            </div>
                            <div class="form-group col-md-3">
                                {{ Form::label('hashtag_id', __('message.tags').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select(
                                    'hashtag_id[]', 
                                    $selected_tags ?? [], 
                                    json_decode($data->hashtag_id ?? '[]', true) ?? old('hashtag_id'), [
                                        'class' => 'select2js form-group tags',
                                        'multiple' => true,
                                        'data-placeholder' => __('message.select_name',[ 'select' => __('message.tags') ]),
                                        'data-ajax--url' => route('ajax-list', ['type' => 'tags']),
                                        'required',
                                    ])
                                }}
                            </div>
                            <div class="form-group col-md-1" style=" margin-top: 34px; ">
                                <button type="button" class="btn btn-primary" id="addHashtagBtn" data-bs-toggle="modal" data-bs-target="#addHashtagModal">+</button>
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('category_id', __('message.category').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }}
                                {{ Form::select('category_id', $selected_category ?? [], $data->category_id ?? old('category_id'), [
                                        'class' => 'select2js form-group category',
                                        'data-placeholder' => __('message.select_name',[ 'select' => __('message.category') ]),
                                        'data-ajax--url' => route('ajax-list', ['type' => 'category']),
                                        'required',
                                    ])
                                }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('status',__('message.status').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('status',[ '1' => __('Publish'), '0' => __('Unpublish') ], old('status'), [ 'class' => 'form-control select2js','required']) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ Form::label('is_comment',__('Comment').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                {{ Form::select('is_comment',[ '1' => __('Yes'), '0' => __('No') ], old('is_comment'), [ 'class' => 'form-control select2js','required']) }}
                            </div>
                            <div class="form-group col-md-12">
                                {{ Form::label('description',__('message.description'), ['class' => 'form-control-label']) }}
                                {{ Form::textarea('description', null, ['class'=> 'form-control tinymce-description' , 'placeholder'=> __('message.description') ]) }}
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-control-label" for="image">{{ __('message.image') }} </label>
                                <div>
                                    <input class="form-control file-input" type="file" name="image" accept="image/*">
                                    <img id="imagePreview" src="{{ asset($data->image) }}" alt="post Image" style="margin-top: 10px; max-width: 350px;">
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-control-label" for="video">{{ __('message.video') }} </label>
                                <div>
                                    <input class="form-control file-input" type="file" name="video" accept="video/*">
                                    <video id="videoPreview" controls style="margin-top: 10px; max-width: 100%; height: auto;">
                                        <source src="{{ asset($data->video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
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
    <div class="modal fade" id="addHashtagModal" tabindex="-1" aria-labelledby="addHashtagModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addHashtagModalLabel">Add New Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('store.tag') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Tag Name</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>