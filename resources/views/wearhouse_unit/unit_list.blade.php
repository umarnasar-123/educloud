@extends('layout.main')
@section('title','Wearhouse Unit List')

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Wearhouse Unit List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Wearhouse Unit List</li>
                </ol>
                <a type="button" href="{{route('ad-add-new-unit')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Unit</a>

            </div>
        </div>
    </div>

    <div class="row">
        <!-- Column -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table unit-overview" id="myTable">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Unit Name</th>
                                <th>Symbol</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach($units_list as $key => $unit)

                            <tr>
                                <td>{{$unit->id}}</td>
                                <td>{{$unit->unit_name}}</td>
                                <td>{{$unit->unit_symbol}}</td>
                                <td>{{$unit->status}}</td>
                                <td>{{$unit->created_at}}</td>
                                <td>
                                    <a href="{{route('edit-unit')}}?id={{$unit->id}}" class="btn btn-xs btn-info" data-toggle="tooltip" title="Edit"><i class="ti-marker-alt"></i></a>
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

@endsection

@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script>
        $('#myTable').DataTable({
            responsive: true
        });

        $(document).on('click', '.add_expense.btn.btn-primary.btn-sm', function() {
            var product_id = $(this).data('product_id');
            $("#modalProductId").val(product_id);
            $("#addStockModal").modal("show");
        });

    </script>
@endsection

