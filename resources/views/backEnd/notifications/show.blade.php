@extends('backEnd.layouts.master')
@section('title', 'Notification Details')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right d-flex gap-2">
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-light rounded-pill px-3 border">
                        <i class="fe-arrow-left me-1"></i> All Notifications
                    </a>
                </div>
                <h4 class="page-title">Notification Details</h4>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <span class="badge bg-soft-info text-info text-uppercase mb-2">{{ $notification->type }}</span>
                            <h4 class="mb-1 text-dark fw-bold">{{ $notification->title }}</h4>
                            <small class="text-muted">
                                <i class="fe-clock me-1"></i> {{ $notification->created_at->format('d M Y, h:i A') }}
                                ({{ $notification->created_at->diffForHumans() }})
                            </small>
                        </div>
                        <span class="status-pill {{ $notification->is_read ? 'status-pill-success' : 'status-pill-pending' }}">
                            {{ $notification->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </div>

                    <div class="p-3 bg-light rounded border mb-4">
                        <p class="mb-0 fs-5 text-dark">{{ $notification->message ?: 'No additional message provided.' }}</p>
                    </div>

                    @if($order)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <h5 class="mb-0 fw-bold"><i class="fe-shopping-bag me-1 text-primary"></i> Related Order #{{ $order->invoice_id }}</h5>
                            <span class="status-pill status-pill-info">{{ $order->status?->name ?? 'Pending' }}</span>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Customer</small>
                                <strong>{{ $order->shipping?->name ?? $order->customer?->name ?? 'Guest' }}</strong>
                                <div class="small text-muted">{{ $order->shipping?->phone ?? $order->customer?->phone ?? '' }}</div>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Order Amount</small>
                                <strong class="text-primary fs-5">{{ gh_price($order->amount, false) }}</strong>
                                <div class="small text-muted">Payment: {{ $order->payment?->payment_method ?? 'N/A' }}</div>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Shipping Address</small>
                                <span class="small text-dark">{{ $order->shipping?->address ?? 'N/A' }}</span>
                            </div>
                        </div>

                        @if($order->orderdetails && $order->orderdetails->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderdetails as $detail)
                                    <tr>
                                        <td>{{ $detail->product_name }}</td>
                                        <td class="text-center">{{ $detail->qty }}</td>
                                        <td class="text-end">{{ gh_price($detail->sale_price * $detail->qty, false) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.order.invoice', ['invoice_id' => $order->invoice_id]) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                <i class="fe-file-text me-1"></i> Open Full Invoice
                            </a>
                            <a href="{{ route('admin.order.process', ['invoice_id' => $order->invoice_id]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                <i class="fe-settings me-1"></i> Process Order
                            </a>
                        </div>
                    </div>
                    @elseif($notification->action_url)
                    <a href="{{ url($notification->action_url) }}" class="btn btn-primary rounded-pill px-4">
                        <i class="fe-external-link me-1"></i> Open Target Page
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Notification Actions</h5>
                    <div class="d-grid gap-2">
                        @if($notification->is_read)
                        <form action="{{ route('admin.notifications.unread', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100 rounded-pill">
                                <i class="fe-eye-off me-1"></i> Mark as Unread
                            </button>
                        </form>
                        @else
                        <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 rounded-pill">
                                <i class="fe-check me-1"></i> Mark as Read
                            </button>
                        </form>
                        @endif

                        <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill delete-confirm">
                                <i class="fe-trash-2 me-1"></i> Delete Notification
                            </button>
                        </form>
                    </div>

                    <hr />
                    <div class="small text-muted">
                        <div class="d-flex justify-content-between py-1">
                            <span>Notification ID:</span>
                            <strong class="text-dark">#{{ $notification->id }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span>Read At:</span>
                            <strong class="text-dark">{{ $notification->read_at ? $notification->read_at->format('d M Y, h:i A') : 'Unread' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection