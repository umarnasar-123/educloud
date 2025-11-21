@extends('layout.main')
@section('title','Link Payment Voucher')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Link Payment Voucher</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Link Payment Voucher</li>
                </ol>
                {{--<a href="{{route('add-vehicle')}}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Add Vehicle</a>--}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-b-0">

                    <div class="row">
                        <div class="col-md-12" >
                            <div class="form-group">
                                <label>Select Party Name</label>
                                <div class="input-group mb-3">
                                    {{--<select id="pName" class="select2 custom-select form-control" name="pName">
                                        <option>Select Party Name</option>
                                        @foreach( $transactions_detail as $td )
                                        <option value="{{$td->transaction_id}}">{{$td->pay_to}}</option>
                                        @endforeach
                                    </select>--}}
                                    {{--<select id="pName" class="select2 custom-select form-control" name="pName">
                                        <option value="">--- Choose ---</option>
                                    </select>--}}
                                    <input type="text" class="form-control" id="pName" autocomplete="off">
                                    <input type="text" class="form-control" id="tId">
                                </div>
                            </div>
                            <ul id="partyPanel"></ul>
                        </div>
                    </div>

                    <div class="table-responsive m-t-40">

                        <table id="exampleReport"
                               class="display table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Transaction Date</th>
                                <th>Amount</th>
                                <th>Ref Transaction Id</th>
                            </tr>
                            </thead>
                            <tbody id="maintenanceReport">

                            </tbody>
                        </table>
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
        function selectedParty(tId,pName){
            $('#tId').val(tId);
            $('#pName').val(pName);
            $("#partyPanel").html('');
        }

        $(document).ready(function() {
            // responsive table

            /*$('#pName').select2({
                minimumInputLength: 3,
                ajax: {
                    url: '{{-- route('api.party.search') --}}',
                    dataType: 'json',
                    delay: 250, // wait 250 milliseconds before triggering the request
                    processResults: function (data, params) {
                        params.page = params.page || 1;

                        return {
                            results: data.results,
                            pagination: {
                                more: (params.page * 10) < data.count_filtered
                            }
                        };
                    }
                },
            });*/

            /*$("#pName").on('change',function (){
                alert('a');
                var pName = $().val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{-- route('party-list') --}}",
                    type: "POST",
                    data: {_token:_token,
                        faculty_id:faculty_id},
                    success: function (data) {
                        $("#institute_id").html(data);
                    }
                });
            })*/

            /**/
            $("#pName").on('keyup',function (){
                var term = $("#pName").val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                //Ajax Request
                $.ajax({
                    url: "{{ route('party-list') }}",
                    type: "POST",
                    data: {_token:_token,
                        term:term},
                    success: function (response) {
                        $("#partyPanel").html(response);
                        //$(".select2-results").html(response);
                    }
                });
                //Ajax Request
            })



            /**/

            $('.example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

            $("#submitBtn").on('click',function (){
                var fDate = $("#fDate").val();
                var tDate = $("#tDate").val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                //Ajax Request
                $.ajax({
                    url: "{{ route('vehicle-maintenance-report') }}",
                    type: "POST",
                    data: {_token:_token,
                        fDate:fDate,
                        tDate:tDate},
                    success: function (data) {
                        $("#maintenanceReport").html(data);

                        $('#exampleReport').DataTable();
                    }
                });
                //Ajax Request
            });


            $("#submit_Btn").on('click',function (){
                var f_Date = $("#f_Date").val();
                var t_Date = $("#t_Date").val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                //Ajax Request
                $.ajax({
                    url: "{{ route('vehicle-maintenance-detail-report') }}",
                    type: "POST",
                    data: {_token:_token,
                        f_Date:f_Date,
                        t_Date:t_Date},
                    success: function (data) {
                        $("#maintenanceDetailReport").html(data);

                        $('#exampleReport2').DataTable();
                    }
                });
                //Ajax Request
            });
        });
    </script>
@endsection
