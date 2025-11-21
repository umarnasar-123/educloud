<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Edit Patient Treatment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Patient Treatment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Edit Patient Treatment</li>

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
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{url('update_patient_treatment')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">



                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Docotor Name:</label>

                                    <input type="hidden" class="form-control" id=""  readonly name="transaction_id" value="{{$patients->transaction_id}}">
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Remaining Amount:</label>
                                    <input type="text" class="form-control" id="remaining_amount"  reaadonly name="remaining_amount" value="{{$patients->paid}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Net Amount:</label>
                                    <input type="text" class="form-control" id="net_amount" readonly name="net_amount"  value="{{$patients->amount}}">
                                </div>
                            </div>



                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Paid Amount:</label>
                                    <input type="text" class="form-control" id="paid"  name="paid" onchange="calculateTotalAmount(this);"  value="{{$patients->paid}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Balance:</label>
                                    <input type="text" class="form-control" id="balance"  name="balance" readonly>
                                </div>
                            </div>
                        </div>





                        <div class="form-group">
                            <input type="submit" class="form-control" value="submit">
                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection
@section('script')
    <script>
        {{--function GetDoctor($obj) {--}}
        {{--// console.log($obj.getAttribute('data-row_id'))--}}
        {{--// var row_id = $obj.getAttribute('data-row_id');--}}
        {{--var department_id  =$obj.value;--}}
        {{--console.log(department_id)--}}
        {{--$.ajax({--}}
        {{--type: "POST",--}}
        {{--url: '{{route("get_department")}}',--}}
        {{--headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},--}}
        {{--data: {department_id:department_id},--}}
        {{--success: function (response) {--}}
        {{--console.log(response);--}}
        {{--console.log(response.response);--}}
        {{--$('#doctor_id').val(response.response.data.emp_id);--}}

        {{--//--}}
        {{--// })--}}

        {{--}--}}
        {{--});--}}

        {{--}--}}
        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("get_department")}}',
                data: $('#department_id').serialize(),
                success: function (response) {
                    var html = 'response';
                    console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#doctor_id").empty();
                    $("#doctor_id").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.emp_id);
                        console.log(html);
                        $("#doctor_id").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");
                    })
                }
            });
        });

    </script>
    <script>


        function calculateTotalAmount($obj) {
            var amount = parseInt($('#remaining_amount').val());
            var qty = parseInt($('#paid' ).val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount - qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#balance').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
    </script>
@endsection

