@extends('backEnd.layouts.master')
@section('title', 'Edit Language')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('languages.index') }}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage Languages</a>
                </div>
                <h4 class="page-title">Edit Language</h4>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('languages.update') }}" method="POST" class="row" data-parsley-validate="">
                        @csrf
                        <input type="hidden" name="id" value="{{ $edit_data->id }}">
                        <div class="col-sm-6 mb-3">
                            <label for="name" class="form-label">Language Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name', $edit_data->name) }}" required>
                            @error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="code" class="form-label">ISO Code *</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" id="code" value="{{ old('code', $edit_data->code) }}" required>
                            @error('code')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="flag" class="form-label">Flag Emoji</label>
                            <input type="text" class="form-control" name="flag" id="flag" value="{{ old('flag', $edit_data->flag) }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="direction" class="form-label">Text Direction *</label>
                            <select name="direction" id="direction" class="form-control form-select" required>
                                <option value="ltr" @selected(old('direction', $edit_data->direction) === 'ltr')>Left to Right (LTR)</option>
                                <option value="rtl" @selected(old('direction', $edit_data->direction) === 'rtl')>Right to Left (RTL)</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="d-block form-label">Set as Default Language</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="is_default" @if($edit_data->is_default) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="d-block form-label">Active Status</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="status" @if($edit_data->status) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success"><i class="fe-save me-1"></i> Update Language</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
