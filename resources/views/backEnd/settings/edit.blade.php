@extends('backEnd.layouts.master')
@section('title','General Setting Update')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd')}}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('settings.index')}}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage</a>
                </div>
                <h4 class="page-title">General Setting Update</h4>
            </div>
        </div>
    </div>
   <div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{route('settings.update')}}" method="POST" class="row" data-parsley-validate="" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$edit_data->id}}">
                    <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Store Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $edit_data->name }}" id="name" required="" placeholder="Enter site name">
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="white_logo" class="form-label">White Logo *</label>
                            <input type="file" class="form-control @error('white_logo') is-invalid @enderror" name="white_logo" id="white_logo">
                            <img src="{{asset($edit_data->white_logo)}}" class="edit-image mt-2" alt="">
                            @error('white_logo')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="dark_logo" class="form-label">Dark Logo *</label>
                            <input type="file" class="form-control @error('dark_logo') is-invalid @enderror" name="dark_logo" id="dark_logo">
                            <img src="{{asset($edit_data->dark_logo)}}" class="edit-image mt-2" style="background:#1e293b;padding:6px 10px;border-radius:6px;" alt="">
                            @error('dark_logo')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="favicon" class="form-label">Favicon Logo *</label>
                            <input type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon" id="favicon">
                            <img src="{{asset($edit_data->favicon)}}" class="edit-image mt-2" alt="">
                            @error('favicon')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 mt-2 mb-2">
                        <h5 class="border-bottom pb-2">Dynamic Theme Colors</h5>
                    </div>
                    @php
                        $colorFields = [
                            ['name' => 'primary_color', 'label' => 'Primary Accent Color', 'default' => '#fe5200'],
                            ['name' => 'secondary_color', 'label' => 'Secondary Accent Color', 'default' => '#0f172a'],
                            ['name' => 'header_color', 'label' => 'Header Background Color', 'default' => '#ffffff'],
                            ['name' => 'header_text_color', 'label' => 'Header Text Color', 'default' => '#0f172a'],
                            ['name' => 'button_color', 'label' => 'Button Background Color', 'default' => '#fe5200'],
                            ['name' => 'button_text_color', 'label' => 'Button Text Color', 'default' => '#ffffff'],
                            ['name' => 'footer_color', 'label' => 'Footer Background Color', 'default' => '#0f172a'],
                        ];
                    @endphp
                    @foreach($colorFields as $cf)
                    @php $cval = old($cf['name'], $edit_data->{$cf['name']} ?? $cf['default']) ?: $cf['default']; @endphp
                    <div class="col-sm-4 col-md-3 mb-3">
                        <label for="{{ $cf['name'] }}" class="form-label">{{ $cf['label'] }}</label>
                        <div class="input-group">
                            <input type="color" class="form-control form-control-color color-picker-input" data-target="#hex_{{ $cf['name'] }}" value="{{ $cval }}" title="Choose color">
                            <input type="text" id="hex_{{ $cf['name'] }}" name="{{ $cf['name'] }}" class="form-control color-hex-input" value="{{ $cval }}" pattern="^#[0-9A-Fa-f]{6}$" placeholder="Hex color (e.g. {{ $cf['default'] }})">
                        </div>
                    </div>
                    @endforeach

                    @include('backEnd.settings.partials.seo_and_custom_code', ['model' => $edit_data])

                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="status" class="d-block">Status</label>
                            <label class="switch">
                              <input type="checkbox" value="1" name="status" @if($edit_data->status==1) checked @endif>
                              <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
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
<script>
document.querySelectorAll('.color-picker-input').forEach(function(picker) {
    picker.addEventListener('input', function() {
        var target = document.querySelector(this.dataset.target);
        if (target) target.value = this.value;
    });
});
</script>
@endsection
