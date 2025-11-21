@extends('layout.main')
@section('title','Printing Student DMC')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Printing Student DMC</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Printing Student DMC</li>
                    {{--                    <a href="{{route('add-feedback')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add Feedback</a>--}}

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Printing Student DMC</h4>


            <div class="row">
                <div class="col-lg-6 ">
                    <div class="card" >
                        <div class="card-body">

                                <div class="form-group">
                                    <label>Search By Student ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" name="student_id"  id="student_id"  required class="form-control" placeholder="Search By Student ID" >
                                    </div>
                                </div>
                                @if( $errors->first('student_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('student_id') }}
                                    </div>
                                @endif
                                <button type="button" id="search_student_btn" class="btn btn-success mr-2">Search Student</button>


                        </div>
                    </div>
                </div>


                <div class="col-lg-6 ">
                    <div class="card" >
                        <div class="card-body">
                            <div style="margin-top: -10px;">
                                <strong style="font-weight: 700;">Student Name:</strong><span  id="std_name"></span>  <br>

                                    <strong style="font-weight: 700;" >Student ID:</strong> <span  id="std_id"></span><br>
                                <strong style="font-weight: 700;">Father Name:</strong><span  id="std_fname"></span><br>
{{--                                <strong style="font-weight: 700;">Designation:</strong> @if(isset($empDesignation->designation)){{ $empDesignation->designation }}@endif<br>--}}
                                <strong style="font-weight: 700;">Class Code:</strong> <span  id="std_cc"></span><br>
                                <strong style="font-weight: 700;">Semester:</strong> <span  id="std_sem"></span><br>
                                <strong style="font-weight: 700;">Department:</strong> <span  id="std_depart"></span><br>
                                <strong style="font-weight: 700;">Faculty:</strong> <span  id="std_faculty"></span><br>
                                <strong style="font-weight: 700;">Campus:</strong> <span  id="std_campus"></span><br>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="single_search_report"></div>
            </div>




            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
{{--            <div class="table-responsive m-t-40">--}}
{{--                <table id="myTable" class="table table-bordered table-striped color-table warning-table">--}}
{{--                    <thead>--}}
{{--                    <tr>--}}
{{--                        <th>S.NO</th>--}}
{{--                        <th>Guest ID</th>--}}
{{--                        <th>Student ID</th>--}}
{{--                        <th>Guest 01</th>--}}
{{--                        <th>Guest 02</th>--}}
{{--                        <th>Student Card No</th>--}}
{{--                        <th>Guest 01 Card No</th>--}}
{{--                        <th>Guest 02 Card No</th>--}}
{{--                        <th>Guest 01 CNIC No</th>--}}
{{--                        <th>Guest 02 CNIC No</th>--}}
{{--                    </tr>--}}
{{--                    </thead>--}}
{{--                    <tbody>--}}
{{--                    @foreach($std_guest_list as $key => $val)--}}

{{--                        <tr>--}}
{{--                            <td>{{++$key}}</td>--}}
{{--                            <td>{{$val->guest_id}}</td>--}}
{{--                            <td>{{$val->student_id}}</td>--}}
{{--                            <td>{{$val->guest01}}</td>--}}
{{--                            <td>{{$val->guest02}}</td>--}}
{{--                            <td>{{$val->student_card_no}}</td>--}}
{{--                            <td>{{$val->guest01_card_no}}</td>--}}
{{--                            <td>{{$val->guest02_card_no}}</td>--}}
{{--                            <td>{{$val->guest01_nic}}</td>--}}
{{--                            <td>{{$val->guest02_nic}}</td>--}}
{{--                            --}}{{--                            <th>{{$val->emp_count}}</th>--}}
{{--                            --}}{{--                            <td class="text-center"><a href="{{route('hr-dept-all-emp')}}?id={{base64_encode($val->department_id)}}"--}}
{{--                            --}}{{--                                                       class="btn btn-sm btn-info">View</a></td>--}}

{{--                        </tr>--}}
{{--                    @endforeach--}}
{{--                    </tbody>--}}
{{--                </table>--}}
{{--            </div>--}}
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script>
        $(function () {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25

            });
        });


        $(document).ready(function() {



            $('#search_student_btn').on('click', function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var std_id = $("#student_id").val();


                $.ajax({
                    url: "{{ route('student-dmc-ajax') }}",
                    type: "POST",
                    data: {
                        std_id: std_id
                    },
                    success: function(data) {
console.log(data);
                        $('#std_name').html(data[0].student_name);
                        $('#std_id').html(data[0].student_id);
                        $('#std_fname').html(data[0].father_name);
                        $('#std_cc').html(data[0].class_code);
                        $('#std_sem').html(data[0].semester);
                        $('#std_depart').html(data[0].department);
                        $('#std_faculty').html(data[0].faculty);
                        $('#std_campus').html(data[0].project);
                        $('#single_search_report').html(data[1]);


                    }
                });
            });
        });

    </script>
@endsection
