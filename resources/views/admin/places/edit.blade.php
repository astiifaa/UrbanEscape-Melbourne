@extends('layouts.admin')

@section('content')
<style>
    .main-content {
        background-color: #f0ead8 !important;
        min-height: 100vh;
        padding: 30px;
    }

    .page-header {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        padding: 25px 30px;
        border-radius: 15px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(111, 108, 67, 0.3);
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 600;
        margin: 0 0 5px 0;
    }

    .page-header p {
        margin: 0;
        opacity: 0.9;
    }

    .content-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #6f6c43;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group label .required {
        color: #dc3545;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #6f6c43;
        box-shadow: 0 0 0 3px rgba(111, 108, 67, 0.1);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .current-image {
        margin-top: 10px;
        padding: 15px;
        background: #f0ead8;
        border-radius: 8px;
    }

    .current-image img {
        max-width: 200px;
        max-height: 200px;
        border-radius: 8px;
        border: 2px solid white;
    }

    .current-image p {
        margin: 10px 0 0 0;
        font-size: 13px;
        color: #666;
    }

    .image-preview {
        margin-top: 15px;
        display: none;
    }

    .image-preview img {
        max-width: 300px;
        max-height: 300px;
        border-radius: 8px;
        border: 2px solid #e0e0e0;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #f0ead8;
    }

    .btn {
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(111, 108, 67, 0.4);
    }

    .btn-secondary {
        background: #e0e0e0;
        color: #666;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
    }

    .form-hint {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
    }
</style>

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1>✏️ Edit Place</h1>
        <p>Update the details for {{ $place->name }}</p>
    </div>

    <!-- Form Card -->
    <div class="content-card">
        <form action="{{ route('admin.places.update', $place) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Name -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Place Name <span class="required">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $place->name) }}"
                            placeholder="e.g. Federation Square"
                            required
                        >
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="category">Category <span class="required">*</span></label>
                        <select
                            class="form-select @error('category') is-invalid @enderror"
                            id="category"
                            name="category"
                            required
                        >
                            <option value="">Select Category</option>
                            <option value="tourism" {{ old('category', $place->category) == 'tourism' ? 'selected' : '' }}>Tourism</option>
                            <option value="culinary" {{ old('category', $place->category) == 'culinary' ? 'selected' : '' }}>Culinary</option>
                            <option value="shopping" {{ old('category', $place->category) == 'shopping' ? 'selected' : '' }}>Shopping</option>
                        </select>
                        @error('category')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Location -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="location">Location <span class="required">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('location') is-invalid @enderror"
                            id="location"
                            name="location"
                            value="{{ old('location', $place->location) }}"
                            placeholder="e.g. Melbourne CBD"
                            required
                        >
                        @error('location')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Price -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="price">Price (AUD)</label>
                        <input
                            type="number"
                            class="form-control @error('price') is-invalid @enderror"
                            id="price"
                            name="price"
                            value="{{ old('price', $place->price) }}"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                        >
                        <div class="form-hint">Leave empty for free entry</div>
                        @error('price')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    id="description"
                    name="description"
                    placeholder="Describe this place..."
                >{{ old('description', $place->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Address -->
            <div class="form-group">
                <label for="address">Full Address</label>
                <textarea
                    class="form-control @error('address') is-invalid @enderror"
                    id="address"
                    name="address"
                    placeholder="Full address..."
                    style="min-height: 80px;"
                >{{ old('address', $place->address) }}</textarea>
                @error('address')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Contact -->
            <div class="form-group">
                <label for="contact">Contact Information</label>
                <input
                    type="text"
                    class="form-control @error('contact') is-invalid @enderror"
                    id="contact"
                    name="contact"
                    value="{{ old('contact', $place->contact) }}"
                    placeholder="Phone, email, or website"
                >
                @error('contact')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Image Upload -->
            <div class="form-group">
                <label for="image">Image</label>

                @if($place->image)
                    <div class="current-image">
                        <img src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}">
                        <p><i class="fas fa-info-circle"></i> Current image (upload new to replace)</p>
                    </div>
                @endif

                <input
                    type="file"
                    class="form-control @error('image') is-invalid @enderror"
                    id="image"
                    name="image"
                    accept="image/*"
                    onchange="previewImage(event)"
                    style="margin-top: 10px;"
                >
                <div class="form-hint">Max 2MB, formats: JPG, PNG, GIF</div>
                @error('image')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <!-- New Image Preview -->
                <div class="image-preview" id="imagePreview">
                    <p style="margin: 10px 0; font-size: 13px; color: #666;">
                        <i class="fas fa-arrow-right"></i> New image preview:
                    </p>
                    <img id="preview" src="" alt="Preview">
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Place
                </button>
                <a href="{{ route('admin.places.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
@endsection
