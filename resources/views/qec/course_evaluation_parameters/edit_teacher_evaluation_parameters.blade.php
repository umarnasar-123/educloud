@extends('layout.main')
@section('title','Edit Student Teacher Evaluation Parameters')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Student Teacher Evaluation Parameters</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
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
                <code>
                    <p>This page is used to define course evaluation parameters that will be fetched to student for each course evaluation.</p>
                </code>

                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-teacher-evaluation-parameters')}}">
                    @CSRF
                    <div class="row">

                        <div class="col-md-1" >
                            <div class="form-group" id="">
                                <label>Parameter ID</label>
                                <div class="input-group mb-3">
                                    {{$record->parameter_id}}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-1" >
                            <div class="form-group" id="">
                                <label>Parameter Sno</label>
                                <div class="input-group mb-3">
                                    <input class="form-control" type="text" name="parameter_sno" id="parameter_sno" value="{{$record->parameter_sno}}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4" >
                            <div class="form-group">
                                <label class="control-label">Parameter</label>
                                <input class="form-control" type="text" name="parameter" id="parameter" value="{{$record->parameter}}">
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group" id="">
                                <label>Category</label>
                                <div class="input-group mb-3">
                                    <input class="form-control" type="text" name="category" id="category" value="{{$record->category}}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-1" >
                            <div class="form-group" id="">
                                <label>Category Sno</label>
                                <div class="input-group mb-3">
                                    <input class="form-control" type="text" name="category_sno" id="category_sno" value="{{$record->category_sno}}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Type</label>
                                <div class="input-group mb-3">
                                    <select id="type" name="type" class="form-control custom-select">
                                        @if($record->type == "Radio Button")
                                            <option value="Radio Button" selected>Radio Button</option>
                                            <option value="Writing Box">Writing Box</option>
                                        @else
                                            <option value="Radio Button">Radio Button</option>
                                            <option value="Writing Box" selected>Writing Box</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Strongly Agree (A)</label>
                                <div class="input-group mb-3" style="font-weight: 600">
                                    5
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Agree (B)</label>
                                <div class="input-group mb-3" style="font-weight: 600">
                                    4
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Uncertain (C)</label>
                                <div class="input-group mb-3" style="font-weight: 600">
                                    3
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Disagree (D)</label>
                                <div class="input-group mb-3" style="font-weight: 600">
                                    2
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2" >
                            <div class="form-group" id="">
                                <label>Strongly Disagree (E)</label>
                                <div class="input-group mb-3" style="font-weight: 600">
                                    1
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="rowId" value="{{base64_decode(request('rowid'))}}">
                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
