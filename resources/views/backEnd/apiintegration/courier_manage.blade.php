@extends('backEnd.layouts.master')
@section('title', 'Courier API')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
  <!-- Steadfast Courier -->
  <div class="row">
    <div class="col-12">
      <div class="page-title-box d-flex justify-content-between align-items-center">
        <h4 class="page-title">Steadfast Courier</h4>
        <button type="button" class="btn btn-sm btn-outline-primary js-test-courier" data-type="steadfast">
          <i class="fe-activity me-1"></i> Test Steadfast Connection
        </button>
      </div>
    </div>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <form action="{{route('courierapi.update')}}" method="POST" class="row" data-parsley-validate="" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{$steadfast->id}}">
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="sf_api_key" class="form-label">API key *</label>
                <input type="text" class="form-control @error('api_key') is-invalid @enderror" name="api_key" value="{{ $steadfast->api_key}}" id="sf_api_key" required="" placeholder="Enter Steadfast API key" />
                @error('api_key')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="sf_secret_key" class="form-label">Secret key *</label>
                <input type="text" class="form-control @error('secret_key') is-invalid @enderror" name="secret_key" value="{{ $steadfast->secret_key }}" id="sf_secret_key" required="" placeholder="Enter Steadfast secret key" />
                @error('secret_key')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="sf_url" class="form-label">API URL *</label>
                <input type="text" class="form-control @error('url') is-invalid @enderror" name="url" value="{{ $steadfast->url }}" id="sf_url" required="" placeholder="https://portal.packzy.com/api/v1/create_order" />
                <small class="text-muted">Active Endpoint: <code>https://portal.packzy.com/api/v1/create_order</code></small>
                @error('url')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>
            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="sf_status" class="d-block">Status</label>
                <label class="switch">
                  <input type="checkbox" id="sf_status" value="1" @if($steadfast->status==1)checked @endif name="status" />
                  <span class="slider round"></span>
                </label>
              </div>
            </div>
            <div>
              <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Save Steadfast</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Pathao Courier -->
  <div class="row mt-2">
    <div class="col-12">
      <div class="page-title-box d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h4 class="page-title">Pathao Courier</h4>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#pathaoTokenGenerator">
            <i class="fe-key me-1"></i> Generate Access Token
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary js-test-courier" data-type="pathao">
            <i class="fe-activity me-1"></i> Test Pathao Connection
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="collapse mb-3" id="pathaoTokenGenerator">
    <div class="card border border-info">
      <div class="card-body">
        <h5 class="card-title mb-2">Generate Fresh Pathao Bearer Token</h5>
        <p class="text-muted small mb-3">Enter your Pathao Merchant API credentials to automatically issue and save a fresh Bearer token.</p>
        <form id="pathaoTokenForm" class="row g-2">
          <input type="hidden" name="id" value="{{ $pathao->id }}">
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Base URL *</label>
            <input type="url" class="form-control" name="url" id="gen_pathao_url" value="{{ $pathao->url ?: 'https://api-hermes.pathao.com/aladdin' }}" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Client ID *</label>
            <input type="text" class="form-control" name="api_key" value="{{ $pathao->api_key }}" placeholder="Pathao Client ID" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Client Secret *</label>
            <input type="text" class="form-control" name="secret_key" value="{{ $pathao->secret_key }}" placeholder="Pathao Client Secret" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Merchant Email (Username) *</label>
            <input type="text" class="form-control" name="username" placeholder="merchant@email.com" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Merchant Password *</label>
            <input type="password" class="form-control" name="password" placeholder="Pathao password" required>
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-info w-100" id="btnGenPathaoToken"><i class="fe-refresh-cw me-1"></i> Issue &amp; Save Token</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <form action="{{route('courierapi.update')}}" method="POST" class="row" data-parsley-validate="" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $pathao->id }}">
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pt_url" class="form-label">Base URL *</label>
                <input type="text" class="form-control @error('url') is-invalid @enderror" name="url" value="{{ $pathao->url }}" id="pt_url" required="" placeholder="https://api-hermes.pathao.com/aladdin" />
                <small class="text-muted">Live: <code>https://api-hermes.pathao.com/aladdin</code> | Sandbox: <code>https://hermes-api.p-stageenv.xyz/aladdin</code></small>
                @error('url')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pt_token" class="form-label">Access Token (Bearer) *</label>
                <input type="text" class="form-control @error('token') is-invalid @enderror" name="token" value="{{ $pathao->token }}" id="pt_token" required="" placeholder="Enter Bearer access token" />
                @error('token')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pt_api_key" class="form-label">Client ID (Optional)</label>
                <input type="text" class="form-control" name="api_key" value="{{ $pathao->api_key }}" id="pt_api_key" placeholder="Client ID" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pt_secret_key" class="form-label">Client Secret (Optional)</label>
                <input type="text" class="form-control" name="secret_key" value="{{ $pathao->secret_key }}" id="pt_secret_key" placeholder="Client Secret" />
              </div>
            </div>
            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="pt_status" class="d-block">Status</label>
                <label class="switch">
                  <input type="checkbox" id="pt_status" value="1" @if($pathao->status==1)checked @endif name="status" />
                  <span class="slider round"></span>
                </label>
              </div>
            </div>
            <div>
              <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Save Pathao</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-validation.init.js"></script>
<script>
$(document).ready(function () {
    $(document).on('click', '.js-test-courier', function () {
        var type = $(this).data('type');
        var $btn = $(this);
        $btn.prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: "{{ route('courierapi.test') }}",
            data: { _token: "{{ csrf_token() }}", type: type },
            success: function (res) {
                toastr.success(res.message || 'Connected!');
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Connection check failed.';
                toastr.error(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#pathaoTokenForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btnGenPathaoToken');
        $btn.prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: "{{ route('courierapi.pathao_token') }}",
            data: $(this).serialize() + "&_token={{ csrf_token() }}",
            success: function (res) {
                if (res && res.token) {
                    $('#pt_token').val(res.token);
                    $('#pt_status').prop('checked', true);
                }
                toastr.success(res.message || 'Pathao token generated!');
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to issue token.';
                toastr.error(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });
});
</script>
@endsection
