@extends('layout.main')
@section('title','HR Add New Holiday')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Add New Holiday</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('hr-dashboard')}}">HR Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('hr-holidays-list')}}">HR Holidays List</a></li>
                    <li class="breadcrumb-item active">HR Add New Holiday</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">HR Add New Holiday</h4>
                    <form class="form pt-3" method="POST" action="{{route('hr-holiday-add-post')}}">
                        @CSRF

                        <div class="form-group">
                            <label>Holiday For</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="holiday_for" minlength="1" maxlength="30" required
                                       class="form-control" placeholder="Holiday For">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('holiday_for') )
                            <div class="text-danger">
                                {{ $errors->first('holiday_for') }}
                            </div>
                        @endif


                        <label>Holiday Date:</label>
                        <div class='input-group mb-3'>
                            <input type='text' class="form-control singledate1" name="holiday_date"/>
                            <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                            </div>
                            @if( $errors->first('leave_start') )
                                <div class="text-danger">
                                    {{ $errors->first('leave_start') }}
                                </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-8">

                                <div class="pt-3 mb-3">
                                    <h4 class="card-title">Select Project</h4>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p1" value="1" class="custom-control-input"
                                               id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Main
                                            Campus</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p3" value="3" class="custom-control-input"
                                               id="customCheck3">
                                        <label class="custom-control-label" for="customCheck3">City
                                            Campus</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p4" value="4" class="custom-control-input"
                                               id="customCheck4">
                                        <label class="custom-control-label" for="customCheck4">Islamabad
                                            Campus</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p5" value="5" class="custom-control-input"
                                               id="customCheck5">
                                        <label class="custom-control-label" for="customCheck5">Dental
                                            Hospital</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p6" value="6" class="custom-control-input"
                                               id="customCheck6">
                                        <label class="custom-control-label" for="customCheck6">University
                                            Hospital (Taj Medical Complex)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p7" value="7" class="custom-control-input"
                                               id="customCheck7">
                                        <label class="custom-control-label" for="customCheck7">North
                                            Nazimabad Campus</label>
                                    </div>


                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p8" value="8" class="custom-control-input"
                                               id="customCheck23">
                                        <label class="custom-control-label" for="customCheck23">University Hospital (Naimat Begum)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p9" value="9" class="custom-control-input"
                                               id="customCheck24">
                                        <label class="custom-control-label" for="customCheck24">Bahadurabad Campus</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="p10" value="10" class="custom-control-input"
                                               id="customCheck25">
                                        <label class="custom-control-label" for="customCheck25">KDA Campus</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title">Select Gender</h4>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="male" value="Male" class="custom-control-input"
                                           id="customCheck8">
                                    <label class="custom-control-label" for="customCheck8">MALE</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="female" value="Female" class="custom-control-input"
                                           id="customCheck9">
                                    <label class="custom-control-label" for="customCheck9">FEMALE</label>
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <h4 class="card-title">Select Faculties</h4>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fest" value="1" class="custom-control-input"
                                           id="customCheck10">
                                    <label class="custom-control-label" for="customCheck10">Faculty of Engineering
                                        Sciences & Technology</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fms" value="2" class="custom-control-input"
                                           id="customCheck11">
                                    <label class="custom-control-label" for="customCheck11">Faculty of Management
                                        Sciences</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fem" value="3" class="custom-control-input"
                                           id="customCheck12">
                                    <label class="custom-control-label" for="customCheck12">Faculty of Eastern
                                        Medicine</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fop" value="4" class="custom-control-input"
                                           id="customCheck13">
                                    <label class="custom-control-label" for="customCheck13">Faculty of Pharmacy</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fhms" value="5" class="custom-control-input"
                                           id="customCheck14">
                                    <label class="custom-control-label" for="customCheck14">Faculty of Health & Medical
                                        Sciences</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fss_h" value="6" class="custom-control-input"
                                           id="customCheck15">
                                    <label class="custom-control-label" for="customCheck15">Faculty of Social Sciences &
                                        Humanities</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="fl" value="7" class="custom-control-input"
                                           id="customCheck16">
                                    <label class="custom-control-label" for="customCheck16">Faculty of Law</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_c_s" value="8" class="custom-control-input"
                                           id="customCheck17">
                                    <label class="custom-control-label" for="customCheck17">Administration (Chancellor Secretariat)</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_i_c" value="9" class="custom-control-input"
                                           id="customCheck18">
                                    <label class="custom-control-label" for="customCheck18">Administration (Islamabad Campus)</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_c_c" value="10" class="custom-control-input"
                                           id="customCheck19">
                                    <label class="custom-control-label" for="customCheck19">Administration (City Campus)</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_n_c" value="11" class="custom-control-input"
                                           id="customCheck20">
                                    <label class="custom-control-label" for="customCheck20">Administration (North Campus)</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_b_c" value="12" class="custom-control-input"
                                           id="customCheck21">
                                    <label class="custom-control-label" for="customCheck21">Administration (Bahadurabad Campus)</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="admin_hunnc" value="13" class="custom-control-input"
                                           id="customCheck22">
                                    <label class="custom-control-label" for="customCheck22">Admin HUNNC</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <h4 class="card-title">Select Category</h4>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="teaching" value="Teaching" class="custom-control-input"
                                           id="customCheck26">
                                    <label class="custom-control-label" for="customCheck26">Teaching</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="non_teaching" value="Non-Teaching" class="custom-control-input"
                                           id="customCheck27">
                                    <label class="custom-control-label" for="customCheck27">Non-Teaching</label>
                                </div>
                            </div>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});


        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("m-d-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                console.log(this.value);
            });

        });


    </script>

@endsection
