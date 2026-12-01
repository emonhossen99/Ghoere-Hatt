@extends('frontEnd.layouts.master')
@section('title', 'Order Note')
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
                        <h5><i class="fa-solid fa-note-sticky text-primary"></i> Order Note [{{ gh_t('Invoice') }} #{{ $order->invoice_id }}]</h5>
                        <a href="{{ route('customer.orders') }}" class="sc-auth-link"><i class="fa-solid fa-arrow-left"></i> {{ gh_t('Back to Orders') }}</a>
                    </div>
                    <div class="sc-panel-card-body">
                        <div class="p-3 bg-light border rounded">
                            {{ $order->admin_note }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
