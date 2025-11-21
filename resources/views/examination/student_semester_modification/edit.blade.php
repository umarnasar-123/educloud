@extends('layout.main')
@section('title','Edit Student Semester')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Student Exam (in Red means Modified)</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Exam (in Red means Modified)</li>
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


    {{--********************************new one *******************************************--}}
    {{--****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid">--}}

             <div class="row">
                 <div class="col-md-12">
                     <div class="card">
                         <div class="card-body">
                             <h4 class="card-title"></h4>
                             <h6 class="card-subtitle"></h6>
                             <div class="table-responsive m-t-40">
                                 <h3>Student Exam (in Red means Modified)</h3>
                                 <form action="{{ url('/update/studentsemestermodification') }}" method="POST">
                                    @csrf
                                
                                    <table id="example23" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="SelectAllRow"></th>
                                                <th>Course title</th>
                                                <th>Crhrs</th>
                                                <th>Semester ID</th>
                                                <th>Entry Date</th>
                                                <th>Entry User</th>
                                                <th>Obtained</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($results as $index => $row)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" name="delete_rows[]" value="{{ $row->student_id }}_{{ $row->offer_no }}_{{ $row->course_id }}">
                                                    </td>
                                
                                                    <td style="width: 300px;">
                                                        <input type="hidden" name="rows[{{ $index }}][student_id]" value="{{ $row->student_id }}">
                                                        <input type="hidden" name="rows[{{ $index }}][offer_no]" value="{{ $row->offer_no }}">
                                
                                                        <select name="rows[{{ $index }}][course_id]" class="custom-select form-control" required>
                                                            <option value="" selected>Select a course</option>
                                                            @foreach($courses as $accounts)
                                                                <option value="{{ $accounts->course_id }}" {{ $accounts->course_id == $row->course_id ? 'selected' : '' }}>
                                                                    {{ $accounts->course_title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                
                                                    <td>{{ $row->crhrs }}</td>
                                
                                                    <td>
                                                        <select name="rows[{{ $index }}][semester_id]" class="custom-select form-control" required>
                                                            <option value="" selected>Select a semester</option>
                                                            @foreach($semester as $accounts)
                                                                <option value="{{ $accounts->semester_id }}" {{ $accounts->semester_id == $row->semester_id ? 'selected' : '' }}>
                                                                    {{ $accounts->semester_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                
                                                    <td>{{ \Carbon\Carbon::parse($row->exam_date)->format('d-M-y') }}</td>
                                                    <td>{{ $row->entry_user_display }}</td>
                                                    <td>{{ $row->written_test_obt }}</td>
                                                    <td>{{ $row->written_test }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                
                                    <button type="submit" class="btn btn-primary ml-3">Update / Delete</button>
                                </form>
                                

                             </div>
                         </div>

                     </div>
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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


          document.getElementById('SelectAllRow').addEventListener('change', function () {
    document.querySelectorAll('input[name="delete_rows[]"]').forEach(cb => {
        cb.checked = this.checked;
    });
});


            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                const totalRows = $('.deleteRowbyCheckbox').length;
                const remainingRows = totalRows - selectedRows.length;


                if (remainingRows === 0) {
                    selectedRows.each(function() {
                        const row = $(this).closest('tr');
                        row.remove();
                    });

                } else {
                    selectedRows.each(function() {
                        const row = $(this).closest('tr');
                        row.remove();
                    });
                }

            });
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

@endsection
