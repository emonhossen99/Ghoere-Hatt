@extends('backEnd.layouts.master')
@section('title', 'Languages Manage')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('languages.create') }}" class="btn btn-primary rounded-pill"><i class="fe-plus me-1"></i> Add Language</a>
                </div>
                <h4 class="page-title">Languages &amp; Translations</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted small mb-3">Set any language as <strong>Default</strong> to serve the entire store in that language for any country. Click <strong>Translations</strong> to customize any label or button text.</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>SL</th>
                                    <th>Language</th>
                                    <th>Code</th>
                                    <th>Direction</th>
                                    <th>Default</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $value->flag }} {{ $value->name }}</strong></td>
                                    <td><code>{{ $value->code }}</code></td>
                                    <td><span class="badge bg-soft-info text-info text-uppercase">{{ $value->direction }}</span></td>
                                    <td>
                                        @if($value->is_default)
                                            <span class="badge bg-soft-success text-success"><i class="fe-check-circle me-1"></i>Default</span>
                                        @else
                                            <form method="post" action="{{ route('languages.default', $value->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-outline-primary"><i class="fe-check-circle me-1"></i> Set Default</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->status)
                                            <span class="badge bg-soft-success text-success">Active</span>
                                        @else
                                            <span class="badge bg-soft-danger text-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="button-list d-inline-flex gap-1">
                                            <a href="{{ route('languages.translations', $value->id) }}" class="btn btn-xs btn-info text-white" title="Edit Translations">
                                                <i class="fe-globe me-1"></i> Translations
                                            </a>
                                            <a href="{{ route('languages.edit', $value->id) }}" class="btn btn-xs btn-primary" title="Edit">
                                                <i class="fe-edit-1"></i>
                                            </a>
                                            @if(!$value->is_default)
                                                @if($value->status)
                                                <form method="post" action="{{ route('languages.inactive') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{ $value->id }}">
                                                    <button type="button" class="btn btn-xs btn-secondary change-confirm" title="Deactivate"><i class="fe-thumbs-down"></i></button>
                                                </form>
                                                @else
                                                <form method="post" action="{{ route('languages.active') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{ $value->id }}">
                                                    <button type="button" class="btn btn-xs btn-success change-confirm" title="Activate"><i class="fe-thumbs-up"></i></button>
                                                </form>
                                                @endif
                                                <form method="post" action="{{ route('languages.destroy') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{ $value->id }}">
                                                    <button type="submit" class="btn btn-xs btn-danger delete-confirm" title="Delete"><i class="mdi mdi-close"></i></button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
