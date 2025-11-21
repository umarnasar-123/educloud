<?php
// <?php
use Carbon\Carbon;

?>
@extends('layout.main')
@section('title','Fee Submission')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Studente Registration</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Studente Registration</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <form action="{{url('clg_update_std_fee')}}/{{$clg_fees->id}}" id="std_id" class="validation-wizard wizard-circle"
          method="post" enctype="multipart/form-data">
        @csrf

        <div class="row">


            <div class="col-12">

                <div class="card">
                    <div class="card-body" style="background: #cccccc9c;">
                        <!-- <h4 class="card-title">Search Studente</h4> -->

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Student Id</label>
                                    <select class=" custom-select form-control " id="search-button" name="std_id"
                                            required>

                                        <option value="">--- Choose ---</option>

                                        @foreach($students as $student)
                                            <option value="{{$student->id}}" {{($student->id == $clg_fees->std_id)?"selected='true'":''}}> {{$student->name}}
                                                --{{$student->id}} </option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>

                    </div>


                </div>
            </div>


        </div>


        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <section>
                        {{--                            *****************************************************************************--}}

                        <hr class="m-t-0 m-b-40">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="table-responsive form-group">
                                    <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                           style="text-align: center;">
                                        <thead>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                       class="btn btn-xs btn-success"
                                                                       href="javascript:void(0);">Add</a></td>
                                            <td style="width: 120px;">MONTH</td>
                                            <td style="width: 300px;">FEE ID</td>
                                            <td style="width: 300px;">AMOUNT</td>

                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                       class="btn btn-xs btn-success"
                                                                       href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                            <td>
                                                <select class="custom-select form-control " required id="monthes" name="student_detail[1][month]">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="January" {{("January" == $clg_fees->month)?"selected='true'":''}}>January</option>
                                                    <option value="Febuary" {{("Febuary" == $clg_fees->month)?"selected='true'":''}} >Febuary</option>
                                                    <option value="March"  {{("March" == $clg_fees->month)?"selected='true'":''}}>March</option>
                                                    <option value="April" {{("April" == $clg_fees->month)?"selected='true'":''}} >April</option>
                                                    <option value="May"  {{("May" == $clg_fees->month)?"selected='true'":''}}>May</option>
                                                    <option value="June" {{("June" == $clg_fees->month)?"selected='true'":''}} >June</option>
                                                    <option value="July" {{("v" == $clg_fees->month)?"selected='true'":''}} >July</option>
                                                    <option value="August"  {{("August" == $clg_fees->month)?"selected='true'":''}}>August</option>
                                                    <option value="September"  {{("September" == $clg_fees->month)?"selected='true'":''}} >September</option>
                                                    <option value="October"  {{("October" == $clg_fees->month)?"selected='true'":''}}>October</option>
                                                    <option value="November" {{("November" == $clg_fees->month)?"selected='true'":''}} >November</option>
                                                    <option value="December"  {{("December" == $clg_fees->month)?"selected='true'":''}}>December</option>
                                                </select>

                                            </td>

                                            <td>

                                                <select class="custom-select form-control " required id="search_amount"
                                                        name="student_detail[1][fee_id]" onchange="GetFee(this);">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($fees as $fee)
                                                        <option value="{{$fee->id}}" {{($fee->id == $clg_fees->fee_id)?"selected='true'":''}}>{{$fee->name}}
                                                            --{{$fee->id}}</option>
                                                    @endforeach
                                                </select>


                                            </td>

                                            <td>
                                                <input style="min-width: 100px;" type="number"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][amount]"
                                                       id="amounts" value="{{$clg_fees->amount}}"/>

                                                <input style="min-width: 100px;" type="hidden"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][id]"
                                                       id="id" value="{{$clg_fees->id}}"/>

                                            </td>


                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                        </tr>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row float-lg-right float-md-right">
                            <div class="form-group">
                                <input type="submit" value="submit">
                                {{--        <button id="submit" type="button" class="btn btn-dark">Submit</button>--}}
                            </div>
                        </div>


                    </section>

                </div>
            </div>
        </div>
    </form>

    </div>

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>


{{--    // ******************************Student Name And Type****************************************************--}}

    <script>

        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("get_student")}}',
                data: $('#std_id').serialize(),
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $.each(response.response.data, function (i, v) {
                        console.log(v.std_id);
                        console.log(html);
                        //{{--html+= '<a href="{{route('all-notification')}}">';--}}
                        // html+= '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        // html+= ' <div class="mail-contnet">';
                        // html+= ' <h5>'+v.emp_name+'</h5> <span class="">'+v.emp_name+'</span>  </div></a>';
                        html += '<input type="text" class="form-control"  required id="std_type" name="std_type" value="' + v.std_type + '"  placeholder="Employe ID"></row>';
                        html += '<input type="text" class="form-control"  required id="name" name="name" value="' + v.name + '" placeholder="Employe Name">';
                        $('#name').val(v.name);
                        $('#std_type').val(v.std_type);
                    })

                    // $('.emp_namee').html(html);
                }
            });
        });


    </script>
{{--    // **********************************************************************************--}}
{{--    // ******************************Fee Amount****************************************************--}}

    <script>






        function GetFee($obj) {

            console.log($obj.value);
            var fee_id  =$obj.value;
            $.ajax({
                type: "POST",
                url: '{{route("get_fee_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {fee_id:fee_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $.each(response.response.data, function (i, v) {
                        console.log(v);
                        console.log(html);
                        html += '<input type="number" class="form-control"  required id="amounts" name="amount" value="' + v.amount + '"  placeholder="Employe ID"></row>';
                        $('#amounts').val(v.amount);
                        // $('#std_type').val(v.std_type);
                    })

                    // $('.emp_namee').html(html);
                }
            });

        }


    </script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    {{--    ***********************************************************************--}}

    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][month]" id="student_detail_description_' + $grid_row + '"/>';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" class="form-control" id="monthes' + $grid_row + '" name="student_detail[' + $grid_row + '][month]" required>';
            $html += '<option>Choose --</option>';
            // $services.forEach(function ($service) {
            $html += '<option value="January">January </option>';
            $html += '<option value="Febuary">Febuary </option>';
            $html += '<option value="March">March </option>';
            $html += '<option value="April">April </option>';
            $html += '<option value="May">May </option>';
            $html += '<option value="June">June </option>';
            $html += '<option value="July">July </option>';
            $html += '<option value="August">August </option>';
            $html += '<option value="September">September </option>';
            $html += '<option value="October">October </option>';
            $html += '<option value="November">November </option>';
            $html += '<option value="December">December </option>';
            // });
            $html += '</select>';
            $html += '</div>';
            $html += '</td>'

            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" class="form-control" id="search_amount' + $grid_row + '" name="student_detail[' + $grid_row + '][fee_id]" required>';
            $html += '<option></option>';
            // $students.forEach(function ($student) {
            @foreach($fees as $fee)
                $html += '<option value="{{$fee->id}}">{{$fee->name}}-{{$fee->amount}} </option>';
            // });
            @endforeach
            $html += '</select>';
            $html += '</div>';
            $html += '</td>'

            // $html += '<td>';
            // $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][fee_id]" id="student_detail_description_' + $grid_row + '"/>';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][amount]" id="amounts' + $grid_row + '"  />';
            $html += '</td>';


            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_detail_product_id_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
            console.log($grid_row)
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }







    </script>
@endsection
