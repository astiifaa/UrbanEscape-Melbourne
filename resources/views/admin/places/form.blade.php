@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($place) ? 'Edit Place' : 'Create New Place' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($place) ? route('admin.places.update', $place->id) : route('admin.places.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($place))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Place Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name"
                                       value="{{ old('name', $place->name ?? '') }}" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="4" required>{{ old('description', $place->description ?? '') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Location *</label>
                                <textarea class="form-control @error('location') is-invalid @enderror"
                                          id="location" name="location" rows="2" required>{{ old('location', $place->location ?? '') }}</textarea>
                                @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category *</label>
                                        <select class="form-select @error('category') is-invalid @enderror"
                                                id="category" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="tourism" {{ old('category', $place->category ?? '') == 'tourism' ? 'selected' : '' }}>Tourism</option>
                                            <option value="culinary" {{ old('category', $place->category ?? '') == 'culinary' ? 'selected' : '' }}>Culinary</option>
                                            <option value="shopping" {{ old('category', $place->category ?? '') == 'shopping' ? 'selected' : '' }}>Shopping</option>
                                        </select>
                                        @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="price_range" class="form-label">Price Range (AUD)</label>
                                        <input type="number" step="0.01" class="form-control"
                                               id="price_range" name="price_range"
                                               value="{{ old('price_range', $place->price_range ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if(isset($place) && $place->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $place->image) }}"
                                         alt="{{ $place->name }}"
                                         class="img-thumbnail" style="max-height: 150px;">
                                </div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Opening Hours</label>
                                <div class="row">
                                    <div class="col">
                                        <input type="time" class="form-control"
                                               name="opening_hours"
                                               value="{{ old('opening_hours', $place->opening_hours ?? '') }}">
                                    </div>
                                    <div class="col">
                                        <input type="time" class="form-control"
                                               name="closing_hours"
                                               value="{{ old('closing_hours', $place->closing_hours ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           id="is_featured" name="is_featured" value="1"
                                           {{ old('is_featured', $place->is_featured ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        Mark as Featured
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating (1-5)</label>
                                <input type="number" min="1" max="5" class="form-control"
                                       id="rating" name="rating"
                                       value="{{ old('rating', $place->rating ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ isset($place) ? 'Update' : 'Save' }}
                        </button>
                        <a href="{{ route('admin.places.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
