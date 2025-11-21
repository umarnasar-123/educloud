@extends('layout.finance_main')
@section('title','Active Tax Payer List FBR Income Tax')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Active Tax Payer List FBR Income Tax</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="#">Active Tax Payer List FBR Income Tax</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif

        
        <div class="card">
            <div class="card-body">
                <div class="p-20">
                    <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('activetaxpayerFBRincometax-store')}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group" id="">
                                    <label>Upload File</label>
                                    <div class="input-group mb-3">
                                        <input type="file" id="file" name="file" class="form-control" accept=".xlsx, .xls" required>
                                    </div>
                                    @if( $errors->first('file') )
                                                <div class="text-danger">
                                                    {{ $errors->first('file') }}
                                                </div>
                                        @endif
                                </div>
                            </div>
                        </div> <!-- Row -->

                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                    </form>
                </div>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>SNO</th>
                            <th>Sr No</th>
                            <th>NTN</th>
                            <th>Name</th>
                            <th>Business Name</th>
                            <th>Created at</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $row )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->sr_no}}</td>
                                <td>{{$row->ntn}}</td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->business_name}}</td>
                                <td>{{ date('d-F-Y H:i:s a',strtotime($row->created_at)) }}</td>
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
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
    });
</script>
@endsection
