@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">{{ $place->name }}</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('places') }}">Places</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $place->name }}</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Place Detail Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Photo Gallery Section - NEW -->
                @php
                    $primaryPhoto = $place->primaryPhoto;
                    $galleryPhotos = $place->approvedPhotos()->where('is_primary', false)->limit(5)->get();
                    $totalPhotos = $place->totalPhotos();
                @endphp

                <div class="mb-4 wow fadeInUp position-relative" data-wow-delay="0.1s">
                    <!-- Main Image -->
                    <div class="position-relative rounded overflow-hidden main-image-container" style="height: 500px;">
                        @if($primaryPhoto)
                            <img class="img-fluid w-100 h-100" src="{{ $primaryPhoto->image_url }}" alt="{{ $place->name }}" style="object-fit: cover;">
                        @elseif($place->image)
                            <img class="img-fluid w-100 h-100" src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}" style="object-fit: cover;">
                        @else
                            <img class="img-fluid w-100 h-100" src="{{ asset('img/package-1.jpg') }}" alt="{{ $place->name }}" style="object-fit: cover;">
                        @endif

                        <!-- Wishlist Button on Image -->
                        @auth
                        <button class="btn btn-light btn-lg rounded-circle wishlist-btn-detail position-absolute"
                                data-place-id="{{ $place->id }}"
                                data-wishlisted="{{ auth()->user()->hasWishlisted($place->id) ? 'true' : 'false' }}"
                                style="top: 20px; right: 20px; width: 60px; height: 60px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 10;">
                            <i class="fa{{ auth()->user()->hasWishlisted($place->id) ? 's' : 'r' }} fa-heart heart-icon"
                               style="color: {{ auth()->user()->hasWishlisted($place->id) ? '#dc3545' : '#6c757d' }}; font-size: 24px;"></i>
                        </button>
                        @endauth

                        <!-- View All Photos Button -->
                        @if($totalPhotos > 0)
                        <a href="{{ route('place.gallery', $place->id) }}" class="btn btn-dark position-absolute" style="bottom: 20px; right: 20px;">
                            <i class="fa fa-images me-2"></i>View All {{ $totalPhotos }} Photos
                        </a>
                        @endif
                    </div>

                    <!-- Gallery Thumbnails Grid -->
                    @if($galleryPhotos->count() > 0)
                    <div class="row g-2 mt-2">
                        @foreach($galleryPhotos->take(4) as $index => $photo)
                        <div class="col-3">
                            <div class="position-relative rounded overflow-hidden thumbnail-container"
                                 style="height: 120px; cursor: pointer;"
                                 onclick="openPhotoModal({{ $photo->id }})">
                                <img src="{{ $photo->image_url }}"
                                     alt="{{ $place->name }}"
                                     class="img-fluid w-100 h-100"
                                     style="object-fit: cover;">
                                @if($index === 3 && $totalPhotos > 5)
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                                     style="background: rgba(0,0,0,0.6);">
                                    <a href="{{ route('place.gallery', $place->id) }}" class="text-white fw-bold fs-5 text-decoration-none">
                                        +{{ $totalPhotos - 5 }} more
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Place Info -->
                <div class="wow fadeInUp" data-wow-delay="0.3s">
                    <!-- Title and Actions -->
                    <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
                        <h1 class="mb-0">{{ $place->name }}</h1>

                        <div class="d-flex gap-2 flex-wrap">
                            @auth
                            <button class="btn btn-{{ auth()->user()->hasWishlisted($place->id) ? 'danger' : 'outline-danger' }} wishlist-btn-detail"
                                    data-place-id="{{ $place->id }}"
                                    data-wishlisted="{{ auth()->user()->hasWishlisted($place->id) ? 'true' : 'false' }}">
                                <i class="fa{{ auth()->user()->hasWishlisted($place->id) ? 's' : 'r' }} fa-heart me-2 heart-icon"></i>
                                <span class="wishlist-text">
                                    {{ auth()->user()->hasWishlisted($place->id) ? 'Saved' : 'Save' }}
                                </span>
                            </button>

                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                                <i class="fa fa-camera me-2"></i>Add Photos
                            </button>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-outline-danger">
                                <i class="far fa-heart me-2"></i>Save to Wishlist
                            </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Rating Summary and Stats -->
                    <div class="d-flex align-items-center mb-4 flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            @php
                                $avgRating = $place->averageRating();
                                $totalReviews = $place->totalReviews();
                            @endphp
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($avgRating))
                                    <i class="fas fa-star text-warning"></i>
                                @elseif($i - 0.5 <= $avgRating)
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                @else
                                    <i class="far fa-star text-warning"></i>
                                @endif
                            @endfor
                            <strong class="ms-2">{{ number_format($avgRating, 1) }}</strong>
                            <span class="text-muted ms-2">({{ $totalReviews }} {{ Str::plural('review', $totalReviews) }})</span>
                        </div>

                        <div class="vr d-none d-sm-block"></div>

                        <div class="text-muted">
                            <i class="far fa-heart me-1"></i>
                            <span class="wishlist-count-display">{{ $place->totalWishlists() }}</span> wishlisted
                        </div>

                        <div class="vr d-none d-sm-block"></div>

                        <div class="text-muted">
                            <i class="far fa-images me-1"></i>
                            <span>{{ $totalPhotos }} photos</span>
                        </div>
                    </div>

                    <!-- Category & Price -->
                    <div class="d-flex mb-4 gap-3 flex-wrap">
                        @if($place->category == 'tourism')
                            <span class="badge bg-primary fs-6"><i class="fa fa-camera me-2"></i>Tourism</span>
                        @elseif($place->category == 'culinary')
                            <span class="badge bg-success fs-6"><i class="fa fa-utensils me-2"></i>Culinary</span>
                        @else
                            <span class="badge bg-warning fs-6"><i class="fa fa-shopping-bag me-2"></i>Shopping</span>
                        @endif

                        @if($place->price && $place->price > 0)
                            <span class="badge bg-info fs-6"><i class="fa fa-dollar-sign me-2"></i>${{ number_format($place->price, 2) }}</span>
                        @else
                            <span class="badge bg-success fs-6"><i class="fa fa-check-circle me-2"></i>Free Entry</span>
                        @endif
                    </div>

                    <!-- Description -->
                    <h4 class="mb-3">About This Place</h4>
                    <p class="mb-4">{{ $place->description ?? 'No description available.' }}</p>

                    <!-- Details -->
                    <h4 class="mb-3">Details</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="shrink-0 btn-square bg-primary rounded-circle" style="width: 60px; height: 60px;">
                                    <i class="fa fa-map-marker-alt text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">Location</h6>
                                    <p class="mb-0">{{ $place->location }}</p>
                                </div>
                            </div>
                        </div>

                        @if($place->contact)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="shrink-0 btn-square bg-primary rounded-circle" style="width: 60px; height: 60px;">
                                    <i class="fa fa-phone text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">Contact</h6>
                                    <p class="mb-0">{{ $place->contact }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($place->address)
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <div class="shrink-0 btn-square bg-primary rounded-circle" style="width: 60px; height: 60px;">
                                    <i class="fa fa-map text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">Full Address</h6>
                                    <p class="mb-0">{{ $place->address }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Reviews Section -->
                    <div class="mt-5">
                        <h4 class="mb-4">⭐ Reviews ({{ $totalReviews }})</h4>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @auth
                            @php
                                $userReview = $place->reviews()->where('user_id', auth()->id())->first();
                            @endphp

                            @if(!$userReview)
                            <div class="bg-light rounded p-4 mb-4">
                                <h5 class="mb-3">Leave a Review</h5>
                                <form action="{{ route('reviews.store', $place) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label">Your Rating</label>
                                        <div class="star-rating">
                                            @for($i = 5; $i >= 1; $i--)
                                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                                                <label for="star{{ $i }}">★</label>
                                            @endfor
                                        </div>
                                        @error('rating')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="comment" class="form-label">Your Review</label>
                                        <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Share your experience..." required>{{ old('comment') }}</textarea>
                                        @error('comment')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Photo Upload Section - NEW -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fa fa-camera me-2"></i>Add Photos (Optional - Max 5)
                                        </label>
                                        <input type="file" class="form-control" name="photos[]" id="reviewPhotos" multiple accept="image/*" max="5">
                                        <small class="text-muted">Share photos from your visit! Max 5MB per photo.</small>
                                        @error('photos.*')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Photo Preview -->
                                    <div id="reviewPhotoPreview" class="row g-2 mb-3"></div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-paper-plane me-2"></i>Submit Review
                                    </button>
                                </form>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>You have already reviewed this place. See your review below.
                            </div>
                            @endif
                        @else
                        <div class="alert alert-warning">
                            <i class="fas fa-sign-in-alt me-2"></i>Please <a href="{{ route('login') }}" class="alert-link">login</a> to leave a review.
                        </div>
                        @endauth

                        <!-- Reviews List -->
                        @php
                            $approvedReviews = $place->reviews()->where('is_approved', true)->with(['user', 'approvedPhotos'])->latest()->get();
                        @endphp

                        @if($approvedReviews->count() > 0)
                        <div class="reviews-list">
                            @foreach($approvedReviews as $review)
                            <div class="review-item border-bottom pb-4 mb-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="mb-1">{{ $review->user->name }}</h6>
                                        <div class="mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-warning"></i>
                                                @endif
                                            @endfor
                                            <small class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>

                                    @auth
                                        @if($review->user_id === auth()->id())
                                        <div>
                                            <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete your review?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                        @endif
                                    @endauth
                                </div>

                                <p class="mb-3">{{ $review->comment }}</p>

                                <!-- Review Photos - NEW -->
                                @if($review->has_photos && $review->approvedPhotos->count() > 0)
                                <div class="row g-2 mb-3">
                                    @foreach($review->approvedPhotos->take(4) as $photo)
                                    <div class="col-3">
                                        <img src="{{ $photo->image_url }}"
                                             alt="Review photo"
                                             class="img-fluid rounded review-photo-thumbnail"
                                             style="height: 100px; width: 100%; object-fit: cover; cursor: pointer;"
                                             onclick="openPhotoModal({{ $photo->id }})">
                                    </div>
                                    @endforeach
                                    @if($review->approvedPhotos->count() > 4)
                                    <div class="col-12">
                                        <small class="text-muted">
                                            <i class="fa fa-plus-circle me-1"></i>
                                            {{ $review->approvedPhotos->count() - 4 }} more photos
                                        </small>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-comments fa-3x mb-3"></i>
                            <p>No reviews yet. Be the first to review!</p>
                        </div>
                        @endif
                    </div>

                    <a href="{{ route('places') }}" class="btn btn-secondary rounded-pill py-3 px-5 mt-4">
                        <i class="fa fa-arrow-left me-2"></i>Back to All Places
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Info Card -->
                <div class="bg-light rounded p-4 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="mb-4">Quick Information</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fa fa-tag text-primary me-2"></i>Category:</span>
                        <strong>{{ ucfirst($place->category) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fa fa-map-marker-alt text-primary me-2"></i>Location:</span>
                        <strong>{{ $place->location }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fa fa-dollar-sign text-primary me-2"></i>Price:</span>
                        <strong>
                            @if($place->price && $place->price > 0)
                                ${{ number_format($place->price, 2) }}
                            @else
                                Free
                            @endif
                        </strong>
                    </div>
                    @if($place->contact)
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fa fa-phone text-primary me-2"></i>Contact:</span>
                        <strong>{{ Str::limit($place->contact, 15) }}</strong>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span><i class="fa fa-images text-primary me-2"></i>Photos:</span>
                        <strong>{{ $totalPhotos }}</strong>
                    </div>
                </div>

                <!-- Related Places -->
                @if($relatedPlaces->count() > 0)
                <div class="wow fadeInUp" data-wow-delay="0.3s">
                    <h5 class="mb-4">More {{ ucfirst($place->category) }} Places</h5>
                    @foreach($relatedPlaces as $related)
                    <div class="d-flex mb-3">
                        <div class="shrink-0">
                            @php
                                $relatedPrimaryPhoto = $related->primaryPhoto;
                            @endphp
                            @if($relatedPrimaryPhoto)
                                <img class="rounded" src="{{ $relatedPrimaryPhoto->image_url }}" alt="{{ $related->name }}" style="width: 100px; height: 80px; object-fit: cover;">
                            @elseif($related->image)
                                <img class="rounded" src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" style="width: 100px; height: 80px; object-fit: cover;">
                            @else
                                <img class="rounded" src="{{ asset('img/package-1.jpg') }}" alt="{{ $related->name }}" style="width: 100px; height: 80px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="ms-3 grow">
                            <h6 class="mb-1">
                                <a href="{{ route('place.detail', $related->id) }}" class="text-dark">
                                    {{ Str::limit($related->name, 30) }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                <i class="fa fa-map-marker-alt me-1"></i>{{ $related->location }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Place Detail End -->

<!-- Upload Photo Modal -->
@auth
<div class="modal fade" id="uploadPhotoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-camera me-2"></i>Share Your Photos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadPlacePhotoForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Photos (Max 5)</label>
                        <input type="file" class="form-control" name="photos[]" id="placePhotoInput" multiple accept="image/*" required>
                        <small class="text-muted">JPG, PNG, GIF up to 5MB each</small>
                    </div>

                    <div id="placePhotoPreview" class="row g-3 mt-3"></div>

                    <div class="mb-3">
                        <label class="form-label">Caption (Optional)</label>
                        <textarea class="form-control" name="caption" rows="3" placeholder="Describe this place..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle me-2"></i>Photos will be reviewed before publishing
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadPlacePhotoBtn">
                        <i class="fa fa-upload me-2"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

<!-- Photo Lightbox Modal - Google Maps Style -->
<div class="modal fade" id="photoLightboxModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">
            <!-- Header -->
            <div class="modal-header border-0 position-absolute w-100" style="z-index: 1001; background: linear-gradient(to bottom, rgba(0,0,0,0.7), transparent);">
                <div class="d-flex align-items-center w-100">
                    <button type="button" class="btn-close btn-close-white me-3" data-bs-dismiss="modal"></button>
                    <h5 class="text-white mb-0 grow">{{ $place->name }}</h5>
                    <a href="{{ route('place.gallery', $place->id) }}" class="btn btn-light btn-sm rounded-pill">
                        <i class="fa fa-th me-2"></i>View All Photos
                    </a>
                </div>
            </div>

            <div class="modal-body p-0 d-flex align-items-center justify-content-center position-relative">
                <!-- Navigation Buttons -->
                <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-3 rounded-circle shadow"
                        id="prevPhotoBtn"
                        style="z-index: 1000; width: 50px; height: 50px;">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-3 rounded-circle shadow"
                        id="nextPhotoBtn"
                        style="z-index: 1000; width: 50px; height: 50px;">
                    <i class="fa fa-chevron-right"></i>
                </button>

                <!-- Main Image -->
                <div class="text-center w-100 h-100 d-flex align-items-center justify-content-center p-4">
                    <img id="lightboxImg"
                         src=""
                         alt=""
                         class="img-fluid"
                         style="max-height: 85vh; max-width: 100%; object-fit: contain;">
                </div>
            </div>

            <!-- Footer Info -->
            <div class="modal-footer border-0 position-absolute bottom-0 w-100" style="z-index: 1001; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                <div class="text-white w-100">
                    <div id="photoInfo" class="d-flex justify-content-between align-items-center">
                        <div>
                            <span id="photoUploader"></span>
                            <small id="photoDate" class="ms-3 text-muted"></small>
                        </div>
                        <span id="photoCounter" class="badge bg-secondary"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 30px;
    color: #ddd;
    cursor: pointer;
    transition: all 0.2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #ffc107;
}

.thumbnail-container {
    transition: transform 0.3s ease;
}

.thumbnail-container:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.review-photo-thumbnail {
    transition: transform 0.3s ease;
}

.review-photo-thumbnail:hover {
    transform: scale(1.05);
}

.main-image-container {
    background: #f8f9fa;
}
</style>

@endsection

@push('scripts')
@auth
<script>
// Wishlist functionality (keep existing code)
document.addEventListener('DOMContentLoaded', function() {
    const wishlistBtns = document.querySelectorAll('.wishlist-btn-detail');
    const placeId = {{ $place->id }};

    wishlistBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            this.disabled = true;
            this.classList.add('loading');

            const icon = this.querySelector('.heart-icon');
            const textSpan = this.querySelector('.wishlist-text');

            fetch(`/wishlist/toggle/${placeId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    wishlistBtns.forEach(button => {
                        const buttonIcon = button.querySelector('.heart-icon');
                        const buttonText = button.querySelector('.wishlist-text');

                        if (data.wishlisted) {
                            buttonIcon.classList.remove('far');
                            buttonIcon.classList.add('fas', 'liked');
                            buttonIcon.style.color = '#dc3545';
                            if (buttonText) buttonText.textContent = 'Saved';
                            button.dataset.wishlisted = 'true';
                            button.classList.remove('btn-outline-danger');
                            button.classList.add('btn-danger');
                        } else {
                            buttonIcon.classList.remove('fas', 'liked');
                            buttonIcon.classList.add('far');
                            buttonIcon.style.color = '#6c757d';
                            if (buttonText) buttonText.textContent = 'Save';
                            button.dataset.wishlisted = 'false';
                            button.classList.remove('btn-danger');
                            button.classList.add('btn-outline-danger');
                        }

                        setTimeout(() => buttonIcon.classList.remove('liked'), 500);
                    });

                    const countDisplay = document.querySelector('.wishlist-count-display');
                    if (countDisplay) {
                        countDisplay.textContent = data.total;
                    }

                    if (typeof updateWishlistBadge === 'function') {
                        const currentBadge = document.getElementById('wishlistBadge');
                        const currentCount = currentBadge ? parseInt(currentBadge.textContent) : 0;
                        const newCount = data.wishlisted ? currentCount + 1 : Math.max(0, currentCount - 1);
                        updateWishlistBadge(newCount);
                    }

                    if (typeof showToast === 'function') {
                        showToast(data.message);
                    }
                }

                this.disabled = false;
                this.classList.remove('loading');
            })
            .catch(error => {
                console.error('Error:', error);
                if (typeof showToast === 'function') {
                    showToast('An error occurred', 'error');
                }
                this.disabled = false;
                this.classList.remove('loading');
            });
        });
    });
});
@endauth

// Photo Gallery Lightbox - NEW INTERACTIVE FEATURE
let allPhotos = [];
let currentPhotoIndex = 0;

// Load all approved photos
fetch('/place/{{ $place->id }}/photos')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            allPhotos = data.photos;
        }
    });

// Open photo modal
function openPhotoModal(photoId) {
    if (allPhotos.length === 0) {
        console.error('Photos not loaded yet');
        return;
    }

    currentPhotoIndex = allPhotos.findIndex(p => p.id === photoId);
    if (currentPhotoIndex === -1) {
        currentPhotoIndex = 0;
    }

    showPhotoInModal(currentPhotoIndex);
    new bootstrap.Modal(document.getElementById('photoLightboxModal')).show();
}

// Show photo in modal
function showPhotoInModal(index) {
    if (index < 0 || index >= allPhotos.length) return;

    const photo = allPhotos[index];
    const imgElement = document.getElementById('lightboxImg');
    const uploaderElement = document.getElementById('photoUploader');
    const dateElement = document.getElementById('photoDate');
    const counterElement = document.getElementById('photoCounter');

    // Set image
    imgElement.src = photo.url;

    // Set uploader info
    uploaderElement.innerHTML = `<i class="fa fa-user me-2"></i>${photo.uploader}`;

    // Set date
    dateElement.textContent = photo.uploaded_at;

    // Set counter
    counterElement.textContent = `${index + 1} / ${allPhotos.length}`;

    currentPhotoIndex = index;

    // Update button states
    document.getElementById('prevPhotoBtn').disabled = (index === 0);
    document.getElementById('nextPhotoBtn').disabled = (index === allPhotos.length - 1);
}

// Previous photo
document.getElementById('prevPhotoBtn')?.addEventListener('click', function() {
    if (currentPhotoIndex > 0) {
        showPhotoInModal(currentPhotoIndex - 1);
    }
});

// Next photo
document.getElementById('nextPhotoBtn')?.addEventListener('click', function() {
    if (currentPhotoIndex < allPhotos.length - 1) {
        showPhotoInModal(currentPhotoIndex + 1);
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('photoLightboxModal');
    if (modal && modal.classList.contains('show')) {
        if (e.key === 'ArrowLeft') {
            document.getElementById('prevPhotoBtn')?.click();
        } else if (e.key === 'ArrowRight') {
            document.getElementById('nextPhotoBtn')?.click();
        } else if (e.key === 'Escape') {
            bootstrap.Modal.getInstance(modal).hide();
        }
    }
});

// Review photo preview (keep existing code)
document.getElementById('reviewPhotos')?.addEventListener('change', function(e) {
    const preview = document.getElementById('reviewPhotoPreview');
    preview.innerHTML = '';

    if (e.target.files.length > 5) {
        alert('Maximum 5 photos allowed');
        e.target.value = '';
        return;
    }

    Array.from(e.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-3';
            col.innerHTML = `
                <div class="position-relative">
                    <img src="${e.target.result}" class="img-fluid rounded" style="height: 120px; object-fit: cover; width: 100%;">
                </div>
            `;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
});

// Place photo upload preview (keep existing code)
document.getElementById('placePhotoInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('placePhotoPreview');
    preview.innerHTML = '';

    if (e.target.files.length > 5) {
        alert('Maximum 5 photos allowed');
        e.target.value = '';
        return;
    }

    Array.from(e.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-3';
            col.innerHTML = `
                <img src="${e.target.result}" class="img-fluid rounded" style="height: 150px; object-fit: cover; width: 100%;">
            `;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
});

// Upload place photos (keep existing code)
document.getElementById('uploadPlacePhotoForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const uploadBtn = document.getElementById('uploadPlacePhotoBtn');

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
        uploadBtn.innerHTML = '<i class="fa fa-upload me-2"></i>Upload';
    });
});
</script>
@endpush
