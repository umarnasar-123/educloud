@extends('layout.finance_main')
@section('title', 'Maintain Bank Accounts Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Maintain Bank Accounts Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Maintain Bank Accounts Listing</li>
                </ol>
                <a href="{{ route('bankAccounts.form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Maintain Bank Accounts</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">

                            <thead>
                                <tr>
                                    <th>SNO</th>
                                    <th>Bank Profile ID</th>
                                    <th>Bank Title</th>
                                    <th>Bank Account Status</th>
                                    <th>Company</th>
                                    <th>Bank Branch</th>
                                    <th>Bank With Branch</th>
                                    <th>Country</th>
                                    <th>Province</th>
                                    <th>City</th>
                                    <th>Bank IBAN No</th>
                                    <th>Bank Open Date</th>
                                    <th>Bank Account Nature</th>
                                    <th>Currency</th>
                                    <th>Assign Sub Gl</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($data_list as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->bank_id }}</td>
                                        <td>{{ $row->bank_title }}</td>
                                        <td>{{ $row->assign_bank_status }}</td>
                                        <td>{{ $row->assign_company }}</td>
                                        <td>{{ $row->assign_bank_branch }} ( {{ $row->bank_branch_title }} )
                                        </td>
                                        <td>{{ $row->bank_with_branch_code }}</td>
                                        <td>{{ $row->assign_country }} ( {{ $row->country_name }} )</td>
                                        <td>{{ $row->assign_state }} ( {{ $row->province_name }} )</td>
                                        <td>{{ $row->assign_city }} ( {{ $row->city_name }} )</td>
                                        <td>{{ $row->bank_iban_no }}</td>
                                        <td>{{ $row->account_open_date }}</td>
                                        <td>{{ $row->assign_bank_nature }}</td>
                                        <td>{{ $row->currency_code }}</td>
                                        <td>{{ $row->assign_sub_gl }}</td>
                                        <td>{{ $row->status }}</td>
                                        <td>{{ $row->created_at }}</td>
                                        {{-- <td><a href="{{route('chart-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>

    {{-- <script>
    const copyButtons = document.querySelectorAll('.copyButton');
    copyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const row = button.closest('tr');
            const rowDataInput = row.querySelector('.rowData');
            const rowData = JSON.parse(rowDataInput.value);

            localStorage.setItem('copiedRow', JSON.stringify(rowData));
        });
    });
</script> --}}
@endsection
