@extends('backEnd.layouts.master')
@section('title','Stock Report')
@section('content')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd/')}}/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
<style>
    p{
        margin:0;
    }
   @page { 
        margin: 50px 0px 0px 0px;
    }
   @media print {
    td{
        font-size: 18px;
    }
    p{
        margin:0;
    }
    title {
        font-size: 25px;
    }
    header,footer,.no-print,.left-side-menu,.navbar-custom {
      display: none !important;
    }
  }
</style>
@endsection 
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Stock Report</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form class="no-print">
                    <div class="row">   
                        <div class="col-sm-3">
                            <div class="form-group">
                               <label for="keyword" class="form-label">Keyword</label>
                                <input type="text" value="{{request()->get('keyword')}}" class="form-control" name="keyword" placeholder="Search keyword...">
                            </div>
                        </div>
                        <!--col-sm-3-->
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Categories </label>
                                <select class="form-control select2 @error('category_id') is-invalid @enderror" name="category_id" value="{{ old('category_id') }}" >
                                    <option value="">Select..</option>
                                    @foreach($categories as $category)
                                    <option value="{{$category->id}}" @if(request()->get('category_id') == $category->id) selected @endif>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3">
                            <div class="form-group">
                               <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" value="{{request()->get('start_date')}}"  class="form-control flatdate" name="start_date" placeholder="Start date">
                            </div>
                        </div>
                        <!--col-sm-3--> 
                        <div class="col-sm-3">
                            <div class="form-group">
                               <label for="end_date" class="form-label">End Date</label>
                                <input type="date" value="{{request()->get('end_date')}}" class="form-control flatdate" name="end_date" placeholder="End date">
                            </div>
                        </div>
                        <!--col-sm-3-->
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <button class="btn btn-primary"><i class="fe-check-circle me-1"></i> Submit</button>
                            </div>
                        </div>
                        <!-- col end -->
                    </div>  
                </form>
                <div class="d-flex justify-content-end align-items-center gap-2 mb-3 no-print">
                    <button onclick="printFunction()" class="no-print btn btn-sm btn-success rounded-pill px-3"><i class="fa fa-print me-1"></i> Print</button>
                    <button id="export-excel-button" class="no-print btn btn-sm btn-info rounded-pill px-3"><i class="fas fa-file-export me-1"></i> Export</button>
                </div>
                <div id="content-to-export" class="table-responsive">
                    <table class="table table-hover sc-pro-table nowrap w-100">
                    <thead>
                        <tr>
                            <th style="width:5%">SL</th>
                            <th style="width:45%">Product Name</th>
                            <th style="width:15%">Price</th>
                            <th style="width:15%">Stock</th>
                            <th style="width:20%">Total</th>
                        </tr>
                    </thead>               
                
                    <tbody>
                        @php
                            $stock = 0;
                            $total = 0;
                        @endphp
                        @forelse($products as $key=>$value)
                        <tr>
                            <td>{{ $products->firstItem() ? $products->firstItem() + $key : $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{$value->name}}</td>
                            <td>{{ gh_price($value->new_price, false) }}</td>
                            <td><span class="badge bg-soft-primary text-primary">{{$value->stock}}</span></td>
                            <td class="fw-bold">{{ gh_price($value->stock * $value->new_price, false) }}</td>
                        </tr>
                        @php
                            $stock += $value->stock;
                            $total += $value->stock * $value->new_price;
                        @endphp
                        @empty
                        <tr class="sc-empty-row">
                            <td colspan="5">
                                <div class="sc-empty-state">
                                    <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                    <h5 class="sc-empty-title">Data Not Found</h5>
                                    <p class="sc-empty-desc">No stock records found for the selected filter.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                     </tbody>
                     <tfoot>
                             <tr>
                                 <td colspan="3" class="text-end"><strong>Total</strong></td>
                                 <td><strong>{{$stock}} Pcs</strong></td>
                                 <td><strong>{{ gh_price($total, false) }}</strong></td>
                             </tr>
                             <tr>
                                 <td colspan="5" class="text-center">
                                     <div class="d-flex flex-wrap justify-content-center gap-4 py-2">
                                         <span><strong>Total Purchase:</strong> {{ gh_price($total_purchase, false) }}</span>
                                         <span><strong>Total Stock:</strong> {{$total_stock}} Pcs</span>
                                         <span><strong>Total Price:</strong> {{ gh_price($total_price, false) }}</span>
                                     </div>
                                 </td>
                             </tr>
                         </tfoot>
                    </table>
                </div>
                <div class="adm-table-footer no-print">
                    <span class="text-muted small">Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries</span>
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
   </div>
</div>
@endsection
@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-advanced.init.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/libs/flatpickr/flatpickr.min.js"></script>
<script src="https://cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').select2();
        flatpickr(".flatdate", {});
    });
</script>
<script>
    function printFunction() {
        window.print();
    }
</script>
<script>
    $(document).ready(function() {
        $('#export-excel-button').on('click', function() {
            var contentToExport = $('#content-to-export').html();
            var tempElement = $('<div>');
            tempElement.html(contentToExport);
            tempElement.find('.table').table2excel({
                exclude: ".no-export",
                name: "Order Report" 
            });
        });
    });
</script>
@endsection
