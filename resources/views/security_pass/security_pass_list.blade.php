@extends('layout.main')
@section('title','HU Security Pass List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HU Security Pass List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HU Security Pass List</li>
                    <a href="{{route('security-pass-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Security Pass</a>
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
{{--                                "name" => strtoupper($request->name),
                "contact_no" => $request->mobile,
                "email" => $request->email,
                "pic_path" => $request->picture,
                "nic" => $request->cnic,
                "depart_id" => $request->department_name,
                "std_cms_id" => $request->std_cms_no,
                "std_id_expiry" => $request->expiry,
                "emp_id" => $request->emp_id,
                "emp_designation" => $request->emp_desig,
                "engine_no" => $request->engine_no,
                "vehicle_no" => $request->vehicle_no,
                "make" => $request->make,
                "chasis_no" => $request->chassis_no,
                "model" => $request->model,
                "type" => $request->type,
                "color" => $request->color,
                "previous_vehicle_no" => $request->prev_secure_no,
                "pass_no" => $request->pass_no--}}
                                <th>Id</th>
                                <th>name</th>
                                <th>contact_no</th>
                                <th>email</th>
                                <th>nic</th>
                                <th>Department</th>
                                <th>Student CMS Id</th>
                                <th>Vehicle No</th>
                                <th>Engine No</th>
                                <th>Employee Id</th>
                                <th>Employee Designation</th>
                                <th>Pass No</th>
                                <th>Previous Pass No</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ( $list as $val )
                                <tr>
                                    <td> {{$val->id }}</td>
                                    <td> {{$val->name }}</td>
                                    <td> {{$val->contact_no}} </td>
                                    <td> {{$val->email}} </td>
                                    <td> {{$val->nic}} </td>
                                    <td> {{$val->depart_id}} </td>
                                    <td> {{$val->std_cms_id}} </td>
                                    <td> {{$val->vehicle_no}} </td>
                                    <td> {{$val->engine_no}} </td>
                                    <td>{{$val->emp_id}}</td>
                                    <td><{{$val->emp_designation}}/td>
                                    <td>{{$val->pass_no}}</td>
                                    <td>{{$val->previous_vehicle_no}}</td>
                                </tr>
                            @endforeach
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
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                responsive: true,
                order: [[0, 'desc']],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(".btnreadmore_data").hide();

        $(".btnreadmore").click(function(){

            var readmorebtn= $(this).text();
            if(readmorebtn=='Read more'){
                $(this).parent().find('span').show();
                $(this).text('Read less');
            } else {
                $(this).parent().find('span').hide();
                $(this).text('Read more');

            }

        })
    </script>
@endsection
