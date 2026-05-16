@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">📚 Featured Books</h3>

    <div class="row">
        @foreach ($featuredBooks as $book)
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>{{ $book->title }}</h5>
                        <p>{{ $book->author }}</p>
                        <small class="text-muted">
                            {{ $book->category->name ?? '-' }}
                        </small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <hr>

    <h3 class="mb-4">📂 Categories</h3>

    <div class="row">
        @foreach ($categories as $cat)
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>{{ $cat->name }}</h5>
                        <span class="badge bg-primary">
                            {{ $cat->books_count }} buku
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection