<div class="col-sm-6 mb-3">
    <label for="code" class="form-label">Coupon Code *</label>
    <input type="text" class="form-control text-uppercase @error('code') is-invalid @enderror" name="code" id="code" value="{{ old('code', $coupon->code ?? '') }}" required placeholder="e.g. SAVE50">
    @error('code')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-6 mb-3">
    <label for="type" class="form-label">Discount Type *</label>
    @php $selectedType = old('type', $coupon->type ?? 'fixed'); @endphp
    <select name="type" id="type" class="form-control form-select @error('type') is-invalid @enderror" required>
        <option value="fixed" @selected($selectedType === 'fixed')>Fixed Amount</option>
        <option value="percent" @selected($selectedType === 'percent')>Percentage (%)</option>
    </select>
    @error('type')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="amount" class="form-label">Discount Value *</label>
    <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" id="amount" value="{{ old('amount', $coupon->amount ?? '') }}" required placeholder="e.g. 50">
    @error('amount')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="min_order" class="form-label">Minimum Order</label>
    <input type="number" step="0.01" min="0" class="form-control @error('min_order') is-invalid @enderror" name="min_order" id="min_order" value="{{ old('min_order', $coupon->min_order ?? 0) }}" placeholder="0">
    @error('min_order')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="max_discount" class="form-label">Max Discount (for %)</label>
    <input type="number" step="0.01" min="0" class="form-control @error('max_discount') is-invalid @enderror" name="max_discount" id="max_discount" value="{{ old('max_discount', $coupon->max_discount ?? '') }}" placeholder="Optional">
    @error('max_discount')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="usage_limit" class="form-label">Usage Limit</label>
    <input type="number" min="1" class="form-control @error('usage_limit') is-invalid @enderror" name="usage_limit" id="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}" placeholder="Unlimited">
    @error('usage_limit')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="expires_at" class="form-label">Expiry Date</label>
    <input type="date" class="form-control @error('expires_at') is-invalid @enderror" name="expires_at" id="expires_at" value="{{ old('expires_at', isset($coupon->expires_at) ? $coupon->expires_at->format('Y-m-d') : '') }}">
    @error('expires_at')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="col-sm-4 mb-3">
    <label for="status" class="d-block form-label">Status</label>
    <label class="switch">
        <input type="checkbox" value="1" name="status" @checked(old('status', $coupon->status ?? 1))>
        <span class="slider round"></span>
    </label>
</div>
