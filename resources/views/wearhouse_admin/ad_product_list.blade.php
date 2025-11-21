@extends('layout.main')
@section('title','Wearhouse Product List')

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Wearhouse Product List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Wearhouse Product List</li>
                </ol>
                <a type="button" href="{{route('ad-add-new-product')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Products</a>

            </div>
        </div>
    </div>

    <div class="row">
        <!-- Column -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table product-overview" id="myTable">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>product code</th>
                                <th>Product Name</th>
                                <th>Image</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Unit</th>
                                <th>Quantity</th>
                                <th>Purchase Price</th>
                                <th>Product Desc</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach($admin_product_list as $key => $products)

                            <tr>
                                <td>{{$products->id}}</td>
                                <td>{{$products->product_code}}</td>
                                <td>{{$products->product_name}}</td>
                                @if( $products->product_image != "dummy.png"&& $products->product_image != null)
                                <td> <img src="../public/assets/images/ware_house/items/{{$products->product_image}}" alt="iMac" width="80"> </td>
                                @else
                                    <td> <img src="../public/assets/images/ware_house/items/dummy.png" alt="iMac" width="80"> </td>
                                @endif
                                <td>
                                    @if($products->category !== null)
                                    {{$products->category->category_name}}
                                    @else
                                    NA
                                    @endif
                                </td>
                                <td>
                                    @if($products->sub_category !== null )
                                        {{$products->sub_category->sub_category_name}}
                                    @else
                                    NA
                                    @endif
                                </td>
                                <td>
                                    @if($products->units !== null && $products->unit =! 0)
                                        {{$products->units->unit_name}}
                                    @else
                                    NA
                                    @endif
                                </td>
                                <td>{{ $products->stock->sum('qty')}}</td>
                                <td>{{$products->purchase_price}}</td>
                                <td>{{$products->product_desc}}</td>
                                <td>
                                    <a type="button" class="add_expense btn btn-primary btn-sm ml-1" data-toggle="modal" data-product_id="{{$products->id}}"
                                       id="btndetailModel"
                                       data-target="#detailModel" >
                                        Stock</a>
                                    <a href="{{route('edit-product')}}?id={{$products->id}}" class="btn btn-xs btn-info" data-toggle="tooltip" title="Edit"><i class="ti-marker-alt"></i></a>
                                    <a href="" class="btn btn-xs btn-danger" title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>
                                </td>
                            </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Column -->
    </div>
    <!-- add expense Modal -->
    <!-- // Basic Modal end -->
    <!-- Modal -->
    <div class="modal fade" id="addStockModal" tabindex="-1" role="dialog" aria-labelledby="addStockModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStockModalTitle">Stock Add</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form  id="addNewExpenseForm" class="" class="form" method="POST" action="{{route('ad-product-stock')}}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label" for="vendor_name">Vendors</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                    </div>
                                    <select class="form-control form-select select2" name="modal_vendor_id" id="modal_vendor_id">
                                        <option value="">Select Vendor</option>
                                        @foreach($vendors_list as $key => $vendor)
                                            <option value="{{$vendor->id}}">{{$vendor->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <input type="hidden" id="modalProductId" name="modalProductId"/>
                                <label class="form-label" for="expense_mount">Stock</label>
                                <input type="number" min="1" id="modal_stock" name="modal_stock" class="form-control" placeholder="0.00" data-msg="Please enter stock" />
                            </div>
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" id="saveExpense" class="btn btn-primary me-1 mt-2">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script>
        $('#myTable').DataTable({
            responsive: true
        });
        $('.select2').select2({width: 'resolve'});
        $(document).on('click', '.add_expense.btn.btn-primary.btn-sm', function() {
            var product_id = $(this).data('product_id');
            $("#modalProductId").val(product_id);
            $("#addStockModal").modal("show");
        });

    </script>
@endsection

