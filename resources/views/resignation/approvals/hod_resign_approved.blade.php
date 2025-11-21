@extends('layout.main')
@section('title',$heading.' Resigned List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ $heading }} Resign List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('resigned.list')}}">Resigned List</a></li>
                    <li class="breadcrumb-item active"> {{ $heading }} Resign List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4 class="card-title text-success">{{ $heading }} Resign List</h4>

            </div>
            <div class="table-responsive m-t-40">
                <table id="approved-table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Reason</th>
                        <th>Created Date</th>
                        <th>Files</th>
                        {{-- <th>Approve / Reject</th> --}}
                    </tr>
                    </thead>
                    <tbody>

                   @if(count($data) > 0)

                        @foreach($data as $val)

                            @if(!empty($levelStatus) && 'A' == $levelStatus[$loop->index])

                                <tr title="{{$val->id}}">
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->reason) ? substr($val->reason,0,50)  : '-'}}
                                        <span class="btnreadmore_dataTb"> {{substr($val->reason,50)}}</span>
                                        <a href="javascript:;"  class="btnreadmoreTb">Read more</a>
                                    </td>
                                    <td>{{isset($val->created_at) ? \Carbon\Carbon::parse($val->created_at)->format('d-M-y') : '-'}}</td>
                                    <td>
                                        @if(!empty($val->attachment))

                                        <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                            target="_blank">{{$val->attachment}}</a><br>

                                        @else
                                            --
                                        @endif
                                    </td>

                                </tr>
                            @endif
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script>

        $(document).ready(function () {

            $('#approved-table').DataTable({
                responsive: true
            });
        });

    </script>

@endsection
