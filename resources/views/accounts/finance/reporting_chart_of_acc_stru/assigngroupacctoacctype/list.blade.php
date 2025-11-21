@extends('layout.finance_main')
@section('title','Assigned Group Account To Account Type')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Assigned Group Account To Account Type</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('assigngroupacctoacctype-list')}}">
                    {{-- Assigned Head Accounts Report Head & Class  --}}
                    Listing</a></li>
            </ol>
            <a href="{{ route('assigngroupacctoacctype-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Assign Group Account To Account Type</a>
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
                            <th>Report Head Title</th>
                            <th>Report Class</th>
                            <th>Assign Head Of Account</th>
                            <th>Head Of Account Type</th>
                            <th>Group Account</th>
                            <th>Created at</th>
                            {{-- <th>Status</th> --}}
                            <th>Edit</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $data )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>
                                    {{ $data->company }}
                                    {{-- @php
                                    $get_company_title=DB::select("select * from acc_companies where company_code='".$data->company."'");
                                    if ($get_company_title) {
                                        $company_title=$get_company_title[0]->company_name;
                                    } else {
                                        $company_title="";
                                    }
                                    @endphp
                                    {{$company_title}} --}}
                                </td>
                                <td>
                                    @php
                                    $get_reporthead_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$data->report_head_title."'");
                                       if ($get_reporthead_title) {
                                           $reporthead_title=$get_reporthead_title[0]->define_head_title;
                                       } else {
                                           $reporthead_title="";
                                       }
                               @endphp
                                    {{$reporthead_title}}
                                </td>
                                <td>
                                    @php
                                    $get_reportclass_title=DB::select("select * from acc_report_class where define_class_code='".$data->report_class."'");
                                    if ($get_reportclass_title) {
                                        $reportclass_title=$get_reportclass_title[0]->define_class;
                                    } else {
                                        $reportclass_title="";
                                    }
                                @endphp
                                    {{$reportclass_title}}
                                </td>
                                <td>
                                    @php
                                    $get_headofacc_title=DB::select("select * from acc_head_of_accounts where head_acc_code='".$data->assign_head_acc."'");
                                    if ($get_headofacc_title) {
                                        $headofacc_title=$get_headofacc_title[0]->head_acc;
                                    } else {
                                        $headofacc_title="";
                                    }
                                @endphp
                                    {{$headofacc_title}}
                                </td>
                                <td>
                                    @php
                                        $get_headofacctype_title=DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='".$data->head_acc_type."'");
                                        if ($get_headofacctype_title) {
                                            $headofacctype_title=$get_headofacctype_title[0]->head_of_acc_type;
                                        } else {
                                            $headofacctype_title="";
                                        }
                                    @endphp
                                    {{$headofacctype_title}}
                                </td>
                                <td>{{$data->assign_group_acc}}</td>
                                <td>{{$data->created_at}}</td>
                                {{-- <td>{{ $data->status }}</td> --}}
                                <td><a href="{{route('assigngroupacctoacctype-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td>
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
