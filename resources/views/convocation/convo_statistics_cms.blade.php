
@extends('layout.main')
@section('title','Convocation Statistics')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 170%;
                pointer-events: auto;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid rgba(0, 0, 0, .2);
                border-radius: 0.3rem;
                outline: 0;
            }
        </style>
    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Convocation Statistics {{isset($project_name)?$project_name:'-'}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Convocation Statistics</a></li>
                    {{--                    <li class="breadcrumb-item active">Patient detail</li>--}}


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info">
                    <h4 class="mb-0 text-white">Choose Convocation and Project</h4>
                </div>
                <form method="post" action="{{route('convo-project-wise')}}">
                    @csrf

                    <div class="form-body">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Report Type</label>
                                        <select class="form-control custom-select" required name="convo_id" data-placeholder="Choose a Category" tabindex="1">
                                            <option value="">Select</option>

                                            <option value="29">29</option>

                                        </select>
                                    </div>
                                </div>



{{--                                <div class="col-md-4">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="control-label">Convocation ID</label>--}}
{{--                                        <select class="form-control custom-select" required name="convo_id" data-placeholder="Choose a Category" tabindex="1">--}}
{{--                                            <option value="" @if($convo_id=='') selected @endif>Select</option>--}}
{{--                                            <option value="28" @if($convo_id==28) selected @endif>28</option>--}}
{{--                                            <option value="29" @if($convo_id==29) selected @endif>29</option>--}}

{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <!--/span-->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Projects</label>
                                        <select class="form-control custom-select" required name="project_id" data-placeholder="Choose a Category" tabindex="1">
                                            <option value="" >Select</option>
                                            <option value="0" >Karachi</option>
                                            <option value="4" >Islamabad</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Faculty</label>
                                        <select class="form-control custom-select" required name="project_id" data-placeholder="Choose a Category" tabindex="1">
                                            <option value="" >Select</option>
                                            <option value="0" >Karachi</option>
                                            <option value="4" >Islamabad</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Convocation Year</label>
                                        <select class="form-control custom-select" required name="project_id" data-placeholder="Choose a Category" tabindex="1">
                                            <option value="" >Select</option>
                                            <option value="0" >Karachi</option>
                                            <option value="4" >Islamabad</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">

                                    <div class="form-actions">
                                        <div class="card-body">
                                            <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Submit</button>

                                        </div>
                                    </div>

                                </div>
                                <!--/span-->
                            </div>
                            <!--/row-->

                        </div>



                    </div>
                </form>
            </div>
        </div>
    </div>

{{--    <div class="row">--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Engineering Sciences & Technology</h4>--}}
{{--                            <?php $absent= ($std_convocation_fest_tot - $std_convocation_yes_fest) ?>--}}
{{--                            <h3 id="fest" class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fest)?$std_convocation_yes_fest:'0'}} </div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent)?$absent:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fest_tot)?$std_convocation_fest_tot:'0'}}</div></h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-info"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Management Sciences</h4>--}}
{{--                            <?php $absent_fms=($std_convocation_fms_tot - $std_convocation_yes_fms)  ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fms)?$std_convocation_yes_fms:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fms)?$absent_fms:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fms_tot)?$std_convocation_fms_tot:'0'}}</div></h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-danger"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Eastern Medicine</h4>--}}
{{--                            <?php $absent_fem=( $std_convocation_fem_tot - $std_convocation_yes_fem)  ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fem)?$std_convocation_yes_fem:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fem)?$absent_fem:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fem_tot)?$std_convocation_fem_tot:'0'}}</div></h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Law</h4>--}}
{{--                            <?php $absent_fol=($std_convocation_fol_tot - $std_convocation_yes_fol)  ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fol)?$std_convocation_yes_fol:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fol)?$absent_fol:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fol_tot)?$std_convocation_fol_tot:'0'}}</div></h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--    </div>--}}
{{--    <div class="row">--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Social Sciences & Humanities</h4>--}}
{{--                            <?php $absent_fssh=($std_convocation_fssh_tot - $std_convocation_yes_fssh)  ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fssh)?$std_convocation_yes_fssh:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fssh)?$absent_fssh:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fssh_tot)?$std_convocation_fssh_tot:'0'}}</div> </h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-info"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Pharmacy</h4>--}}
{{--                            <?php $absent_fop=($std_convocation_fop_tot - $std_convocation_yes_fop) ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fop)?$std_convocation_yes_fop:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fop)?$absent_fop:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fop_tot)?$std_convocation_fop_tot:'0'}}</div></h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-danger"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h4 class="m-b-0">Faculty of Health & Medical Sciences</h4>--}}
{{--                            <?php $absent_fhms=( (isset($std_convocation_fhms_tot)?$std_convocation_fhms_tot:'0') - (isset($std_convocation_yes_fhms)?$std_convocation_yes_fhms:'0') ) ?>--}}
{{--                            <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($std_convocation_yes_fhms)?$std_convocation_yes_fhms:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($absent_fhms)?$absent_fhms:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_fhms_tot)?$std_convocation_fhms_tot:'0'}}</div> </h3></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <a href="{{url('/convocation/attend/student/list/'.$project_id)}}">--}}
{{--                <div class="card">--}}
{{--                    <div class="card-body">--}}
{{--                        <div class="d-flex no-block">--}}
{{--                            <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                            <div class="m-l-10 align-self-center">--}}
{{--                                <h4 class="m-b-0">Total Student Attending Convocation {{isset($project_name)?$project_name:'-'}}</h4>--}}
{{--                                <?php $tot_R=($std_convocation_yes_fest + $std_convocation_yes_fms + $std_convocation_yes_fem + $std_convocation_yes_fol + $std_convocation_yes_fssh + $std_convocation_yes_fop + $std_convocation_yes_fhms);--}}
{{--                                $tot_A=($std_convocation_all - $tot_R)--}}
{{--                                ?>--}}
{{--                                <h3 class="text-muted m-b-0" style="font-weight: 700"><div class=" label label-table label-success" style="font-weight: 700;font-size: 18px">Recepient:{{isset($tot_R)?$tot_R:'0'}}</div> | <div class=" label label-table label-danger" style="font-weight: 700;font-size: 18px">Absentia:{{isset($tot_A)?$tot_A:'0'}}</div> | <div class=" label label-table label-warning" style="font-weight: 700;font-size: 18px">Total:{{isset($std_convocation_all)?$std_convocation_all:'0'}}</div></h3></div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--    </div>--}}


{{--    <div class="col-lg-12">--}}
{{--        <div class="card">--}}
{{--            <div class="card-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-6 col-md-6 col-sm-12" style="background-color: #69b469b3;">--}}
{{--                        <h3>Student Attending Convocation</h3>--}}
{{--                        <h4 style="font-weight: bolder">{{isset($std_convocation_yes)?$std_convocation_yes:'0'}}</h4>--}}

{{--                    </div>--}}
{{--                    <div class="col-lg-6 col-md-6 col-sm-12" style="background-color: #e46a76ad;">--}}
{{--                        <h3>Student Not Attending Convocation</h3>--}}
{{--                        <h4 style="font-weight: bolder">{{isset($std_convocation_no)?$std_convocation_no:'0'}}</h4>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    @if(session()->has('success'))
                                        <div class="alert alert-success">
                                            {{ session()->get('success') }}
                                        </div>
                                    @endif

                                    @if(session()->has('errors'))
                                        <div class="alert alert-danger">
                                            {{ session()->get('errors') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                           class="display nowrap table table-hover table-striped table-bordered"
                                           cellspacing="0" width="100%">
                                        <thead>

                                        @if( $errors->first('leave_start') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                    @endif
                                </div>
                            </div>
                            <tr>
                                <th>S.No</th>
                                <th>Student id</th>
                                <th>Reg No</th>
                                <th>Student Name</th>
                                <th>Student CNIC</th>
                                <th>Campus</th>
                                <th>Convocation ID</th>
                                <th>Convocation Status</th>
                                <th>Guests 1</th>
                                <th>Guests 1 CNIC</th>
                                <th>Guests 1 Relation</th>
                                <th>Guests 2</th>
                                <th>Guests 2 CNIC</th>
                                <th>Guests 2 Relation</th>
                                <th>Registration Date</th>
                                <th>Faculty</th>

                                {{--                                                <th>operations</th>--}}
                            </tr>
                            </thead>

                            <tbody>


{{--                            @if($student_data!=null)--}}



{{--                                @foreach( $student_data as $key => $val )--}}
{{--                                    <tr>--}}

{{--                                        <td style="font-weight: 500;">{{ ++$key }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->student_id }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->reg_no }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->student_name }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{isset($val->student_nic) ? $val->student_nic:'-' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->project }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->convocation_id }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->convocation }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ isset($val->guest_name)?$val->guest_name:'-' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ isset($val->guest_nic)?$val->guest_nic:'-' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ isset($val->guest_relation) ? $val->guest_relation : '--'   }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ isset($val->guest_name_2)? $val->guest_name_2 : '-' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ isset($val->guest_nic_2) ? $val->guest_nic_2:'-' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{  isset($val->guest_relation_2 ) ? $val->guest_relation_2 : '--' }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ date('d-M-Y',strtotime($val->con_fsub_date)) }}</td>--}}
{{--                                        <td style="font-weight: 500;">{{ $val->faculty_short_name }}</td>--}}
{{--                                    </tr>--}}
{{--                                @endforeach--}}

{{--                            @endif--}}

                            {{--@endif--}}


                            </tbody>


                            </table>


                        </div>


                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                paging: false,

                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });




        {{--$("#project_id").on('change',function () {--}}
        {{--    var _token = $('meta[name="csrf-token"]').attr('content');--}}
        {{--    var pro_id=$("#project_id").val();--}}
        {{--    var convo_id=$("#convo_id").val();--}}


        {{--    $.ajax({--}}
        {{--        url: "{{ route('convo-project-wise') }}",--}}
        {{--        type: "POST",--}}
        {{--        data: {--}}
        {{--            _token: _token,--}}

        {{--            pro_id: pro_id,--}}
        {{--            convo_id: convo_id--}}
        {{--        },--}}
        {{--        success: function (data) {--}}
        {{--           console.log(data);--}}
        {{--        }--}}
        {{--    });--}}

        {{--})--}}


    </script>

@endsection
