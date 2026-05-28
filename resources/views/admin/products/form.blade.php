<div class="card">
    <form method="POST" action="{{ $action }}" class="form-stack" enctype="multipart/form-data">
        @csrf

        @if($method !== 'POST')
            @method($method)
        @endif

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" required>

        <label>Description</label>
        <textarea name="description" rows="5" required>{{ old('description', $product?->description) }}</textarea>

        <label>Price</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" required>

        <label>Image</label>
        <input type="file" id="imageInput" accept="image/*">

        <input type="hidden" name="cropped_image" id="croppedImage">

        <div class="crop-area">
            @if($product && $product->image)
                <img id="imagePreview" src="{{ asset('storage/'.$product->image) }}" alt="Preview" style="max-width: 100%;">
            @else
                <img id="imagePreview" src="" alt="Preview" style="max-width: 100%; display: none;">
            @endif
        </div>

        <button type="button" id="cropButton" class="secondary-btn" style="display: none;">
            Crop Image
        </button>

        <div id="cropMessage" style="display: none; color: green; margin-top: 8px;">
            Image cropped successfully.
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="status" value="1" @checked(old('status', $product?->status ?? true))>
            <span>Active</span>
        </label>

        <div class="form-actions">
            <button type="submit" class="primary-btn">Save</button>
            <a href="{{ route('admin.products.index') }}" class="secondary-btn">Cancel</a>
        </div>
    </form>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    .crop-area {
        width: 100%;
        max-width: 420px;
        margin-top: 10px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 8px;
        background: #fafafa;
    }

    .crop-area img {
        display: block;
        max-width: 100%;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
    let cropper = null;

    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const croppedImage = document.getElementById('croppedImage');
    const cropButton = document.getElementById('cropButton');
    const cropMessage = document.getElementById('cropMessage');

    imageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
            cropButton.style.display = 'inline-block';
            cropMessage.style.display = 'none';
            croppedImage.value = '';

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(imagePreview, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
                background: false,
            });
        };

        reader.readAsDataURL(file);
    });

    cropButton.addEventListener('click', function () {
        if (!cropper) {
            alert('Please select an image first.');
            return;
        }

        const canvas = cropper.getCroppedCanvas({
            width: 800,
            height: 800,
        });

        croppedImage.value = canvas.toDataURL('image/jpeg', 0.9);
        cropMessage.style.display = 'block';
    });

    document.querySelector('form').addEventListener('submit', function () {
        if (cropper && croppedImage.value === '') {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 800,
            });

            croppedImage.value = canvas.toDataURL('image/jpeg', 0.9);
        }
    });
</script>
@endpush