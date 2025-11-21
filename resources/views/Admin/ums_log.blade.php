@extends('layout.main')
@section('title', 'Accounts Heirachy')

@section('style')
    <link href="{{ asset('/public/finance_assets/assets/node_modules/sweetalert2/dist/sweetalert2.min.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
    <style>
        span.select2.select2-container.select2-container--default.select2-container--focus {
            width: max-content !important;
        }

        span#select2-hm83-container {
            width: max-content;
        }

        span.select2.select2-container.select2-container--default.select2-container--focus {
            !;
            width: max-content !important;
        }


        table#table1 td,
        table#table1 th {
            font-size: 8px !important;
            font-weight: 600;
        }

        span.select2 .selection>span>span {
            line-height: 30px !important;
            !i;
            !;
            !i;
            !;
            text-align: left;
        }

        .select2 {
            width: max-content !important;
            !i;
            !;
        }

        .select2-selection__arrow {
            height: 28px !important;
            !i;
            !;
        }
    </style>
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">UMS LOGS</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item"><a href="">UMS LOGs</a></li>

                </ol>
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

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Leave Apply Form</h4> --}}
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">
                                <div class="table-responsive  scrollitm-t-40">
                                    <table id="table1"
                                        class="display nowrap text-center table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">

                                        <thead>
                                            <tr>
                                                <th></th>
                                                {{-- <th>S.No</th> --}}
                                                <th>EMP ID</th>
                                                <th>EMP NAME</th>
                                                <th>URL</th>
                                                <th>IP ADDRESS</th>
                                                <th>DESKTOP NAME</th>
                                                <th>ENVIROMENT</th>

                                                <th>DATE</th>
                                                <th>TIME</th>

                                            </tr>
                                        </thead>

                                        <tbody>

                                            @php
                                                $count = 1;
                                                // $ttl_of_total_purchase_price = 0;
                                            @endphp

                                            @foreach ($lists as $key => $item)
                                                @php
                                                    // $ttl_of_total_purchase_price += $item->ttl_of_total_purchase_price;
                                                @endphp

                                                <tr>
                                                    <td>
                                                        {{ $key++ }}
                                                    </td>
                                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                                    <td> {{ $item->emp_id }}</td>

                                                    <td> {{ $item->emp_name }}</td>
                                                    <td>{{ $item->route }}</td>
                                                    <td>{{ $item->ip_address }}</td>
                                                    <td>{{ $item->desktop_name }}</td>
                                                    <td>{{ $item->url }}</td>

                                                    <td>{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
                                                    <td>{{ date('h:i:s A', strtotime($item->created_at)) }}</td>


                                                </tr>
                                            @endforeach

                                        </tbody>

                                        {{-- <tfoot style=" color: white; background: #333F4F;">
                                            <tr>
                                                <th colspan="5">Total</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tfoot> --}}

                                    </table>
                                </div>


                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')
    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{--    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    {{--
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script> --}}

    {{-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> --}}
    {{-- <scripttype="text/javascript"src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script> --}}
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js">
        // <!-- start - This is for export functionality only -->
        <
        script src = "https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js" >
    </script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

    <script>
        $('#table1').DataTable({
            ordering: true,
            dom: 'QBlfrtip',
            buttons: [{
                extend: 'colvis',
                collectionLayout: 'dt-button-collection fixed columns',
                collectionTitle: 'Column visibility control'
            }],

            language: {
                searchBuilder: {
                    title: {
                        0: 'Filter',
                        _: 'Filter (%d)'
                    }
                },
                // dom: 'Bfrtip',
            },
            columnDefs: [{
                // searchBuilderTitle: 'Job',
                // targets: [1]
            }],

            initComplete: function() {
                let myArray = ["SNO", "EMP ID", "EMP NAME", "URL", 'IP',
                    "DESKTOP NAME", "ENVIROMENT", "DATE", "DATE"
                ];
                let lastIndex = -1;
                this.api().columns().every(function(index) {
                    if (myArray[index] == 'SNO' || myArray[index] == 'DATE') {
                        return;
                    }

                    function removeBrTags(inputText) {
                        return inputText.replace(/<br>/g, '');
                    }
                    let column = this;
                    let select = $('<select class="select2"><option value="">' + myArray[
                            index] + '</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function() {
                            let val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
                            var cleanedText = removeBrTags(val);
                            column
                                .search(cleanedText ? '^' + cleanedText + '$' : '',
                                    true, false)
                                .draw();
                        });
                    $('.select2').select2({
                        width: '100%'
                    });
                    column.data().unique().sort().each(function(d, j) {
                        select.append('<option value="' + d + '">' + d +
                            '</option>')
                    });
                });
            }
        });
    </script>
@endsection
