<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','College Mark Head')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create College Mark Head</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">College Mark Head</li>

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
                {{--                <div class="card-body" style="background: #cccccc9c;">--}}
                {{--                    <!-- <h4 class="card-title">Search Studente</h4> -->--}}

                {{--                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">--}}
                {{--                        @csrf--}}
                {{--                        <div class="form-group">--}}
                {{--                            --}}{{--                            <label for="exampleInputEmail1">College ID</label>--}}
                {{--                            <input type="text" class="form-control" id="search" name="search" placeholder="College ID or Name" required>--}}
                {{--                            <small id="emailHelp" class="form-text text-muted">Search Program by name or by ID</small>--}}
                {{--                            <div id="searchError" class="alert-danger"></div>--}}
                {{--                        </div>--}}
                {{--                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>--}}
                {{--                    </form>--}}
                {{--                </div>--}}
            </div>

        </div>


        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{url('clg_save_exam_marks')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Create College Mark Head </h6>
                        <section>
                            <div class="row">
                                {{--                                <div class="col-md-2"></div>--}}

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wlastName2"> Mark Marks  <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required"  id="" name="mark" >
                                        @if ($errors->has('name'))
                                            <div class="alert alert-danger" role="name">
                                                <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Subject Name</label>
                                        <select class="custom-select form-control " required id="subject_id" name="sub_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($subjects as $subject)
                                                <option value="{{$subject->id}}" >{{$subject->sub_name}}--{{$subject->program_id}}--{{$subject->class_id}}</option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                                {{--                                <div class="col-md-2"></div>--}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Exam Name</label>
                                        <select class="custom-select form-control " required id="exam_id" name="exam_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($exams as $exam)
                                                <option value="{{$exam->id}}" >{{$exam->exam_name}}</option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>


                            </div>

                            <!-- ****************************************************************** -->
                        </section>
                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>
        const d = new Date();
        let text = d.toString();
        document.getElementById("date_text").innerHTML = text;


    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][name]" id="student_detail_description_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][check]" id="student_detail_qty_' + $grid_row + '" value="" />';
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


        $(document).ready(function() {

            $(".international-inputmask").inputmask("+9(999)999-9999"),

                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $( "#empForm" ).submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function (){
            var searchInput = $("#search").val();

            if( searchInput.length > 2 ){
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        $("#faculty").change(function (){
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {_token:_token,
                    faculty_id:faculty_id},
                success: function (data) {
                    $("#institute_id").html(data);
                }
            });
        });

        $("#nameTitle").change(function (){
            var selectedValue = $(this).val();

            var husbandName = 'Husband Name : <span class="danger">*</span>';
            var FatherName = 'Father Name : <span class="danger">*</span>';

            if( selectedValue == 7 ){
                $("#fatherName").html(FatherName);
            } else if( selectedValue == 8 ){
                $("#fatherName").html(husbandName);
            } else {
                $("#fatherName").html(FatherName);
            }
        });

        {{--$("#dept").change(function (){--}}
        {{--    alert('aa');--}}
        {{--    var gh = $("#dept").val();--}}
        {{--    alert(gh);--}}

        {{--    return false;--}}
        {{--    var request = $.ajax({--}}
        {{--        url: "{{ url('/get/hod') }}",--}}
        {{--        type: "POST",--}}
        {{--        data: {id : menuId},--}}
        {{--        dataType: "html",--}}
        {{--        cache: false,--}}
        {{--        success: function(data){--}}
        {{--            //$("#resultarea").text(data);--}}
        {{--        }--}}
        {{--    });--}}
        {{--})--}}
    </script>
@endsection
