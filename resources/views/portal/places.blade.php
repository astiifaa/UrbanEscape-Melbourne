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
        <!-- Filter Tabs -->
        <div class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <p class="section-title bg-white text-center text-primary px-3">Browse by Category</p>
            <h1 class="mb-4">Explore {{ $category ? ucfirst($category) : 'All Places' }}</h1>

            <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
                <a href="{{ route('places') }}" class="btn {{ !$category ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    All Places
                </a>
                <a href="{{ route('places', ['category' => 'tourism']) }}" class="btn {{ $category == 'tourism' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-camera me-2"></i>Tourism
                </a>
                <a href="{{ route('places', ['category' => 'culinary']) }}" class="btn {{ $category == 'culinary' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-utensils me-2"></i>Culinary
                </a>
                <a href="{{ route('places', ['category' => 'shopping']) }}" class="btn {{ $category == 'shopping' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fa fa-shopping-bag me-2"></i>Shopping
                </a>
            </div>
        </div>

        <!-- Places Grid -->
        @if($places->count() > 0)
        <div class="row g-4">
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
                            <!-- TAMBAHKAN INI -->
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

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $places->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fa fa-map-marked-alt fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No places found</h4>
            <p class="text-muted">{{ $category ? 'No ' . ucfirst($category) . ' places available yet' : 'No places available yet' }}</p>
            <a href="{{ route('places') }}" class="btn btn-primary rounded-pill px-4">View All Places</a>
        </div>
        @endif
    </div>
</div>
<!-- Places End -->

@endsection
