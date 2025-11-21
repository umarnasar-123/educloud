<?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'IP Address Registration')

@section('main')


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">IP Address Registration</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{ route('ipaddress-index') }}">IP Address Registration</a></li>
                    <li class="breadcrumb-item">IP Address View</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session()->get('error') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">

        <div class="col-md-12">
            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <h3 style="text-align:center;">IP Address Registration View</h3>
                    <div class="col-md-2">
                        <a href="{{ url('ipaddress/create') }}"
                            class="form-control btn btn-outline-dark btn-rounded"><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-plus-circle" style="margin-top: -2.5px" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                <path
                                    d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                            </svg> Create</a>
                    </div>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                            class="display nowrap table table-hover table-striped table-bordered">
                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>IP Addresses</th>
                                    <th>MAC Addresses</th>
                                    <th>Employee ID</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ip as $key => $val)
                                    <tr>
                                        <td>{{ $val->id }}</td>
                                        <td>{{ $val->ip_address }}</td>
                                        <td>{{ $val->mac_address }}</td>
                                        <td>{{ $val->emp_id }}</td>
                                        <td>
                                            @if ($val->status == 'Y')
                                                <span class="badge rounded-pill badge-info right"
                                                    style="font-size: 13px"><svg xmlns="http://www.w3.org/2000/svg"
                                                        width="16" height="16" style="margin-top: -1px;"
                                                        fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
                                                        <path
                                                            d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                                        <path
                                                            d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
                                                    </svg> Assigned</span>
                                            @else
                                                <span class="badge rounded-pill badge-danger right"
                                                    style="font-size: 13px"><svg xmlns="http://www.w3.org/2000/svg"
                                                        width="16" height="16" style="margin-top: -1px;"
                                                        fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16">
                                                        <path
                                                            d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                                        <path
                                                            d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                                    </svg> Unassigned</span>
                                            @endif

                                        </td>
                                        <td>
                                            <a class="btn btn-primary"
                                                href="{{ url('ipaddress_edit') }}/{{ $val->id }}"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                    <path
                                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                    <path fill-rule="evenodd"
                                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z" />
                                                </svg> Edit</a>
                                            <form action="{{ route('ipaddress.destroy', $val->id) }}" method="Post"
                                                style="display: contents;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="delete" class="btn btn-warning"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                        <path
                                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                        <path
                                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                    </svg> Delete</button>

                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>IP Addresses</th>
                                    <th>MAC Addresses</th>
                                    <th>Employee ID</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('script')
    <script>
        $(function() {
            $("#example1").DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": true,
                    "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
                })
                .buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>


    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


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


    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>
        const d = new Date();
        let text = d.toString();
        document.getElementById("date_text").innerHTML = text;
    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function() {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' +
                $grid_row + '][name]" id="student_detail_description_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="text" class="form-control fpDecimal" name="student_detail[' +
                $grid_row + '][dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][check]" id="student_detail_qty_' + $grid_row + '" value="" />';
            $html += '</td>';

            $html += '</td>';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            setFieldFormat();
            $('#student_detail_product_id_' + $grid_row).select2({
                width: 'resolve'
            });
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
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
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
            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        $("#faculty").change(function() {
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function(data) {
                    $("#institute_id").html(data);
                }
            });
        });

        $("#nameTitle").change(function() {
            var selectedValue = $(this).val();

            var husbandName = 'Husband Name : <span class="danger">*</span>';
            var FatherName = 'Father Name : <span class="danger">*</span>';

            if (selectedValue == 7) {
                $("#fatherName").html(FatherName);
            } else if (selectedValue == 8) {
                $("#fatherName").html(husbandName);
            } else {
                $("#fatherName").html(FatherName);
            }
        });
    </script>

<script>

    $(document).on('change', '#search-button', function () {
        $.ajax({
            type: "POST",
            url: '{{route("getfaculty")}}',
            data: $('#std_id').serialize(),
            success: function (response) {
                var html = '';
                // console.log(html);
                // console.log(response.data.data.emp_id);
                $.each(response.response.data, function (i, v) {
                    console.log(v.emp_name);
                    console.log(html);
                    //{{--html+= '<a href="{{route('all-notification')}}">';--}}
                    // html+= '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                    // html+= ' <div class="mail-contnet">';
                    // html+= ' <h5>'+v.emp_name+'</h5> <span class="">'+v.emp_name+'</span>  </div></a>';
                    // html += '<input type="text" class="form-control"  required id="std_type" name="std_type" value="' + v.std_type + '"  placeholder="Employe ID"></row>';
                    // html += '<input type="text" class="form-control"  required id="name" name="name" value="' + v.name + '" placeholder="Employe Name">';
                    // html += '<option value="'+v.emp_id+'" name="nameees">"'+v.emp_name+'"</option>'
                    // $('#search-buttons').get(0).options[$('#search-buttons').get(0).options.length] = new Option(item[v].emp_name, item[v].emp_id);
                    $("#sel_user").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");
                    // $('#nameee').val(v.emp_name);
                    // $('#nameees').val(v.emp_name);
                })

                // $('.nameees').html(html);
            }
        });
    });


</script>
// **********************************************************************************

<script>
    $(document).ready(function () {
        // Setup - add a text input to each footer cell
        $('#example23 tfoot th').each(function () {
            var title = $(this).text();
            $(this).html('<input type="text" placeholder="Search ' + title + '" />');
        });

    });


    $(document).ready(function() {
        // responsive table
        $('#config-table').DataTable({
            responsive: true
        });
        $('#example23').DataTable({
            initComplete: function () {
                // Apply the search
                this.api()
                    .columns()
                    .every(function () {
                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function () {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            },
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel,').addClass('btn btn-primary');
    });


</script>

@endsection
