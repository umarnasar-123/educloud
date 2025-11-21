@extends('layout.main')
@section('title', 'Save Classes Monitoring Sheet')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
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

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Offer Type</label>
                                                <div class="input-group mb-3">
                                                    <select id="offer_type" name="offer_type"
                                                        class="form-control custom-select" required>
                                                        <option value="">Choose Offer Type</option>
                                                        @foreach ($offer_type as $ot)
                                                            <option value="{{ $ot->a }}">{{ $ot->a }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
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

                                        <div class="col-md-4">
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

                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Day</label>
                                                <div class="input-group mb-3">
                                                    <input class="form-control" type="date" name="day"
                                                        id="day">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Program Type</label>
                                                <div class="input-group mb-3">
                                                    <select id="pro_type" name="pro_type"
                                                        class="form-control custom-select">
                                                        <option value="">Choose Program Type</option>
                                                        <option value="Undergraduate">Undergraduate</option>
                                                        <option value="Graduate">Graduate</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Department</label>
                                                <div class="input-group mb-3">
                                                    <select id="dept" name="dept"
                                                        class="form-control custom-select">
                                                        <option value="">Choose Department</option>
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
                        <table class="table primary-table">
                            <thead class="bg-success">
                                <tr>
                                    <th>Class Timings</th>
                                    <th>Course Title</th>
                                    <th>Teacher</th>
                                    <th>Room</th>
                                    <th>Class Type</th>
                                    <th>Offer No</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                    <th>Received In EDP</th>
                                </tr>
                            </thead>
                            <tbody id="content">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection


@section('script')

    <script>
        $("#faculty").on('change', function() {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {
                    _token: _token,
                    id: id
                },
                success: function(data) {
                    $("#dept").html(data);
                }
            });
        });

        $("#submitBtn").on('click', function() {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var day = $("#day").val();
            var pro_type = $("#pro_type").val();
            var dept = $("#dept").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('show-saved-monitoring-sheet') }}",
                type: "POST",
                data: {
                    _token: _token,
                    offer_type: offer_type,
                    project: project,
                    faculty: faculty,
                    day: day,
                    pro_type: pro_type,
                    dept: dept
                },
                success: function(data) {
                    $("#content").html(data);
                }
            });
        });
    </script>
@endsection
