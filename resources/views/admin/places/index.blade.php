@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">Explore Places</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Places</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Places Content Start -->
<div class="container-xxl py-5">
    <div class="container">
        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="bg-light rounded p-4">
                    <form action="{{ route('places') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" placeholder="Search places..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <option value="tourism" {{ request('category') == 'tourism' ? 'selected' : '' }}>Tourism</option>
                                <option value="culinary" {{ request('category') == 'culinary' ? 'selected' : '' }}>Culinary</option>
                                <option value="shopping" {{ request('category') == 'shopping' ? 'selected' : '' }}>Shopping</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sort By</label>
                            <select class="form-select" name="sort">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rating</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                <option value="photos" {{ request('sort') == 'photos' ? 'selected' : '' }}>Most Photos</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search me-2"></i>Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Places Grid -->
        @if($places->count() > 0)
        <div class="row g-4 mb-4">
            @foreach($places as $place)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="package-item h-100">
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

                        <!-- Wishlist Button -->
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

                        <!-- Photo Count Badge -->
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

                        <!-- Rating -->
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

                        <!-- Wishlist Count -->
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
                                <i class="fa fa-images me-1"></i>{{ $place->totalPhotos() }}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $places->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fa fa-search fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No places found</h4>
            <p class="text-muted">Try adjusting your filters</p>
            <a href="{{ route('places') }}" class="btn btn-primary rounded-pill px-5">Clear Filters</a>
        </div>
        @endif
    </div>
</div>
<!-- Places Content End -->

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wishlistBtns = document.querySelectorAll('.wishlist-btn');

    wishlistBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const placeId = this.dataset.placeId;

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
                this.disabled = false;
            });
        });
    });
});
</script>
@endauth

@endsection
