@extends('frontEnd.layouts.master')
@section('title', gh_t('Reset Password'))
@section('content')
<section class="auth-section py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-7 col-lg-5">
                <div class="sc-auth-card">
                    <div class="sc-auth-header">
                        <div class="sc-auth-icon"><i class="fa-solid fa-unlock-keyhole"></i></div>
                        <h1>{{ gh_t('Reset Password') }}</h1>
                        <p>{{ gh_t('Enter your registered phone number to receive an OTP') }}</p>
                    </div>
                    <div class="sc-auth-body">
                        <form action="{{ route('customer.forgot.verify') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="mb-4">
                                <label for="phone" class="form-label">{{ gh_t('Phone Number') }} *</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-phone sc-input-icon"></i>
                                    <input type="tel" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required placeholder="{{ gh_t('Enter your mobile number') }}">
                                </div>
                                @error('phone')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fa-solid fa-paper-plane"></i> {{ gh_t('Send OTP') }}
                            </button>
                        </form>

                        <div class="sc-auth-divider"><span>{{ gh_t('Remember your password?') }}</span></div>

                        <a href="{{ route('customer.login') }}" class="sc-auth-alt-btn">
                            <i class="fa-solid fa-arrow-left"></i> {{ gh_t('Back to Login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script src="{{ asset('public/frontEnd/js/parsley.min.js') }}"></script>
<script src="{{ asset('public/frontEnd/js/form-validation.init.js') }}"></script>
@endpush
