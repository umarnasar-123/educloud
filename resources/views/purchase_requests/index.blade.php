@extends('layout.main')
@section('title','Purchase Request List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Purchase Request List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Purchase Request List</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <!-- Button trigger modal -->
                    <a class="btn btn-primary" href="{{route('indent-list')}}" >
                        Indent List
                    </a>
                    <a class="btn btn-primary ml-2" href="{{route('pur_req_list')}}" style="pointer-events: none;cursor: default;">
                        Purchase Request List
                    </a>
                </div>
            </div>
            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Indent ID</th>
                        <th>Employee Name</th>
                        <th>Department</th>

                        <th>Request Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $key = 1;
                    @endphp
                    @foreach($purchase_request as $item)
{{--                        {{dd($item)}}--}}
                        <tr>
                            {{--                           <td>{{$key++}}</td>--}}
                            <td>{{$item->id}}</td>
                            <td>{{$item->id}}</td>
{{--                            <td>{{date('d-M-Y', strtotime($indent->ind_date))}}</td>--}}
                            <td>{{$item->emp_name}} -- {{$item->emp_id}}</td>
                            <td>{{$item->department_short_name}}</td>
                            <td>{{$item->status}}</td>
                            {{--                           <td>{{$indent->stage}}</td>--}}
{{--                            <td>--}}
{{--                                @if( $indent->status == "Partially Completed" )--}}
{{--                                    <span class="btn btn-xs btn-outline-info">{{$indent->status}}</span>--}}
{{--                                @elseif($indent->status == "Pending")--}}
{{--                                    <span class="btn btn-xs btn-outline-warning">{{$indent->status}}</span>--}}
{{--                                @elseif($indent->status == "Completed")--}}
{{--                                    <span class="btn btn-xs btn-outline-success">{{$indent->status}}</span>--}}
{{--                                @elseif($indent->status == "Cancelled")--}}
{{--                                    <span class="btn btn-xs btn-outline-danger">{{$indent->status}}</span>--}}
{{--                                @endif--}}
{{--                            </td>--}}

                            <td>
                                <a href="{{route('pur_req_edit', $item->id)}}">Edit</a>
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
