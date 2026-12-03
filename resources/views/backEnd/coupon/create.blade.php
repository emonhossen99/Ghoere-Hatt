@extends('backEnd.layouts.master')
@section('title','Coupon Create')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('coupons.index')}}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage</a>
                </div>
                <h4 class="page-title">Coupon Create</h4>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('coupons.store')}}" method="POST" class="row" data-parsley-validate="">
                        @csrf
                        @include('backEnd.coupon._form', ['coupon' => null])
                        <div>
                            <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-validation.init.js"></script>
@endsection
