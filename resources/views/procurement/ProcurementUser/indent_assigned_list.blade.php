@extends('layout.main')
@section('title','Indent List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Indent List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>


                    <li class="breadcrumb-item active">Indent List</li>
                </ol>
                <a type="button" href="{{route('indent-user-form-view')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Indent</a>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>S No</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Allowed Quantity</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($quota as $key=>$item)
                       <tr>
                           <td>{{$key}}</td>
                           <td>{{$item->product_id}}</td>
                           <td>{{$item->product_name}}</td>
                           <td>{{$item->allowed_qty}}</td>
                       </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')


    <script>
        $('#config-table').DataTable({
            responsive: true
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });

    </script>
@endsection
