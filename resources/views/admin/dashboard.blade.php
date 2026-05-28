@extends('layouts.admin')

@section('content')
<style>
    .main-content {
        background-color: #f0ead8 !important;
        min-height: 100vh;
        padding: 30px;
    }

    /* Page Header with Background */
    .admin-page-header {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('img/carousel-1.jpg') }}');
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        padding: 80px 0;
        border-radius: 15px;
        margin-bottom: 40px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    }

    .admin-page-header h1 {
        color: white;
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .admin-page-header p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 18px;
        margin: 0;
    }

    /* Stats Cards */
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--card-color);
    }

    .stats-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    .stats-card.card-1 { --card-color: #6f6c43; }
    .stats-card.card-2 { --card-color: #8a8759; }
    .stats-card.card-3 { --card-color: #a39b6c; }
    .stats-card.card-4 { --card-color: #bdb47f; }

    .stats-card .icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 20px;
        background: var(--card-color);
        color: white;
        transition: all 0.3s ease;
    }

    .stats-card:hover .icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stats-card h5 {
        color: #666;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stats-card h2 {
        color: #2c2c2c;
        font-size: 42px;
        font-weight: 700;
        margin: 0;
    }

    /* Content Card */
    .content-card {
        background: white;
        border-radius: 15px;
        padding: 35px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: none;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .content-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .content-card .card-header {
        background: transparent;
        border: none;
        padding: 0 0 25px 0;
        margin-bottom: 25px;
        border-bottom: 3px solid #f0ead8;
    }

    .content-card .card-title {
        color: #6f6c43;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    /* Table Styling */
    .table {
        margin: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
        font-weight: 600;
        border: none;
        padding: 18px 15px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table thead th:first-child {
        border-top-left-radius: 10px;
    }

    .table thead th:last-child {
        border-top-right-radius: 10px;
    }

    .table tbody td {
        padding: 18px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0ead8;
        color: #555;
        font-size: 14px;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: #faf8f0;
        transform: scale(1.01);
    }

    /* Place Thumbnail */
    .place-thumbnail {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .place-thumbnail:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Badges */
    .badge {
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .badge.bg-tourism {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
    }

    .badge.bg-culinary {
        background: linear-gradient(135deg, #8a8759 0%, #a39b6c 100%);
        color: white;
    }

    .badge.bg-shopping {
        background: linear-gradient(135deg, #a39b6c 0%, #bdb47f 100%);
        color: white;
    }

    /* Action Buttons */
    .btn-action {
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        margin-right: 5px;
        display: inline-block;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-view {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: #333;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .quick-action-btn {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .quick-action-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        color: white;
    }

    .quick-action-btn i {
        font-size: 32px;
        margin-bottom: 10px;
        display: block;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out;
    }

    .animate-delay-1 { animation-delay: 0.1s; }
    .animate-delay-2 { animation-delay: 0.2s; }
    .animate-delay-3 { animation-delay: 0.3s; }
    .animate-delay-4 { animation-delay: 0.4s; }

    /* Empty State */
    .empty-state {
        padding: 80px 20px;
        text-align: center;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        color: #ddd;
    }
</style>

<div class="main-content">
    <!-- Page Header with Background -->
    <div class="admin-page-header text-center animate-fade-in">
        <h1> Admin Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}! Here's what's happening with UrbanEscape.</p>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 animate-fade-in animate-delay-1">
            <div class="stats-card card-1">
                <div class="icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5>Total Places</h5>
                <h2>{{ $totalPlaces ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 animate-fade-in animate-delay-2">
            <div class="stats-card card-2">
                <div class="icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h5>Tourism</h5>
                <h2>{{ $tourismCount ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 animate-fade-in animate-delay-3">
            <div class="stats-card card-3">
                <div class="icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h5>Culinary</h5>
                <h2>{{ $culinaryCount ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 animate-fade-in animate-delay-4">
            <div class="stats-card card-4">
                <div class="icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h5>Shopping</h5>
                <h2>{{ $shoppingCount ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions animate-fade-in">
        <a href="{{ route('admin.places.create') }}" class="quick-action-btn">
            <i class="fas fa-plus-circle"></i>
            <h5 class="mb-0">Add New Place</h5>
        </a>
        <a href="{{ route('admin.places.index') }}" class="quick-action-btn">
            <i class="fas fa-list"></i>
            <h5 class="mb-0">Manage Places</h5>
        </a>
        <a href="{{ route('home') }}" class="quick-action-btn" target="_blank">
            <i class="fas fa-eye"></i>
            <h5 class="mb-0">View Public Site</h5>
        </a>
    </div>

    <!-- Recent Places Table -->
    <div class="row mt-4">
        <div class="col-12 animate-fade-in">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title">Recent Places</h5>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentPlaces) && $recentPlaces->count() > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPlaces as $place)
                            <tr>
                                <td>
                                    @if($place->image)
                                        <img src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}" class="place-thumbnail">
                                    @else
                                        <div class="place-thumbnail" style="background: #f0ead8; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-image" style="color: #999;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td><strong>{{ $place->name }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $place->category }}">
                                        {{ ucfirst($place->category) }}
                                    </span>
                                </td>
                                <td>{{ $place->location }}</td>
                                <td>
                                    @if($place->price)
                                        ${{ number_format($place->price, 2) }}
                                    @else
                                        <span class="text-success">Free</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.places.show', $place) }}" class="btn-action btn-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.places.edit', $place) }}" class="btn-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.places.destroy', $place) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this place?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h4>No places yet</h4>
                        <p class="mb-4">Start by adding your first destination!</p>
                        <a href="{{ route('admin.places.create') }}" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-plus me-2"></i>Add New Place
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
