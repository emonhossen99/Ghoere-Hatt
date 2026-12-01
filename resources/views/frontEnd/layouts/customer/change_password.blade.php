@extends('frontEnd.layouts.master')
@section('title', gh_t('Change Password'))
@section('content')
<section class="customer-section py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-4">
                @include('frontEnd.layouts.customer.sidebar')
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="sc-panel-card mb-0">
                    <div class="sc-panel-card-head">
                        <h5><i class="fa-solid fa-key text-primary"></i> {{ gh_t('Change Password') }}</h5>
                        <a href="{{ route('customer.account') }}" class="sc-auth-link"><i class="fa-solid fa-arrow-left"></i> {{ gh_t('Dashboard') }}</a>
                    </div>
                    <div class="sc-panel-card-body">
                        <form action="{{ route('customer.password_update') }}" method="POST" class="row" data-parsley-validate="">
                            @csrf
                            <div class="col-md-12 mb-3">
                                <label for="old_password" class="form-label">{{ gh_t('Current Password') }} *</label>
                                <div class="sc-input-wrap has-toggle">
                                    <i class="fa-solid fa-lock sc-input-icon"></i>
                                    <input type="password" id="old_password" class="form-control @error('old_password') is-invalid @enderror" name="old_password" required placeholder="{{ gh_t('Current Password') }}">
                                    <button type="button" class="sc-pass-toggle js-toggle-pass" data-target="#old_password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                                </div>
                                @error('old_password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">{{ gh_t('New Password') }} *</label>
                                <div class="sc-input-wrap has-toggle">
                                    <i class="fa-solid fa-shield-halved sc-input-icon"></i>
                                    <input type="password" id="new_password" minlength="6" class="form-control @error('new_password') is-invalid @enderror" name="new_password" required placeholder="{{ gh_t('Minimum 6 characters') }}">
                                    <button type="button" class="sc-pass-toggle js-toggle-pass" data-target="#new_password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                                </div>
                                @error('new_password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">{{ gh_t('Confirm New Password') }} *</label>
                                <div class="sc-input-wrap has-toggle">
                                    <i class="fa-solid fa-check-double sc-input-icon"></i>
                                    <input type="password" id="confirm_password" minlength="6" class="form-control @error('confirm_password') is-invalid @enderror" name="confirm_password" required placeholder="{{ gh_t('Confirm New Password') }}">
                                    <button type="button" class="sc-pass-toggle js-toggle-pass" data-target="#confirm_password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                                </div>
                                @error('confirm_password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-12 mt-1">
                                <button type="submit" class="submit-btn" style="width: auto; padding-left: 26px !important; padding-right: 26px !important;">
                                    <i class="fa-solid fa-check"></i> {{ gh_t('Update Password') }}
                                </button>
                            </div>
                        </form>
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
