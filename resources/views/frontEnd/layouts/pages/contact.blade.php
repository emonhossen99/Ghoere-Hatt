@extends('frontEnd.layouts.master')
@section('title', gh_t('Contact Us'))
@section('content')

@include('frontEnd.layouts.partials.info_nav')

<section class="contact-section sc-contact-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="sc-contact-info-card h-100">
                    <div class="sc-contact-info-hero">
                        <span class="sc-contact-hero-badge"><i class="fa-solid fa-headset me-1"></i> Customer Support</span>
                        <h1>{{ gh_t('Contact Us') }}</h1>
                        <p>Have a question about an order, delivery, or product? Reach out directly and our support team will assist you quickly.</p>
                    </div>
                    <div class="sc-contact-info-list">
                        @if($contact && ($contact->hotline || $contact->phone))
                        <a href="tel:{{ $contact->hotline ?: $contact->phone }}" class="sc-contact-method">
                            <span class="sc-contact-method-icon"><i class="fa-solid fa-phone-volume"></i></span>
                            <div>
                                <small>Hotline / Phone</small>
                                <strong>{{ $contact->hotline ?: $contact->phone }}</strong>
                            </div>
                        </a>
                        @endif

                        @if($contact && $contact->email)
                        <a href="mailto:{{ $contact->email }}" class="sc-contact-method">
                            <span class="sc-contact-method-icon"><i class="fa-regular fa-envelope"></i></span>
                            <div>
                                <small>Email Support</small>
                                <strong>{{ $contact->email }}</strong>
                            </div>
                        </a>
                        @endif

                        @if($contact && $contact->address)
                        <div class="sc-contact-method">
                            <span class="sc-contact-method-icon"><i class="fa-solid fa-location-dot"></i></span>
                            <div>
                                <small>Store Address</small>
                                <strong>{{ $contact->address }}</strong>
                            </div>
                        </div>
                        @endif

                        @if(isset($socialicons) && $socialicons->isNotEmpty())
                        <div class="sc-contact-social-box">
                            <small class="d-block text-muted fw-semibold mb-2">Connect With Us</small>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($socialicons as $social)
                                <a href="{{ $social->link }}" target="_blank" rel="noopener" class="sc-contact-social-btn" style="background: {{ $social->color ?: '#1e293b' }};" title="{{ $social->title }}">
                                    <i class="{{ $social->icon }}"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form sc-contact-form-card h-100">
                    <div class="sc-contact-form-head">
                        <span class="sc-contact-form-icon"><i class="fa-regular fa-paper-plane"></i></span>
                        <div>
                            <h5 class="account-title mb-0">{{ gh_t('Send Message') }}</h5>
                            <small class="text-muted">Fill in the form below and we will get back to you soon.</small>
                        </div>
                    </div>
                    <form action="{{ route('home') }}" method="POST" class="row g-3" enctype="multipart/form-data" data-parsley-validate="">
                        @csrf
                        <div class="col-sm-6">
                            <label for="name" class="form-label">{{ gh_t('Full Name') }} <span class="text-danger">*</span></label>
                            <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="{{ gh_t('Enter your full name') }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="phone" class="form-label">{{ gh_t('Phone Number') }} <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required placeholder="{{ gh_t('Enter your mobile number') }}">
                            @error('phone')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="email" class="form-label">{{ gh_t('Email (Optional)') }}</label>
                            <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="example@domain.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="subject" class="form-label">{{ gh_t('Subject') }} <span class="text-danger">*</span></label>
                            <input type="text" id="subject" class="form-control @error('subject') is-invalid @enderror" name="subject" value="{{ old('subject') }}" required placeholder="{{ gh_t('Subject') }}">
                            @error('subject')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">{{ gh_t('Message') }} <span class="text-danger">*</span></label>
                            <textarea id="message" rows="4" class="form-control @error('message') is-invalid @enderror" name="message" required placeholder="{{ gh_t('Message') }}">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-12 pt-1">
                            <button type="submit" class="submit-btn sc-contact-submit">
                                <i class="fa-regular fa-paper-plane me-2"></i>{{ gh_t('Send Message') }}
                            </button>
                        </div>
                    </form>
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
