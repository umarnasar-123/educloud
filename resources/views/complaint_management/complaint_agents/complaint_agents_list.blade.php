@extends('layout.main')
@section('title', 'Complaint Agent List')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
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
                    {{-- <a href="{{route('complaint-type-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Complaint Type</a> --}}

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    {{-- <form class="form pt-3" method="POST" action="#"> --}}
                    {{-- @CSRF --}}
                    <div class="col-md-6">
                        <div class="form-group has-success">
                            <label class="control-label">Complaint Type</label>
                            <select class="form-control custom-select" id="complaint_type">
                                <option value=""></option>
                                @foreach ($complaint_type as $key => $val)
                                    <option value="{{ $val->complaint_type_id }}">{{ $val->complaint_type }}</option>
                                @endforeach
                            </select>
                            <small class="form-control-feedback"> Select your complaint type</small>
                        </div>
                    </div>

                    {{-- <button type="submit" class="btn btn-success mr-2">Submit</button> --}}
                    {{-- </form> --}}
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr id="category_data">
                                    <th>S.No</th>
                                    <th>Agent ID</th>
                                    <th>Agent Name</th>
                                    <th>Agent Designation</th>
                                    <th>Agent Campus</th>
                                    <th>Agent Faculty</th>
                                    <th>Agent Department</th>
                                    <th>Agent Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="complaint_row">
                                {{--                            @foreach ($complaint_type as $key => $val) --}}
                                {{--                                <tr> --}}
                                {{--                                    <td>{{++$key}}</td> --}}
                                {{--                                    <td>{{$val->complaint_type_id}}</td> --}}
                                {{--                                    <td>{{$val->complaint_type}}</td> --}}
                                {{--                                    <td>{{$val->complaint_category}}</td> --}}
                                {{--                                    <td>{{$val->complaint_for}}</td> --}}
                                {{--                                    <td>{{$val->status}}</td> --}}
                                {{--                                    <td>{{$val->no_of_agents}}</td> --}}
                                {{--                                    <td>{{$val->no_of_approval_authorities}}</td> --}}

                                {{--                                    <td><a href="{{route('complaint-type-edit')}}?id={{base64_encode($val->complaint_type_id)}}" class="btn btn-primary">Edit</a></td> --}}

                                {{--                                </tr> --}}

                                {{--                            @endforeach --}}

                            </tbody>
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
        $(document).ready(function() {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            $('#example231').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        $('#complaint_type').change(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            console.log($(this).val());
            var subAccId = $('#complaint_type').val();
            $.ajax({
                url: "{{ url('/complaint/agent/list/ajax') }}",
                method: "POST",
                data: {
                    'subAccId': subAccId
                },
                success: function(data) {
                    $("#complaint_row").html(data.html);

                }
            });
        });
    </script>
@endsection
