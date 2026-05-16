@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.categories.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Back to Categories</a>
    <h2 class="fw-bold m-0">Edit Category</h2>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="name" class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-5">
                <label for="description" class="form-label fw-bold">Description</label>
                <textarea class="form-control bg-light @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border rounded-pill px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
