@extends('layouts.admin')

@section('content')
<style>
    .main-content {
        background-color: #f0ead8 !important;
        min-height: 100vh;
        padding: 30px;
    }

    .admin-page-header {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('img/carousel-1.jpg') }}');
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

    .badge-user {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-admin {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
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

    .btn-view {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    }

    .stats-box {
        background: linear-gradient(135deg, #6f6c43 0%, #8a8759 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 30px;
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
</style>

<div class="main-content">
    <!-- Page Header -->
    <div class="admin-page-header text-center">
        <h1>👥 Manage Users</h1>
        <p style="color: white; opacity: 0.9;">View and manage all registered users</p>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-box">
                <h2>{{ $users->total() }}</h2>
                <p>Total Users</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                <h2>{{ $users->where('role', 'user')->count() }}</h2>
                <p>Regular Users</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <h2>{{ $users->where('role', 'admin')->count() }}</h2>
                <p>Admins</p>
            </div>
        </div>
    </div>

    <!-- Users Table -->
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

        @if($users->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge-admin">Admin</span>
                        @else
                            <span class="badge-user">User</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn-action btn-view">
                            <i class="fas fa-eye"></i> View
                        </a>

                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this user? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-users fa-5x text-muted mb-4"></i>
            <h4 class="text-muted">No users found</h4>
        </div>
        @endif
    </div>
</div>
@endsection
