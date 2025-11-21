@extends('layout.main')
@section('title','BOS Agenda Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">BOS Agenda Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">BOS Agenda Listing</li>
                </ol>
                <a href="{{ route('bos-listing') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> BOS Listing</a>
                <a href="{{ route('create-bos') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New BOS</a>
                <a href="{{ route('bos-agenda-item-listing') }}" class="btn btn-primary  d-lg-block m-l-15">
                    BOS Agenda Item Listing</a>
                <a href="{{ route('create-bos-agenda-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Agenda Item</a>
                <a href="{{ route('bos-agenda-item-listing-fetch') }}" class="btn btn-primary  d-lg-block m-l-15">
                    BOS Minutes of Meeting</a>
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
                <form method="POST" action="{{route('bos-agenda-report')}}" target="_blank">
                    @csrf
                <div class="row">
                    <div class="col-md-1">
                        <div class="form-group">
                            <label>Agenda No</label>
                            <select class="custom-select form-control select2" required  name="agenda_no">
                                <option value="0">- Select -</option>
                               @foreach($bos_agenda_no as $key => $val)
                                    <option value="{{$val->bos_no}}">{{$val->bos_no}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                             <button class="btn btn-dark" type="submit">BOS Agenda Report</button>
                        </div>
                    </div>
                </div>
                </form>
                <form method="POST" action="{{route('bos-final-item')}}">
                    @csrf
                    <button class="btn btn-dark" type="submit">Final Agenda Items</button>



                <div class="table-responsive m-t-40">
                    <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"></th>
                                <th>Sno</th>
                                <th>BOS No</th>
                                <th>Status</th>
                                <th>BOS Agenda Item #</th>
                                <th>Description</th>
                                <th>Created By</th>
                                <th>Created At</th>
                                <th>Document(s)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($bos_agenda_item as $key => $item)

                            @php
                                $item->documents = $documents->get($item->bos_agenda_item_no) ?? [];
                            @endphp

                            <tr>
                                <td><input type="checkbox" name="input[{{$key}}][agenda_id]" value="{{$item->id}}" class="checkItem"></td>
                                <td>{{++$key}}</td>
                                <td>{{$item->bos_no}}</td>
                                <td>{{($item->final_item=='N') ? 'Draft' : 'Final'}}</td>
                                <td>{{$item->bos_agenda_item_no}}</td>
                                <td>{{htmlspecialchars_decode(strip_tags($item->description))}}</td>
                                <td>{{$item->emp_name}} - ({{$item->created_by}})</td>
                                <td>{{date('d M, Y',strtotime($item->created_at))}}</td>
                                <td>
                                    @foreach( $item->documents as $doc)
                                        <a href="{{url('/public/bos_agenda_item_document').'/'.$doc->document}}" target="_blank">{{$doc->document}}</a><br>
                                    @endforeach
                                </td>
                                <td>
                                    @if($item->final_item=='N')
                                        <a href="{{url('/edit/bos/agenda/item/'.$item->id)}}" class="btn btn-primary "><i class="fa fa-edit"></i> Edit</a>

                                            {{--<input type="hidden" name="row_id" value="{{$item->id}}">
                                        <input type="hidden" name="draft" value="{{$item->final_item}}">
                                        <a href="" class="btn btn-dark "><i class="fa fa-trash"></i> Delete</a>--}}
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                </form>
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
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


        $('#checkAll').click(function() {
            $('.checkItem').prop('checked', this.checked);

        });

        $('.checkItem').click(function() {
            if (!$(this).prop('checked')) {
                $('#checkAll').prop('checked', false);
                $('.action_btn').hide();
                //$(this).closest('tr').find('.action_btn').show();
            }

            if ($('.checkItem:checked').length === $('.checkItem').length) {
                $('#checkAll').prop('checked', true);
                $('.action_btn').show();
                //$(this).closest('tr').find('.action_btn').hide();
            }
        });
    </script>
@endsection
