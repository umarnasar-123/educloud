@extends('layout.main')
@section('title','Official Duty Leave Allowed')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Official Duty Leave Allowed</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Official Duty Leave Allowed</li>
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

                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th><strong>Emp ID</strong></th>
                            <th><strong>Emp Name</strong></th>
                            <th><strong>Available Official Leave</strong></th>
                            <th><strong>Action</strong></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($user_official_leaves as $ol)
                            <tr>
                                <th>{{ $ol->emp_id }}</th>
                                <th>{{ $ol->emp_name }}</th>
                                <th>{{ $ol->duty_leave }}</th>
                                <th>
                                    <button data-emp-id="{{$ol->emp_id}}" data-duty-leave="{{$ol->duty_leave}}" data-toggle="modal" data-target="#verticalcenter" class="model_img img-responsive btn btn-success btn-sm">Add Leave</button>
                                </th>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>



                <!-- sample modal content -->
                <div id="verticalcenter" class="modal" tabindex="-1" role="dialog" aria-labelledby="vcenter" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="vcenter">Assign Official Leaves</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            </div>
                            <div class="modal-body">
                                <p>
                                <div class="form-group">
                                    <label>Emp ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="emp_id" id="emp_id_value" placeholder="Emp ID">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Official Leave</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="duty_leave" id="duty_leave_value" placeholder="Duty Leave">
                                    </div>
                                </div>

                                </p>
                                <p class="returnMsg"></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" id="submitBtn" class="btn btn-success waves-effect">Save</button>
                                <button type="button" class="btn btn-dark waves-effect closeBtn" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->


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


        $('#verticalcenter').on('show.bs.modal', function (e) {
            var button = $(e.relatedTarget); // Button that triggered the modal
            var emp_id = button.data('emp-id'); // Extracts data-emp-id
            var duty_leave = button.data('duty-leave'); // Extracts data-duty-leave

            $("#emp_id_value").val(emp_id);
            $("#duty_leave_value").val(duty_leave);
        });


        $("#submitBtn").on('click', function () {
            var emp_id_value = $("#emp_id_value").val();
            var duty_leave_value = $("#duty_leave_value").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{route('hod-emp-official-leaves-submit')}}",
                type: "POST",
                data: {_token:_token,
                    emp_id_value:emp_id_value,
                    duty_leave_value:duty_leave_value},
                success: function (data) {

                    $(".returnMsg").text(data);

                    $(".closeBtn").on('click',function (){
                        location.reload();
                    });
                }
            });
        });
    </script>
@endsection
