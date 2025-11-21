@extends('layout.main')
@section('title','Hospital Patients Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Hospital Patients Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Hospital Patients Listing</li>
                </ol>
                <a href="{{url('dental_create_hospital_treatment')}}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New</a>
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
                                <th>patient id </th>
                                <th>old no  </th>
                                <th>name </th>
                                <th>fname </th>
                                <th>gender </th>
                                <th>dob </th>
                                <th>cell no </th>
                                <th>phone no </th>
                                <th>email </th>
                                <th>address </th>
                                <th>blood group </th>
                                <th>entry date </th>
                                <th>entry user </th>
                                <th>remarks </th>
                                <th>diagnosis </th>
                                <th>department id </th>
                                <th>doctor id  </th>
                                <th> shift </th>
                                <th>time  </th>
                                <th>rate type </th>
                                <th>Operstions</th>
                                <th>Operations</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $data as $row )

                                <tr>
                                    <td>{{ $row->patient_id}}</td>
                                    <td>{{ $row->old_no == null ? ' --' : $row->old_no}}</td>
                                    <td>{{ $row->name}}</td>
                                    <td>{{ $row->fname}}</td>
                                    <td>{{ $row->gender}}</td>
                                    <td>{{ $row->nic_no}}</td>
                                    <td>{{ $row->dob}}</td>
                                    <td>{{ $row->cell_no}}</td>
                                    <td>{{ $row->phone_no}}</td>
                                    <td>{{ $row->email}}</td>
                                    <td>{{ $row->address}}</td>
                                    <td>{{ $row->blood_group}}</td>
                                    <td>{{ $row->entry_user}}</td>
                                    <td>{{ $row->entry_date}}</td>
                                    <td>{{ $row->remarks}}</td>
                                    <td>{{ $row->diagnosis}}</td>
                                    <td>{{ $row->department_id}}</td>
                                    <td>{{ $row->doctor_id}}</td>
                                    <td>{{ $row->shift}}</td>
                                    <td>{{ $row->time}}</td>
                                    <td>{{ $row->rate_type}}</td>
                                    <td><a href="{{url('dental_edit_patient_profile')}}/{{$row->patient_id}}">edit</a></td>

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

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
