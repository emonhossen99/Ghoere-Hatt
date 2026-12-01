@extends('backEnd.layouts.master')
@section('title', 'Add Language')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('languages.index') }}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage Languages</a>
                </div>
                <h4 class="page-title">Add New Language</h4>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('languages.store') }}" method="POST" class="row" data-parsley-validate="">
                        @csrf
                        <div class="col-sm-6 mb-3">
                            <label for="name" class="form-label">Language Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. French (Français)">
                            @error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="code" class="form-label">ISO Code *</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" id="code" value="{{ old('code') }}" required placeholder="e.g. fr, es, de, hi">
                            @error('code')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="flag" class="form-label">Flag Emoji (Optional)</label>
                            <input type="text" class="form-control" name="flag" id="flag" value="{{ old('flag') }}" placeholder="e.g. 🇫🇷">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="direction" class="form-label">Text Direction *</label>
                            <select name="direction" id="direction" class="form-control form-select" required>
                                <option value="ltr" @selected(old('direction', 'ltr') === 'ltr')>Left to Right (LTR)</option>
                                <option value="rtl" @selected(old('direction') === 'rtl')>Right to Left (RTL - Arabic, Urdu, Hebrew)</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="d-block form-label">Set as Default Language</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="is_default" @if(old('is_default')) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="d-block form-label">Active Status</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="status" checked>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Save Language</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
