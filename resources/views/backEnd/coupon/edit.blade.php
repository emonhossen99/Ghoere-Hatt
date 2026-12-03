@extends('backEnd.layouts.master')
@section('title','Coupon Edit')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('coupons.index')}}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage</a>
                </div>
                <h4 class="page-title">Coupon Edit</h4>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('coupons.update')}}" method="POST" class="row" data-parsley-validate="">
                        @csrf
                        <input type="hidden" name="id" value="{{ $edit_data->id }}">
                        @include('backEnd.coupon._form', ['coupon' => $edit_data])
                        <div>
                            <button type="submit" class="btn btn-success"><i class="fe-save me-1"></i> Update</button>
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
