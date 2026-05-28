@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">All Places</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Places</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Places Start -->
<div class="container-xxl py-5">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="bg-light rounded p-4">
                    <form action="{{ route('places') }}" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Search Places</label>
                            <input type="text" class="form-control" name="search" placeholder="Search by name or location..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sort By</label>
                            <select class="form-select" name="sort">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rating</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search me-2"></i>Search
                            </button>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('places') }}" class="btn btn-secondary w-100">
                                <i class="fa fa-redo me-2"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Category Filter Tabs -->
        <div class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <p class="section-title bg-white text-center text-primary px-3">Browse by Category</p>
            <h1 class="mb-4">{{ request('category') ? ucfirst(request('category')) . ' Places' : 'All Places' }}</h1>

            <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
                <a href="{{ route('places') }}" class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-list me-2"></i>All Places
                </a>
                <a href="{{ route('places', ['category' => 'tourism']) }}" class="btn {{ request('category') == 'tourism' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-camera me-2"></i>Tourism
                </a>
                <a href="{{ route('places', ['category' => 'culinary']) }}" class="btn {{ request('category') == 'culinary' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-utensils me-2"></i>Culinary
                </a>
                <a href="{{ route('places', ['category' => 'shopping']) }}" class="btn {{ request('category') == 'shopping' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-shopping-bag me-2"></i>Shopping
                </a>
            </div>
        </div>

        <!-- Results Count -->
        @if($places->count() > 0)
        <div class="text-center mb-4">
            <p class="text-muted">
                Showing {{ $places->firstItem() }} to {{ $places->lastItem() }} of {{ $places->total() }} results
            </p>
        </div>
        @endif

        <!-- Places Grid -->
        @if($places->count() > 0)
        <div class="row g-4 mb-5">
            @foreach($places as $place)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="package-item h-100">
                    <div class="overflow-hidden position-relative">
                        @if($place->image)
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
                        @auth
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="far fa-heart me-1"></i>
                                <span class="wishlist-count-{{ $place->id }}">{{ $place->totalWishlists() }}</span> wishlisted
                            </small>
                        </div>
                        @endauth

                        <p>{{ Str::limit($place->description, 100) }}</p>

                        <div class="d-flex justify-content-center">
                            <a href="{{ route('place.detail', $place->id) }}" class="btn btn-sm btn-primary px-4 rounded-pill">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Custom Pagination - FIXED STYLING -->
        @if($places->hasPages())
        <div class="d-flex justify-content-center">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-custom">
                    {{-- Previous Page Link --}}
                    @if ($places->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fa fa-chevron-left"></i> Previous
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $places->previousPageUrl() }}" rel="prev">
                                <i class="fa fa-chevron-left"></i> Previous
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($places->getUrlRange(1, $places->lastPage()) as $page => $url)
                        @if ($page == $places->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($places->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $places->nextPageUrl() }}" rel="next">
                                Next <i class="fa fa-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                Next <i class="fa fa-chevron-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif

        @else
        <div class="text-center py-5">
            <i class="fa fa-map-marked-alt fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No places found</h4>
            <p class="text-muted">{{ request('category') ? 'No ' . ucfirst(request('category')) . ' places available yet' : 'Try adjusting your search or filters' }}</p>
            <a href="{{ route('places') }}" class="btn btn-primary rounded-pill px-5 py-3">
                <i class="fa fa-home me-2"></i>View All Places
            </a>
        </div>
        @endif
    </div>
</div>
<!-- Places End -->

<!-- Custom Pagination Styling -->
<style>
.pagination-custom {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-custom .page-item {
    list-style: none;
}

.pagination-custom .page-link {
    padding: 10px 18px;
    border: 1px solid #5B8C51;
    border-radius: 50px;
    color: #5B8C51;
    font-weight: 500;
    transition: all 0.3s;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination-custom .page-link i {
    font-size: 12px;
}

.pagination-custom .page-link:hover {
    background-color: #5B8C51;
    color: white;
    transform: translateY(-2px);
}

.pagination-custom .page-item.active .page-link {
    background-color: #5B8C51;
    color: white;
    border-color: #5B8C51;
}

.pagination-custom .page-item.disabled .page-link {
    color: #ccc;
    border-color: #e0e0e0;
    cursor: not-allowed;
    background-color: #f8f9fa;
}

.pagination-custom .page-item.disabled .page-link:hover {
    transform: none;
    background-color: #f8f9fa;
    color: #ccc;
}
</style>

<!-- Wishlist JavaScript -->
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
