@extends('layout.main')
@section('title','Result Submission Status')

@section('main')
    <?php

    $userinfo = Session::get('userinfo');
    //dd($userinfo->admin_user);


    ?>

        <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Result Submission Status</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Result Submission Status</li>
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
                        <h4 class="card-title">Result Submission Status</h4>
                        <h6 style="color: #9a0c02;">This page is used to View Result Status of Respective Faculty Members.</h6>
                        <hr>
                        <form action="{{url('/exam/result/submission/show')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search Offer Type</label>
                                        <select class="custom-select form-control" required id="offer_btn" name="offer_type">

                                            <option value="">--- Choose ---</option>
                                            @foreach($offer_type as $offer)
                                                <option value="{{$offer->a}}" @if(isset($data)) {{ ($offer->a == $data[0]) ? 'selected' : '' }}@endif>{{$offer->a}}</option>
                                            @endforeach
                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Project </label>
                                        <select class="custom-select form-control" required name="project_id" id="project_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($project as $projects)
                                                <option value="{{$projects->project_id}}" @if(isset($data)) {{ ($projects->project_id == $data[1]) ? 'selected' : '' }}@endif>{{$projects->project}}</option>
                                            @endforeach

                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Faculty</label>
                                        <select class="custom-select form-control " required onchange="getPrograms();" name="faculty_id" id="faculty_id">
                                            <option value="0">- Select -</option>
                                            @foreach($faculty as $faculty)
                                                <option value="{{$faculty->faculty_id}}" @if(isset($data)) {{ ($faculty->faculty_id == $data[2]) ? 'selected' : '' }}@endif>{{$faculty->faculty}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Program</label>
                                        <select class="custom-select form-control " required name="program" id="program">
                                            <option value="0">- Select -</option>

                                        </select>
                                    </div>
                                </div>
                            <div class="col-md-4">
                                <input type="submit" value="Search" class="btn btn-success">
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
                    <h4 class="card-title">Course Schedule
                    </h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <form action="{{route('submitted-to-completed-post')}}" method="POST">
                        @if($userinfo->admin_user=='Y')
                                @csrf
                            <button type="submit" class="btn btn-dark">Result Submitted To Completed</button>
                            <br>
                            <br>
                            <br>
                            @endif

                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"></th>
                                <th>Course Title</th>
                                <th>Teacher</th>
                                <th>Offer No</th>
                                <th>T.Marks</th>
                                <th>Sheet</th>
                                <th>Sheet</th>
                                <th>Submitted To</th>
                                <th>Result Status</th>
                            </tr >
                            </thead>
                            <tbody >
{{--                            <a id="ObeSheetA4" href="/print/obe/sheet/A4size/48491/8734/Fall-2023" target="_blank">3- Print OBE Sheet A4 Size</a>--}}
                            @foreach($result_sheet as $key => $result_sheets)
                                <tr>
                                    <td> <input type="checkbox" name="input[{{$key}}][offer_no]" value="{{$result_sheets->offer_no}}" class="checkItem"></td>
                                    <td>  {{$result_sheets->course_title}}</td>
                                    <td>  {{$result_sheets->teacher}}</td>
                                    <td>  {{$result_sheets->offer_no}}</td>
                                    <td>  {{$result_sheets->total_marks}}</td>
                                    <td><a class="btn btn-outline-success" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$result_sheets->offer_no.'/'.$result_sheets->course_id.'/'.$result_sheets->offer_type)}}">OBE Sheet</a></td>
                                    <td>
{{--                                        <form method="get" target="_blank" action="{{url()}}">--}}
{{--                                            @csrf--}}
                                            <input type="hidden" name="offer">
                                        <a
                                            target="_blank"
                                            href="{{url('print/non/obe/sheet/'.$result_sheets->offer_no.'/'.$result_sheets->course_id.'/'.$result_sheets->offer_type)}}"
                                            class="btn btn-outline-success"
                                            rel="noopener noreferrer"
                                            aria-label="Print the Non-OBE Sheet for the selected course and offer">
                                            Print Non-OBE Sheet
                                        </a>

                                        {{--                                        </form >--}}
                                    </td>
                                    <td>{{$result_sheets->emp_name}}</td>
                                    <td>  {{$result_sheets->result_status}}</td>

                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        </form>
                    </div>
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getPrograms() {
            // console.log();
            $('#program').html('');
            let offer_btn = $('#offer_btn').val();
            let project_id = $('#project_id').val();
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamprogram')}}',
                data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#program").empty();
                    $("#program").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        //console.log(v.offer_id);
                        //console.log(html);
                        $("#program").append("<option value='"+v.offer_id+"'>"+v.program+"</option>");
                    })
                }
            });
        }
        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id  =$obj.value;
            //console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i,v) {
                        //console.log(v);
                        //console.log('Testing');
                        //console.log(v.treatment_id);
                        $("#sel_user").append("<option value='Regular' data-num="+v.regular_rate+" >Regular Rate "+v.regular_rate+"</option>");
                        $("#sel_user").append("<option value='Executive' data-num="+v.executive_rate+">Executive Rate "+v.executive_rate+"</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num="+v.fast_track_rate+">Fast Track Rate "+v.fast_track_rate+"</option>");
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    //console.log(response.response.data.regular_rate);
                    //console.log(response.response);
                }
            });
        }

        // $('#sel_user').on('change',function(){
        //
        //     var amount = $("#sel_user ").find(":selected").attr('data-num');
        //
        //     $("#amount").val(amount);
        //
        // })
        //
        // $('#search-button').on('change',function(){
        //
        //     $("#amount").val('');
        //
        // })

        $('#checkAll').click(function() {
            $('.checkItem').prop('checked', this.checked);
        });

        $('.checkItem').click(function() {
            if (!$(this).prop('checked')) {
                $('#checkAll').prop('checked', false);
            }

            if ($('.checkItem:checked').length === $('.checkItem').length) {
                $('#checkAll').prop('checked', true);
            }
        });


    </script>
    <script>
        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()

        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);

            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
