@extends('frontEnd.layouts.master')
@section('title', gh_t('Customer Registration'))
@section('content')
<section class="auth-section py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-7 col-lg-5">
                <div class="sc-auth-card">
                    <div class="sc-auth-header">
                        <div class="sc-auth-icon"><i class="fa-solid fa-user-plus"></i></div>
                        <h1>{{ gh_t('Customer Registration') }}</h1>
                        <p>{{ gh_t('Create an account to order faster and track deliveries') }}</p>
                    </div>
                    <div class="sc-auth-body">
                        <form action="{{ route('customer.store') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ gh_t('Full Name') }} *</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-regular fa-user sc-input-icon"></i>
                                    <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="{{ gh_t('Enter your full name') }}" required>
                                </div>
                                @error('name')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">{{ gh_t('Phone Number') }} *</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-phone sc-input-icon"></i>
                                    <input type="tel" id="phone" minlength="8" maxlength="18" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="{{ gh_t('Enter your mobile number') }}" required>
                                </div>
                                @error('phone')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ gh_t('Email (Optional)') }}</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-regular fa-envelope sc-input-icon"></i>
                                    <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="example@email.com">
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">{{ gh_t('Password') }} *</label>
                                <div class="sc-input-wrap has-toggle">
                                    <i class="fa-solid fa-lock sc-input-icon"></i>
                                    <input type="password" id="password" minlength="6" class="form-control @error('password') is-invalid @enderror" placeholder="{{ gh_t('Minimum 6 characters') }}" name="password" required>
                                    <button type="button" class="sc-pass-toggle js-toggle-pass" data-target="#password" aria-label="Show password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fa-solid fa-check-circle"></i> {{ gh_t('Complete Registration') }}
                            </button>
                        </form>

                        <div class="sc-auth-divider"><span>{{ gh_t('Already have an account?') }}</span></div>

                        <a href="{{ route('customer.login') }}" class="sc-auth-alt-btn">
                            <i class="fa-solid fa-right-to-bracket"></i> {{ gh_t('Sign In') }}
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
<script>
$(document).on("click", ".js-toggle-pass", function () {
    var $input = $($(this).data("target"));
    var isPass = $input.attr("type") === "password";
    $input.attr("type", isPass ? "text" : "password");
    $(this).find("i").toggleClass("fa-eye fa-eye-slash");
});
</script>
@endpush
