@extends('layout.main')
@section('title','Teacher Classes Monitoring Sheet')

@section('main')
<style>
    td{
    font-weight: 500;
    font-size: 15px;
    }
</style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Teacher Classes Monitoring Sheet</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Teacher Classes Monitoring Sheet</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif

        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif

            <div class="card">

                <div class="card-body p-b-0">
{{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                @CSRF
                                <div class="row">

                                <div class="col-md-2" >
                                    <div class="form-group" id="">
                                        <label>Emp ID</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="text" name="emp_id" id="emp_id">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2" >
                                    <div class="form-group" id="">
                                        <label>Offer Type</label>
                                        <div class="input-group mb-3">
                                            <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                                <option value="">Choose an Offer type</option>
                                                @foreach ( $offer_type as $ot )
                                                    <option value="{{ $ot->a }}">{{ $ot->a }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2" >
                                    <div class="form-group">
                                        <label class="control-label">Project</label>
                                        <select id="project" name="project" class="form-control custom-select" required>
                                        <option value="">Choose a Project</option>
                                            @foreach ( $projects as $pro )
                                            <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Faculty</label>
                                        <div class="input-group mb-3">
                                            <select id="faculty" name="faculty" class="form-control custom-select" required>
                                                <option value="">Choose a Faculty</option>
                                                @foreach ( $faculties as $fac )
                                                    <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Dept</label>
                                        <div class="input-group mb-3">
                                            <select id="dept" name="dept" class="form-control custom-select">
                                                <option value="">Choose a Dept</option>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                </div>

                                <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="content" class="display nowrap table table-hover table-striped table-bordered">

                        </table>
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
        $("#faculty").on('change', function () {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#dept").html(data);
                }
            });
        });


        $("#submitBtn").on('click', function () {
            var emp_id = $("#emp_id").val();
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('show-teacher-monitoring-sheet') }}",
                type: "POST",
                data: {_token:_token,
                    emp_id:emp_id,
                    offer_type:offer_type,
                    project:project,
                    faculty:faculty,
                    dept:dept},
                success: function (data) {
                    $("#content").html(data);
                }
            });
        });


        $(document).ready(function() {
            // responsive table

            $('#content').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

    </script>
@endsection
