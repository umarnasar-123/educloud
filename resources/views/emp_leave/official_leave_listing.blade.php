@extends('layout.main')
@section('title','Official Duty Leaves Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Official Duty Leaves Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Official Duty Leaves Listing</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        <div class="card">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>


                <ul class="nav nav-tabs customtab2" role="tablist">
                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home7" role="tab" aria-selected="true"><span class="hidden-xs-down">All Employees Record</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile7" role="tab" aria-selected="false"><span class="hidden-xs-down">Individual Employee Record</span></a> </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane active" id="home7" role="tabpanel">
                        <div class="table-responsive m-t-40">
                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Emp Name</th>
                                    <th>Total Official Leaves</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($user_official_leaves as $ol)
                                    <tr>
                                        <th>{{$ol->emp_id}}</th>
                                        <th>{{$ol->emp_name}}</th>
                                        <th>{{$ol->total_days_count}}</th>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="profile7" role="tabpanel">
                        <form class="form pt-3" method="post" enctype="multipart/form-data">
                            @CSRF
                            <div class="row">
                                <div class="col-md-2" >
                                    <div class="form-group" id="">
                                        <label>Start Date</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="date" name="sdate" id="sdate">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2" >
                                    <div class="form-group" id="">
                                        <label>End Date</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="date" name="edate" id="edate" >
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                        </form>
                        <div class="table-responsive m-t-40">
                            <table id="example234"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Emp Name</th>
                                    <th>Applied At</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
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


        $("#submitBtn").on('click', function () {
            var sdate = $("#sdate").val();
            var edate = $("#edate").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{route('hod-emp-official-leaves')}}",
                type: "POST",
                data: {_token:_token,
                    sdate:sdate,
                    edate:edate},
                success: function (data) {
                    $("#content").html(data);

                    $('#example234').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order: true,
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
                }
            });
        });
    </script>
@endsection
