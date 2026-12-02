@extends('backEnd.layouts.master')
@section('title', 'All Notifications')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right d-flex gap-2">
                    @if($unreadCount > 0)
                    <form action="{{ route('admin.notifications.mark_all_read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary rounded-pill px-3">
                            <i class="fe-check-circle me-1"></i> Mark All Read ({{ $unreadCount }})
                        </button>
                    </form>
                    @endif
                </div>
                <h4 class="page-title">Notifications ({{ $totalCount }})</h4>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <a href="{{ route('admin.notifications.index', ['status' => 'all']) }}" class="text-decoration-none">
                <div class="mini-stat-pill {{ $status === 'all' ? 'border-primary' : '' }}">
                    <div>
                        <small class="text-muted d-block">All Notifications</small>
                        <strong class="fs-4 text-dark">{{ $totalCount }}</strong>
                    </div>
                    <div class="kpi-icon-badge kpi-bg-indigo" style="width:42px;height:42px;font-size:18px;">
                        <i class="fe-bell"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.notifications.index', ['status' => 'unread']) }}" class="text-decoration-none">
                <div class="mini-stat-pill {{ $status === 'unread' ? 'border-warning' : '' }}">
                    <div>
                        <small class="text-muted d-block">Unread</small>
                        <strong class="fs-4 text-warning">{{ $unreadCount }}</strong>
                    </div>
                    <div class="kpi-icon-badge kpi-bg-orange" style="width:42px;height:42px;font-size:18px;">
                        <i class="fe-mail"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.notifications.index', ['status' => 'read']) }}" class="text-decoration-none">
                <div class="mini-stat-pill {{ $status === 'read' ? 'border-success' : '' }}">
                    <div>
                        <small class="text-muted d-block">Read</small>
                        <strong class="fs-4 text-success">{{ $readCount }}</strong>
                    </div>
                    <div class="kpi-icon-badge kpi-bg-emerald" style="width:42px;height:42px;font-size:18px;">
                        <i class="fe-check-square"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="sc-admin-toolbar">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.notifications.index', ['status' => 'all', 'keyword' => $keyword]) }}" class="btn {{ $status === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">All</a>
                                <a href="{{ route('admin.notifications.index', ['status' => 'unread', 'keyword' => $keyword]) }}" class="btn {{ $status === 'unread' ? 'btn-dark' : 'btn-outline-secondary' }}">Unread</a>
                                <a href="{{ route('admin.notifications.index', ['status' => 'read', 'keyword' => $keyword]) }}" class="btn {{ $status === 'read' ? 'btn-dark' : 'btn-outline-secondary' }}">Read</a>
                            </div>

                            <ul class="adm-action-bar ms-md-2">
                                <li><button type="button" class="btn btn-sm rounded-pill btn-success js-notif-bulk" data-action="read"><i class="fe-check me-1"></i> Mark Read</button></li>
                                <li><button type="button" class="btn btn-sm rounded-pill btn-warning js-notif-bulk" data-action="unread"><i class="fe-eye-off me-1"></i> Mark Unread</button></li>
                                <li><button type="button" class="btn btn-sm rounded-pill btn-danger js-notif-bulk" data-action="delete"><i class="fe-trash-2 me-1"></i> Delete Selected</button></li>
                            </ul>
                        </div>

                        <form class="adm-search-form" method="GET" action="{{ route('admin.notifications.index') }}">
                            <input type="hidden" name="status" value="{{ $status }}" />
                            <div class="form-group">
                                <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Search notifications..." />
                                <button class="btn btn-sm rounded-pill btn-primary px-3"><i class="fe-search me-1"></i> Search</button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover sc-pro-table w-100">
                            <thead>
                                <tr>
                                    <th style="width:3%"><input type="checkbox" class="form-check-input checkall" /></th>
                                    <th style="width:5%">SL</th>
                                    <th style="width:45%">Notification</th>
                                    <th style="width:12%">Type</th>
                                    <th style="width:12%">Status</th>
                                    <th style="width:13%">Received</th>
                                    <th style="width:10%" class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($notifications as $key => $item)
                                <tr class="{{ !$item->is_read ? 'table-active' : '' }}">
                                    <td><input type="checkbox" class="form-check-input checkbox" value="{{ $item->id }}" /></td>
                                    <td class="text-muted">{{ $notifications->firstItem() + $key }}</td>
                                    <td>
                                        <a href="{{ route('admin.notifications.show', $item->id) }}" class="text-decoration-none d-block">
                                            <div class="d-flex align-items-start gap-2">
                                                @if(!$item->is_read)
                                                <span class="badge bg-primary rounded-circle p-1 mt-1" title="Unread" style="width:8px;height:8px;"></span>
                                                @else
                                                <span class="badge bg-secondary bg-opacity-25 rounded-circle p-1 mt-1" title="Read" style="width:8px;height:8px;"></span>
                                                @endif
                                                <div>
                                                    <strong class="text-dark d-block {{ !$item->is_read ? 'fw-bold' : 'fw-semibold' }}">{{ $item->title }}</strong>
                                                    <small class="text-muted">{{ Str::limit($item->message, 95) }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                    <td><span class="badge bg-soft-info text-info text-uppercase">{{ $item->type }}</span></td>
                                    <td>
                                        @if(!$item->is_read)
                                            <span class="status-pill status-pill-pending">Unread</span>
                                        @else
                                            <span class="status-pill status-pill-success">Read</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="d-block text-dark">{{ $item->created_at->format('d M Y') }}</span>
                                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('admin.notifications.show', $item->id) }}" class="btn btn-xs btn-soft-primary" title="View Details"><i class="fe-eye"></i></a>
                                            @if(!$item->is_read)
                                            <form action="{{ route('admin.notifications.read', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-soft-success" title="Mark as Read"><i class="fe-check"></i></button>
                                            </form>
                                            @else
                                            <form action="{{ route('admin.notifications.unread', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-soft-warning" title="Mark as Unread"><i class="fe-rotate-ccw"></i></button>
                                            </form>
                                            @endif
                                            <form action="{{ route('admin.notifications.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-soft-danger delete-confirm" title="Delete"><i class="fe-trash-2"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr class="sc-empty-row">
                                    <td colspan="7">
                                        <div class="sc-empty-state">
                                            <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                            <h5 class="sc-empty-title">Data Not Found</h5>
                                            <p class="sc-empty-desc">No notifications found matching your filter.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="adm-table-footer">
                        <span class="text-muted small">Showing {{ $notifications->firstItem() ?? 0 }} to {{ $notifications->lastItem() ?? 0 }} of {{ $notifications->total() }} entries</span>
                        {{ $notifications->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function () {
    $(".checkall").on("change", function () {
        $(".checkbox").prop("checked", $(this).is(":checked"));
    });

    $(".js-notif-bulk").on("click", function () {
        var action = $(this).data("action");
        var ids = $(".checkbox:checked").map(function () { return $(this).val(); }).get();
        if (!ids.length) {
            toastr.error("Please select at least one notification first.");
            return;
        }
        if (action === "delete" && !confirm("Delete selected notifications?")) {
            return;
        }
        $.ajax({
            type: "POST",
            url: "{{ route('admin.notifications.bulk') }}",
            data: { _token: "{{ csrf_token() }}", ids: ids, action: action },
            success: function (res) {
                if (res && res.status === "success") {
                    toastr.success(res.message);
                    window.location.reload();
                } else {
                    toastr.error(res && res.message ? res.message : "Failed to apply action");
                }
            },
            error: function () {
                toastr.error("Request failed.");
            }
        });
    });
});
</script>
@endsection