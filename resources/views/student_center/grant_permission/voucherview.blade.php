@extends('layout.main')
@section('title','Voucher')

@section('main')
    <?php
    $userinfo = Session::get('userinfo');

    $userid=$userinfo->emp_id;
    $user_name=$userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);

    $age=new DateTime($userinfo->initial_joining_date);
    $now=new DateTime();
    $interval=$now->diff($age);
//dd($interval);

    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Voucher</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Voucher</li>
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
                    <div class="card-body">
                        <h4 class="card-title">Voucher</h4>
                        <h6 class="card-subtitle">Voucher</h6>

                        <form class="form pt-3" method="post" enctype="multipart/form-data">
                            @CSRF
                            <div class="row">
                                <input type="hidden" name="emp_id" id="emp_id" value="{{$userid}}">
                                <input type="hidden" name="project_id" id="project_id" value="{{$userinfo->project_id}}">

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">No</label>
                                        <input type="text" class="form-control" name="offer_no" id="offer_no" required>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">ID</label>
                                        <input type="text" class="form-control" name="student_id" id="student_id" required>
                                    </div>
                                </div>

                            </div> <!-- Row -->

                            <button id="submitBtn" type="button" class="btn btn-success mr-2">Search</button>
                        </form>

                    </div>
                </div>

            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Result</h4>

                    <div id="content" class="table-responsive m-t-40">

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
        $('#example23').DataTable({
            responsive: false,
            dom: 'Bfrtip',
            order: true,
            paging: false,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


        $("#submitBtn").on('click',function (){
            var student_id = $("#student_id").val();
            var offer_no = $("#offer_no").val();
            var emp_id = $("#emp_id").val();
            var project_id = $("#project_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({
                url: "{{route('std-voucher-search')}}",
                type: "POST",
                data: {_token:_token,
                    student_id:student_id,
                    offer_no:offer_no,
                    emp_id:emp_id,
                    project_id:project_id},
                success: function (data) {
                    $("#content").html(data);

                    $("#loadingIcon").hide();

                }
            });

        });

    </script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function updateObtainedTotal() {
        let total = 0;
        $('.obtain-mark').each(function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) {
                total += val;
            }
        });

        // Update the total cell (last row, last column)
        $('table tbody tr:last-child th:last-child').html('<strong>' + total + '</strong>');
    }

    // Bind events
    $(document).on('keyup change', '.obtain-mark', function() {
    updateObtainedTotal();
});

    // Optional: Initial total update on page load
    $(document).ready(function() {
        updateObtainedTotal();
    });
</script>

@endsection
