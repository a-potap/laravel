@php
    $pageTitle = __('common.login') ?? 'Login';
@endphp

@extends('index')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">{{ __('common.login') ?? 'Login' }}</div>
            <div class="card-body">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                <form method="POST" action="{{ \App\Helpers\CustomUrl::url('/login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('common.email') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('common.password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">{{ __('common.remember_me') }}</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary">{{ __('common.login') }}</button>
                        <div>
                            <a href="{{ \App\Helpers\CustomUrl::url('/forgot-password') }}">{{ __('common.forgot_password') }}</a>
                            <span class="mx-2">|</span>
                            <a href="{{ \App\Helpers\CustomUrl::url('/register') }}">{{ __('common.register') }}</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
