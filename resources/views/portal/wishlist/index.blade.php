@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <p class="section-title bg-white text-center text-primary px-3">My Collection</p>
            <h1 class="mb-4">My Wishlist</h1>
            <p class="text-muted">Places you want to visit</p>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="bg-plan text-white text-center rounded p-4">
                    <i class="fa fa-heart fa-3x mb-3"></i>
                    <h2 class="mb-2">{{ $totalWishlists }}</h2>
                    <p class="mb-0">Total Saved Places</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-custom text-white text-center rounded p-4">
                    <i class="fa fa-list fa-3x mb-3"></i>
                    <h2 class="mb-2">{{ $listNames->count() }}</h2>
                    <p class="mb-0">Custom Lists</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-plan text-white text-center rounded p-4">
                    <i class="fa fa-map-marked-alt fa-3x mb-3"></i>
                    <h2 class="mb-2">Plan</h2>
                    <p class="mb-0">Your Next Trip</p>
                </div>
            </div>
        </div>

        <!-- Create New List Button -->
        <div class="text-end mb-4">
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createListModal">
                <i class="fa fa-plus me-2"></i>Create New List
            </button>
        </div>

        @if($totalWishlists > 0)
            <!-- Filter Tabs -->
            <ul class="nav nav-pills mb-4 justify-content-center" id="wishlistTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button">
                        All Places
                    </button>
                </li>
                @foreach($listNames as $listName)
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="{{ Str::slug($listName) }}-tab" data-bs-toggle="pill" data-bs-target="#{{ Str::slug($listName) }}" type="button">
                        {{ ucfirst($listName) }}
                    </button>
                </li>
                @endforeach
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="wishlistTabsContent">
                <!-- All Places Tab -->
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    <div class="row g-4">
                        @foreach($wishlists->flatten() as $wishlist)
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="package-item position-relative">
                                <div class="overflow-hidden position-relative">
                                    @if($wishlist->place->image)
                                        <img class="img-fluid" src="{{ asset('storage/' . $wishlist->place->image) }}" alt="{{ $wishlist->place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                                    @else
                                        <img class="img-fluid" src="{{ asset('img/package-1.jpg') }}" alt="{{ $wishlist->place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                                    @endif

                                    <!-- Category Badge -->
                                    <div class="position-absolute top-0 end-0 m-3">
                                        @if($wishlist->place->category == 'tourism')
                                            <span class="badge bg-primary">Tourism</span>
                                        @elseif($wishlist->place->category == 'culinary')
                                            <span class="badge bg-success">Culinary</span>
                                        @else
                                            <span class="badge bg-warning">Shopping</span>
                                        @endif
                                    </div>

                                    <!-- Remove Button -->
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove from wishlist?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- List Name Badge -->
                                    <div class="position-absolute bottom-0 start-0 m-3">
                                        <span class="badge bg-dark">{{ ucfirst($wishlist->list_name) }}</span>
                                    </div>
                                </div>

                                <div class="d-flex border-bottom">
                                    <small class="flex-fill text-center border-end py-2">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $wishlist->place->location }}
                                    </small>
                                    @if($wishlist->place->price && $wishlist->place->price > 0)
                                    <small class="flex-fill text-center py-2">
                                        <i class="fa fa-dollar-sign text-primary me-2"></i>${{ number_format($wishlist->place->price, 0) }}
                                    </small>
                                    @else
                                    <small class="flex-fill text-center py-2 text-success">
                                        <i class="fa fa-check-circle me-2"></i>Free
                                    </small>
                                    @endif
                                </div>

                                <div class="text-center p-4">
                                    <h5 class="mb-3">{{ $wishlist->place->name }}</h5>

                                    <!-- Rating -->
                                    <div class="mb-2">
                                        @php
                                            $avgRating = $wishlist->place->averageRating();
                                            $totalReviews = $wishlist->place->totalReviews();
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

                                    <!-- Notes -->
                                    @if($wishlist->notes)
                                    <div class="alert alert-info mb-3">
                                        <small><i class="fa fa-sticky-note me-2"></i>{{ $wishlist->notes }}</small>
                                    </div>
                                    @endif

                                    <!-- Saved Date -->
                                    <small class="text-muted d-block mb-3">
                                        <i class="far fa-calendar me-1"></i>
                                        Saved {{ $wishlist->created_at->diffForHumans() }}
                                    </small>

                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('place.detail', $wishlist->place->id) }}" class="btn btn-sm btn-primary px-4 rounded-pill">
                                            View Details
                                        </a>
                                        <button class="btn btn-sm btn-outline-secondary px-4 rounded-pill"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editWishlistModal{{ $wishlist->id }}">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Wishlist Modal -->
                        <div class="modal fade" id="editWishlistModal{{ $wishlist->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Wishlist</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('wishlist.update', $wishlist->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">List Name</label>
                                                <select class="form-select" name="list_name">
                                                    @foreach($listNames as $name)
                                                        <option value="{{ $name }}" {{ $wishlist->list_name == $name ? 'selected' : '' }}>
                                                            {{ ucfirst($name) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Notes</label>
                                                <textarea class="form-control" name="notes" rows="3" placeholder="Add your personal notes...">{{ $wishlist->notes }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Individual List Tabs -->
                @foreach($wishlists as $listName => $items)
                <div class="tab-pane fade" id="{{ Str::slug($listName) }}" role="tabpanel">
                    <div class="row g-4">
                        @foreach($items as $wishlist)
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="package-item position-relative">
                                <div class="overflow-hidden position-relative">
                                    @if($wishlist->place->image)
                                        <img class="img-fluid" src="{{ asset('storage/' . $wishlist->place->image) }}" alt="{{ $wishlist->place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                                    @else
                                        <img class="img-fluid" src="{{ asset('img/package-1.jpg') }}" alt="{{ $wishlist->place->name }}" style="height: 300px; object-fit: cover; width: 100%;">
                                    @endif

                                    <!-- Remove Button -->
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove from wishlist?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="text-center p-4">
                                    <h5 class="mb-3">{{ $wishlist->place->name }}</h5>
                                    @if($wishlist->notes)
                                    <div class="alert alert-info mb-3">
                                        <small>{{ $wishlist->notes }}</small>
                                    </div>
                                    @endif
                                    <a href="{{ route('place.detail', $wishlist->place->id) }}" class="btn btn-sm btn-primary px-4 rounded-pill">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <i class="far fa-heart fa-5x text-muted mb-4"></i>
                <h3 class="text-muted mb-3">Your wishlist is empty</h3>
                <p class="text-muted mb-4">Start exploring and save places you'd like to visit!</p>
                <a href="{{ route('places') }}" class="btn btn-primary rounded-pill px-5 py-3">
                    <i class="fa fa-search me-2"></i>Explore Places
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Create List Modal -->
<div class="modal fade" id="createListModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createListForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">List Name</label>
                        <input type="text" class="form-control" name="list_name" placeholder="e.g., Weekend Trip, Date Spots, Family Vacation" required>
                        <small class="text-muted">Give your list a descriptive name</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create List</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('createListForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('{{ route("wishlist.createList") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert(data.message);
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
});
</script>
@endsection
