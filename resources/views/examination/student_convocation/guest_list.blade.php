@extends('layout.main')
@section('title','Student Guest Info')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Student Guest Information</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Student Guest Information</li>
                    {{--                    <a href="{{route('add-feedback')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add Feedback</a>--}}

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Student Guest Information</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped color-table warning-table">
                    <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>Guest ID</th>
                        <th>Student ID</th>
                        <th>Guest 01</th>
                        <th>Guest 02</th>
                        <th>Student Card No</th>
                        <th>Guest 01 Card No</th>
                        <th>Guest 02 Card No</th>
                        <th>Guest 01 CNIC No</th>
                        <th>Guest 02 CNIC No</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($std_guest_list as $key => $val)

                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->guest_id}}</td>
                            <td>{{$val->student_id}}</td>
                            <td>{{$val->guest01}}</td>
                            <td>{{$val->guest02}}</td>
                            <td>{{$val->student_card_no}}</td>
                            <td>{{$val->guest01_card_no}}</td>
                            <td>{{$val->guest02_card_no}}</td>
                            <td>{{$val->guest01_nic}}</td>
                            <td>{{$val->guest02_nic}}</td>
{{--                            <th>{{$val->emp_count}}</th>--}}
{{--                            <td class="text-center"><a href="{{route('hr-dept-all-emp')}}?id={{base64_encode($val->department_id)}}"--}}
{{--                                                       class="btn btn-sm btn-info">View</a></td>--}}

                        </tr>
                    @endforeach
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
        $(function () {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25

            });
        });

    </script>
@endsection
