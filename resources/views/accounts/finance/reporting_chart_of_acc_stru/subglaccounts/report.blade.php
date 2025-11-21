@extends('layout.finance_main')
@section('title','Chart Of Account Coding For Management System')

@section('main')
<style>
    .dt-button-collection {
    margin: 10px 0px !important;
}

button.dt-button.buttons-columnVisibility {
    background: #000;
}

button.dt-button.buttons-columnVisibility.active {
    background: #fb9678;
    border: 1px solid #fb9678;
}
</style>
{{-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/colvis/1.1.3/css/dataTables.colVis.min.css"> --}}

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Chart Of Account Coding For Management System</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('glaccounts-list')}}">
                    {{-- Assigned Head Accounts Report Head & Class  --}}
                    Listing</a></li>
            </ol>
            <a href="{{ route('glaccounts-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Create GL Accounts</a>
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
                            <th style="display: none;"></th>
                            <th>Company</th>
                            <th>Chart Of Account</th>
                            <th>Head of Account</th>
                            <th>Account Type</th>
                            <th>Group Account</th>
                            <th>GL Account</th>
                        </tr>
                        </thead>
                        <tbody>

                            @php
        // $data_list=DB::select("select assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title,
        // head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
        // group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title,gl_acc_code,gl_acc
        // from acc_gl_accounts a");
        $head_acc_list=DB::select("select company,chart_of_acc_id,assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title
        from acc_gl_accounts a group by assign_head_acc,company,chart_of_acc_id order by assign_head_acc asc");
                            @endphp
                        @foreach ( $head_acc_list as $key => $data )


                        {{-- Head Of Account List  --}}

                            <tr>
                                <td style="display: none;"></td>
                                <td>{{ $data->company }}</td>
                                <td>{{ $data->chart_of_acc_id }}</td>
                                <td>{{ $data->assign_head_acc }}-{{ $data->head_acc_title }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                        {{-- Account Type  --}}
                            @php
                                $acc_type_list=DB::select("select head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title
                                    from acc_gl_accounts a where a.assign_head_acc='".$data->assign_head_acc."' group by head_acc_type order by head_acc_type asc");
                            @endphp
                           
                           @foreach ($acc_type_list as $item)
                           <tr>
                            <td style="display: none;"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{ $item->head_acc_type }}-{{ $item->head_acc_type_title }}</td>
                            <td></td>
                            <td></td>
                            </tr>


                            {{-- Group Account --}}
                         @php
                         $group_acc_list=DB::select("select group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title
                             from acc_gl_accounts a where a.assign_head_acc='".$data->assign_head_acc."' and a.head_acc_type='".$item->head_acc_type."' group by group_acc_is_bs order by group_acc_is_bs asc");
                     @endphp
                    
                    @foreach ($group_acc_list as $item2)
                    <tr>
                        <td style="display: none;"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                     <td>{{ $item2->group_acc_is_bs }}-{{ $item2->group_acc_is_bs_title }}</td>
                     <td></td>
                     </tr>

                     {{-- GL Account --}}
                     @php
                     $gl_acc_list=DB::select("select gl_acc_code,gl_acc
                         from acc_gl_accounts a where a.assign_head_acc='".$data->assign_head_acc."' and a.head_acc_type='".$item->head_acc_type."' order by gl_acc_code asc");
                     @endphp
                
                @foreach ($gl_acc_list as $item3)
                <tr>
                    <td style="display: none;"></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                 <td>{{ $item2->group_acc_is_bs }}-{{ $item2->group_acc_is_bs_title }}</td>
                 <td>{{ $data->assign_head_acc }}-{{ $item2->group_acc_is_bs }}-{{ $item2->group_acc_is_bs_title }}-{{ $item3->gl_acc_code }}-{{ $item3->gl_acc }}</td>
                 </tr>
                @endforeach
                {{-- GL Account --}}
                    @endforeach
                        
                    {{-- Group Account --}}


                           @endforeach
                        {{-- Account Type  --}}


                         


                        @endforeach
                        {{-- Head Of Account List  --}}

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
<script src="https://cdn.datatables.net/colvis/1.1.3/js/dataTables.colVis.min.js"></script>
<script type="text/javascript" src="https://salepropos.com/demo/vendor/datatable/buttons.colVis.min.js"></script>
<script>
 $(document).ready(function() {
    var table = $('#example23').DataTable({
        responsive: false,
        scrollY: 'calc(75vh - 200px)',
        scrollX: true,
        fixedHeader: true,
        dom: 'lBfrtip', // 'l' is added to display the length menu
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']], // 'All' added as an option
        buttons: [
            {
       extend: 'colvis',
       text: 'Column Visibility',
       columns: ':gt(0)' // Exclude the first column if desired
   },
               {
                   extend: 'copy',
                   text: 'Copy',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'csv',
                   text: 'CSV',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'excel',
                   text: 'Excel',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'pdfHtml5',
                   orientation: 'landscape',
                   customize: function(doc) {
                       doc.defaultStyle.fontSize = 8;
                       doc.styles.tableHeader.fontSize = 9;
                   },
                   text: 'PDF',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   },
                   header: true,
                   title: 'Hamdard University',
                    orientation: 'landscape',
                    customize: function(doc) {
                        var tableHeaderFontSize = 8;
                        doc.defaultStyle.fontSize = 8; //<-- set fontsize to 16 instead of 10 
                        doc.content[0].text += '\nChart Of Account Coding For Management System';
                        // Change the font size of the table header
                        var table = doc.content[1].table;
                        table.body[0].forEach(function(cell) {
                            cell.fontSize = tableHeaderFontSize;
                        });
                    }  
               },
               {
                   extend: 'print',
                   text: 'Print',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               }
           ],
           order: [], // Disable sorting for all columns
    initComplete: function(settings, json) {
        var api = this.api();
        var columnCount = api.columns().count();

        // Remove sorting from table headers
        for (var i = 0; i < columnCount; i++) {
            api.column(i).header().setAttribute('data-orderable', 'false');
        }
    }
        });

        

            });
</script>
@endsection
