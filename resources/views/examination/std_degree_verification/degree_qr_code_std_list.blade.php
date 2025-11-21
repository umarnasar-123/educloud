@extends('layout.main')
@section('title','Alumni Std QR Code')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Alumni Std QR Code</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Alumni Std QR Code</li>
                </ol>
                {{--                <a href="#" class="btn btn-success  d-lg-block m-l-15">--}}
                {{--                    <i class="fa fa-plus-circle"></i> Apply Leave</a>--}}
            </div>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>ENROLLMENT NO</th>
                                <th>STUDENT NAME</th>
                                <th>FATHER NAME</th>
                                <th>DOB</th>
                                <th>LAST EXAM YEAR</th>
                                <th>PROGRAM</th>
                                <th>DEGREE FRONT</th>
                                <th>Print</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $key => $val)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$val->enrollment_no}}</td>
                                    <td>{{$val->student_name}}</td>
                                    <td>{{$val->father_name}}</td>
                                    <td>{{$val->dob}}</td>
                                    <td>{{$val->last_exam}}</td>
                                    <td>{{$val->program}}</td>
                                    <td>
                                        @if($val->degree_status == 'Original')
                                        <a href="javascript:" class="btn btn-primary" onclick="printOrigianlDegree('{{$val->enrollment_no}}','{{$val->program}}')">Print Original Degree</a>
                                        @else
                                        <a href="javascript:" class="btn btn-warning" onclick="printOrigianlDegree('{{$val->enrollment_no}}','{{$val->program}}')">Print Duplicate Degree</a>
                                        @endif
                                    </td>
                                    <td><a href="{{url('/std/degree/back-side/print/'.encrypt($val->enrollment_no))}}" target="_blank">Print QR-Code</a></td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>




        </div>

    </div>

{{--    <a href="{{url('/std/degree/front-side/print/'.encrypt($val->enrollment_no))}}">Print Original Degree</a>--}}

    <!-- Modal -->
    <form action="{{route('std-degree-frontside-PDF')}}" method="post" target="_blank">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Degree Serial Form</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                        @csrf
                            <div class="form-group" id="">
                                <label>Enrollment No</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control enrollmentNo" id="enrollmentNo" name="enrollmentNo" readonly>
                                </div>
                            </div>

                    <div class="form-group" id="">
                        <label>Program</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control programName" id="programName" name="programName" readonly>
                        </div>
                    </div>

                        <div class="form-group" id="">
                            <label>Degree Serial No</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control degreeCode" id="degreeCode" name="degreeCode" required>
                            </div>
                        </div>

                    <div class="form-group" id="">
                        <label>Degree Print Date</label>
                        <div class="input-group mb-3">
                            @php
                            $lastDate = DB::table('degree_serial')->select('degree_print_date')->orderBy('degree_print_date','desc')->first();
                            if(!empty($lastDate)){
                                $setDate = date('Y-m-d', strtotime($lastDate->degree_print_date));
                            } else {
                                $setDate = date('Y-m-d');
                            }
                            @endphp
                            <input type="date" class="form-control degreeDate" id="degreeDate" name="degreeDate" value="{{$setDate}}" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>

            </div>
        </div>
    </div>
    </form>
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
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


        function printOrigianlDegree(enrollment,program){
            //alert(enrollment);

            $(".enrollmentNo").val(enrollment);
            $(".programName").val(program);
            $('#exampleModal').modal();
        }

    </script>
@endsection
