@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Manage Places</h5>
                <a href="{{ route('admin.places.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Place
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($places as $place)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($place->image)
                                    <img src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}"
                                         style="width: 60px; height: 40px; object-fit: cover;" class="rounded">
                                    @else
                                    <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td>{{ $place->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $place->category == 'tourism' ? 'success' : ($place->category == 'culinary' ? 'info' : 'warning') }}">
                                        {{ ucfirst($place->category) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($place->location, 30) }}</td>
                                <td>
                                    @if($place->is_featured)
                                    <span class="badge bg-success">Yes</span>
                                    @else
                                    <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.places.edit', $place->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.places.destroy', $place->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No places found. Add your first place!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $places->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
