@extends('layout.main')
@section('title','Course Evaluation Graph')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Course Evaluation Graph</h4>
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
                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label class="control-label">Project</label>
                            <select id="project" name="project" class="form-control custom-select" required>
                                <option value="">Choose a Project</option>
                                @foreach ( $projects_list as $pro )
                                    <option value="{{ $pro->project_id }}" @if(isset($r_project_id)) @if($r_project_id==$pro->project_id) selected @endif @endif>{{ $pro->project }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>Faculty</label>
                            <div class="input-group mb-3">
                                <select id="faculty" name="faculty" class="form-control custom-select" required>
                                    <option value="">Choose a Faculty</option>
                                    @foreach ( $faculty as $fac )
                                        <option value="{{ $fac->faculty_id }}" @if(isset($r_faculty)) @if($r_faculty==$fac->faculty_id) selected @endif @endif>{{ $fac->faculty }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2" >
                        <div class="form-group" id="">
                            <label>Offer Type</label>
                            <select id="offer_type" name="offer_type" class="form-control custom-select select2" required>
                                <option value="">Offer type</option>
                                @foreach ( $offer_type as $ot )
                                    <option value="{{ $ot->a }}" @if(isset($r_offer_type)) @if($r_offer_type==$ot->a) selected @endif @endif data-name="{{ $ot->a }}">{{ $ot->a }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>Program</label>
                            <div class="input-group mb-3">
                                <select id="prog" name="prog" class="form-control custom-select select2" >
                                    <option value="">Choose a program</option>

                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <button style="margin-top: 1.8rem;" id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                    </div>

                </div>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                        class="display table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Sno</th>
                                <th>Course ID</th>
                                <th>Course Title</th>
                                <th>Offer No</th>
                                <th>Teacher Name</th>
                                <th>Report</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($query as $key => $item)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$item->course_id}}</td>
                                <td>{{$item->course_title}}</td>
                                <td>{{$item->offer_no}}</td>
                                <td>{{$item->teacher_name}}</td>
                                <td></td>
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
