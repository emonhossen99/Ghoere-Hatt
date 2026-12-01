@php
    $isEdit = isset($model) && $model;
    $showSupport = old('show_support_widget', $isEdit ? ($model->show_support_widget ?? 1) : 1);
    $showWhatsapp = old('show_whatsapp', $isEdit ? ($model->show_whatsapp ?? 1) : 1);
    $showMessenger = old('show_messenger', $isEdit ? ($model->show_messenger ?? 1) : 1);
    $showCall = old('show_call', $isEdit ? ($model->show_call ?? 1) : 1);
@endphp

<div class="col-12 mt-3 mb-2">
    <h5 class="border-bottom pb-2">Floating Support / Message Widget &amp; Show/Hide Controls</h5>
    <p class="text-muted small mb-2">Control the floating message toggle button and customize or show/hide WhatsApp, Messenger, and Call buttons individually.</p>
</div>

<div class="col-12 mb-3">
    <div class="p-3 border rounded bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <strong>Master Toggle: Floating Message Widget</strong>
            <div class="text-muted small">Turn OFF to hide the entire floating message button and all popup channels on the storefront.</div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" value="1" name="show_support_widget" @if($showSupport) checked @endif>
            <span class="slider round"></span>
        </label>
    </div>
</div>

<!-- WhatsApp Controls -->
<div class="col-sm-4 mb-3">
    <div class="card border h-100 mb-0">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <strong class="text-success"><i class="fab fa-whatsapp me-1"></i> WhatsApp Button</strong>
                <label class="switch mb-0">
                    <input type="checkbox" value="1" name="show_whatsapp" @if($showWhatsapp) checked @endif>
                    <span class="slider round"></span>
                </label>
            </div>
            <div class="mb-2">
                <label for="whatsapp_number" class="form-label small mb-1">WhatsApp Number</label>
                <input type="text" class="form-control form-control-sm" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $model->whatsapp_number ?? '') }}" placeholder="01XXXXXXXXX (defaults to Hotline)">
            </div>
            <div>
                <label for="whatsapp_label" class="form-label small mb-1">Button Label</label>
                <input type="text" class="form-control form-control-sm" name="whatsapp_label" id="whatsapp_label" value="{{ old('whatsapp_label', $model->whatsapp_label ?? 'WhatsApp') }}" placeholder="WhatsApp">
            </div>
        </div>
    </div>
</div>

<!-- Messenger Controls -->
<div class="col-sm-4 mb-3">
    <div class="card border h-100 mb-0">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <strong class="text-primary"><i class="fab fa-facebook-messenger me-1"></i> Messenger Button</strong>
                <label class="switch mb-0">
                    <input type="checkbox" value="1" name="show_messenger" @if($showMessenger) checked @endif>
                    <span class="slider round"></span>
                </label>
            </div>
            <div class="mb-2">
                <label for="messenger_link" class="form-label small mb-1">Messenger Link / Page Username</label>
                <input type="text" class="form-control form-control-sm" name="messenger_link" id="messenger_link" value="{{ old('messenger_link', $model->messenger_link ?? '') }}" placeholder="https://m.me/yourpage or page username">
            </div>
            <div>
                <label for="messenger_label" class="form-label small mb-1">Button Label</label>
                <input type="text" class="form-control form-control-sm" name="messenger_label" id="messenger_label" value="{{ old('messenger_label', $model->messenger_label ?? 'Messenger') }}" placeholder="Messenger">
            </div>
        </div>
    </div>
</div>

<!-- Call Controls -->
<div class="col-sm-4 mb-3">
    <div class="card border h-100 mb-0">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <strong class="text-warning"><i class="fa fa-phone me-1"></i> Call Button</strong>
                <label class="switch mb-0">
                    <input type="checkbox" value="1" name="show_call" @if($showCall) checked @endif>
                    <span class="slider round"></span>
                </label>
            </div>
            <div class="mb-2">
                <label for="call_number" class="form-label small mb-1">Call Phone Number</label>
                <input type="text" class="form-control form-control-sm" name="call_number" id="call_number" value="{{ old('call_number', $model->call_number ?? '') }}" placeholder="01XXXXXXXXX (defaults to Hotline)">
            </div>
            <div>
                <label for="call_label" class="form-label small mb-1">Button Label</label>
                <input type="text" class="form-control form-control-sm" name="call_label" id="call_label" value="{{ old('call_label', $model->call_label ?? '') }}" placeholder="Defaults to phone number">
            </div>
        </div>
    </div>
</div>
