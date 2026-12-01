@extends('backEnd.layouts.master')
@section('title', 'Edit Translations')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('languages.index') }}" class="btn btn-primary rounded-pill"><i class="fe-arrow-left me-1"></i> Back to Languages</a>
                </div>
                <h4 class="page-title">Translations: {{ $language->flag }} {{ $language->name }} (<code>{{ $language->code }}</code>)</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-6">
                            <input type="text" id="filterTranslationKey" class="form-control" placeholder="Filter translation keys or phrases...">
                        </div>
                        <div class="col-md-6 text-md-end mt-2 mt-md-0">
                            <span class="badge bg-soft-info text-info px-3 py-2">{{ count($merged) }} translation keys</span>
                        </div>
                    </div>

                    <form action="{{ route('languages.translations.update', $language->id) }}" method="POST">
                        @csrf
                        <div class="row p-3 mb-3 border rounded bg-light">
                            <div class="col-md-5 mb-2 mb-md-0">
                                <label class="form-label small fw-bold">Add Custom Key (Optional)</label>
                                <input type="text" name="new_key" class="form-control form-control-sm" placeholder="e.g. Free Shipping">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-bold">Translated Value</label>
                                <input type="text" name="new_value" class="form-control form-control-sm" placeholder="Translated text for {{ $language->name }}">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="translationsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 42%;">English Key / Default Phrase</th>
                                        <th>Translated Value ({{ $language->name }})</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($merged as $k => $val)
                                    <tr class="trans-row">
                                        <td><code class="text-dark">{{ $k }}</code></td>
                                        <td>
                                            <input type="text"
                                                   name="translations[{{ $k }}]"
                                                   value="{{ $val }}"
                                                   dir="{{ $language->direction }}"
                                                   class="form-control form-control-sm">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-success px-4"><i class="fe-save me-1"></i> Save All Translations</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
document.getElementById('filterTranslationKey')?.addEventListener('input', function() {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#translationsTable .trans-row').forEach(function(row) {
        var text = row.innerText.toLowerCase();
        var inputVal = (row.querySelector('input')?.value || '').toLowerCase();
        row.style.display = (text.indexOf(q) !== -1 || inputVal.indexOf(q) !== -1) ? '' : 'none';
    });
});
</script>
@endsection
