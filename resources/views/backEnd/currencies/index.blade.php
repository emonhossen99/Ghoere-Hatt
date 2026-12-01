@extends('backEnd.layouts.master')
@section('title', 'Currencies Manage')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('currencies.create') }}" class="btn btn-primary rounded-pill"><i class="fe-plus me-1"></i> Add Currency</a>
                </div>
                <h4 class="page-title">Currencies &amp; Exchange Rates</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted small mb-3">Set any currency as <strong>Default</strong> for your country/market. Exchange rates multiply from stored base product prices (default rate = <code>1.000000</code>).</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Symbol</th>
                                    <th>Rate</th>
                                    <th>Format</th>
                                    <th>Default</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $value->name }}</strong></td>
                                    <td><code>{{ $value->code }}</code></td>
                                    <td><span class="badge bg-soft-primary text-primary">{{ $value->symbol }}</span></td>
                                    <td>{{ number_format((float) $value->exchange_rate, 6) }}</td>
                                    <td>{{ $value->position === 'left' ? $value->symbol . '100' : '100 ' . $value->symbol }} ({{ $value->decimals }} dec)</td>
                                    <td>
                                        @if($value->is_default)
                                            <span class="badge bg-soft-success text-success"><i class="fe-check-circle me-1"></i>Default</span>
                                        @else
                                            <form method="post" action="{{ route('currencies.default', $value->id) }}" class="d-inline">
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
                                            <a href="{{ route('currencies.edit', $value->id) }}" class="btn btn-xs btn-primary" title="Edit"><i class="fe-edit-1"></i></a>
                                            @if(!$value->is_default)
                                                @if($value->status)
                                                <form method="post" action="{{ route('currencies.inactive') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{ $value->id }}">
                                                    <button type="button" class="btn btn-xs btn-secondary change-confirm" title="Deactivate"><i class="fe-thumbs-down"></i></button>
                                                </form>
                                                @else
                                                <form method="post" action="{{ route('currencies.active') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{ $value->id }}">
                                                    <button type="button" class="btn btn-xs btn-success change-confirm" title="Activate"><i class="fe-thumbs-up"></i></button>
                                                </form>
                                                @endif
                                                <form method="post" action="{{ route('currencies.destroy') }}" class="d-inline">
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
