@extends('frontEnd.layouts.master')
@section('title', gh_t('Login'))
@section('content')
<section class="auth-section py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-7 col-lg-5">
                <div class="sc-auth-card">
                    <div class="sc-auth-header">
                        <div class="sc-auth-icon"><i class="fa-regular fa-user"></i></div>
                        <h1>{{ gh_t('Account Login') }}</h1>
                        <p>{{ gh_t('Sign in with your phone number or email') }}</p>
                    </div>
                    <div class="sc-auth-body">
                        <form action="{{ route('customer.signin') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="mb-3">
                                <label for="phone" class="form-label">{{ gh_t('Phone Number / Email') }} *</label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-phone sc-input-icon"></i>
                                    <input type="text" id="phone" class="form-control @error('phone') is-invalid @enderror @error('login_id') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="{{ gh_t('Phone Number / Email') }}" autocomplete="username" required>
                                </div>
                                @error('phone')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                                @error('login_id')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ gh_t('Password') }} *</label>
                                <div class="sc-input-wrap has-toggle">
                                    <i class="fa-solid fa-lock sc-input-icon"></i>
                                    <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="{{ gh_t('Enter your password') }}" autocomplete="current-password" required>
                                    <button type="button" class="sc-pass-toggle js-toggle-pass" data-target="#password" aria-label="Show password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="sc-auth-meta-row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="remember" style="font-size: 13px;">{{ gh_t('Remember me') }}</label>
                                </div>
                                <a href="{{ route('customer.forgot.password') }}" class="sc-auth-link">
                                    <i class="fa-solid fa-key"></i> {{ gh_t('Forgot Password?') }}
                                </a>
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fa-solid fa-right-to-bracket"></i> {{ gh_t('Sign In') }}
                            </button>
                        </form>

                        <div class="sc-auth-divider"><span>{{ gh_t('Or') }}</span></div>

                        <a href="{{ route('customer.register') }}" class="sc-auth-alt-btn">
                            <i class="fa-solid fa-user-plus"></i> {{ gh_t('Create New Account') }}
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
