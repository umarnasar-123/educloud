@extends('layout.main')
@section('title','HR Holidays List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Holidays List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('hr-dashboard')}}">HR Dashboard</a></li>
                    <li class="breadcrumb-item active">HR Holidays List</li>
                    <a href="{{route('hr-holiday-add')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Holidays</a>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Holidays List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Holiday For</th>
                        <th>Holiday Date</th>
                        <th>Main Campus</th>
                        <th>City Campus</th>
                        <th>Islamabad Campus</th>
                        <th>Dental Hospital</th>
                        <th>University Hospital (Taj Medical Complex)</th>
                        <th>North Nazimabad Campus</th>
                        <th>Male</th>
                        <th>Female</th>
                        <th>FEST</th>
                        <th>FMS</th>
                        <th>FEM</th>
                        <th>FL</th>
                        <th>FSS_H</th>
                        <th>FOP</th>
                        <th>FHMS</th>

                        <th>Admin (CS)</th>
                        <th>Admin (IC)</th>
                        <th>Admin (CC)</th>
                        <th>Admin (NC)</th>
                        <th>Teaching</th>
                        <th>Non-Teaching</th>
                        <th>Update</th>


                    </tr>
                    </thead>
                    <tbody>

                    @foreach($holiday as $key => $val)

                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->holiday_for}}</td>
                            <td>{{date('d M Y',strtotime($val->holiday_date))}}</td>
                            <td>{{isset($val->project_id_1)?$val->project_id_1:'-'}}</td>
                            <td>{{isset($val->project_id_3)?$val->project_id_3:'-'}}</td>
                            <td>{{isset($val->project_id_4)?$val->project_id_4:'-'}}</td>
                            <td>{{isset($val->project_id_5)?$val->project_id_5:'-'}}</td>
                            <td>{{isset($val->project_id_6)?$val->project_id_6:'-'}}</td>
                            <td>{{isset($val->project_id_7)?$val->project_id_7:'-'}}</td>
                            <td>{{isset($val->male)?$val->male:'-'}}</td>
                            <td>{{isset($val->female)?$val->female:'-'}}</td>
                            <td>{{isset($val->female)?$val->fest:'-'}}</td>
                            <td>{{isset($val->female)?$val->fms:'-'}}</td>
                            <td>{{isset($val->female)?$val->fem:'-'}}</td>
                            <td>{{isset($val->female)?$val->fl:'-'}}</td>
                            <td>{{isset($val->fss_h)?$val->fss_h:'-'}}</td>
                            <td>{{isset($val->fop)?$val->fop:'-'}}</td>
                            <td>{{isset($val->fhms)?$val->fhms:'-'}}</td>

                            <td>{{isset($val->fhms)?$val->admin_c_s:'-'}}</td>
                            <td>{{isset($val->fhms)?$val->admin_i_c:'-'}}</td>
                            <td>{{isset($val->fhms)?$val->admin_c_c:'-'}}</td>
                            <td>{{isset($val->fhms)?$val->admin_n_c:'-'}}</td>
                            <td>{{isset($val->teaching)?$val->teaching:'-'}}</td>
                            <td>{{isset($val->non_teaching)?$val->non_teaching:'-'}}</td>
                            <td><a href="{{route('hr-holiday-edit')}}?id={{$val->id}}"
                                   class="btn btn-sm btn-info">Update</a></td>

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
