@extends('layout.main')
@section('title','HR Supplementary Payment List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Supplementary Payment</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>

{{--                    <a href="{{route('hr-settings-add-qualification')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Supplementary Payment</a>--}}

                </ol>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Supplementary Payment</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Salary For</th>
                        <th>Salary Paid Month</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Gross Salary</th>
                        <th>Supp Amount</th>
                        <th>Remarks</th>
                        <th>Type</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($supp_sal as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->emp_code}}</td>
                            <td>{{isset($val->sal_for)?$val->sal_for:'-'}}</td>
                            <td>{{date('d-M-Y',strtotime($val->sal_paid_mnth))}}</td>
                            <td>{{isset($val->frdate)?date('d-M-Y',strtotime($val->frdate)):'-'}}</td>
                            <td>{{isset($val->todate)?date('d-M-Y',strtotime($val->frdate)):'-'}}</td>
                            <td>{{number_format($val->grsal)}}</td>
                            <td>{{number_format($val->supamt)}}</td>
                            <td>{{$val->remarks}}</td>
                            <td>{{$val->type}}</td>



                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script>

        $('#myTable').DataTable({
            responsive: true
        });


        $('#emp_id_search').keypress(function (e) {
            var key = e.which;
            if(key == 13)  // the enter key code
            {
                var emp_id = $('#emp_id_search').val();

                $.ajax({
                    url: "{{ route('summarized-report-project-wise-ajax') }}",
                    type: "POST",
                    data: {_token:_token,
                        start_date:start_date,
                        project:project,
                        end_date:end_date,
                        appointment_nature:appointment_nature},
                    success: function (data) {
                        $("#content").html(data[0]);
                        $("#processDataInput").val(data[1]);
                        $('#example23').DataTable({
                            responsive: true,
                            dom: 'Bfrtip',
                            order: true,
                            buttons: [
                                'copy', 'csv', 'excel', 'pdf', 'print'
                            ]
                        });
                        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

                        $("#loadingIcon").hide();
                    }
                });
               alert();
            }
        });




    </script>

@endsection
