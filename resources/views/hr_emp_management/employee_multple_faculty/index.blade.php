@extends('layout.main')
@section('title','Employee In Multiple Faculties')

@section('main')

    <style>
        .attendance_show_std tr td:first-child {
            font-size: 0;
        }

        .attendance_show_std tr:nth-child(2) td:first-child {
            display: block;
            font-size: 15px !important;
        }

        .attendance_show_std tr:nth-child(1) td {
            font-size: 15px !important;
        }

        b{
            font-size: 700;
        }
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }


    </style>

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->



    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Employee In Multiple Faculties</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">
                            Employee In Multiple Faculties</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}
                </div>
            </div>
        </div>
    </div>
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
    {{--********************************new one *******************************************--}}
    {{--****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid">--}}

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue">Employee In Multiple Faculties

                                </h4>
                                <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to add employee in multiple faculty, and thus the employee will be visible in multiple faculty time table and schedule.</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{url('hr/multiple/employee/faculty/list')}}" method="get">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="searchstudents" placeholder="Search Employee by ID"
                                           value="{{ isset($emp_id) ? $emp_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                >Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form--}}

                    {{-- Student Info --}}
                    @if($user_profile != null)
                        <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                            <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                                 id="R1570039132247568055">
                                <table width="100%">
                                    <tbody>
                                    <tr>
{{--                                                                                <td style="width:50%;">--}}
{{--                                        <div class="col-lg-3 col-md-4 col-sm-3">--}}
{{--                                            <div class="white-box text-center" data-aos="fade-down"--}}
{{--                                                 data-aos-easing="linear" data-aos-duration="2000"><img--}}
{{--                                                    style=" margin-top: 45px;height: 291px;"--}}
{{--                                                    class="dashboard_img"--}}
{{--                                                    src="{{ @getimagesize (url('/public/profile_images/'.$emp_id.'.jpg')) ? (url('/public/profile_images/'.$emp_id.'.jpg')) : (asset('/public/profile_images/avatar.png'))}}"--}}
{{--                                                    class="img-responsive">--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                                                                </td>--}}

                                        <td>
                                            <table>
                                                <tbody>
                                                <tr>
                                                    <td>
                                                        <div align="left" style="color:darkblue; font-size:25px;">
                                                            @if (isset($user_profile[0]->emp_name))
                                                                <b>{{ $user_profile[0]->emp_name }} S/D O
                                                                    {{ $user_profile[0]->father_name }}</b>
                                                        </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color:maroon;padding:0px;">

                                                        <div align="left">
                                                            <b>{{ isset($user_profile[0]->designation) ? $user_profile[0]->designation : '' }}
                                                                @if (isset($user_profile[0]->emp_status))
                                                                    ({{ $user_profile[0]->emp_status }})
                                                                @else
                                                                @endif
                                                            </b>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color:maroon;padding:0px;">
                                                        <div align="left">
                                                            @php
                                                                $project=DB::select("select project_short_name,project from projects where project_id='".$user_profile[0]->project_id."'");
                                                            @endphp
                                                            <b>{{ isset($project[0]->project) ? $project[0]->project : '' }}-
                                                                ({{ isset($project[0]->project_short_name) ? $project[0]->project_short_name : '' }}) -
                                                                ({{ isset($user_profile[0]->department_name) ? $user_profile[0]->department_name : '' }})
                                                            </b>
                                                        </div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <div class="t-TabsRegion-items" style="min-height: 0px;">
                                    <div class="apex-rds-slider">
                                        <div class="apex-rds-hover left" style="display: none;"><a> <span
                                                    class="a-Icon icon-left-chevron"></span> </a></div>
                                        <div class="apex-rds-hover right" style="display: none;"><a> <span
                                                    class="a-Icon icon-right-chevron"></span> </a></div>
                                    </div>
                                    <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                                        style="white-space: nowrap; overflow-x: hidden;"></ul>

                                </div>
                            </div>
                        </div>
                        {{-- Student Info --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="margin-top: 1.5rem;" class="col-md-4">
                <button type="button" class="modalbtnstyle btn btn-primary" data-toggle="modal"
                        data-target="#extrahostelfeepkgModal">
                    Add New Employee
                </button>
            </div>
            <div class="table-responsive m-t-40" id="">

                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Faculty</th>
                        <th>Offer Type</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    
                    @foreach($programs as $item)
                        <tr>
                            <td>{{$item->faculty}}</td>
                            <td>{{$item->offer_type}}</td>
                            <td>
                                <form action="{{ route('hrmultipleemployeefaculty_2.destroy_2', ['emp_id' => $item->emp_id, 'faculty_id' => $item->faculty_id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{--************Qualification Model************************************************************--}}
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
         aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            @if($emp_id != null)
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel"> Add New Employee In Faculties</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                <div class="modal-body">
                    <form action="{{url('hr/multiple/employee/faculty/store')}}" method='Post'>
                        @csrf
                        <input  type="hidden" name="emp_id" value="{{$emp_id}}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-control-label">Faculty</label>
                                    <select name="faculty_id" class="form-control" >
                                        <option  selected disabled value="">Select Faculty</option>
                                        @foreach($faculty_list as $item)
                                            <option value = "{{$item->faculty_id }}">{{ $item->faculty }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @php
                            $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) asc,sno");
                                                    
                                                @endphp
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-control-label">Offer Type</label>
                                                        <select name="offer_type" class="form-control" >
                                                            <option selected value="">Select Offer Type</option>
                                                            @foreach($offer_type as $item)
                                                                <option value = "{{$item->a }}">{{ $item->a }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                            <div class="col-md-4" >
                                <div class='input-group' style="margin-top: 1.8rem;">
                                    {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                    <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                                        <i
                                            class="fa fa-plus-circle"></i>Submit
                                    </button>
                                </div>

                            </div>
                        </div>



                    </form>
                </div>
            </div>
        </div>
    </div>
    {{--*****************************************************************************--}}
@endsection

@section('script')

    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>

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
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                // dom: 'Bfrtip',
                order:[0,'desc'],
                searching:false,
                paging:false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
