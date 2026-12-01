@extends('backEnd.layouts.master')
@section('title', 'Edit Currency')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('currencies.index') }}" class="btn btn-primary rounded-pill"><i class="fe-list me-1"></i> Manage Currencies</a>
                </div>
                <h4 class="page-title">Edit Currency</h4>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('currencies.update') }}" method="POST" class="row" data-parsley-validate="">
                        @csrf
                        <input type="hidden" name="id" value="{{ $edit_data->id }}">
                        <div class="col-sm-6 mb-3">
                            <label for="name" class="form-label">Currency Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name', $edit_data->name) }}" required>
                            @error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="code" class="form-label">ISO Code *</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" id="code" value="{{ old('code', $edit_data->code) }}" required>
                            @error('code')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="symbol" class="form-label">Symbol *</label>
                            <input type="text" class="form-control @error('symbol') is-invalid @enderror" name="symbol" id="symbol" value="{{ old('symbol', $edit_data->symbol) }}" required>
                            @error('symbol')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="exchange_rate" class="form-label">Exchange Rate *</label>
                            <input type="number" step="0.000001" min="0.000001" class="form-control @error('exchange_rate') is-invalid @enderror" name="exchange_rate" id="exchange_rate" value="{{ old('exchange_rate', $edit_data->exchange_rate) }}" required>
                            @error('exchange_rate')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="decimals" class="form-label">Decimals *</label>
                            <input type="number" min="0" max="4" class="form-control" name="decimals" id="decimals" value="{{ old('decimals', $edit_data->decimals) }}" required>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label for="position" class="form-label">Symbol Position *</label>
                            <select name="position" id="position" class="form-control form-select" required>
                                <option value="left" @selected(old('position', $edit_data->position) === 'left')>Left</option>
                                <option value="right" @selected(old('position', $edit_data->position) === 'right')>Right</option>
                            </select>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label class="d-block form-label">Set as Default</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="is_default" @if($edit_data->is_default) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <label class="d-block form-label">Active Status</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="status" @if($edit_data->status) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success"><i class="fe-save me-1"></i> Update Currency</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
