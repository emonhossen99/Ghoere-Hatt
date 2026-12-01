@extends('frontEnd.layouts.master')
@section('title', gh_t('Track Order'))
@section('content')
<section class="auth-section py-4 py-md-5">
    <div class="container">
        <div class="sc-track-container">
            <div class="sc-track-shell">
                <div class="sc-track-hero">
                    <div class="sc-track-hero-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <h1>{{ gh_t('Track Your Order') }}</h1>
                        <p>{{ gh_t('Enter your phone number and invoice ID to check live order status') }}</p>
                    </div>
                </div>

                <div class="sc-track-body">
                    <form action="{{ route('customer.order_track_result') }}" method="GET" data-parsley-validate="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">{{ gh_t('Phone Number') }} <span class="text-danger">*</span></label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-phone sc-input-icon"></i>
                                    <input type="tel" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', request('phone')) }}" placeholder="{{ gh_t('Enter your mobile number') }}" required>
                                </div>
                                @error('phone')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="invoice_id" class="form-label fw-semibold">{{ gh_t('Invoice ID') }} <span class="text-danger">*</span></label>
                                <div class="sc-input-wrap">
                                    <i class="fa-solid fa-receipt sc-input-icon"></i>
                                    <input type="text" id="invoice_id" class="form-control @error('invoice_id') is-invalid @enderror" name="invoice_id" value="{{ old('invoice_id', request('invoice_id')) }}" placeholder="e.g. 482910" required>
                                </div>
                                @error('invoice_id')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="submit-btn mt-4">
                            <i class="fa-solid fa-magnifying-glass-location me-1"></i> {{ gh_t('Find Order') }}
                        </button>
                    </form>

                    <div class="sc-track-steps-bar">
                        <div class="sc-track-step-mini">
                            <i class="fa-solid fa-clipboard-check"></i>
                            <div>
                                <strong>1. {{ gh_t('Order Confirmed') }}</strong>
                                <span>{{ gh_t('Receive invoice ID via SMS') }}</span>
                            </div>
                        </div>
                        <div class="sc-track-step-mini">
                            <i class="fa-solid fa-box-open"></i>
                            <div>
                                <strong>2. {{ gh_t('Packing & Courier') }}</strong>
                                <span>{{ gh_t('Live status updates') }}</span>
                            </div>
                        </div>
                        <div class="sc-track-step-mini">
                            <i class="fa-solid fa-house-circle-check"></i>
                            <div>
                                <strong>3. {{ gh_t('Home Delivery') }}</strong>
                                <span>{{ gh_t('Fast doorstep shipping') }}</span>
                            </div>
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