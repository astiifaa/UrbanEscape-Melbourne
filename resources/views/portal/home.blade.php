@extends('layouts.app')

@section('content')

<!-- Carousel Start -->
<div class="container-fluid px-0 mb-5">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="{{ asset('img/carousel-1.jpg') }}" alt="Melbourne City View">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-8 text-start">
                                <p class="fs-4 text-white">UrbanEscape Melbourne</p>
                                <h1 class="display-1 text-white mb-5 animated slideInRight">Explore the City Vibes</h1>
                                <a href="{{ route('places') }}" class="btn btn-secondary rounded-pill py-3 px-5">Explore Places</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img class="w-100" src="{{ asset('img/carousel-2.jpg') }}" alt="Hidden Places Melbourne">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-lg-8 text-end">
                                <p class="fs-4 text-white">UrbanEscape Melbourne</p>
                                <h1 class="display-1 text-white mb-5 animated slideInLeft">Discover Hidden Places</h1>
                                <a href="{{ route('places') }}" class="btn btn-secondary rounded-pill py-3 px-5">Explore More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
<!-- Carousel End -->

<!-- Stats Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="bg-white text-center rounded p-4">
                    <i class="fa fa-map-marker-alt fa-3x text-primary mb-3"></i>
                    <h1 class="mb-2" data-toggle="counter-up">{{ $stats['total'] }}</h1>
                    <p class="mb-0">Total Places</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white text-center rounded p-4">
                    <i class="fa fa-camera fa-3x text-primary mb-3"></i>
                    <h1 class="mb-2" data-toggle="counter-up">{{ $stats['tourism'] }}</h1>
                    <p class="mb-0">Tourism Spots</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white text-center rounded p-4">
                    <i class="fa fa-utensils fa-3x text-primary mb-3"></i>
                    <h1 class="mb-2" data-toggle="counter-up">{{ $stats['culinary'] }}</h1>
                    <p class="mb-0">Restaurants</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white text-center rounded p-4">
                    <i class="fa fa-shopping-bag fa-3x text-primary mb-3"></i>
                    <h1 class="mb-2" data-toggle="counter-up">{{ $stats['shopping'] }}</h1>
                    <p class="mb-0">Shopping Centers</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Stats End -->

<!-- About Start -->
<div class="container-xxl py-5" id="about">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid rounded" src="{{ asset('img/service-1.jpg') }}" alt="About UrbanEscape">
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                <h1 class="mb-4">Welcome to UrbanEscape Melbourne</h1>
                <p class="mb-4">Your ultimate guide to exploring Melbourne's vibrant urban scene. Discover the best tourism spots, culinary experiences, and shopping destinations all in one place.</p>
                <p class="mb-4">From iconic landmarks to hidden gems, trendy cafes to fine dining, bustling markets to luxury boutiques - we've got you covered!</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Curated Places</h6>
                        <h6 class="mb-0"><i class="fa fa-check text-primary me-2"></i>Verified Reviews</h6>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Updated Info</h6>
                        <h6 class="mb-0"><i class="fa fa-check text-primary me-2"></i>Easy Navigation</h6>
                    </div>
                </div>
                <a class="btn btn-secondary rounded-pill py-3 px-5 mt-3" href="{{ route('home') }}#about">Read More</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Featured Places Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <p class="section-title bg-white text-center text-primary px-3">Featured</p>
            <h1 class="mb-4">Discover Amazing Places</h1>
        </div>

        @if($featuredPlaces->count() > 0)
        <div class="row g-4">
            @foreach($featuredPlaces as $place)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="package-item">
                    <div class="overflow-hidden position-relative">
                        @php
                            $primaryPhoto = $place->primaryPhoto;
                        @endphp
                        @if($primaryPhoto)
                            <img class="img-fluid" src="{{ $primaryPhoto->image_url }}" alt="{{ $place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                        @elseif($place->image)
                            <img class="img-fluid" src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                        @else
                            <img class="img-fluid" src="{{ asset('img/package-1.jpg') }}" alt="{{ $place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                        @endif

                        <!-- Category Badge -->
                        <div class="position-absolute top-0 end-0 m-3">
                            @if($place->category == 'tourism')
                                <span class="badge bg-primary">Tourism</span>
                            @elseif($place->category == 'culinary')
                                <span class="badge bg-success">Culinary</span>
                            @else
                                <span class="badge bg-warning">Shopping</span>
                            @endif
                        </div>

                        <!-- Wishlist Button - NEW -->
                        @auth
                        <div class="position-absolute top-0 start-0 m-3">
                            <button class="btn btn-light btn-sm rounded-circle wishlist-btn"
                                    data-place-id="{{ $place->id }}"
                                    data-wishlisted="{{ auth()->user()->hasWishlisted($place->id) ? 'true' : 'false' }}"
                                    style="width: 40px; height: 40px; padding: 0;">
                                <i class="fa{{ auth()->user()->hasWishlisted($place->id) ? 's' : 'r' }} fa-heart"
                                   style="color: {{ auth()->user()->hasWishlisted($place->id) ? '#dc3545' : '#6c757d' }}; font-size: 18px;"></i>
                            </button>
                        </div>
                        @endauth

                        <!-- Photo Count Badge - NEW -->
                        @if($place->totalPhotos() > 0)
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75">
                                <i class="fa fa-images me-1"></i>{{ $place->totalPhotos() }}
                            </span>
                        </div>
                        @endif
                    </div>

                    <div class="d-flex border-bottom">
                        <small class="flex-fill text-center border-end py-2">
                            <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $place->location }}
                        </small>
                        @if($place->price && $place->price > 0)
                        <small class="flex-fill text-center py-2">
                            <i class="fa fa-dollar-sign text-primary me-2"></i>${{ number_format($place->price, 0) }}
                        </small>
                        @else
                        <small class="flex-fill text-center py-2 text-success">
                            <i class="fa fa-check-circle me-2"></i>Free
                        </small>
                        @endif
                    </div>

                    <div class="text-center p-4">
                        <h5 class="mb-3">{{ $place->name }}</h5>
                        <div class="mb-2">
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
                            @if($totalReviews > 0)
                                <small class="text-muted">({{ $totalReviews }})</small>
                            @endif
                        </div>

                        <!-- Wishlist Count - NEW -->
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="far fa-heart me-1"></i>
                                <span class="wishlist-count-{{ $place->id }}">{{ $place->totalWishlists() }}</span> wishlisted
                            </small>
                        </div>

                        <p>{{ Str::limit($place->description, 100) }}</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('place.detail', $place->id) }}" class="btn btn-sm btn-primary px-4 rounded-pill">
                                View Details
                            </a>
                            @if($place->totalPhotos() > 0)
                            <a href="{{ route('place.gallery', $place->id) }}" class="btn btn-sm btn-outline-primary px-4 rounded-pill">
                                <i class="fa fa-images me-1"></i>Gallery
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('places') }}" class="btn btn-secondary rounded-pill py-3 px-5">View All Places</a>
        </div>
        @else
        <div class="text-center">
            <i class="fa fa-map-marked-alt fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No places available yet</h4>
            <p class="text-muted">Check back soon for exciting destinations!</p>
        </div>
        @endif
    </div>
</div>
<!-- Featured Places End -->

<!-- Wishlist JavaScript - NEW -->
@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wishlistBtns = document.querySelectorAll('.wishlist-btn');

    wishlistBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const placeId = this.dataset.placeId;
            const isWishlisted = this.dataset.wishlisted === 'true';

            this.disabled = true;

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
                    const icon = this.querySelector('i');

                    if (data.wishlisted) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        icon.style.color = '#dc3545';
                        this.dataset.wishlisted = 'true';
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        icon.style.color = '#6c757d';
                        this.dataset.wishlisted = 'false';
                    }

                    const countElement = document.querySelector(`.wishlist-count-${placeId}`);
                    if (countElement) {
                        countElement.textContent = data.total;
                    }

                    if (typeof showToast === 'function') {
                        showToast(data.message);
                    }
                }
                this.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                if (typeof showToast === 'function') {
                    showToast('An error occurred', 'error');
                }
                this.disabled = false;
            });
        });
    });
});
</script>
@endauth

@endsection
