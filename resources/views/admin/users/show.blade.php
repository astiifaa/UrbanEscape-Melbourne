@extends('layouts.admin')

@section('content')
<style>
    .main-content {
        background-color: #f0ead8 !important;
        min-height: 100vh;
        padding: 30px;
    }

    .content-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .user-header {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
        padding: 40px;
        border-radius: 15px;
        margin-bottom: 30px;
        text-align: center;
    }

    .user-header h1 {
        font-size: 32px;
        margin-bottom: 5px;
    }

    .user-header p {
        opacity: 0.9;
        font-size: 16px;
    }

    .detail-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #f0ead8;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #6f6c43;
        width: 200px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #555;
        flex-grow: 1;
    }

    .badge-role {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-admin {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .badge-user {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }
</style>

<div class="main-content">
    <div class="user-header">
        <h1>👤 {{ $user->name }}</h1>
        <p>User Details & Activity</p>
    </div>

    <div class="content-card">
        <h4 class="mb-4" style="color: #6f6c43; font-weight: 700;">Profile Information</h4>

        <div class="detail-row">
            <div class="detail-label">Full Name:</div>
            <div class="detail-value"><strong>{{ $user->name }}</strong></div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Email Address:</div>
            <div class="detail-value">{{ $user->email }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Role:</div>
            <div class="detail-value">
                @if($user->role === 'admin')
                    <span class="badge-role badge-admin">Admin</span>
                @else
                    <span class="badge-role badge-user">User</span>
                @endif
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Member Since:</div>
            <div class="detail-value">{{ $user->created_at->format('d F Y, H:i') }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Last Updated:</div>
            <div class="detail-value">{{ $user->updated_at->format('d F Y, H:i') }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Total Reviews:</div>
            <div class="detail-value">
                <strong>{{ $reviewsCount ?? 0 }}</strong> reviews
            </div>
        </div>
    </div>

    <div class="content-card">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Users List
        </a>

        @if($user->id !== auth()->id())
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this user? All their reviews will also be deleted.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-2"></i>Delete User
            </button>
        </form>
        @endif
    </div>
</div>
@endsection
