@extends('layout.main')
@section('title','Test Date & Timings')

@section('main')

    <style>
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

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8px;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                        width: 250px !important;
                                    } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
            line-height: 4.5;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 13px;
            transition: 0.3s;
            font-size: 12px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: white;
            background-color: #fb9678;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        table {
            width: 100%;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            /*display: none;*/
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }
        .btn-circle {
            border-radius: 100%;
            width: 52px;
            height: 43px;
            padding: 1px;
        }
    </style>
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Test Date & Timings</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Test Date & Timings</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h3>Test Date & Timings</h3>
                        <h6 style="color: #d22b67;">This page is used to set Test Date, Timings and Venue display in admitcard.</h6>
{{--                        <h6 class="card-title">Select Faculty</h6>--}}
                        <form action="{{url('/acdemia/onlineadmission/settings/dates-times-get')}}" method="get">
                            @csrf
                            <div class="row">

                                <div class="col-md-2">
                                    <label>Project</label>
                                    <select class="form-control"  name="project" id="sort-item">
                                        <option value="">-- All --</option>
                                    @foreach($project as $offer_types)
                                            <option value="{{$offer_types->project_id}}" >{{$offer_types->project}}</option>
                                         @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Faculty</label>
                                    <select class="form-control"  name="faculty" id="sort-item1">
                                        <option value="">-- ALL --</option>
                                        @foreach($faculty as $offer_types)
                                            <option value="{{$offer_types->faculty_id}}" >{{$offer_types->faculty}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 31px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
                                                class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>

                                </div>
                            </div>
                            {{--                            <div class="row">--}}

                            {{--                                <div class="col-md-4">--}}
                            {{--                                    <div class='input-group' style="margin-top: 30px;">--}}
                            {{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                            {{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
                            {{--                                            <i--}}
                            {{--                                                class="fa fa-plus-circle"></i>Search--}}
                            {{--                                        </button>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                            </div>--}}
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <h4 class="card-title">Test Date & Timings</h4>
                    {{--                    <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.--}}
                    </h5>
                    <hr>

                    <form action="{{url('acdemia/onlineadmission/settings/dates-times-store')}}" method='Post'>
                        @csrf
                        <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                            <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                   style="text-align: center;">
                                <thead>
                                <tr align="center">
                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                               class="btn btn-xs btn-success"
                                                               href="javascript:void(0);">Add</a></td>
                                    <td style="width: 140px;">Project</td>
                                    <td style="width: 80px;">Faculty</td>
                                    <td style="width: 100px;">Test Date</td>
                                    <td style="width: 70px;">Test Time	</td>
                                    <td style="width: 70px;">Capacity</td>
                                    <td style="width: 14px;">Groups Hrs Diff</td>
                                    <td style="width: 120px;">Program Type</td>
                                    <td style="width: 120px;">	Test Center</td>
                                    <td style="width: 120px;">Test Venue Address</td>

                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                               class="btn btn-xs btn-success" href="javascript:void(0);">
                                            Add</a>
                                    </td>
                                </tr>
                                </thead>
                                                                <tbody>
                                                                @foreach($query as $key => $row)
{{--                                                                    <input type="hidden" name="program_id" value="{{$row->program_id}}">--}}

{{--                                                                    @foreach($project as $qualification)--}}
                                                                        <tr id="grid_row_1" data-row_id="{{$row->id}}">
                                                                            <td>
                                                                                <input type="hidden" name="student_detail[{{$key}}][rowid]" value="{{$row->id}}">
                                                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                                {{--                                                                                                                                 <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --}}
                                                                            </td>

                                                                            <td>
                                                                                <select class="custom-select form-control " required id="projects_1" name="student_detail[{{$key}}][projects]"->
{{--                                                                                    <option value="" selected="selected"></option>--}}
                                                                                    <option>select</option>
{{--                                                                                    @foreach($qualification_name as $qualification_names)--}}
                                                                                        @foreach($project as $accounts)
{{--                                                                                                                                                    <option value="{{$qualification->qualification_id}}">{{$qualification->qualification}}</option>--}}
                                                                                            <option value="{{$accounts->project_id}}" {{($accounts->project_id == $row->project_id) ? 'Selected' : ''}}>{{$accounts->project}}</option>
                                                                                        @endforeach
{{--                                                                                    @endforeach--}}
                                                                                </select>

                                                                            </td>
                                                                            <td>
                                                                                <select class="custom-select form-control " required id="faculty_1" name="student_detail[{{$key}}][faculty]"->
{{--                                                                                                                                        <option value="" selected="selected"></option>--}}
                                                                                                                                        <option>select</option>

{{--                                                                                    @foreach($sub_name as $sub_names)--}}
                                                                                        @foreach($faculties as $accounts)
{{--                                                                                                                                                                                                    <option value="{{$qualification->sub_id}}">{{$qualification->sub_id}}</option>--}}
                                                                                                <option value="{{$accounts->faculty_id}}" {{($accounts->faculty_id == $row->faculty_id) ? 'Selected' : ''}}>{{$accounts->faculty_short_name}}</option>
{{--                                                                                        @endforeach--}}
                                                                                    @endforeach
                                                                                </select>

                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 100px;" type="date"
                                                                                       class="form-control fpDecimal"
                                                                                       name="student_detail[{{$key}}][test_date]"
                                                                                       id="test_date_1" value="{{ isset($row->test_date) ? date('Y-m-d',strtotime($row->test_date)) : '' }}"/>
                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 70px;" type="text"
                                                                                       class="form-control fpDecimal"
                                                                                       name="student_detail[{{$key}}][test_time]"
                                                                                       id="test_time_1" value="{{$row->test_time}}"/>
                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 70px;" type="text"
                                                                                       class="form-control fpDecimal"
                                                                                       name="student_detail[{{$key}}][capacity]"
                                                                                       id="capacity_1" value="{{$row->capacity}}"/>
                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 14px;" type="text"
                                                                                       class="form-control fpDecimal"
                                                                                       name="student_detail[{{$key}}][groups_hrs_diff]"
                                                                                       id="groups_hrs_diff_1" value="{{$row->groups_hrs_diff}}"/>
                                                                            </td>

                                                                                   <td>
{{--                                                                                                                            <input style="min-width: 250px;" type="text"--}}
{{--                                                                                                                                   class="form-control fpDecimal"--}}
{{--                                                                                                                                   name="student_detail[1][program_type]"--}}
{{--                                                                                                                                   id="program_type_1" value="{{$row->program_type}}"/>--}}
                                                                                       <select class="custom-select form-control " required id="program_type_1" name="student_detail[{{$key}}][program_type]"->
                                                                                           {{--                                                                                                                                        <option value="" selected="selected"></option>--}}
                                                                                           <option>select</option>
                                                                                           <option value="Undergraduate" {{("Undergraduate" == $row->program_type) ? 'Selected' : ''}}>Undergraduate</option>
                                                                                           <option value="Graduate" {{("Graduate" == $row->program_type) ? 'Selected' : ''}}>Graduate</option>
                                                                                           <option value="Post-Graduate" {{("Post-Graduate" == $row->program_type) ? 'Selected' : ''}}>Post-Graduate</option>

                                                                                       </select>
                                                                                                                        </td>

                                                                            <td>
{{--                                                                                <input style="min-width: 100px;" type="number"--}}
{{--                                                                                       class="form-control fpDecimal"--}}
{{--                                                                                       name="student_detail[1][test_center]"--}}
{{--                                                                                       id="test_center_1" value="{{$row->test_center}}"/>--}}
                                                                                <select class="custom-select form-control " required id="test_center_1" name="student_detail[{{$key}}][test_center]"->
                                                                                    {{--                                                                                                                                        <option value="" selected="selected"></option>--}}
                                                                                    <option>select</option>
                                                                                    <option value="Karachi" {{("Karachi" == $row->test_center) ? 'Selected' : ''}}>Karachi</option>
                                                                                    <option value="Islamabad" {{("Islamabad" == $row->test_center) ? 'Selected' : ''}}>Islamabad</option>
                                                                                    <option value="Lahore" {{("Lahore" == $row->test_center) ? 'Selected' : ''}}>Lahore</option>

                                                                                </select>

                                                                            </td>
                                                                            <td>
                                                                                <input style="min-width: 120px;" type="text"
                                                                                       class="form-control fpDecimal"
                                                                                       name="student_detail[{{$key}}][test_venue]"
                                                                                       id="test_venue_1" value="{{$row->test_venue}}"/>
                                                                            </td>



                                                                            <td>
                                                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                                            </td>
                                                                        </tr>
{{--                                                                    @endforeach--}}
                                                                @endforeach
                                                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4"></div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4" style="margin-left: 105rem;">
                            <div class='input-group' style="margin-top: 3px;">
                                {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                                    Submit
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>




        </div>

    </div>

    {{--************Qualification Model************************************************************--}}

    {{--*****************************************************************************--}}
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
                // paging:true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        window.onload = function() {
            var selItem = sessionStorage.getItem("SelItem");
            $('#sort-item').val(selItem);
            $('#sort-item1').val(selItem);
        }
        $('#sort-item').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
        $('#sort-item1').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
    </script>
{{--    <script>--}}
{{--        window.onload = function() {--}}
{{--            var selItem = sessionStorage.getItem("SelItem");--}}
{{--            $('#sort-item1').val(selItem);--}}
{{--        }--}}
{{--        $('#sort-item1').change(function() {--}}
{{--            var selVal = $(this).val();--}}
{{--            sessionStorage.setItem("SelItem", selVal);--}}
{{--        });--}}
{{--    </script>--}}
    <script>
        //var $grid_row = size = jQuery('#tblSaleInvoice >tbody >tr').length + 2;
        var $grid_row = size = jQuery('#tblSaleInvoice >tbody >tr').length;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><input type="hidden" name="student_detail[' + $grid_row + '][rowid]"><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';


            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="project_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][projects]" required>';
            $html += '<option></option>';
            @foreach($project as $accounts)
                $html += '<option value="{{$accounts->project_id}}">{{$accounts->project}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';

            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="faculty_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][faculty]" required>';
            $html += '<option></option>';
            @foreach($faculties as $accounts)
                $html += '<option value="{{$accounts->faculty_id}}">{{$accounts->faculty_short_name}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="date" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][test_date]" id="test_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][test_time]" id="test_time_' + $grid_row + '" value="" />';
            $html += '</td>';

            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][capacity]" id="capacity_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][groups_hrs_diff]" id="groups_hrs_diff_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][program_type]" id="program_type_' + $grid_row + '" value="" />';
            // $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][test_center]" id="test_center_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="program_type_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][program_type]" required>';
            $html += '<option></option>';
{{--            @foreach($faculties as $accounts)--}}
            $html += '<option value="Undergraduate" {{("Undergraduate" == $row->program_type) ? 'Selected' : ''}}>{{$row->program_type}}</option>';
            $html += '<option value="Graduate" {{("Graduate" == $row->program_type) ? 'Selected' : ''}}>{{$row->program_type}}</option>';
            $html += '<option value="Post-Graduate" {{("Post-Graduate" == $row->program_type) ? 'Selected' : ''}}>{{$row->program_type}}</option>';

            // });
{{--            @endforeach--}}
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="test_center_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][test_center]" required>';
            $html += '<option></option>';
            {{--            @foreach($faculties as $accounts)--}}
            $html+='<option value="Karachi" {{("Karachi" == $row->test_center) ? 'Selected' : ''}}>Karachi</option>';
            $html+='<option value="Islamabad" {{("Islamabad" == $row->test_center) ? 'Selected' : ''}}>Islamabad</option>';
            $html+='<option value="Lahore" {{("Lahore" == $row->test_center) ? 'Selected' : ''}}>Lahore</option>';
            // });
            {{--            @endforeach--}}
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';

            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][test_venue]" id="test_venue_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            var row_id = $($obj).parent().parent().data('row_id');
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('online-admissions-program-delete') }}",
                type: "POST",
                data: {
                    _token: _token,
                    row_id: row_id,
                },
                success: function(data) {
                    location.reload();
                    //$('#grid_row_' + row_id).remove();
                    // calculateTotal();
                }
            });

        }
    </script>
@endsection
