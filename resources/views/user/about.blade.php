@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-5 pb-5 border-bottom">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h1 class="fw-bold mb-4" style="font-size: 3.5rem;">We Love <span class="text-primary">Books</span>.</h1>
            <p class="fs-5 text-muted lh-lg mb-4">BookStore is your ultimate destination for discovering incredible stories, profound knowledge, and everything in between. We believe that reading has the power to transform lives and open minds.</p>
            <p class="text-muted lh-lg">Founded with the mission to make books accessible to everyone, we have curated a vast collection spanning multiple genres. Whether you're a casual reader or a hardcore bibliophile, there's always something new for you here.</p>
        </div>
        <div class="col-lg-6 position-relative text-center">
            <div class="bg-primary rounded-circle position-absolute top-50 start-50 translate-middle opacity-10" style="width: 400px; height: 400px; z-index: -1;"></div>
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About Us" class="img-fluid rounded-4 shadow-lg" style="max-height: 500px; object-fit: cover;">
        </div>
    </div>

    <div class="row g-5 text-center mb-5">
        <div class="col-md-4">
            <div class="p-4 bg-light rounded-4 h-100 transition hover-shadow">
                <i class="bi bi-book fs-1 text-primary mb-3 d-block"></i>
                <h4 class="fw-bold mb-3">Vast Collection</h4>
                <p class="text-muted">Thousands of books across various categories wait to be discovered by you.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-light rounded-4 h-100 transition hover-shadow">
                <i class="bi bi-truck fs-1 text-primary mb-3 d-block"></i>
                <h4 class="fw-bold mb-3">Fast Delivery</h4>
                <p class="text-muted">We ensure your books reach your doorstep quickly and in pristine condition.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-light rounded-4 h-100 transition hover-shadow">
                <i class="bi bi-cash-coin fs-1 text-primary mb-3 d-block"></i>
                <h4 class="fw-bold mb-3">Pay on Delivery</h4>
                <p class="text-muted">Convenience at its best. Only pay when you receive your highly anticipated books.</p>
            </div>
        </div>
    </div>
</div>
@endsection
