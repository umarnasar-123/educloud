@extends('layout.main')
@section('title','Program Eligibility Criteria')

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
                <h4 class="text-themecolor" style="color: darkgreen;" >Program Eligibility Criteria</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Program Eligibility Criteria</li>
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
                        <h5 style="color: #d22b67;">During Online Admissions when the student selects the program then its Eligibility Criteria is displayed depicting that either he/she is eligible for that program or not.</h5>
                            <h4 class="card-title">Select Faculty</h4>
                            <form action="{{url('/academia/onlineadmission/settings/program-eligibility-list')}}" method="get">
                                @csrf
                                <div class="row">


                                    <div class="col-md-2">
                                        {{--                                    <label>Student Id:</label>--}}
                                        <select class="form-control"  name="offer_type" id="sort-item">
                                            <option value="">-- SElECT FACULTY --</option>
                                            @foreach($faculty as $offer_types)
                                                <option value="{{$offer_types->faculty_id}}" >{{$offer_types->faculty}}</option>
                                            @endforeach



                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <div class='input-group' style="margin-top: 3px;">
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
                    <h4 class="card-title">Programs added for Online Admission</h4>
                    {{--                    <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.--}}
                    </h5>
                    <hr>


                    <div class="table-responsive">
                        <table style="width: 100%;" class="table color-table primary-table" id="example23">
                                                                        @foreach($program_type as $tt )
                                                                            <thead>
                                                                            <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                                                                    <?php
                                                                                if ($tt != null){
                                                                                    $eligibility=$tt->program_type;

                                                                                }
                                                                                else{
                                                                                    $eligibility="";
                                                                                }

                                                                                ?>
                                                                               <td colspan="12">{{$eligibility}}</td>
                                                                            </tr>
                                                                            </thead>
                            <thead>
                            <tr>
                                <th>Program ID </th>
                                <th>Program Name</th>
                                <th>Criteria</th>
                                <th>Add / Edit </th>
                            </tr>
                            </thead>

                            <tbody>

                            @foreach ( $eligibility_list as $row )
                                @if($tt->program_type == $row->program_type)
                                <tr>
                                    {{--                                                <td>{{ $row->faculty }}</td>--}}
                                    {{--                                                <td>{{ $row->program }}</td>--}}
                                    <td>{{ $row->program_id }}</td>
                                    <td>{{ $row->program_name }}</td>
                                    <td>{!! nl2br(e($row->criteria)) !!}</td>
                                    <td>
{{--                                        <form action="{{url('academia/onlineadmission/settings/program-eligibility-edit')}}" mehod="GET">--}}
                                            <input type="hidden" name="program_id" value="{{$row->program_id}}">
                                        <input type="submit" data-toggle="modal"
                                               data-target="#extrahostelfeepkgModal" name="print" style="background-color: #fb9678;color: #fff;height: 45px;width: 80px;border:#fb9678;" class="modalbtnstyle btn btn-circle" value="{{ $row->add_edit}}">
{{--                                        </form>--}}
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>




        </div>

    </div>

    {{--************Qualification Model************************************************************--}}
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
         aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Program Eligibility Criteria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{url('academia/onlineadmission/settings/program-eligibility-edit')}}" method='Post'>
                        @csrf
                        <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                            <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                   style="text-align: center;">
                                <thead>
                                <tr align="center">
                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                               class="btn btn-xs btn-success"
                                                               href="javascript:void(0);">Add</a></td>
                                    <td style="width: 120px;">Sno</td>
                                    {{--                                    <td style="width: 120px;">Per</td>--}}
                                    <td style="width: 120px;">Qualification</td>
                                    <td style="width: 120px;">Subject</td>
                                    <td style="width: 120px;">MinPer</td>
                                    <td style="width: 120px;">MinGPA</td>

                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                               class="btn btn-xs btn-success" href="javascript:void(0);">
                                            Add</a></td>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($eligibility_list as $row)
                                    <input type="hidden" name="program_id" value="{{$row->program_id}}">
                                    <?php
                                    $qualifications=DB::select("select
                                    PROGRAM_ID,QUALIFICATION_ID,SUB_ID,SNO,MINIMUM_PER,MINIMUM_GPA
                                    from PROGRAM_ELIGIBILITY_CRIETERIA
                                    where program_id='".$row->program_id."'
                                    order by sno");
                                    ?>
                                    @foreach($qualifications as $qualification)
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
{{--                                                                                                                                 <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --}}
                                            </td>
                                            <td>
                                                {{--                                                                                    <input style="min-width: 160px;" type="text"--}}
                                                {{--                                                                                           class="form-control fpDecimal"--}}
                                                {{--                                                                                           name="student_detail[1][subject]"--}}
                                                {{--                                                                                           id="subject_1" value="{{$qualification->subject}}"/>--}}
                                                {{--                                                                                </td>--}}

                                                <input style="min-width: 40px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][sno]"
                                                       id="sno_1" value="{{$qualification->sno}}"/>
                                            </td>
                                            <td>
                                                <select class="custom-select form-control " required id="qualifications_1" name="student_detail[1][qualifications]"-><option value="" selected="selected"></option>
                                                    <option>select</option>
                                                    <?php
                                                    $qualification_name=DB::select("select qualification,qualification_id
                                                    from emp_qualification
                                                    where qualification_id='".$qualification->qualification_id."'");
                                                    ?>
                                                    @foreach($qualification_name as $qualification_names)
                                                    @foreach($qualifications1 as $accounts)
{{--                                                        <option value="{{$qualification->qualification_id}}">{{$qualification->qualification}}</option>--}}
                                                        <option value="{{$accounts->qualification_id}}" {{($accounts->qualification_id == $qualification_names->qualification_id) ? 'Selected' : ''}}>{{$accounts->qualification}}</option>
                                                    @endforeach
                                                    @endforeach
                                                </select>

                                            </td>
                                            <td>
                                                <select class="custom-select form-control " required id="subject_1" name="student_detail[1][subject]"->
{{--                                                    <option value="" selected="selected"></option>--}}
{{--                                                    <option>select</option>--}}
                                                    <?php
                                                    $sub_name=DB::select("select sub_name,sub_id from emp_qualification_subject where sub_id='".$qualification->sub_id."'");
                                                    ?>
                                                    @foreach($sub_name as $sub_names)
                                                    @foreach($subject as $accounts)
{{--                                                                                                        <option value="{{$qualification->sub_id}}">{{$qualification->sub_id}}</option>--}}
                                                        <option value="{{$accounts->sub_id}}" {{($accounts->sub_id == $sub_names->sub_id) ? 'Selected' : ''}}>{{$accounts->sub_name}}</option>
                                                    @endforeach
                                                    @endforeach
                                                </select>

                                            </td>

{{--                                            <td>--}}
{{--                                                <input style="min-width: 250px;" type="text"--}}
{{--                                                       class="form-control fpDecimal"--}}
{{--                                                       name="student_detail[1][subject]"--}}
{{--                                                       id="subject_1" value="{{$qualification->board_university}}"/>--}}
{{--                                            </td>--}}

                                            <td>
                                                <input style="min-width: 100px;" type="number"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][minper]"
                                                       id="minper_1" value="{{$qualification->minimum_per}}"/>
                                            </td>
                                            <td>
                                                <input style="min-width: 100px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][mingpa]"
                                                       id="mingpa_1" value="{{$qualification->minimum_gpa}}"/>
                                            </td>



                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4"></div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4" style="margin-left: 76rem;">
                            <div class='input-group' style="margin-top: 3px;">
                                {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                                    <i
                                        class="fa fa-plus-circle"></i>Submit
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- <div class="modal-footer">
                <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                <button type="button" class="addrowbtn add-row">Add Row</button>
                <div style="margin-left: 890px;">
                <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="applychangesbtn">Apply changes</button>
            </div>
        </div> --}}
            </div>
        </div>
    </div>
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
        }
        $('#sort-item').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';

            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][s_no]" id="s_no_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="qualifications_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][qualifications]" required>';
            $html += '<option></option>';
            @foreach($qualifications1 as $accounts)
                $html += '<option value="{{$accounts->qualification_id}}">{{$accounts->qualification}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';


            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;"  class="form-control" id="subject_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][subject]" required>';
            $html += '<option></option>';
            @foreach($subject as $accounts)
                $html += '<option value="{{$accounts->sub_id}}">{{$accounts->sub_name}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][minper]" id="minper_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][mingpa]" id="mingpa_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
