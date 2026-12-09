@extends('backEnd.layouts.master')
@section('title',$order_status->name.' Order')
@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('admin.order.create')}}" class="btn btn-danger rounded-pill"><i class="fe-shopping-cart"></i> Add New</a>
                </div>
                <h4 class="page-title">{{$order_status->name}} Order ({{$order_status->orders_count}})</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row order_page">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="sc-admin-toolbar">
                    <ul class="adm-action-bar">
                        <li><a data-bs-toggle="modal" data-bs-target="#asignUser" class="btn btn-sm rounded-pill btn-success"><i class="fe-user-check me-1"></i> Assign User</a></li>
                        <li><a data-bs-toggle="modal" data-bs-target="#changeStatus" class="btn btn-sm rounded-pill btn-primary"><i class="fe-refresh-cw me-1"></i> Change Status</a></li>
                        <li><a href="{{route('admin.order.bulk_destroy')}}" class="btn btn-sm rounded-pill btn-danger order_delete"><i class="fe-trash-2 me-1"></i> Delete Selected</a></li>
                        <li><a href="{{route('admin.order.order_print')}}" class="btn btn-sm rounded-pill btn-info multi_order_print"><i class="fe-printer me-1"></i> Print</a></li>
                        @if($steadfast)
                        <li><a href="{{route('admin.bulk_courier', 'steadfast')}}" class="btn btn-sm rounded-pill btn-warning multi_order_courier"><i class="fe-truck me-1"></i> Steadfast</a></li>
                        @endif
                        <li><a data-bs-toggle="modal" data-bs-target="#pathao" class="btn btn-sm rounded-pill btn-secondary"><i class="fe-truck me-1"></i> Pathao</a></li>
                    </ul>
                    <form class="adm-search-form">
                        <div class="form-group">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Search invoice or phone...">
                            <button class="btn btn-sm rounded-pill btn-primary px-3"><i class="fe-search me-1"></i> Search</button>
                        </div>
                    </form>
                </div>
                <div class="table-responsive ">
                <table id="datatable-buttons" class="table table-hover sc-pro-table w-100">
                    <thead>
                        <tr>
                            <th style="width:2%"><div class="form-check mb-0"><input type="checkbox" class="form-check-input checkall" value=""></div></th>
                            <th style="width:3%">SL</th>
                            <th style="width:10%">Action</th>
                            <th style="width:10%">Invoice</th>
                            <th style="width:12%">Date</th>
                            <th style="width:22%">Customer</th>
                            <th style="width:10%">Phone</th>
                            <th style="width:10%">Assigned</th>
                            <th style="width:10%">Amount</th>
                            <th style="width:11%">Status</th>
                        </tr>
                    </thead>
                
                
                    <tbody>
                        @forelse($show_data as $key=>$value)
                        @php
                            $stPill = match((int) $value->order_status) {
                                5 => 'status-pill-success',
                                6 => 'status-pill-danger',
                                1 => 'status-pill-pending',
                                default => 'status-pill-info',
                            };
                        @endphp
                        <tr>
                            <td><input type="checkbox" class="checkbox form-check-input" value="{{$value->id}}"></td>
                            <td class="text-muted">{{ $show_data->firstItem() ? $show_data->firstItem() + $key : $loop->iteration }}</td>
                            <td>
                                <div class="button-list adm-row-actions">   
                                    <a href="{{route('admin.order.invoice',['invoice_id'=>$value->invoice_id])}}" title="Invoice"><i class="fe-eye"></i></a>
                                    <a href="{{route('admin.order.process',['invoice_id'=>$value->invoice_id])}}" title="Process"><i class="fe-settings"></i></a>
                                    <a href="{{route('admin.order.edit',['invoice_id'=>$value->invoice_id])}}" title="Edit"><i class="fe-edit"></i></a>
                                    <form method="post" action="{{route('admin.order.destroy')}}" class="d-inline">        
                                        @csrf
                                    <input type="hidden" value="{{$value->id}}" name="id">
                                    <button type="submit" title="Delete" class="delete-confirm"><i class="fe-trash-2"></i></button></form>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-bold">#{{$value->invoice_id}}</span>
                                @if(in_array($value->id, $unseenOrderIds ?? [], true))
                                    <span class="badge bg-danger ms-1 sc-order-blink-sm">NEW</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold text-dark d-block">{{date('d M Y', strtotime($value->updated_at))}}</span>
                                <small class="text-muted">{{date('h:i a', strtotime($value->updated_at))}}</small>
                            </td>
                            <td>
                                <strong class="text-dark d-block">{{$value->shipping?$value->shipping->name:'Guest'}}</strong>
                                <small class="text-muted d-block text-truncate" style="max-width:210px;" title="{{$value->shipping?$value->shipping->address:''}}">{{$value->shipping?$value->shipping->address:''}}</small>
                            </td>
                            <td><a href="tel:{{$value->shipping?$value->shipping->phone:''}}" class="text-dark fw-medium text-decoration-none">{{$value->shipping?$value->shipping->phone:''}}</a></td>
                            <td>
                                @if($value->user)
                                    <span class="badge bg-soft-primary text-primary">{{ $value->user->name }}</span>
                                @else
                                    <span class="text-muted small">Unassigned</span>
                                @endif
                            </td>
                            <td><strong class="text-dark">{{ gh_price($value->amount, false) }}</strong></td>
                            <td>
                                <span class="status-pill {{ $stPill }}">{{$value->status?$value->status->name:'Pending'}}</span>
                                @if(!empty($value->courier_name))
                                    <small class="d-block text-muted mt-1" style="font-size:11px;">
                                        <i class="fe-truck me-1"></i>{{ $value->courier_name }}@if($value->tracking_code): {{ $value->tracking_code }}@endif
                                    </small>
                                @endif
                            </td>
                            
                        </tr>
                        @empty
                        <tr class="sc-empty-row">
                            <td colspan="10">
                                <div class="sc-empty-state">
                                    <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                    <h5 class="sc-empty-title">Data Not Found</h5>
                                    <p class="sc-empty-desc">No orders available in this section right now.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="adm-table-footer">
                    <span class="text-muted small">Showing {{ $show_data->firstItem() ?? 0 }} to {{ $show_data->lastItem() ?? 0 }} of {{ $show_data->total() }} entries</span>
                    {{ $show_data->links('pagination::bootstrap-4') }}
                </div>
            </div> <!-- end card body-->
           
        </div> <!-- end card -->
    </div><!-- end col-->
   </div>
</div>
<!-- Assign User End -->
<div class="modal fade" id="asignUser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assign User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.assign')}}" id="order_assign">
      <div class="modal-body">
        <div class="form-group">
            <select name="user_id" id="user_id" class="form-control">
                <option value="">Select..</option>
                @foreach($users as $key=>$value)
                <option value="{{$value->id}}">{{$value->name}}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fe-x me-1"></i> Close</button>
        <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Assign User End-->

<!-- Assign User End -->
<div class="modal fade" id="changeStatus" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Change Order Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.status')}}" id="order_status_form">
      <div class="modal-body">
        <div class="form-group">
            <select name="order_status" id="order_status" class="form-control">
                <option value="">Select..</option>
                @foreach($orderstatus as $key=>$value)
                <option value="{{$value->id}}">{{$value->name}}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fe-x me-1"></i> Close</button>
        <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Assign User End-->
<!-- pathao coureir start -->
<div class="modal fade" id="pathao" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pathao Courier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.pathao')}}" method="POST" id="order_sendto_pathao">
        @csrf
      <div class="modal-body">
        @if(!isset($pathao_info) || !$pathao_info)
            <div class="alert alert-warning mb-3">
                <strong>Pathao is currently disabled.</strong> Enable and configure it in <a href="{{ route('courierapi.manage') }}">Courier API Settings</a>.
            </div>
        @elseif(!empty($pathao_error))
            <div class="alert alert-danger mb-3">
                <strong>Pathao API Notice:</strong> {{ $pathao_error }}
            </div>
        @endif
        <div class="form-group">
            <label for="pathaostore" class="form-label">Store <span class="text-danger">*</span></label>
           <select name="pathaostore" id="pathaostore" class="pathaostore form-control" required>
             <option value="">Select Store...</option>
             @if(isset($pathaostore['data']['data']))
             @foreach($pathaostore['data']['data'] as $key=>$store)
             <option value="{{$store['store_id']}}">{{$store['store_name']}}</option>
             @endforeach
             @endif
           </select>
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="pathaocity" class="form-label">City <small class="text-muted">(Optional if full address includes city)</small></label>
           <select name="pathaocity" id="pathaocity" class="chosen-select pathaocity form-control" style="width:100%" >
             <option value="">Select City...</option>
             @if(isset($pathaocities['data']['data']))
             @foreach($pathaocities['data']['data'] as $key=>$city)
             <option value="{{$city['city_id']}}">{{$city['city_name']}}</option>
             @endforeach
             @endif
           </select>
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="" class="form-label">Zone</label>
             <select name="pathaozone" id="pathaozone" class="pathaozone chosen-select form-control  {{ $errors->has('pathaozone') ? ' is-invalid' : '' }}" value="{{ old('pathaozone') }}"  style="width:100%">
            </select>
             @if ($errors->has('pathaozone'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaozone') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="" class="form-label">Area</label>
             <select name="pathaoarea" id="pathaoarea" class="pathaoarea chosen-select form-control  {{ $errors->has('pathaoarea') ? ' is-invalid' : '' }}" value="{{ old('pathaoarea') }}"  style="width:100%">
            </select>
             @if ($errors->has('pathaoarea'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaoarea') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fe-x me-1"></i> Close</button>
        <button type="submit" class="btn btn-success"><i class="fe-check-circle me-1"></i> Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- pathao courier  End-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $(".checkall").on('change',function(){
      $(".checkbox").prop('checked',$(this).is(":checked"));
    });

    // order assign
    $(document).on('submit', 'form#order_assign', function(e){
        e.preventDefault();
        var url = $(this).attr('action');
        var method = $(this).attr('method');
        let user_id=$(document).find('select#user_id').val();
    
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids=order.get();
        
        if(order_ids.length ==0){
            toastr.error('Please Select An Order First !');
            return ;
        }
        
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', user_id, order_ids},
           success:function(res){
               if(res.status=='success'){
                toastr.success(res.message);
                window.location.reload();
                
            }else{
                toastr.error('Failed something wrong');
            }
           }
        });
    
    });

    // order status change 
    $(document).on('submit', 'form#order_status_form', function(e){
        e.preventDefault();
        var url = $(this).attr('action');
        var method = $(this).attr('method');
        let order_status=$(document).find('select#order_status').val();
    
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids=order.get();
        
        if(order_ids.length ==0){
            toastr.error('Please Select An Order First !');
            return ;
        }
        
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', order_status, order_ids},
           success:function(res){
               if(res.status=='success'){
                toastr.success(res.message);
                window.location.reload();
                
            }else{
                toastr.error('Failed something wrong');
            }
           }
        });
    
    });
    // order delete
    $(document).on('click', '.order_delete', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids=order.get();
        
        if(order_ids.length ==0){
            toastr.error('Please Select An Order First !');
            return ;
        }
        
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', order_ids},
           success:function(res){
               if(res.status=='success'){
                toastr.success(res.message);
                window.location.reload();
                
            }else{
                toastr.error('Failed something wrong');
            }
           }
        });
    
    });
    
    // multiple print
    $(document).on('click', '.multi_order_print', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids=order.get();
        
        if(order_ids.length ==0){
            toastr.error('Please Select Atleast One Order!');
            return ;
        }
        $.ajax({
           type:'GET',
           url,
           data:{order_ids},
           success:function(res){
               if(res.status=='success'){
                   console.log(res.items, res.info);                          
                   var myWindow = window.open("", "_blank");                   
                   myWindow.document.write(res.view);
            }else{
                toastr.error('Failed something wrong');
            }
           }
        });
    });
    // multiple courier (Steadfast)
    $(document).on('click', '.multi_order_courier', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order_ids = $('input.checkbox:checked').map(function(){
          return $(this).val();
        }).get();

        if(order_ids.length == 0){
            toastr.error('Please Select An Order First !');
            return;
        }

        $.ajax({
           type: 'POST',
           url: url,
           data: {_token: '{{ csrf_token() }}', order_ids: order_ids},
           success: function(res){
               if(res && res.status == 'success'){
                    toastr.success(res.message);
                    window.location.reload();
               } else {
                    toastr.error((res && res.message) ? res.message : 'Courier placement failed');
               }
           },
           error: function(xhr){
               var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Steadfast courier request failed.';
               toastr.error(msg);
           }
        });
    });

    // send selected orders to Pathao
    $(document).on('submit', 'form#order_sendto_pathao', function(e){
        e.preventDefault();
        var url = $(this).attr('action');
        var order_ids = $('input.checkbox:checked').map(function(){
          return $(this).val();
        }).get();

        if(order_ids.length == 0){
            toastr.error('Please select at least one order first!');
            return;
        }

        var pathaostore = $('#pathaostore').val();
        if(!pathaostore){
            toastr.error('Please select a Pathao store!');
            return;
        }

        $.ajax({
           type: 'POST',
           url: url,
           data: {
               _token: '{{ csrf_token() }}',
               order_ids: order_ids,
               pathaostore: pathaostore,
               pathaocity: $('#pathaocity').val(),
               pathaozone: $('#pathaozone').val(),
               pathaoarea: $('#pathaoarea').val()
           },
           success: function(res){
               if(res && res.status == 'success'){
                   toastr.success(res.message);
                   window.location.reload();
               } else {
                   toastr.error((res && res.message) ? res.message : 'Pathao order failed.');
               }
           },
           error: function(xhr){
               var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Pathao courier request failed.';
               toastr.error(msg);
           }
        });
    });
})
</script>
@endsection