@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">{{ $place->name }} - Gallery</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('places') }}">Places</a></li>
                <li class="breadcrumb-item"><a href="{{ route('place.detail', $place->id) }}">{{ $place->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Gallery</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Gallery Content Start -->
<div class="container-xxl py-5">
    <div class="container">
        <!-- Gallery Header -->
        <div class="row mb-4 align-items-center">
            <div class="col-lg-8">
                <h2 class="mb-3">{{ $place->name }}</h2>
                <p class="text-muted mb-0">
                    <i class="fa fa-images me-2"></i>{{ $place->totalPhotos() }} Photos
                    <span class="mx-2">|</span>
                    <i class="fa fa-map-marker-alt me-2"></i>{{ $place->location }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('place.detail', $place->id) }}" class="btn btn-outline-primary rounded-pill px-4 me-2">
                    <i class="fa fa-arrow-left me-2"></i>Back to Details
                </a>
                @auth
                <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                    <i class="fa fa-upload me-2"></i>Upload Photos
                </button>
                @endauth
            </div>
        </div>

        <!-- Photo Statistics Cards -->
        <div class="row g-3 mb-5">
            <div class="col-md-4">
                <div class="bg-white text-center rounded p-4 border">
                    <i class="fa fa-images fa-3x text-primary mb-3"></i>
                    <h4 class="mb-2">{{ $place->approvedPhotos()->count() }}</h4>
                    <p class="mb-0 text-muted">Total Photos</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white text-center rounded p-4 border">
                    <i class="fa fa-user-shield fa-3x text-success mb-3"></i>
                    <h4 class="mb-2">{{ $place->adminPhotos()->count() }}</h4>
                    <p class="mb-0 text-muted">Official Photos</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white text-center rounded p-4 border">
                    <i class="fa fa-users fa-3x text-info mb-3"></i>
                    <h4 class="mb-2">{{ $place->userPhotos()->count() }}</h4>
                    <p class="mb-0 text-muted">Community Photos</p>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <ul class="nav nav-pills mb-4 justify-content-center" id="photoTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button">
                    All Photos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="official-tab" data-bs-toggle="pill" data-bs-target="#official" type="button">
                    Official Photos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="community-tab" data-bs-toggle="pill" data-bs-target="#community" type="button">
                    Community Photos
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="photoTabsContent">
            <!-- All Photos Tab -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                @if($place->approvedPhotos()->count() > 0)
                <div class="row g-3 photo-gallery">
                    @foreach($place->approvedPhotos as $photo)
                    <div class="col-lg-3 col-md-4 col-sm-6 photo-item wow fadeInUp" data-wow-delay="0.1s">
                        <div class="position-relative overflow-hidden rounded photo-card">
                            <img src="{{ $photo->image_url }}"
                                 alt="{{ $place->name }}"
                                 class="img-fluid w-100 photo-thumbnail"
                                 style="height: 250px; object-fit: cover; cursor: pointer;"
                                 onclick="openLightbox({{ $photo->id }})">

                            <div class="photo-overlay">
                                <div class="photo-info">
                                    @if($photo->user)
                                        <small class="text-white">
                                            <i class="fa fa-user me-1"></i>{{ $photo->user->name }}
                                        </small>
                                    @else
                                        <small class="text-white">
                                            <i class="fa fa-shield-alt me-1"></i>Official
                                        </small>
                                    @endif
                                </div>
                                <div class="photo-actions">
                                    <button class="btn btn-light btn-sm rounded-circle" onclick="openLightbox({{ $photo->id }})">
                                        <i class="fa fa-search-plus"></i>
                                    </button>
                                    @auth
                                        @if($photo->user_id === auth()->id() || auth()->user()->isAdmin())
                                        <button class="btn btn-danger btn-sm rounded-circle" onclick="deletePhoto({{ $photo->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fa fa-images fa-5x text-muted mb-4"></i>
                    <h4 class="text-muted">No photos yet</h4>
                    <p class="text-muted">Be the first to share photos of this place!</p>
                    @auth
                    <button class="btn btn-primary rounded-pill px-5 py-3 mt-3" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                        <i class="fa fa-camera me-2"></i>Upload First Photo
                    </button>
                    @endauth
                </div>
                @endif
            </div>

            <!-- Official Photos Tab -->
            <div class="tab-pane fade" id="official" role="tabpanel">
                @if($place->adminPhotos()->count() > 0)
                <div class="row g-3 photo-gallery">
                    @foreach($place->adminPhotos as $photo)
                    <div class="col-lg-3 col-md-4 col-sm-6 photo-item wow fadeInUp" data-wow-delay="0.1s">
                        <div class="position-relative overflow-hidden rounded photo-card">
                            <img src="{{ $photo->image_url }}"
                                 alt="{{ $place->name }}"
                                 class="img-fluid w-100 photo-thumbnail"
                                 style="height: 250px; object-fit: cover; cursor: pointer;"
                                 onclick="openLightbox({{ $photo->id }})">

                            <div class="photo-overlay">
                                <div class="photo-info">
                                    <small class="text-white">
                                        <i class="fa fa-shield-alt me-1"></i>Official Photo
                                    </small>
                                </div>
                                <div class="photo-actions">
                                    <button class="btn btn-light btn-sm rounded-circle" onclick="openLightbox({{ $photo->id }})">
                                        <i class="fa fa-search-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fa fa-shield-alt fa-5x text-muted mb-4"></i>
                    <h4 class="text-muted">No official photos yet</h4>
                </div>
                @endif
            </div>

            <!-- Community Photos Tab -->
            <div class="tab-pane fade" id="community" role="tabpanel">
                @if($place->userPhotos()->count() > 0)
                <div class="row g-3 photo-gallery">
                    @foreach($place->userPhotos as $photo)
                    <div class="col-lg-3 col-md-4 col-sm-6 photo-item wow fadeInUp" data-wow-delay="0.1s">
                        <div class="position-relative overflow-hidden rounded photo-card">
                            <img src="{{ $photo->image_url }}"
                                 alt="{{ $place->name }}"
                                 class="img-fluid w-100 photo-thumbnail"
                                 style="height: 250px; object-fit: cover; cursor: pointer;"
                                 onclick="openLightbox({{ $photo->id }})">

                            <div class="photo-overlay">
                                <div class="photo-info">
                                    <small class="text-white">
                                        <i class="fa fa-user me-1"></i>{{ $photo->user->name }}
                                    </small>
                                    <small class="text-white d-block">
                                        <i class="fa fa-clock me-1"></i>{{ $photo->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <div class="photo-actions">
                                    <button class="btn btn-light btn-sm rounded-circle" onclick="openLightbox({{ $photo->id }})">
                                        <i class="fa fa-search-plus"></i>
                                    </button>
                                    @auth
                                        @if($photo->user_id === auth()->id())
                                        <button class="btn btn-danger btn-sm rounded-circle" onclick="deletePhoto({{ $photo->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fa fa-users fa-5x text-muted mb-4"></i>
                    <h4 class="text-muted">No community photos yet</h4>
                    <p class="text-muted">Share your photos and help others explore this place!</p>
                    @auth
                    <button class="btn btn-primary rounded-pill px-5 py-3 mt-3" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                        <i class="fa fa-camera me-2"></i>Share Your Photos
                    </button>
                    @endauth
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Gallery Content End -->

<!-- Upload Photo Modal -->
@auth
<div class="modal fade" id="uploadPhotoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Photos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadPhotoForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Photos (Max 5)</label>
                        <input type="file" class="form-control" name="photos[]" id="photoInput" multiple accept="image/*" required>
                        <small class="text-muted">Supported formats: JPG, PNG, GIF. Max 5MB per photo.</small>
                    </div>

                    <!-- Photo Preview -->
                    <div id="photoPreview" class="row g-3 mt-3"></div>

                    <div class="mb-3">
                        <label class="form-label">Caption (Optional)</label>
                        <textarea class="form-control" name="caption" rows="3" placeholder="Add a caption for your photos..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle me-2"></i>Your photos will be reviewed before being published.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadBtn">
                        <i class="fa fa-upload me-2"></i>Upload Photos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

<!-- Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 position-relative">
                <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-3 rounded-circle" id="prevPhoto" style="z-index: 1000;">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-3 rounded-circle" id="nextPhoto" style="z-index: 1000;">
                    <i class="fa fa-chevron-right"></i>
                </button>

                <div class="text-center">
                    <img id="lightboxImage" src="" alt="" class="img-fluid" style="max-height: 80vh;">
                </div>

                <div class="p-4 text-white">
                    <div id="lightboxCaption"></div>
                    <div id="lightboxInfo" class="text-muted mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Photo Gallery Styles */
.photo-card {
    transition: transform 0.3s ease;
    border-radius: 10px;
    overflow: hidden;
}

.photo-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.photo-thumbnail {
    transition: transform 0.3s ease;
}

.photo-card:hover .photo-thumbnail {
    transform: scale(1.1);
}

.photo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 15px;
}

.photo-card:hover .photo-overlay {
    opacity: 1;
}

.photo-info {
    text-align: left;
}

.photo-actions {
    text-align: right;
}

.photo-actions .btn {
    width: 40px;
    height: 40px;
    margin-left: 5px;
}

/* Preview in Upload Modal */
.preview-item {
    position: relative;
}

.preview-item img {
    border-radius: 8px;
}

.remove-preview {
    position: absolute;
    top: 5px;
    right: 5px;
}

/* Lightbox */
#lightboxModal .modal-content {
    background: rgba(0, 0, 0, 0.95);
}

#lightboxImage {
    border-radius: 10px;
}

/* Nav Pills - Matching UrbanEscape Style */
.nav-pills .nav-link {
    color: #666;
    border-radius: 50px;
    padding: 10px 25px;
    margin: 0 5px;
    transition: all 0.3s;
}

.nav-pills .nav-link:hover {
    background-color: #f0f0f0;
}

.nav-pills .nav-link.active {
    background-color: #86B817;
    color: white;
}
</style>

@endsection

@push('scripts')
<script>
let allPhotos = [];
let currentPhotoIndex = 0;

// Load all photos
document.addEventListener('DOMContentLoaded', function() {
    loadPhotos();
});

// Load photos from API
function loadPhotos() {
    fetch(`/place/{{ $place->id }}/photos`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                allPhotos = data.photos;
            }
        });
}

// Open lightbox
function openLightbox(photoId) {
    currentPhotoIndex = allPhotos.findIndex(p => p.id === photoId);
    if (currentPhotoIndex !== -1) {
        showPhoto(currentPhotoIndex);
        new bootstrap.Modal(document.getElementById('lightboxModal')).show();
    }
}

// Show photo in lightbox
function showPhoto(index) {
    if (index < 0 || index >= allPhotos.length) return;

    const photo = allPhotos[index];
    document.getElementById('lightboxImage').src = photo.url;
    document.getElementById('lightboxCaption').innerHTML = photo.caption || '';
    document.getElementById('lightboxInfo').innerHTML = `
        <small>
            <i class="fa fa-user me-2"></i>${photo.uploader}
            <span class="mx-2">|</span>
            <i class="fa fa-clock me-2"></i>${photo.uploaded_at}
        </small>
    `;
    currentPhotoIndex = index;
}

// Previous photo
document.getElementById('prevPhoto')?.addEventListener('click', function() {
    if (currentPhotoIndex > 0) {
        showPhoto(currentPhotoIndex - 1);
    }
});

// Next photo
document.getElementById('nextPhoto')?.addEventListener('click', function() {
    if (currentPhotoIndex < allPhotos.length - 1) {
        showPhoto(currentPhotoIndex + 1);
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (document.getElementById('lightboxModal').classList.contains('show')) {
        if (e.key === 'ArrowLeft') {
            document.getElementById('prevPhoto').click();
        } else if (e.key === 'ArrowRight') {
            document.getElementById('nextPhoto').click();
        }
    }
});

// Photo upload preview
document.getElementById('photoInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';

    Array.from(e.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-3 preview-item';
            col.innerHTML = `
                <img src="${e.target.result}" class="img-fluid rounded" style="height: 150px; object-fit: cover; width: 100%;">
            `;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
});

// Upload photos
@auth
document.getElementById('uploadPhotoForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const uploadBtn = document.getElementById('uploadBtn');

    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Uploading...';

    fetch(`/place/{{ $place->id }}/photos`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (typeof showToast === 'function') {
                showToast(data.message);
            } else {
                alert(data.message);
            }
            bootstrap.Modal.getInstance(document.getElementById('uploadPhotoModal')).hide();
            setTimeout(() => location.reload(), 1500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to upload photos');
    })
    .finally(() => {
        uploadBtn.disabled = false;
        uploadBtn.innerHTML = '<i class="fa fa-upload me-2"></i>Upload Photos';
    });
});
@endauth

// Delete photo
function deletePhoto(photoId) {
    if (!confirm('Are you sure you want to delete this photo?')) return;

    fetch(`/photos/${photoId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (typeof showToast === 'function') {
                showToast(data.message);
            }
            setTimeout(() => location.reload(), 1000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete photo');
    });
}
</script>
@endpush
