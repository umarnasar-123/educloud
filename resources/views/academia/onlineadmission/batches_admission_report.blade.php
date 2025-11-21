@extends('layout.main')
@section('title','Batches Admissions Report')

@section('main')

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Batches Admissions Report</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Batches Admissions Report</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.
                        <h4 class="card-title">Search Offer Type</h4>
                        <form action="{{url('/acdemia/onlineadmission/batch-admission-report')}}" method="get">
                            @csrf
                            <div class="row">


                                <div class="col-md-2">
{{--                                    <label>Student Id:</label>--}}
                                    <select class="form-control"  name="offer_type" id="sort-item">
                                        <option value="">-- SELECT OFFER TYPE --</option>
                                        @foreach($offer_type as $offer_types)
                                            <option value="{{$offer_types->offer_type_display}}" >{{$offer_types->offer_type_display}}</option>
                                        @endforeach



                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 3px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
                                                class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>

                                </div>
                            </div>
                            {{--                            <div class="row">--}}

                            {{--                                <div class="col-md-4">--}}
                            {{--                                    <div class='input-group' style="margin-top: 30px;">--}}
                            {{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                            {{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
                            {{--                                            <i--}}
                            {{--                                                class="fa fa-plus-circle"></i>Search--}}
                            {{--                                        </button>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                            </div>--}}
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <h4 class="card-title">Batches Admissions Report</h4>
{{--                    <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.--}}
                    </h5>
                    <hr>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            @foreach($project as $projects)
                                <?php
                                $project1=DB::select("  select * from projects where project_id = '".$projects->project_id."'");
                                ?>
                                <thead>
                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                    <td colspan="12">{{$project1[0]->project}}</td>
                                </tr>
                                </thead>
                                @php
                                    $faculty=DB::select("SELECT DISTINCT faculty_id FROM admission_inquiry_view
                                    WHERE offer_type = '".$offer_type1."' and project_id='".$projects->project_id."'");
                                @endphp
                                @foreach($faculty as $facultys)
                                    <?php
                                    $facultys1=DB::select(" select * from faculties where faculty_id='".$facultys->faculty_id."'");
                                    ?>
                                    <thead>
                                    <tr style="color: #232020;background: #e2d7d7;font-weight: 500;">
                                        <td colspan="8">{{$facultys1[0]->faculty}}</td>
                                    </tr>
                                    </thead>
{{--                            <tr style="color: #ffffff;background: #fb9678;font-weight: 500;"><th>Faculty</th>--}}
                              <thead>
                              <tr>
                                <th>Program</th>
                                <th>Class Code </th>
                                <th>Budgeted Seats </th>
                                <th>Total Admitted	Active</th>
                                <th>Difference </th>

                            </tr>
                            </thead>
                            <tbody>
@php
    $total_count=0;
                                             $total_paid=0;
                                             $total_unpaid=0;

@endphp

                            @foreach ( $batch_report_list as $row )
                                @if($project1[0]->project == $row->project)
                                <tr>
{{--                                    <td>{{ $row->faculty }}</td>--}}
                                    <?php
                                    $total_unpaid+=$row->total;
                                    $total_count+=$row->difference;
                                    ?>
                                    <td>{{ $row->program }}</td>
                                    <td>{{ $row->class_code }}</td>
                                    <td>{{ $row->budgeted_seats }}</td>
                                    <td>{{ $row->total }}</td>
                                    <td>{{ $row->difference }}</td>
                                </tr>
                                @endif
                            @endforeach
                            <tr>
                                <td ></td>
                                <td></td>
                                <td></td>
                                <td style="background-color: #d0dae2;">{{ $total_unpaid }}</td>
                                <td style="background-color: #d0dae2;">{{ $total_count }}</td>
                            </tr>
                            @endforeach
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
                paging:true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
        <script>
        window.onload = function() {
            var selItem = sessionStorage.getItem("SelItem");
            $('#sort-item').val(selItem);
        }
        $('#sort-item').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
    </script>
@endsection
