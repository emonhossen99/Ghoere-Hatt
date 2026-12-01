@extends('frontEnd.layouts.master')
@section('title', gh_t('OTP Verification'))
@section('content')
<section class="auth-section py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-7 col-lg-5">
                <div class="sc-auth-card">
                    <div class="sc-auth-header">
                        <div class="sc-auth-icon"><i class="fa-solid fa-shield-check"></i></div>
                        <h1>{{ gh_t('OTP Verification') }}</h1>
                        <p>{{ gh_t('Enter the OTP sent to your phone') }}</p>
                    </div>
                    <div class="sc-auth-body">
                        <form action="{{ route('customer.account.verify') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="mb-4">
                                <label for="otp" class="form-label">{{ gh_t('OTP Code') }} *</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-key sc-input-icon"></i>
                                    <input type="number" id="otp" class="form-control @error('otp') is-invalid @enderror" name="otp" value="{{ old('otp') }}" placeholder="{{ gh_t('OTP Code') }}" required>
                                </div>
                                @error('otp')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fa-solid fa-check"></i> {{ gh_t('Verify & Update Password') }}
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <form action="{{ route('customer.resendotp') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link sc-auth-link p-0">
                                    <i class="fa-solid fa-rotate-right"></i> {{ gh_t('Resend OTP') }}
                                </button>
                            </form>
                        </div>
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
