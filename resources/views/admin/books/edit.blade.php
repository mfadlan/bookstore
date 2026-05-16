@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.books.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Back to Books</a>
    <h2 class="fw-bold m-0">Edit Book: {{ $book->title }}</h2>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="title" class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="author" class="form-label fw-bold">Author <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author', $book->author) }}" required>
                    @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                    <select class="form-select bg-light @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id') ?? $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="isbn" class="form-label fw-bold">ISBN</label>
                    <input type="text" class="form-control bg-light @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}">
                    @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="price" class="form-label fw-bold">Price (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control bg-light @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $book->price) }}" min="0" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="stock" class="form-label fw-bold">Stock <span class="text-danger">*</span></label>
                    <input type="number" class="form-control bg-light @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="publisher" class="form-label fw-bold">Publisher</label>
                    <input type="text" class="form-control bg-light @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}">
                    @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="year" class="form-label fw-bold">Publication Year</label>
                    <input type="number" class="form-control bg-light @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $book->year) }}" min="1000" max="{{ date('Y') }}">
                    @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-12">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea class="form-control bg-light @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $book->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-12">
                    <label for="cover_image" class="form-label fw-bold">Cover Image</label>
                    @if($book->cover_image)
                        <div class="mb-3">
                            <img src="{{ Storage::url($book->cover_image) }}" alt="Current Cover" class="img-thumbnail" width="150">
                        </div>
                    @endif
                    <input type="file" class="form-control bg-light @error('cover_image') is-invalid @enderror" id="cover_image" name="cover_image" accept="image/*">
                    <div class="form-text">Leave blank to keep the current image. Recommended size: 800x1200 pixels. Max 2MB.</div>
                    @error('cover_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-12 mt-5">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Update Book</button>
                        <a href="{{ route('admin.books.index') }}" class="btn btn-light border rounded-pill px-4">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
