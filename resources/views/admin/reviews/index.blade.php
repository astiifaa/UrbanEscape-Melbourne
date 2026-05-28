@extends('layouts.admin')

@section('content')
<style>
    .main-content {
        background-color: #f0ead8 !important;
        min-height: 100vh;
        padding: 30px;
    }

    .admin-page-header {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('img/carousel-2.jpg') }}');
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        padding: 60px 0;
        border-radius: 15px;
        margin-bottom: 40px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    }

    .admin-page-header h1 {
        color: white;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .content-card {
        background: white;
        border-radius: 15px;
        padding: 35px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: none;
    }

    .stats-box {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 30px;
        transition: all 0.3s;
    }

    .stats-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .stats-box h2 {
        font-size: 42px;
        font-weight: 700;
        margin: 0;
    }

    .stats-box p {
        margin: 0;
        opacity: 0.9;
        font-size: 16px;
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
    }

    .table tbody tr:hover {
        background-color: #faf8f0;
    }

    .review-comment {
        max-width: 300px;
        white-space: normal;
    }

    .badge-approved {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-pending {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #333;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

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

    .btn-toggle {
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

    .star-rating {
        color: #ffc107;
    }
</style>

<div class="main-content">
    <!-- Page Header -->
    <div class="admin-page-header text-center">
        <h1>⭐ Manage Reviews</h1>
        <p style="color: white; opacity: 0.9;">Moderate user reviews and feedback</p>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-box">
                <h2>{{ $stats['total'] }}</h2>
                <p>Total Reviews</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <h2>{{ $stats['approved'] }}</h2>
                <p>Approved</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                <h2>{{ $stats['pending'] }}</h2>
                <p>Pending</p>
            </div>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="content-card">
        <!-- Success/Error Messages -->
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

        @if($reviews->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Place</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $review)
                <tr>
                    <td><strong>{{ $review->user->name }}</strong></td>
                    <td>
                        <a href="{{ route('place.detail', $review->place->id) }}" target="_blank" class="text-decoration-none">
                            {{ Str::limit($review->place->name, 20) }}
                        </a>
                    </td>
                    <td>
                        <div class="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </td>
                    <td>
                        <div class="review-comment">
                            {{ Str::limit($review->comment, 80) }}
                        </div>
                    </td>
                    <td>
                        @if($review->is_approved)
                            <span class="badge-approved">Approved</span>
                        @else
                            <span class="badge-pending">Pending</span>
                        @endif
                    </td>
                    <td>{{ $review->created_at->format('d M Y') }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-action btn-toggle">
                                <i class="fas fa-toggle-on"></i>
                                {{ $review->is_approved ? 'Unapprove' : 'Approve' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this review?');">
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

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $reviews->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-comments fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No reviews yet</h4>
            <p class="text-muted">Reviews will appear here as users submit them</p>
        </div>
        @endif
    </div>
</div>
@endsection
