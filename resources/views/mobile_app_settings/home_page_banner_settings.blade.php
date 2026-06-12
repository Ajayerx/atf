<div class="container mt-4">
    
    <!-- Action Buttons -->
    <div class="image-upload-action-buttons d-flex flex-row justify-content-end" style="margin-bottom: 30px;">
        <button class="btn btn-primary" onclick="saveChanges()">Save Changes</button>
        {{-- <button class="btn btn-secondary" onclick="resetChanges()">Reset</button> --}}
    </div>
    
    <div class="image-grid" id="image-grid">
        <div id='image-selector' class="image-card image-upload-card"
            onclick="document.getElementById('image-upload').click();">
            <div class="d-flex fl align-items-center justify-content-center" style="flex-direction: column;">
                <span style="font-size: 40px;">+</span>
                <p>Upload Images</p>
                <p>(16:9 | 1 MB max)</p>
            </div>
        </div>

        {{-- Existing Images --}}


        @isset($images)
            @foreach ($images as $image)
                <div class="image-card">
                    <img src="{{ $image->media[0]->getUrl() }}" alt="Uploaded Image">
                    <button class="btn btn-danger btn-sm" onclick="removeImage('{{ $image->id }}')"
                        style="position: absolute; top: 8px; right : 8px; padding: 8px;">
                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <svg xmlns="http://www.w3.org/2000/svg" height="18px" width="18px" viewBox="0 0 384 512">
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" fill="white" />
                        </svg>
                    </button>
                </div>
            @endforeach
        @endisset

    </div>

    <!-- File Input -->
    <input type="file" id="image-upload" multiple accept="image/png, image/jpeg" style="display: none;"
        onchange="previewImages(event)">

</div>



<script>
    let imagesToUpload = [];
    let imagesToRemove = [];

    // Loads selected images in UI...
    function previewImages(event) {

        if (event.target.value == undefined) return;

        const files = event.target.files;
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagesToUpload.push(file);

                const div = document.createElement('div');
                div.classList.add('image-card');
                div.innerHTML = `<img src="${e.target.result}" alt="New Image">`;

                const remove = document.createElement('button');

                remove.className = 'btn btn-danger btn-sm';
                remove.onclick = function(e) {
                    removeImage(file);
                };
                remove.style = "position: absolute; top: 10px; right: 10px;";
                remove.innerHTML = "×";

                div.appendChild(remove);

                const selector = document.getElementById('image-selector');
                selector.insertAdjacentElement('afterend', div)
            };

            reader.readAsDataURL(file);
        });

        event.target.value = null;
    }

    // Removes the image from the list.
    // If the image is newly uploaded, it removes the image from data.
    // Else the path gets added to imagesToRemove to remove it from server when saved.
    //
    function removeImage(image) {
        if (typeof(image) == 'string') {
            if (!imagesToRemove.includes(image)) {
                imagesToRemove.push(image);
            }
        } else {
            if (imagesToUpload.includes(image)) {
                imagesToUpload.pop(image);
            }
        }

        event.target.closest('.image-card').remove();
    }

    // Save changes to the server
    function saveChanges() {
        const formData = new FormData();

        // Add images to upload
        imagesToUpload.forEach(image => {
            formData.append('images[]', image);
        });

        // Add images to remove
        imagesToRemove.forEach(image => {
            formData.append('imagesToRemove[]', image);
        });

        fetch('{{ route('mobile_app_home_screen_banner_update') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Changes saved successfully');
                    location.reload();
                } else {
                    alert('Failed to save changes');
                }
            });
    }

    // Reset the changes made
    function resetChanges() {
        location.reload();
    }
</script>
