@extends('layout.main')
@section('title','HR Job Offer List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Job Offer List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('hr-dashboard')}}">HR Dashboard</a></li>
                    <li class="breadcrumb-item active">HR Job Offer List</li>
                    <a href="{{route('hr-emp-job-offer-add')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New HR Job Offer</a>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Job Offer List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>JOB LETTER ID</th>
                        <th>REF_NO</th>
                        <th>LETTER_TYPE</th>

                        <th>DATE_JOB_OFFER</th>
                        <th>DATE_APPOINTMENT_OFFER</th>
                        <th>EMP_NAME</th>
                        <th>GENDER</th>
                        <th>NIC</th>
                        <th>CELL_NO</th>
                        <th>PERSONAL EMAIL</th>
                        <th>PERMANENT_ADDRESS</th>
                        <th>CATEGORY</th>
                        <th>PROJECT_ID</th>
                        <th>FACULTY_ID</th>
                        <th>INSTITUTE_ID</th>
                        <th>DEPARTMENT_ID</th>
                        <th>DESIGNATION_ID</th>
                        <th>GRADE</th>
                        <th>PAYSCALE</th>
                        <th>SALARY</th>
                        <th>LETTER_STATUS</th>
                        <th>CREATED AT</th>
                        <th>Update</th>
                        <th>Print</th>


                    </tr>
                    </thead>
                    <tbody>

                    @foreach($emp_job_offer_list as $key => $val)

                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->job_letter_id}}</td>
                            <td>{{$val->ref_no}}</td>
                            <td>{{$val->letter_type}}</td>
                            <td>{{$val->date_job_offer}}</td>
                            <td>{{$val->date_appointment_offer}}</td>
                            <td>{{$val->emp_name}}</td>
                            <td>{{$val->gender}}</td>
                            <td>{{$val->nic}}</td>
                            <td>{{$val->cell_no}}</td>
                            <td>{{$val->personal_email}}</td>
                            <td>{{$val->permanent_address}}</td>
                            <td>{{$val->category}}</td>
                            <td>{{$val->project_id}}</td>
                            <td>{{$val->faculty_id}}</td>
                            <td>{{$val->institute_id}}</td>
                            <td>{{$val->department_id}}</td>
                            <td>{{$val->designation_id}}</td>
                            <td>{{$val->grade}}</td>
                            <td>{{$val->payscale}}</td>
                            <td>{{$val->salary}}</td>
                            <td>{{$val->letter_status}}</td>
                            <td>{{$val->created_at}}</td>
                            <td><a href="#" class="btn btn-success">Update</a></td>
                            <td><a href="#" class="btn btn-success">Print</a></td>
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
