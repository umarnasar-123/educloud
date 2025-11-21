@extends('layout.main')
@section('title','Student Teacher & Course Evaluation Status')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Teacher & Course Evaluation Status</h4>
        </div>
        <div class="col-md-2 align-self-center">
            <input class="form-control" type="text" id="stdId" placeholder="Student ID">
        </div>
        <div class="col-md-4 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        <div class="card">
            <div class="card-body">
                <div id="stdHeader"></div>
                    <p style="color: maroon; font-weight: 600">This page is used to check either the student evaluated the teachers and courses or not.<br>
                        Course and Teacher Evaluation is a compulsory process before issuing Admit Card.<br>
                        TE column mean Teacher Evaluation and CE column mean Course Evaluation.....</p>

                <h4 class="card-title">Registered Courses</h4>
                <h6 class="card-subtitle"></h6>
                <div id="content"></div>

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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


        $('#stdId').keypress(function (e) {
            if (e.which == 13) {

                var id = $('#stdId').val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('student-evaluation-status-check') }}",
                    type: "POST",
                    data: {_token:_token,
                        id:id},
                    success: function (data) {
                        $("#stdHeader").html(data[1]);
                        $("#content").html(data[0]);
                    }
                });
            }
        });
    </script>
@endsection
