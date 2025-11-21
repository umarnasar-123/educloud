@extends('layout.main')
@section('title','Temporary not showing result for')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Temporary not showing result for</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Temporary not showing result for</li>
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

    <div class="row">
        <div class="col-md-12">
                <div class=" card card-body">
                    <h4 class="card-title"></h4>
                    <h6 style="text-align: justify;color: maroon;margin-top: -5px;" class="card-subtitle">This page is used to temporary disable students from viewing result of selectect Campus, Faculty and Offer Type.</h6>
                    <hr>

                        <div class="table-responsive m-t-40">
{{--                            <h3 style="margin-left: 1.5rem;">  Add/Edit Offer Type</h3>--}}
                            <form action="{{url('add/temp/not/show')}}" method='Post'>
                                @csrf
                            <div class="col-md-2 float-right">
                                {{--                                <a style="background-color: #fb9678;border-color: white;" href="{{route('enter-egrade-exam')}}" class="btn btn-success  d-lg-block m-l-15">--}}
                                {{--                                    <i class="fa fa-plus-circle"></i> Add New</a>--}}
                                {{--                                <input style="margin-left:4rem;background-color: #fb9678;border-color: white;color: white;" type="submit" name="submit" class="btn" value="Add New">--}}
                                <button style="margin-left: 3rem;margin-top: 0rem; background-color: #fb9678;border-color: white;color: white;
                                height: 37px;width:154px;border-radius: 6px;" type="submit" >
                                    <i class="fa fa-plus-circle" aria-hidden="true"></i>Add New Result
                                </button>
                            </div>
{{--                            <hr>--}}
                            </form>

                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr style="text-align: center">

                                    <td>Offer Type</td>
                                    <td>Project</td>
                                    <td>Faculty</td>
                                    <td>Delete</td>
                                    <td>Update</td>


                                </tr>
                                </thead>
                                <tbody>
                                @foreach($dataset as $key => $qualification)
                                    <tr>
                                        <form action="{{route('update-show-temp-data')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                        <td>
                                            <select class="custom-select form-control " required id="offer_types_1" name="offer_types"><option value="" selected="selected"></option>
                                                {{--                                                    <option>select</option>--}}
                                                @foreach($offer as $key => $data)
                                                    {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option>--}}
                                                    <option value="{{$data->type1}}" {{($data->type1 == $qualification->offer_type) ? 'Selected' : ''}}>{{$data->type1}}</option>
                                                @endforeach
                                            </select>

                                        </td>
                                        <td >
                                            <select class="custom-select form-control " required id="project_id_1" name="project_id"><option value="" selected="selected"></option>
                                                {{--                                                    <option>select</option>--}}
                                                @foreach($project as $key => $data1)
                                                    {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option>--}}
                                                    <option value="{{$data1->project_id}}" {{($data1->project_id == $qualification->project_id) ? 'Selected' : ''}}>{{$data1->project}}</option>
                                                @endforeach
                                            </select>

                                        </td>
                                        <td>
                                            <select class="custom-select form-control " required id="faculty_id_1" name="faculty_id"><option value="" selected="selected"></option>
                                                {{--                                                    <option>select</option>--}}
                                                @foreach($faculty as $key => $data2)
                                                    {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option>--}}
                                                    <option value="{{$data2->faculty_id}}" {{($data2->faculty_id == $qualification->faculty_id) ? 'Selected' : ''}}>{{$data2->faculty}}</option>
                                                @endforeach
                                            </select>

                                        </td>
                                        <td>

                                                <input type="hidden"  name="offer_type1" value="{{$qualification->offer_type}}">
                                                <input type="hidden" name="project_id1" value="{{$qualification->project_id}}">
                                                <input type="hidden"  name="faculty_id1" value="{{$qualification->faculty_id}}">
                                                <button style="margin-left: 3rem; background-color: #fb9678;border-color: white;color: white;
                                height: 37px;width:154px;border-radius: 6px;" type="submit" >
                                                    Update
                                                </button>
                                        </td>
                                        </form>

                                        <td>
                                            <form action="{{route('delete-show-temp-data')}}" method="GET" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden"  name="offer_type" value="{{$qualification->offer_type}}">
                                                <input type="hidden" name="project_id" value="{{$qualification->project_id}}">
                                                <input type="hidden"  name="faculty_id" value="{{$qualification->faculty_id}}">
                                                <button style="margin-left: 3rem; background-color: #fb9678;border-color: white;color: white;
                                height: 37px;width:154px;border-radius: 6px;" type="submit" >
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                </div>
{{--            @endif--}}
        </div>
    </div>


@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
?>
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

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                filter:false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'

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


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })

    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="offer_types_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][offer_types]" required>';
            $html += '<option></option>';
            @foreach($offer as $key => $accounts)
                $html += '<option value="{{$accounts->type1}}">{{$accounts->type1}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="project_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][project_id]" required>';
            $html += '<option></option>';
            @foreach($project as $key => $qualifs)
                $html += '<option value="{{$qualifs->project_id}}">{{$qualifs->project}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][qualifications]" id="qualifications_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="faculty_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][faculty_id]" required>';
            $html += '<option></option>';
            @foreach($faculty as $key => $accounts)
                $html += '<option value="{{$accounts->faculty_id}}">{{$accounts->faculty}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';


            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';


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
