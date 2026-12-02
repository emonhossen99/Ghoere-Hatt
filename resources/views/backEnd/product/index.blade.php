@extends('backEnd.layouts.master')
@section('title','Product Manage')
@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('products.create')}}" class="btn btn-primary rounded-pill px-3"><i class="fe-plus me-1"></i> Add Now</a>
                </div>
                <h4 class="page-title">Product Manage ({{ $data->total() }})</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="sc-admin-toolbar">
                    <ul class="adm-action-bar">
                        <li><a href="{{route('products.update_deals',['status'=>1])}}" class="btn btn-sm rounded-pill btn-success hotdeal_update"><i class="fe-zap me-1"></i> Add Hot Deal</a></li>
                        <li><a href="{{route('products.update_deals',['status'=>0])}}" class="btn btn-sm rounded-pill btn-outline-danger hotdeal_update"><i class="fe-thumbs-down me-1"></i> Remove Deal</a></li>
                        <li><a href="{{route('products.update_status',['status'=>1])}}" class="btn btn-sm rounded-pill btn-primary update_status"><i class="fe-check me-1"></i> Active</a></li>
                        <li><a href="{{route('products.update_status',['status'=>0])}}" class="btn btn-sm rounded-pill btn-warning update_status"><i class="fe-pause me-1"></i> Inactive</a></li>
                    </ul>
                    <form class="adm-search-form">
                        <div class="form-group">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Search product name or code...">
                            <button class="btn btn-sm rounded-pill btn-primary px-3"><i class="fe-search me-1"></i> Search</button>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover sc-pro-table nowrap w-100">
                    <thead>
                        <tr>
                            <th style="width:2%"><div class="form-check mb-0"><input type="checkbox" class="form-check-input checkall" value=""></div></th>
                            <th style="width:4%">SL</th>
                            <th style="width:12%">Action</th>
                            <th style="width:24%">Product</th>
                            <th style="width:12%">Category</th>
                            <th style="width:10%">Price</th>
                            <th style="width:10%">Stock</th>
                            <th style="width:14%">Highlights</th>
                            <th style="width:10%">Status</th>
                        </tr>
                    </thead>               
                
                    <tbody>
                        @forelse($data as $key=>$value)
                        <tr>
                            <td><input type="checkbox" class="checkbox form-check-input" value="{{$value->id}}"></td>
                            <td class="text-muted">{{ $data->firstItem() ? $data->firstItem() + $key : $loop->iteration }}</td>
                            <td>
                                <div class="button-list adm-row-actions">
                                    @if($value->status == 1)
                                    <form method="post" action="{{route('products.inactive')}}" class="d-inline"> 
                                    @csrf
                                    <input type="hidden" value="{{$value->id}}" name="hidden_id">       
                                    <button type="button" class="change-confirm" title="Set Inactive"><i class="fe-thumbs-down"></i></button></form>
                                    @else
                                    <form method="post" action="{{route('products.active')}}" class="d-inline">
                                        @csrf
                                    <input type="hidden" value="{{$value->id}}" name="hidden_id">        
                                    <button type="button" class="change-confirm" title="Set Active"><i class="fe-thumbs-up"></i></button></form>
                                    @endif

                                    <a href="{{route('products.edit',$value->id)}}" title="Edit"><i class="fe-edit"></i></a>

                                    <form method="post" action="{{route('products.destroy')}}" class="d-inline">        
                                        @csrf
                                    <input type="hidden" value="{{$value->id}}" name="hidden_id">
                                    <button type="submit" class="delete-confirm" title="Delete"><i class="fe-trash-2"></i></button></form>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ \App\Helpers\MediaHelper::url($value->image?->image) }}" class="rounded border" width="42" height="42" style="object-fit:cover;flex-shrink:0;" alt="{{ $value->name }}">
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-dark text-truncate" style="max-width:220px;" title="{{ $value->name }}">{{ Str::limit($value->name, 42) }}</div>
                                        @if($value->product_code)
                                        <small class="text-muted">SKU: {{ $value->product_code }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{$value->category?$value->category->name:'Uncategorized'}}</span></td>
                            <td>
                                <strong class="text-dark">{{ gh_price($value->new_price, false) }}</strong>
                                @if($value->old_price && $value->old_price > $value->new_price)
                                <small class="d-block text-muted text-decoration-line-through">{{ gh_price($value->old_price, false) }}</small>
                                @endif
                            </td>
                            <td>
                                @if((int) $value->stock <= 0)
                                    <span class="badge bg-soft-danger text-danger">Out (0)</span>
                                @elseif((int) $value->stock <= 5)
                                    <span class="badge bg-soft-warning text-warning">Low ({{ $value->stock }})</span>
                                @else
                                    <span class="badge bg-soft-success text-success">{{ $value->stock }} in stock</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @if($value->topsale == 1)
                                        <span class="badge bg-soft-danger text-danger">Hot Deal</span>
                                    @endif
                                    @if($value->feature_product == 1)
                                        <span class="badge bg-soft-info text-info">Featured</span>
                                    @endif
                                    @if($value->topsale != 1 && $value->feature_product != 1)
                                        <span class="text-muted small">Standard</span>
                                    @endif
                                </div>
                            </td>
                            <td>@if($value->status==1)<span class="status-pill status-pill-success">Active</span> @else <span class="status-pill status-pill-danger">Inactive</span> @endif</td>
                        </tr>
                        @empty
                        <tr class="sc-empty-row">
                            <td colspan="9">
                                <div class="sc-empty-state">
                                    <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                    <h5 class="sc-empty-title">Data Not Found</h5>
                                    <p class="sc-empty-desc">No products found right now.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                     </tbody>
                    </table>
                </div>
                <div class="adm-table-footer">
                    <span class="text-muted small">Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }} of {{ $data->total() }} entries</span>
                    {{ $data->links('pagination::bootstrap-4') }}
                </div>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $(".checkall").on('change',function(){
      $(".checkbox").prop('checked',$(this).is(":checked"));
    });
    
    $(document).on('click', '.hotdeal_update', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        console.log('url',url);
        var product = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var product_ids=product.get();
        if(product_ids.length ==0){
            toastr.error('Please Select A Product First !');
            return ;
        }
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', product_ids},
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
    $(document).on('click', '.update_status', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var product = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var product_ids=product.get();
        if(product_ids.length ==0){
            toastr.error('Please Select A Product First !');
            return ;
        }
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', product_ids},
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
    $(document).on('click', '.update_status', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var product = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var product_ids=product.get();
        if(product_ids.length ==0){
            toastr.error('Please Select A Product First !');
            return ;
        }
        $.ajax({
           type:'POST',
           url:url,
           data:{_token: '{{ csrf_token() }}', product_ids},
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
    
    
})
</script>
@endsection