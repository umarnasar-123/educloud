@extends('layout.main')
@section('title','Vendors List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Vendors List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Vendors List</li>
                </ol>
                <a type="button" href="{{route('vendor-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Vendor</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Cell No</th>
{{--                        <th>Categories</th>--}}
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $key = 1;
                    @endphp
                    @foreach($data as $item)
                        <tr>
                            {{--                           <td>{{$key++}}</td>--}}
                            <td>{{$item->name}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->cell_no}}</td>
{{--                            <td>{{$item->categories}}</td>--}}
                            <td>
                                <a href="{{route('vendor-edit', $item->id)}}">Edit</a>
                            </td>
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
            responsive: true,
            "order": [[ 0, "desc" ]]
        });
    </script>
@endsection
