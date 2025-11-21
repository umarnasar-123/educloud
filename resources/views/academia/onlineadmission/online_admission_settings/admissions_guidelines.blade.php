@extends('layout.main')
@section('title','Admissions Office Contacts')

@section('main')


    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Admissions Office Contacts</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Admissions Office Contacts</li>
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

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>

                    <form action="{{url('acdemia/onlineadmission/settings/admissions-guidelines-store')}}" method='Post'>
                        @csrf
                        <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">

                            <h4 class="card-title">Admissions Office Contacts
                            </h4>
                            <h5 style="color: #d22b67;">This page is used to set Admission Office Contacts visible to students apply online for any furhter quries.</h5>
                            <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                   style="text-align: center;">
                                <thead>
                                <tr align="center">
                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                               class="btn btn-xs btn-success"
                                                               href="javascript:void(0);">Add</a></td>

                                    <td style="width: 120px;">Guidelines Sno</td>
                                    <td style="width: 120px;">Guidelines Name</td>
                                    <td style="width: 120px;">Guidelines Url</td>
                                    <td style="width: 120px;">Icon Name</td>

                                    <td style="width: 3px;"><a id="btnAddGrid" title="Add" class="btn btn-xs btn-success" href="javascript:void(0);">
                                            Add</a></td>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($guideine as $row)

                                    <tr id="grid_row_1" data-row_id="1">
                                        <td>
                                            <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                               class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                            {{--                                                                                 <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                        </td>
                                        <td>
                                            <input style="min-width: 160px;" type="text"
                                                   class="form-control fpDecimal"
                                                   name="student_detail[1][guidelines_sno]"
                                                   id="guidelines_sno_1" readonly value="{{$row->guidelines_sno}}"/>
                                        </td>
                                        <td>
                                            <input style="min-width: 160px;" type="text"
                                                   class="form-control fpDecimal"
                                                   name="student_detail[1][guidelines_name]"
                                                   id="guidelines_name_1" readonly value="{{$row->guidelines_name}}"/>
                                        </td>
                                        <td>
                                            <input style="min-width: 160px;" type="text"
                                                   class="form-control fpDecimal"
                                                   name="student_detail[1][guidelines_url]"
                                                   id="guidelines_url_1" readonly value="{{$row->guidelines_url}}"/>
                                        </td>
                                        <td>
                                            <input style="min-width: 160px;" type="text"
                                                   class="form-control fpDecimal"
                                                   name="student_detail[1][icon_name]"
                                                   id="icon_name_1" readonly value="{{$row->icon_name}}"/>
                                        </td>
                                        <td>
                                            <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                               class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                            <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4"></div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4" style="margin-left: 78rem;">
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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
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
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][guidelines_sno]" id="guidelines_sno_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][guidelines_name]" id="guidelines_name_' + $grid_row + '" value="" />';
            $html += '</td>';

            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][guidelines_url]" id="guidelines_url_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][icon_name]" id="icon_name_' + $grid_row + '" value="" />';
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
