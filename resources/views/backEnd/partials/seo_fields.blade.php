<div class="col-12 mt-3 mb-2">
    <h5 class="border-bottom pb-2">SEO &amp; Meta Settings</h5>
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_title" class="form-label">Meta Title</label>
    <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" id="meta_title" value="{{ old('meta_title', $model->meta_title ?? '') }}" placeholder="SEO title (defaults to item name if empty)" />
    @error('meta_title')
    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_image" class="form-label">Meta / OG Share Image (Optional)</label>
    <input type="file" class="form-control @error('meta_image') is-invalid @enderror" name="meta_image" id="meta_image" accept="image/*" />
    @if(!empty($model?->meta_image))
    <div class="mt-2">
        <img src="{{ asset($model->meta_image) }}" class="edit-image border" alt="Meta Image" />
    </div>
    @endif
    @error('meta_image')
    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_keywords" class="form-label">Meta Keywords</label>
    <textarea name="meta_keywords" id="meta_keywords" rows="2" class="form-control @error('meta_keywords') is-invalid @enderror" placeholder="keyword1, keyword2, keyword3">{{ old('meta_keywords', $model->meta_keywords ?? '') }}</textarea>
    @error('meta_keywords')
    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_description" class="form-label">Meta Description</label>
    <textarea name="meta_description" id="meta_description" rows="2" class="form-control @error('meta_description') is-invalid @enderror" placeholder="Short SEO summary (150-160 characters recommended)">{{ old('meta_description', $model->meta_description ?? '') }}</textarea>
    @error('meta_description')
    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>
