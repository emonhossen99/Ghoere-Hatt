@extends('backEnd.layouts.master')
@section('title', 'Landing Page Edit')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd')}}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right d-flex gap-2">
                    <a href="{{ route('campaign', $edit_data->slug) }}" target="_blank" class="btn btn-info rounded-pill"><i class="fe-eye me-1"></i> Preview</a>
                    <a href="{{route('campaign.index')}}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage</a>
                </div>
                <h4 class="page-title">Landing Page Edit</h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('campaign.update')}}" method="POST" data-parsley-validate="" enctype="multipart/form-data" name="editForm">
                        @csrf
                        <input type="hidden" value="{{$edit_data->id}}" name="hidden_id">
                        @include('backEnd.campaign._form', ['edit_data' => $edit_data])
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
<script src="{{asset('public/backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/libs/summernote/summernote-lite.min.js"></script>
@include('backEnd.campaign._form_scripts')
@endsection
