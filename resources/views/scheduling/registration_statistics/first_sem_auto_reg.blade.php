@extends('layout.main')
@section('title', 'First Semester Auto Registration')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282
    }

    .bestSellerRgt {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 0px 20px 0px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .bestSellerRgt:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 13px solid #fff;
        border-top: 13px solid transparent;
        border-bottom: 13px solid transparent;
    }
</style>

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <ol style="text-justify: auto;font-weight: 600;color: #800000">
                        <li>This page is used to register student automatically. Do not use sections in first semester.</li>
                        <li>If you sections then in Offering Course Section and in Student Enrollment Student Section must
                            match for registration to successful.</li>
                        <li>This process will bypass everything like Balance,Pre Requisite and Time Clash Checking etc.</li>
                    </ol>
                    <div class="row">

                        <div class="col-md-12">

                            <form action="#" id="" class="validation-wizard wizard-circle" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Project </label>
                                            <select class="custom-select form-control select2" required name="project_id"
                                                id="project_id">
                                                <option value="">--- Choose Project ---</option>
                                                @foreach ($projects_list as $projects)
                                                    <option value="{{ $projects->project_id }}">{{ $projects->project }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Faculty</label>
                                            <select class="custom-select form-control select2" required name="faculty_id"
                                                id="faculty_id">
                                                <option value="0">--- Select Faculty ---</option>
                                                @foreach ($faculty as $faculty)
                                                    <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" id="prog_msg">
                                        <div class="form-group">
                                            <label>Program</label>
                                            <select class="custom-select form-control select2" required name="program"
                                                id="programs">
                                                <option value="0">--- Select Program ---</option>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Search Offer Type</label>
                                            <select class="custom-select form-control select2" required id="offer_type_data"
                                                name="offer_type">
                                                <option value="">--- Choose Offer Type ---</option>
                                                {{--                                                        @foreach ($offer_type as $offer) --}}
                                                {{--                                                            <option  value="{{$offer->a}}">{{$offer->a}}</option> --}}
                                                {{--                                                        @endforeach --}}
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="row-md-12" style="background-color: white;">
            <div class="row">
                <div class="col-md-10 align-self-center">
                    <h2 class="p-t-20" style="font-weight: 600;">Offered Courses Detail</h2>
                </div>
                <div class="col-md-2 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        {{--                <ol class="breadcrumb"> --}}
                        {{--                    <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li> --}}
                        {{--                    <li class="breadcrumb-item active">Jsgrid</li> --}}
                        {{--                </ol> --}}
                        <button type="button" class="btn btn-info d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>
                            Start Auto Registration Process
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive m-t-40">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>Offer ID</th>
                            <th>Class&Sem</th>
                            <th>Section</th>
                            <th>CC ID</th>
                            <th>OfferNo</th>
                            <th>CourseID</th>
                            <th>CourseCode</th>
                            <th>Course</th>
                            <th>Crhrs</th>
                            <th>Teacher</th>
                            <th>Timetable</th>
                            <th>MaxCap</th>
                            <th>Active Stds</th>
                            <th>Batch Reg</th>
                            <th>Total Reg</th>
                        </tr>
                    </thead>
                    <tbody id="search_data">

                    </tbody>
                </table>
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
    <script>
        $(document).ready(function() {
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#faculty_id").on('change', function() {

            let faculty_id = $('#faculty_id').val();

            if (faculty_id == null) {
                return false;
            }

            $.ajax({
                type: "POST",
                url: '{{ route('getprogram') }}',
                data: {
                    faculty_id: faculty_id
                },

                success: function(data) {
                    $("#programs").html(data);
                }
            });
        });


        $("#programs").on('change', function() {

            let project_id = $('#project_id').val();
            let programs_id = $('#programs').val();

            if (programs_id == null) {
                return false;
            }

            $.ajax({
                type: "POST",
                url: '{{ route('get-offer-type') }}',
                data: {
                    project_id: project_id,
                    programs_id: programs_id
                },

                success: function(data) {
                    $("#offer_type_data").html(data);
                }
            });
        });


        $("#offer_type_data").on('change', function() {

            let offer_id = $('#offer_type_data').val();

            $.ajax({
                type: "POST",
                url: '{{ route('get-offer-type-list-data') }}',
                data: {
                    offer_id: offer_id
                },

                success: function(data) {
                    $("#search_data").html(data);
                }
            });

        });
    </script>

@endsection
