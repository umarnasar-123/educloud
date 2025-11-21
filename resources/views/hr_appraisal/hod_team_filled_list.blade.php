@extends('layout.main')
@section('title', 'HOD Team Appraisal List')

<?php
// dd($list);
?>
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HOD Team Appraisal List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HOD Team Appraisal List</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HOD Team Appraisal List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Appraisal Year</th>
                            <th>Emp Nature</th>
                            <th>Grade</th>
                            <th>Payscale</th>
                            <th>Submitted by Staff</th>
                            <th>Evaluation</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($list as $key => $val)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$val->emp_id}}</td>
                                <td>{{$val->emp_name}}</td>
                                <td>{{$val->position}}</td>
                                <td>{{$val->appraisal_year}}</td>
                                <td>{{$val->nature_of_employment}}</td>
                                <td>{{$val->pay_grade}}</td>
                                <td>{{$val->payscale}}</td>
                                <td>
                                    @if($val->emp_category == 'Teaching')
                                        <a href="{{ route('appraisal-teaching-print', $val->id) }}" target="_blank"
                                            class="btn btn-sm btn-info">View</a>
                                    @else
                                        <a href="{{ route('appraisal-print', $val->id) }}" target="_blank"
                                            class="btn btn-sm btn-info">View</a>
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 1)
                                        @if(is_null($val->level_status))
                                            <a href="{{ route('hod-appraisal', $val->id) }}" target="_blank"
                                                class="btn btn-sm btn-info">Evaluate</a>
                                        @else
                                            <span class="badge bg-primary p-2">Evaluated</span>
                                        @endif
                                    @else
                                        @if(is_null($val->level_status))
                                            <a href="{{ route('employee-appraisal-review', $val->id) }}" target="_blank"
                                                class="btn btn-sm btn-warning">Review</a>
                                        @else
                                            <span class="badge bg-success text-white p-2">Reviewed</span>
                                        @endif
                                    @endif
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

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script> $('#myTable').DataTable({
            responsive: true
        });</script>

@endsection