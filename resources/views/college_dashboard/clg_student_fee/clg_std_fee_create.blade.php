<?php
// <?php
use Carbon\Carbon;

?>
@extends('layout.main')
@section('title','Fee Submission')

@section('main')


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Fee Form </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Student Fee Form </li>
                    <li class="breadcrumb-item"><a href="{{url('/clg_std_fee_list')}}" style="color: red;font-weight: 700;">Student Fee List</a></li>
                    <li class="breadcrumb-item"><a href="{{url('/college/report')}}" style="color: rgb(0, 112, 239);font-weight: 700;">Student Fee Report</a></li>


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
        <div class="row">


            <div class="col-12">

                <div class="card">
                    <div class="card-body" style="background: #cccccc9c;">
                        <form action="{{url('get_student_program_wise')}}" method="get">
                        <div class="row">

                            <div class="col-md-4">
                                <label>Class:</label>
                                <div class='input-group mb-3'>
                                    <select class=" custom-select form-control " id="" name="searchemp" required>

                                        <option value="">--- Choose ---</option>
                                        @foreach($classes as $class)
                                            <option value="{{$class->id}}" @if(isset($searchedclass)) @if($searchedclass==$class->id) selected @endif @endif> {{$class->class}}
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
                                            <option value="{{$program->id}}" @if(isset($searchedprogram)) @if($searchedprogram==$program->id) selected @endif @endif> {{$program->name}}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <input type="submit" class="btn btn-dark" value="search" style="margin-top: 31px;">
                            </div>
                        </div>
                        </form>

                        </div>


                    </div>
                </div>
            </div>

{{--            *****************************************************************************************--}}
    <form action="{{route('clg_std_save_fee')}}" id="std_id" class="validation-wizard wizard-circle"
          method="post" enctype="multipart/form-data">
        @csrf
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body" style="background: #cccccc9c;">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Student Id</label>
                                        <select class="select2 custom-select form-control " id="search-button" name="std_id"
                                                required>
                                            <option value="">--- Choose ---</option>
                                            @foreach($students as $student)
                                                <option value="{{$student->id}}"> {{$student->name}}
                                                    --{{$student->id}} </option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Student Name</label>
                                        <input type="text" class="form-control" required id="name" name="name"
                                               placeholder="Student Name" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Student Type</label>
                                        <input type="text" class="form-control" required id="std_type" name="std_type"
                                               placeholder="Student  Type" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group d-none">
                                            <label for="exampleInputEmail1">Student Type</label>
                                            <input type="text" class="form-control" id="percentage" name="percentage"
                                                   placeholder="Discount Percentage">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
{{--            ***********************************************************************************--}}
            <div class="col-md-4"></div>
            <div class="col-md-6"></div>
            <div class="col-md-2">
                <div class= "form-group" >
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
                                                <td style="width: 200px;">AMOUNT</td>
                                                <td style="width: 200px;">REMAINING AMOUNT</td>
                                                <td style="width: 200px;">DISCOUNT PERCENTAGE</td>
                                                <td style="width: 200px;">TOTAL FEE</td>
                                                <td style="width: 200px;">NARRATION</td>

                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);">
                                                        Add</a></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr id="grid_row_1" data-row_id="1">
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <input type="text" class="form-control" id="total_amounts" name="total_amount"
                                               placeholder="Total Amount ">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="submit" class="btn btn-dark" value="submit">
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
    <script>


        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';

            $html += '<td style="min-width: 100px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 100px;" class="form-control" id="monthes_' + $grid_row + '"  name="student_detail[' + $grid_row + '][month]" required>';
            $html += '<option value="">Choose --</option>';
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
                $html += '<select style="min-width: 150px;" onchange="GetFee(this);"  class="form-control" id="fee_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][fee_id]" required>';
            $html += '<option></option>';
            @foreach($fees as $fee)
                $html += '<option value="{{$fee->id}}">{{$fee->name}}-{{$fee->amount}}-{{$fee->year}} </option>';
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>'
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text"  class="form-control fpDecimal" name="student_detail[' + $grid_row + '][amount]" id="amounts_' + $grid_row + '"  data-row_id="' + $grid_row + '"  required />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text"  class="form-control fpDecimal" name="student_detail[' + $grid_row + '][balance]" id="balances_' + $grid_row + '"  data-row_id="' + $grid_row + '"  required value="0"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text"   value=""  onchange="calculateRowTotal(this);" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][percentage]" id="percentages_' + $grid_row + '"    data-row_id="' + $grid_row + '" required />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][total_fee]" id="total_fee_' + $grid_row + '"  />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 150px;"   type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][narration]" id="narration_' + $grid_row + '"  />';
            $html += '</td>';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';
            $('#tblSaleInvoice tbody').append($html);
            $grid_row++;
        });
        {{--    // ******************************Student Name And Type****************************************************--}}
        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("get_student")}}',
                data: $('#std_id').serialize(),
                success: function (response) {
                    console.log(response.response);
                    $('#name').val(response.response.data.name);
                    $('#std_type').val(response.response.data.std_types.name);
                    $('#percentage').val(response.response.data.std_types.percentage);
                    $('#percentages_1').val(response.response.data.std_types.percentage);
                    $('#tblSaleInvoice tbody').empty();
                }
            });
            $('#tblSaleInvoice tbody').empty();
        });
        {{--    // ******************************Fee Amount****************************************************--}}
        function GetFee($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            var row_id = $obj.getAttribute('data-row_id');
            var fee_id  =$obj.value;
            // console.log(fee_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_fee_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {fee_id:fee_id},
                success: function (response) {
                    console.log(response);
                    console.log(response.response);
                    $('#amounts_'+row_id+'').val(response.response.data.amount);
                    // if(response.response.data.name == 'Tution /MOnthly Fee' ){
                    //     calculateRowTotal(row_id);
                    // }
                    //    else{
                    //        // console.log('test');
                    //     $('#percentages_'+row_id+'' ).val(0);
                    //     calculateRowTotal(row_id);
                    // }
                    //
                    // })
                    //     calculateRowTotal(row_id);
                }
            });

        }
        function calculateTotal() {
            var $total_amount = 0;
            var $item_amount = 0;
            // var $item_total = 0;
            $('#tblSaleInvoice tbody tr').each(function () {
                $row_id = $(this).data('row_id');
                $gross_amount = $('#total_fee_' + $row_id).val();
                // $total_amount = $('#sale_invoice_detail_total_amount_' + $row_id).val();
                $item_amount += parseFloat($gross_amount);
                // $item_total += parseFloat($total_amount);
            })
            $('#total_amounts').val(parseFloat($item_amount, 2));
        }
        function calculateRowTotal($obj) {
            $row_id = $(this).data('row_id');
            var $row_id = $obj.getAttribute('data-row_id');
            // var fee_id  =$obj.value;
            var amount = parseInt($('#amounts_'+$row_id+'').val());
            var percentage = parseInt($('#percentages_'+$row_id+'' ).val());
            // console.log(amount);
            var amount1 = parseInt($('#balances_'+$row_id+'').val());

            console.log(blnc_amounts);
            var amounts =(amount * percentage)/100;
            var total=amount - percentage;
            var blnc_amounts= amount1 + total;
            var total_amount = parseFloat(blnc_amounts);
            $('#total_fee_'+$row_id+'' ).val(total_amount);
            calculateTotal()
        }

        function removeRow($obj) {
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
