@php
    $pageTitle = __('common.reset_password');
@endphp

@extends('index')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">{{ __('common.reset_password') }}</div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ \App\Helpers\CustomUrl::url('/forgot-password') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('common.email') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary">{{ __('common.send_password_reset_link') }}</button>
                        <a href="{{ \App\Helpers\CustomUrl::url('/login') }}">{{ __('common.back_to_login') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
