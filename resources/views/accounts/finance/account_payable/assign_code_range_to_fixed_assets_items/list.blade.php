@extends('layout.finance_main')
@section('title','Assign Code Range To Fixed Assets Items List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Assign Code Range To Fixed Assets Items Listing</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('assigncoderangetofixedassetsitems-list')}}">
                    {{-- Assigned Head Accounts Report Head & Class  --}}
                    Listing</a></li>
            </ol>
            <a href="{{ route('assigncoderangetofixedassetsitems-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Create</a>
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
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>SNO</th>
                                        <th>Company Code</th>
                                        <th>Head of Item Type</th>
                                        <th>Sub GL Account</th>
                                        <th>Code Range From</th>
                                        <th>Code Range To</th>
                                        <th>Created at</th>
                                        <th>Status</th>
                            <th>Edit</th>

                        </tr>
                        </thead>
                        <tbody>
                           
                        @foreach ($data_list as $key => $data)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>
                                    {{ $data->assign_company }}
                                    @php
                                    $get_company_title=DB::select("select * from acc_companies where company_code='".$data->assign_company."'");
                                    if ($get_company_title) {
                                        $company_title=$get_company_title[0]->company_name;
                                    } else {
                                        $company_title="";
                                    }
                                    @endphp
                                    ({{$company_title}})
                                </td>
                                <td> 
                                    @php
                                    $get_headitem_type=DB::select("select * from acc_head_of_items_type where head_of_item_type_code='".$data->head_of_item_type_code."'");
                                    if ($get_headitem_type) {
                                        $head_item_type_title=$get_headitem_type[0]->head_of_item_type;
                                    } else {
                                        $head_item_type_title="";
                                    }
                                    @endphp
                                    ({{$data->head_of_item_type_code}}) {{ $head_item_type_title }}
                                </td> 
                                <td> 
                                    @php
                                    $get_subglacc_type=DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='".$data->sub_gl_acc_code."'");
                                    if ($get_subglacc_type) {
                                        $subgl_acc_title=$get_subglacc_type[0]->sub_gl_acc;
                                    } else {
                                        $subgl_acc_title="";
                                    }
                                    @endphp
                                    ({{$data->sub_gl_acc_code}}) {{ $subgl_acc_title }}
                                </td> 
                                <td>{{$data->range_from}}</td>
                                <td>{{$data->range_to}}</td>
                                <td>{{$data->created_at}}</td>
                                <td>{{ $data->status }}</td>
                                {{-- <td><a href="{{route('assigncoderangetoheadofitems-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                <td>
                                    <a href="{{route('assigncoderangetofixedassetsitems-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a>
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


<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js">
    </script>

    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">

    <!-- DataTables Buttons JS -->
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">
    </script>
    <script type="text/javascript" charset="utf8"
        src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js">
    </script>




<script>
    $(document).ready(function() {
        // responsive table

        $('#example23').DataTable({
            // responsive: true,
            dom: 'Blfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
    });
</script>
@endsection
