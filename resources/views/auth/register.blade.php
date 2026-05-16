@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <i class="bi bi-book-half text-primary mb-3" style="font-size: 3rem;"></i>
                <h2 class="fw-bold">Create an Account</h2>
                <p class="text-muted">Join us to start discovering amazing books</p>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        @if($errors->any())
                            <div class="alert alert-danger rounded-4">
                                <ul class="mb-0 ps-3 text-start">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">{{ __('Full Name') }} <span class="text-danger">*</span></label>
                            <input id="name" type="text" class="form-control bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">{{ __('Email Address') }} <span class="text-danger">*</span></label>
                            <input id="email" type="email" class="form-control bg-light @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-bold">{{ __('Password') }} <span class="text-danger">*</span></label>
                                <input id="password" type="password" class="form-control bg-light @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label for="password-confirm" class="form-label fw-bold">{{ __('Confirm Password') }} <span class="text-danger">*</span></label>
                                <input id="password-confirm" type="password" class="form-control bg-light" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">{{ __('Phone Number') }}</label>
                            <input id="phone" type="text" class="form-control bg-light" name="phone" value="{{ old('phone') }}">
                        </div>
                        
                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">{{ __('Address') }}</label>
                            <textarea id="address" class="form-control bg-light" name="address" rows="3">{{ old('address') }}</textarea>
                        </div>

                        <div class="mb-0">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                                {{ __('Register Account') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted">
                Already have an account? <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-bold">Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
