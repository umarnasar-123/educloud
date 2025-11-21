<?php
// <?php
use Carbon\Carbon;

?>
@extends('layout.main')
@section('title','Fee Submission')

@section('main')


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Studente Fee Form </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Studente Fee Form </li>

                </ol>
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

{{--    <form action="{{route('clg_std_save_fee')}}" id="std_id" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">--}}


        <form action="{{url('get_exam_head')}}" method="get">
            @csrf
            <div class="row">



                <div class="col-md-4">
                    <label>Class:</label>
                    <div class='input-group mb-3'>
                        <select class=" custom-select form-control " id="" name="searchemp" required>

                            <option value="">--- Choose ---</option>
                            @foreach($classes as $class)
                                <option value="{{$class->id}}"> {{$class->class}}
                                </option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="col-md-4">
                    <label>Program:</label>
                    <div class='input-group mb-3'>
                        <select class=" custom-select form-control " id="" name="searchprogram" required>

                            <option value="">--- Choose ---</option>
                            @foreach($programs as $program)
                                <option value="{{$program->id}}"> {{$program->name}}
                                </option>
                            @endforeach

                        </select>

                    </div>
                </div>

                <div class="col-md-4">
                    <label>Exam Head:</label>
                    <div class='input-group mb-3'>
                        <select class=" custom-select form-control " id="" name="searchexamhead" required>

                            <option value="">--- Choose ---</option>
                            @foreach($exams as $exam)
                                <option value="{{$exam->id}}"> {{$exam->exam_name}}
                                </option>
                            @endforeach

                        </select>

                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-4"></div>
                <div class="col-md-2"></div>
                <div class="col-md-2">
                    <div class='input-group' style="margin-top: 30px;">
                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                            <i
                                class="fa fa-plus-circle"></i>Search
                        </button>
                    </div>
                </div>

            </div>
        </form>

            {{--            <div class="row float-lg-right float-md-right">--}}
            {{--                <div class="row ">--}}
            <div class="col-md-4"></div>
            <div class="col-md-6"></div>
            <div class="col-md-2">
                <div class= "form-group" >
                    {{--                           <center>--}}
                    {{--                           "/sale_invoice_pdf?id=' . $row->id . '"--}}
                    {{--                           <button class="btn btn-primary" ><a href="{{url('clg_std_fee_pdf')}}"  style="color:white;" type="button">Print Vochuer</a></button>--}}
                    {{--                                                            <input type="submit" class="btn btn-dark" value="Print Vochuer">--}}

                    {{--                           </center>--}}

                </div>
            </div>
            {{--                </div>--}}

            {{--            </div>--}}
            <div class="col-md-12">

                <div class="card wizard-content">

                    <div class="card-body" style="background: #dee2e6;">

                        <section>
                            {{--                            *****************************************************************************--}}

                            <hr class="m-t-0 m-b-40">

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive form-group">
                                        <form action="{{url('save_exam_record')}}" method="POST">
                                        <div class="row">
                                            <div class="col-md-4"></div>
                                            <div class="col-md-4">
                                                <label>Studentr Nameg:</label>
                                                <div class='input-group mb-3'>
                                                    <select class=" custom-select form-control " id="" name="std_id" required>

                                                        <option value="">--- Choose ---</option>
                                                        @if (count($posts))
                                                            @foreach ( $posts as $key => $val )
                                                                <option value="{{$val->id}}"> {{$val->name}}
                                                                </option>
                                                            @endforeach
                                                        @endif

                                                    </select>

                                                </div>
                                            </div>
                                        </div>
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
                                                <td style="width: 300px;">DISCOUNT PERCENTAGE</td>
                                                <td style="width: 300px;">TOTAL FEE</td>

                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);">
                                                        Add</a></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr id="grid_row_1" data-row_id="1">
                                                {{--                                            <td>--}}
                                                {{--                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"--}}
                                                {{--                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
                                                {{--                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                                {{--                                            </td>--}}
                                                {{--                                            <td>--}}
                                                {{--                                                <select class="custom-select form-control " required id="monthes" name="student_detail[1][month]">--}}
                                                {{--                                                    <option value="">--- Choose ---</option>--}}
                                                {{--                                                    <option value="January">January</option>--}}
                                                {{--                                                    <option value="Febuary">Febuary</option>--}}
                                                {{--                                                    <option value="March">March</option>--}}
                                                {{--                                                    <option value="April">April</option>--}}
                                                {{--                                                    <option value="May">May</option>--}}
                                                {{--                                                    <option value="June">June</option>--}}
                                                {{--                                                    <option value="July">July</option>--}}
                                                {{--                                                    <option value="August">August</option>--}}
                                                {{--                                                    <option value="September">September</option>--}}
                                                {{--                                                    <option value="October">October</option>--}}
                                                {{--                                                    <option value="November">November</option>--}}
                                                {{--                                                    <option value="December">December</option>--}}
                                                {{--                                                </select>--}}

                                                {{--                                            </td>--}}

                                                {{--                                            <td>--}}

                                                {{--                                                <select class="custom-select form-control " required id="search_amount" data-row_id="1"--}}
                                                {{--                                                        name="student_detail[1][fee_id]" onchange="GetFee(this);">--}}
                                                {{--                                                    <option value="">--- Choose ---</option>--}}
                                                {{--                                                    @foreach($fees as $fee)--}}
                                                {{--                                                        <option value="{{$fee->id}}">{{$fee->name}}--}}
                                                {{--                                                            --{{$fee->amount}}</option>--}}
                                                {{--                                                    @endforeach--}}
                                                {{--                                                </select>--}}


                                                {{--                                            </td>--}}

                                                {{--                                            <td>--}}
                                                {{--                                                <input style="min-width: 100px;" type="number"--}}
                                                {{--                                                       class="form-control fpDecimal"--}}
                                                {{--                                                       name="student_detail[1][amount]"--}}
                                                {{--                                                         id="amounts_1" value=""/>--}}


                                                {{--                                            </td>--}}
                                                {{--                                            <td>--}}
                                                {{--                                                <input style="min-width: 100px;" type="text"--}}
                                                {{--                                                       class="form-control fpDecimal"--}}
                                                {{--                                                       name="student_detail[1][percentage]"--}}
                                                {{--                                                       id="percentages_1" />--}}

                                                {{--                                            </td>--}}
                                                {{--                                            <td>--}}
                                                {{--                                                <input style="min-width: 100px;" type="text"--}}
                                                {{--                                                       class="form-control fpDecimal"--}}
                                                {{--                                                       name="student_detail[1][total_fee]"--}}
                                                {{--                                                       id="total_fee_1" value=""/>--}}

                                                {{--                                            </td>--}}
                                                {{--                                            <td>--}}
                                                {{--                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"--}}
                                                {{--                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
                                                {{--                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                                {{--                                            </td>--}}
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{--                        <div class="row float-lg-right float-md-right">--}}
                            <div class="row">
                                {{--                            <div class="col-md-2">--}}
                                {{--                                <label for="exampleInputEmail1">Student Type</label>--}}
                                {{--                            </div>--}}
                                <div class="col-md-4">

                                    <div class="form-group ">

                                        <input type="text" class="form-control" id="total_amounts" name="total_amount"
                                               placeholder="Total Amount ">


                                    </div>
                                </div>
                                {{--                            <div class="col-md-4">--}}
                                <div class="form-group">
                                    <input type="submit" class="btn btn-dark" value="submit">
                                </div>
                                {{--                            </div>--}}
                                &nbsp;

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
{{--    <script>--}}


{{--        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;--}}

{{--        $(document).on('click', '#btnAddGrid', function () {--}}
{{--            $html = '';--}}
{{--            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';--}}
{{--            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';--}}
{{--            $html += '</td>';--}}

{{--            $html += '<td style="min-width: 150px;">';--}}
{{--            $html += '<div class="">';--}}
{{--            $html += '<select style="min-width: 150px;" class="form-control" id="monthes_' + $grid_row + '"  name="student_detail[' + $grid_row + '][month]" required>';--}}
{{--            $html += '<option value="">Choose --</option>';--}}
{{--            // $services.forEach(function ($service) {--}}
{{--            $html += '<option value="January">January </option>';--}}
{{--            $html += '<option value="Febuary">Febuary </option>';--}}
{{--            $html += '<option value="March">March </option>';--}}
{{--            $html += '<option value="April">April </option>';--}}
{{--            $html += '<option value="May">May </option>';--}}
{{--            $html += '<option value="June">June </option>';--}}
{{--            $html += '<option value="July">July </option>';--}}
{{--            $html += '<option value="August">August </option>';--}}
{{--            $html += '<option value="September">September </option>';--}}
{{--            $html += '<option value="October">October </option>';--}}
{{--            $html += '<option value="November">November </option>';--}}
{{--            $html += '<option value="December">December </option>';--}}
{{--            // });--}}
{{--            $html += '</select>';--}}
{{--            $html += '</div>';--}}
{{--            $html += '</td>'--}}

{{--            $html += '<td style="min-width: 150px;">';--}}
{{--            $html += '<div class="">';--}}
{{--            --}}{{--$html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="search_amount_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][fee_id]" required>';--}}
{{--                --}}{{--$html += '<option></option>';--}}
{{--                --}}{{--@foreach($fees as $fee)--}}
{{--                --}}{{--    $html += '<option value="{{$fee->id}}">{{$fee->name}}-{{$fee->amount}} </option>';--}}
{{--                --}}{{--// });--}}
{{--                --}}{{--@endforeach--}}
{{--                $html += '<select style="min-width: 150px;" onchange="GetFee(this);"  class="form-control" id="fee_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][fee_id]" required>';--}}
{{--            $html += '<option></option>';--}}
{{--            @foreach($fees as $fee)--}}
{{--                $html += '<option value="{{$fee->id}}">{{$fee->name}}-{{$fee->amount}}-{{$fee->year}} </option>';--}}
{{--            // });--}}
{{--            @endforeach--}}

{{--                $html += '</select>';--}}
{{--            // $html += '</select>';--}}
{{--            $html += '</div>';--}}
{{--            $html += '</td>'--}}

{{--            $html += '<td>';--}}
{{--            $html += '<input style="min-width: 100px;"   type="text"  class="form-control fpDecimal" name="student_detail[' + $grid_row + '][amount]" id="amounts_' + $grid_row + '"  data-row_id="' + $grid_row + '"  required />';--}}
{{--            $html += '</td>';--}}

{{--            $html += '<td>';--}}
{{--            $html += '<input style="min-width: 100px;"   type="text"   value="'+$("#percentage").val()+'"  class="form-control fpDecimal" name="student_detail[' + $grid_row + '][percentage]" id="percentages_' + $grid_row + '"    data-row_id="' + $grid_row + '" required />';--}}
{{--            $html += '</td>';--}}

{{--            $html += '<td>';--}}
{{--            $html += '<input style="min-width: 100px;"   type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][total_fee]" id="total_fee_' + $grid_row + '"  />';--}}
{{--            $html += '</td>';--}}

{{--            $html += '</td>';--}}
{{--            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';--}}
{{--            $html += '</tr>';--}}

{{--            $('#tblSaleInvoice tbody').append($html);--}}
{{--            $grid_row++;--}}
{{--        });--}}
{{--        --}}{{--    // ******************************Student Name And Type****************************************************--}}
{{--        $(document).on('change', '#search-button', function () {--}}
{{--            $.ajax({--}}
{{--                type: "POST",--}}
{{--                url: '{{route("get_student")}}',--}}
{{--                data: $('#std_id').serialize(),--}}
{{--                success: function (response) {--}}
{{--                    console.log(response.response);--}}
{{--                    $('#name').val(response.response.data.name);--}}
{{--                    $('#std_type').val(response.response.data.std_types.name);--}}
{{--                    $('#percentage').val(response.response.data.std_types.percentage);--}}
{{--                    $('#percentages_1').val(response.response.data.std_types.percentage);--}}
{{--                    $('#tblSaleInvoice tbody').empty();--}}
{{--                }--}}
{{--            });--}}
{{--            $('#tblSaleInvoice tbody').empty();--}}
{{--        });--}}
{{--        --}}{{--    // ******************************Fee Amount****************************************************--}}

{{--        function GetFee($obj) {--}}
{{--            // console.log($obj.getAttribute('data-row_id'))--}}
{{--            var row_id = $obj.getAttribute('data-row_id');--}}
{{--            var fee_id  =$obj.value;--}}
{{--            // console.log(fee_id)--}}
{{--            $.ajax({--}}
{{--                type: "POST",--}}
{{--                url: '{{route("get_fee_amount")}}',--}}
{{--                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},--}}
{{--                data: {fee_id:fee_id},--}}
{{--                success: function (response) {--}}
{{--                    console.log(response);--}}
{{--                    console.log(response.response);--}}
{{--                    $('#amounts_'+row_id+'').val(response.response.data.amount);--}}
{{--                    if(response.response.data.name == 'Tution /MOnthly Fee' ){--}}
{{--                        calculateRowTotal(row_id);--}}
{{--                    }--}}
{{--                    else{--}}
{{--                        // console.log('test');--}}
{{--                        $('#percentages_'+row_id+'' ).val(0);--}}
{{--                        calculateRowTotal(row_id);--}}
{{--                    }--}}
{{--                    //--}}
{{--                    // })--}}

{{--                }--}}
{{--            });--}}

{{--        }--}}
{{--        function calculateTotal() {--}}
{{--            var $total_amount = 0;--}}
{{--            var $item_amount = 0;--}}
{{--            // var $item_total = 0;--}}
{{--            console.log('test')--}}
{{--            $('#tblSaleInvoice tbody tr').each(function () {--}}
{{--                $row_id = $(this).data('row_id');--}}
{{--                $gross_amount = $('#total_fee_' + $row_id).val();--}}
{{--                // $total_amount = $('#sale_invoice_detail_total_amount_' + $row_id).val();--}}

{{--                $item_amount += parseFloat($gross_amount);--}}
{{--                // $item_total += parseFloat($total_amount);--}}
{{--            })--}}
{{--            $('#total_amounts').val(parseFloat($item_amount, 2));--}}
{{--        }--}}
{{--        function calculateRowTotal($row_id) {--}}
{{--            var amount = parseInt($('#amounts_'+$row_id+'').val());--}}
{{--            var percentage = parseInt($('#percentages_'+$row_id+'' ).val());--}}
{{--            // console.log(amount);--}}
{{--            var amounts =(amount * percentage)/100;--}}
{{--            var total=amount - amounts;--}}
{{--            var total_amount = parseFloat(total);--}}
{{--            $('#total_fee_'+$row_id+'' ).val(total_amount);--}}
{{--            calculateTotal()--}}
{{--        }--}}

{{--        function removeRow($obj) {--}}
{{--            var $row_id = $($obj).parent().parent().data('row_id');--}}
{{--            $('#grid_row_' + $row_id).remove();--}}
{{--            // calculateTotal();--}}
{{--        }--}}
{{--    </script>--}}
@endsection
