@extends('layout.main')
@section('title', 'Student Course & Teacher Evaluation Status and Reports')

<style>
    .teachingBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 2px 20px 2px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .teachingBadge:after {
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

    table th {
        font-size: 16px;
        font-weight: 800;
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

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Leave Apply Form</h4> --}}
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Offer Type</label>
                                                <div class="input-group mb-3">
                                                    <select id="offer_type" name="offer_type"
                                                        class="form-control custom-select" required>
                                                        <option value="">Choose Offer Type</option>
                                                        @foreach ($offer_type as $ot)
                                                            <option value="{{ $ot->type1 }}">{{ $ot->type1 }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label">Project</label>
                                                <select id="project" name="project" class="form-control custom-select"
                                                    required>
                                                    <option value="">Choose Project</option>
                                                    @foreach ($projects as $pro)
                                                        <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Faculty</label>
                                                <div class="input-group mb-3">
                                                    <select id="faculty" name="faculty" class="form-control custom-select"
                                                        required>
                                                        <option value="">Choose Faculty</option>
                                                        @foreach ($faculties as $fac)
                                                            <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Program</label>
                                                <div class="input-group mb-3">
                                                    <select id="program" name="program"
                                                        class="form-control custom-select">
                                                        <option value="">Choose Program</option>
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

                        <table id="content" class="content table primary-table" style="font-size: 12px;">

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
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js" type="text/javascript"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $("#faculty").on('change', function() {
            var faculty_id = this.value;
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('student-evaluation-program-check') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id,
                    offer_type: offer_type,
                    project: project
                },
                success: function(data) {

                    $("#program").html(data);
                }
            });
        });


        $("#submitBtn").on('click', function() {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var program = $("#program").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $(".content").html(
                '<p style="text-align: center"><img src="{{ asset('/public/loading_icon/Loading_2.gif') }}" width="50" ></p>'
            );
            // var dataTable = $('#content').DataTable();
            // // Destroy the DataTable instance
            // dataTable.destroy();
            $.ajax({
                url: "{{ route('student-evaluation-report-check') }}",
                type: "POST",
                data: {
                    _token: _token,
                    offer_type: offer_type,
                    project: project,
                    faculty: faculty,
                    program: program
                },
                success: function(data) {
                    $(".content").html(data.resultCurrent);
                    $('#content').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order: true,
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel')
                        .addClass('btn btn-primary mr-1');
                }
            });
        });
    </script>
@endsection
