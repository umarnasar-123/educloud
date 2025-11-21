@extends('layout.degreemain')
@section('title','Convocation Dashboard')

@section('degreemain')


<style>
    .page-wrapper {
        background-color: #fff;
    }


    .one_sf {
        background: #0080001a !important;
        border-radius: 10px !important;
        /* vertical-align: middle !important; */
        /* position: relative; */
        flex: 0 0 49%;
        max-width: 49%;
    }

    .one_sf_row {
        gap: 10px;
        padding-top: 50px !important;
    }

    .one_sf_row .one_sf:nth-child(1) {
        flex: 0 0 25%;
        max-width: 25%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .one_sf_row .one_sf:nth-child(2) {
        flex: 0 0 74%;
        max-width: 74%;
        padding: 0px 50px;
        margin: 0;
    }

    .one_sf_row .one_sf:nth-child(2) table tr td {
        padding: 15px 0;
        border-bottom: 1px solid #fff;
    }

    .one_sf_row .one_sf:nth-child(2) table tr:last-child td {
        border: 0;
    }

    .one_sf .img21 {
        border-radius: 10px;
    }
    @media only screen and (max-width: 480px){
        /*.img21{*/
        /*    margin-top: 76px;*/
        /*    width: 220px;*/
        /*    height: 150px;*/
        /*}*/
        .one_sf_row .one_sf:nth-child(1) {
            flex: 0 0 25%;
            max-width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .one_sf:nth-child(2) {
            flex: 0 0 74%;
            max-width: 100%;
            /* padding: 0px 50px; */
            margin: 0;
        }

    }

</style>
<h1>assaasa</h1>
    {{--    @foreach($students as $key =>$project)--}}


<div class="container-fluid" style="background-color: white">
    <div class="row one_sf_row">
        <div class="col-lg-3 col-md-9 col-sm-12 one_sf">
            <div class="white-box text-center" data-aos="fade-down"
                 data-aos-easing="linear" data-aos-duration="2000">
                <?php

                $image = '';
                //if ($val->ticket_owner_type == 'Student'  ){
                $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                    ->where('student_id',$userdata[0]->student_id)
                    ->first();

                isset($image_blob) ? $image = $image_blob->pic : '';
                ?>
                <img class="img21" src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}">
                <p style="margin-bottom: 0; margin-top: 30px;"><strong>Email:</strong> {{$userdata[0]->student_email}}</p>
                <p style="margin-bottom: 0;"><strong>Roll No:</strong> {{$userdata[0]->roll_no}}</p>
            </div>
        </div>
        <div class="col-lg-9 col-md-9 col-sm-12 empinfo one_sf">

            <h3 class="box-title m-t-40">Personal Information</h3>
            <div class="table-responsive">
                <table class="table" data-aos="zoom-out-up" data-aos-easing="ease-out-cubic"
                       data-aos-duration="2000" style="overflow: hidden;">
                    <tbody >
                    <tr >
                        <td width="390">Student Name :</td>
                        <td > {{$userdata[0]->student_name}} </td>
                    </tr>
                    <tr>
                        <td>Father Name :</td>
                        <td> {{$userdata[0]->father_name}} </td>
                    </tr>
                    <tr>
                        <td>Date Of Birth :</td>
                        <td> {{$userdata[0]->dob}} </td>
                    </tr>
                    <tr>
                        <td>Gender :</td>
                        <td> {{$userdata[0]->gender}} </td>
                    </tr>
                    <tr>
                        <td>Cell :</td>
                        <td> {{$userdata[0]->student_cell_no}} </td>
                    </tr>
                    <tr>
                        <td>Student Nic :</td>
                        <!-- <td>  -->
                        <!-- $user_profile->nic | -->
                        <!-- <div class=" label label-table label-danger">Expire Date :</div> -->
                        <td>{{$userdata[0]->student_nic}} </td>
                        <!-- </td> -->
                    </tr>


                    </tbody>
                </table>
            </div>

        </div>
        <div class="col-lg-3 col-md-3 col-sm-12"></div>


        @if($userdata[0]->convocation == 'Yes')
            <div class="col-lg-6 col-md-6 col-sm-12" style="margin-top: 40px;">
                <h3>You Have Already Submitted Your Response Thanks</h3>
            </div>
            @elseif($userdata[0]->convocation == 'No')
            <h3>You Have Already Submitted Your Response Thanks</h3>

        @else
            <div class="col-lg-3 col-md-4 col-sm-12 one_sf" style="margin-top: 40px;">
                <center> <h4 style="font-weight: bolder;padding-top: 22px;"> Are you willing to attend this convocation</h4></center>
                <center>
                    <div class="col-md-4 form-select required" style="padding-bottom: 28px;">
                        <label>Convocation Status</label>
                        <form class="form" method="post" action="{{route('convocation-save')}}">
                            @CSRF
                            <select class="form-control" id="transaction_mode" name="transaction_mode" required>
                                <option value="slct">Select Option</option>
                                <option value="Yes" >Yes</option>
                                <option value="No">No</option>
                            </select>
                    </div>

                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <label>Student Nic</label>
                            <input type="text" class="form-control" value="{{$userdata[0]->student_nic}}">
                        </div>
                        <div class="col-md-4">
                            <label>Student Email</label>
                            <input type="text" class="form-control" value="{{$userdata[0]->student_email}}">
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8" style="padding-bottom: 20px;">
                            <label>Student Address</label>
                            <input type="text" class="form-control" value="{{$userdata[0]->current_address}}">
                        </div>
                    </div>

                </center>
            </div>

        @endif






    </div>
</div>


    {{--    ****************************Attendance*************************************************--}}

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary">


                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>
                                    <div class="table-responsive m-t-40 d-none" id="coa_account" style="margin-top: -8px;">
                                        <h1 style="text-align: center">Fill the Information Below For Convocation</h1>
{{--                                        <sub>Only Allow Blood Relatives i.e Parents, Siblings, </sub>--}}

                                            <input type="hidden" name="std_id" value="{{$userdata[0]->student_id}}">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive form-group">
                                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                                               style="text-align: center;">
                                                            <thead>
                                                            <tr align="center">
{{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
{{--                                                                                           class="btn btn-xs btn-success"--}}
{{--                                                                                           href="javascript:void(0);">Add</a></td>--}}
                                                                <td style="width: 300px;">Guest Name</td>
                                                                <td style="width: 300px;">Guest Nic</td>
                                                                <td style="width: 120px;">Relationship With Guest</td>
{{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
{{--                                                                                           class="btn btn-xs btn-success" href="javascript:void(0);">--}}
{{--                                                                        Add</a></td>--}}
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr id="grid_row_1" data-row_id="1">
{{--                                                                <td style="vertical-align: middle;">--}}
{{--                                                                    <a onclick="removeRow(this);" title="Remove"--}}
{{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
{{--                                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
{{--                                                                </td>--}}
                                                                <td>
                                                                    <input style="min-width: 200px;" required  placeholder="Guest Name" type="text" class="form-control " name="student_detail[1][s_name]" id="student_detail_description_1" pattern="[a-zA-Z'-'\s]*"/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" required type="text" pattern="\d*" maxlength="13" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control fpDecimal" name="student_detail[1][s_nic]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_1" value=""/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" required type="text" class="form-control" name="student_detail[1][s_rel]" id="student_detail_rate_1" value="" placeholder="Relationship With Guest"/>
                                                                      </td>




{{--                                                                <td style="vertical-align: middle;">--}}
{{--                                                                    <a onclick="removeRow(this);" title="Remove"--}}
{{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
{{--                                                                    </td>--}}
                                                            </tr>
                                                            <tr id="grid_row_2" data-row_id="2">
                                                                <td>
                                                                    <input style="min-width: 200px;" placeholder="Guest Name" type="text" class="form-control " name="student_detail[2][s_name]" id="student_detail_description_2" pattern="[a-zA-Z'-'\s]*"/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" type="text" pattern="\d*" maxlength="13" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control fpDecimal" name="student_detail[2][s_nic]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_1" value=""/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" type="text" class="form-control" name="student_detail[2][s_rel]" id="student_detail_rate_2" value="" placeholder="Relationship With Guest"/>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                            <tfoot>
                                                            </tfoot>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>


                                    </div>
                                    <center>
                                        @if($userdata[0]->convocation == 'No')
                                    <div class="btnlos">

                                    </div>

                                        @elseif($userdata[0]->convocation == 'Yes')
                                            <div class="btnlos">
                                                <a href="{{route('convocation-pdf')}}" class="btn btn-success">Print Card</a>
                                            </div>
                                        @else
                                            <div class="btnlos">
                                                <input type="submit" value="Submit" class="btn btn-success">
                                            </div>
                                        @endif
                                    </center>
                                    </form>
                                </div>


                                {{--                                *******************************************************--}}




                            </div>


                        </div>


                        {{--                        *************************************************************--}}


                        {{--                        **************************************************--}}

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--            *****************************************************************************--}}




    </div>


    </div>





@endsection




    @section('script')


        {{--    ************************************************************--}}

        <!-- start - This is for export functionality only -->
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
        <!-- end - This is for export functionality only -->
        {{--    *******************************************************--}}




        <script>

            $("#transaction_mode").on('change',function() {

                if(this.value == "Yes"){
                    $('#coa_account').removeClass('d-none');
                    // $("[name='official_doc']").attr('required',true);


                    // $('input[name=official_doc]').val('');
                    // $('input[name=start_date]').val('');
                }

                else {
                    $('#coa_account').addClass('d-none');

                    // $("[name='official_doc']").removeAttr('required');

                    // $('#start_date').removeClass('d-none');
                    // $("[name='start_date']").attr('required',true);

                }


            })

            // $(document).on('change', '#transaction_mode', function () {
            //     let transaction_mode = $('#transaction_mode').val();
            //
            //     const data = {
            //         transaction_mode: transaction_mode
            //     };
            //     if(transaction_mode == "slct") {
            //         $('#coa_account').removeClass('d-none');
            //
            //         $('#coa_account').addClass('d-none');
            //
            //     }
            //     if (transaction_mode == "MDF") {
            //         $('#coa_account').removeClass('d-none');
            //
            //     }
            //     if (transaction_mode == "withoutmdf") {
            //
            //         $('#coa_account').addClass('d-none');
            //     }
            //     $.ajaxSetup({
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         }
            //     });
            //     $.ajax({
            //         type: 'POST',
            //         url: '/ums_hamdard/public/ord/transactionMode',
            //         data: data,
            //         success: function (data) {
            //             $().html(data.html);
            //         }
            //     });
            // });

            $(document).ready(function () {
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
            var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

            $(document).on('click', '#btnAddGrid', function () {
                $html = '';
                $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 200px;" placeholder="Guest Name" type="text" class="form-control "  name="student_detail[' + $grid_row + '][s_name]" id="student_detail_description_' + $grid_row + '" />';
                $html += '</td>';
                $html += '<td>';
                // $html += '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
                $html += '<input style="min-width: 200px;" type="text" maxlength="13" class="form-control" name="student_detail[' + $grid_row + '][s_nic]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_' + $grid_row + '" value=""/>';
                $html += '</td>';
                $html += '<td>';
                // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][check]" id="student_detail_qty_' + $grid_row + '" value="" />';
                $html += '<input style="min-width: 200px;" type="text" class="form-control" name="student_detail[' + $grid_row + '][s_rel]" id="student_detail_qty_' + $grid_row + '" value="" placeholder="Relationship With Guest"/>';
                $html += '</td>';

                $html += '</td>';
                $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
                $html += '</tr>';

                $('#tblSaleInvoice tbody').append($html);
                setFieldFormat();
                $('#student_detail_product_id_' + $grid_row).select2({width: 'resolve'});
                $grid_row++;
            });

            function removeRow($obj) {
                //console.log($obj);
                var $row_id = $($obj).parent().parent().data('row_id');
                $('#grid_row_' + $row_id).remove();
                // calculateTotal();
            }
        </script>
        <script>
            $(document).ready(function () {
                // responsive table

                $('#example26').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
                $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            });

        </script>
    @endsection
