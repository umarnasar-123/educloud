@extends('layout.finance_main')
@section('title','Company Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Company Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Company Listing</li>
                </ol>
                <a href="{{ route('company-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Company</a>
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
                                <th>Code</th>
                                <th>Name</th>
                                <th>Reg Status</th>
                                <th>Nature</th>
                                <th>Type</th>
                                <th>NTN</th>
                                <th>GST</th>
                                <th>SST</th>
                                <th>PSW</th>
                                <th>Address</th>
                                <th>Phone 1</th>
                                <th>Phone 2</th>
                                <th>Fax</th>
                                <th>Email 1</th>
                                <th>Email 2</th>
                                <th>Website</th>
                                <th>Currency</th>
                                <th>Country</th>
                                <th>State</th>
                                <th>City</th>
{{--                                <th>Project</th>--}}
{{--                                <th>Faculty</th>--}}
                                <th>Incorporate Certificate</th>
                                <th>NTN Certificate</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ( $record as $row )
                                <tr>
                                    <td>{{$row->company_code}}</td>
                                    <td>{{$row->company_name}}</td>
                                    <td>{{$row->company_reg_status}}</td>
                                    <td>{{$row->company_nature}}</td>
                                    <td>{{$row->company_type}}</td>
                                    <td>{{$row->company_ntn}}</td>
                                    <td>{{$row->company_gst}}</td>
                                    <td>{{$row->company_sst}}</td>
                                    <td>{{$row->company_psw}}</td>
                                    <td>{{$row->company_address}}</td>
                                    <td>{{$row->company_phone_1}}</td>
                                    <td>{{$row->company_phone_2}}</td>
                                    <td>{{$row->company_fax}}</td>
                                    <td>{{$row->company_email_1}}</td>
                                    <td>{{$row->company_email_2}}</td>
                                    <td>{{$row->company_website}}</td>
                                    <td>{{$row->company_currency}}</td>
                                    <td>{{$row->company_country}}</td>
                                    <td>{{$row->company_state}}</td>
                                    <td>{{$row->company_city}}</td>
{{--                                    <td>{{$row->company_project}}</td>--}}
{{--                                    <td>{{$row->company_faculty}}</td>--}}
                                    <td>


                                        <?php
                                        if($row->company_incorporate_certificate1!=null){
                                        $file_name = $row->company_incorporate_certificate1;
                                        ?>
                                            <a href="{{url('/public')}}/accounts/acc_company_incorporate_certificate/{{isset($file_name)?$file_name:'-'}}"
                                               target="_blank">{{$file_name}}</a><br>

                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>

                                        <?php
                                        if($row->company_ntn_certificate1!=null){
                                        $file_name = $row->company_ntn_certificate1;
                                        ?>
                                        <a href="{{url('/public')}}/accounts/acc_company_ntn_certificate/{{isset($file_name)?$file_name:'-'}}"
                                           target="_blank">{{$file_name}}</a><br>

                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="{{url('/company/edit/'.$row->id)}}"class="btn btn-primary">Edit</a>

                                        <form action="{{url('/company/profile/'.$row->id)}}" target="_blank">
                                            @CSRF

                                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">View Profile</button>
                                        </form>
                                    </td>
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
