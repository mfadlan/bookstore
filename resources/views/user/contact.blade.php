@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5 mb-5 mb-lg-0">
            <div class="pe-lg-5">
                <h1 class="fw-bold mb-4" style="font-size: 3rem;">Get in <span class="text-primary">Touch</span></h1>
                <p class="fs-5 text-muted mb-5">Have a question about a book, your order, or just want to say hi? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width: 60px; height: 60px; flex-shrink: 0;">
                        <i class="bi bi-geo-alt fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Our Location</h5>
                        <p class="text-muted mb-0">123 Bookstore Ave, Reading City, 10101</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width: 60px; height: 60px; flex-shrink: 0;">
                        <i class="bi bi-envelope fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Email Us</h5>
                        <p class="text-muted mb-0">hello@bookstore.com</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">Your Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" id="name" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Your Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control bg-light" id="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" id="subject" name="subject" value="{{ old('subject') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control bg-light" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                                    Send Message <i class="bi bi-send ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
