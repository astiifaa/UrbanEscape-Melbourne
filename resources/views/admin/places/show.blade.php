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
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 600;
        margin: 0;
    }

    .btn-back {
        background: white;
        color: #6f6c43;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #f0ead8;
        transform: translateY(-2px);
    }

    .content-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .place-image-container {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px;
        background: #f0ead8;
        border-radius: 12px;
    }

    .place-image-container img {
        max-width: 100%;
        max-height: 500px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .place-image-container .no-image {
        padding: 100px;
        background: white;
        border-radius: 12px;
        color: #999;
    }

    .place-image-container .no-image i {
        font-size: 64px;
        margin-bottom: 15px;
        display: block;
    }

    .detail-section {
        margin-bottom: 30px;
    }

    .detail-section h3 {
        color: #6f6c43;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0ead8;
    }

    .detail-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #666;
        width: 180px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #333;
        flex-grow: 1;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 12px;
        display: inline-block;
    }

    .badge-tourism {
        background-color: #6f6c43;
        color: white;
    }

    .badge-culinary {
        background-color: #8a8759;
        color: white;
    }

    .badge-shopping {
        background-color: #a39b6c;
        color: white;
    }

    .action-buttons {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #f0ead8;
        display: flex;
        gap: 15px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-block;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background-color: #ffc107;
        color: #333;
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1>👁️ Place Details</h1>
        <a href="{{ route('admin.places.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <!-- Content Card -->
    <div class="content-card">
        <!-- Place Image -->
        <div class="place-image-container">
            @if($place->image)
                <img src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}">
            @else
                <div class="no-image">
                    <i class="fas fa-image"></i>
                    <p>No image available</p>
                </div>
            @endif
        </div>

        <!-- Basic Information -->
        <div class="detail-section">
            <h3>📋 Basic Information</h3>
            <div class="detail-row">
                <div class="detail-label">Name:</div>
                <div class="detail-value"><strong>{{ $place->name }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Category:</div>
                <div class="detail-value">
                    <span class="badge badge-{{ $place->category }}">
                        {{ ucfirst($place->category) }}
                    </span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Location:</div>
                <div class="detail-value">{{ $place->location }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Price:</div>
                <div class="detail-value">
                    @if($place->price)
                        <strong>${{ number_format($place->price, 2) }} AUD</strong>
                    @else
                        <span style="color: #28a745; font-weight: 600;">Free Entry</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($place->description)
        <div class="detail-section">
            <h3>📝 Description</h3>
            <div style="color: #555; line-height: 1.8;">
                {{ $place->description }}
            </div>
        </div>
        @endif

        <!-- Contact & Address -->
        <div class="detail-section">
            <h3>📞 Contact & Address</h3>
            @if($place->contact)
            <div class="detail-row">
                <div class="detail-label">Contact:</div>
                <div class="detail-value">{{ $place->contact }}</div>
            </div>
            @endif
            @if($place->address)
            <div class="detail-row">
                <div class="detail-label">Address:</div>
                <div class="detail-value">{{ $place->address }}</div>
            </div>
            @endif
            @if(!$place->contact && !$place->address)
            <div style="color: #999; font-style: italic;">No contact information available</div>
            @endif
        </div>

        <!-- Metadata -->
        <div class="detail-section">
            <h3>🕐 Metadata</h3>
            <div class="detail-row">
                <div class="detail-label">Created:</div>
                <div class="detail-value">{{ $place->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Last Updated:</div>
                <div class="detail-value">{{ $place->updated_at->format('d M Y, H:i') }}</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('admin.places.edit', $place) }}" class="btn btn-edit">
                <i class="fas fa-edit"></i> Edit Place
            </a>
            <form action="{{ route('admin.places.destroy', $place) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this place? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Delete Place
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
