@extends('layout.main')
@section('title','Active Or Dropout Students List')

@section('main')

       <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">Active Or Dropout Students List</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Active Or Dropout Students List</li>
{{--                        <a href="{{route('gate-entry-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Entry</a>--}}
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-body p-b-0">

                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                <div class="p-20">

                                    <form class="form pt-3" method="get" enctype="multipart/form-data" action="{{route('active-or-dropout-student-list')}}">
                                        @php
                                            use Carbon\Carbon;

                                             $currentYear = Carbon::now()->year;
                                             $years = range($currentYear - 5, $currentYear);

                                             $lastFiveYears = array_map(function ($year) {
                                                 return Carbon::createFromDate($year, 1, 1)->toDateString();
                                             }, $years);

                                           $faculties = \Illuminate\Support\Facades\DB::table('faculties')->get();

                                        @endphp
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group" id="">
                                                    <label>Select Year</label>
                                                    <div class="input-group mb-3">
                                                        <select id="offer_type" name="sel_year" class="form-control custom-select" required="">
                                                            <option value="" selected disabled>Choose Year</option>
                                                            @foreach($years as $year)
                                                                $years
                                                                <option value="{{$year}}" {{isset($_GET['sel_year']) && $_GET['sel_year'] == $year ? 'selected' : ''}}>{{$year}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group" id="">
                                                    <label>Faculty</label>
                                                    <div class="input-group mb-3">
                                                        <select id="faculty" name="faculty_id" class="form-control custom-select" required="">
                                                            <option value="" selected disabled>Choose a Faculty</option>
                                                            @foreach($faculties as $item)
                                                                <option value="{{$item->faculty_id}}" {{isset($_GET['faculty_id']) && $_GET['faculty_id'] == $item->faculty_id ? 'selected' : ''}}>{{$item->faculty}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" class="btn btn-success mr-2" style="margin-top: 30px">Submit</button>
                                            </div>
                                        </div>


                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="card">

                    <div class="card-body">
                        <h4 class="card-title">Admission Report {{isset($_GET['sel_year']) ? $_GET['sel_year'].' Fall - '.(++$_GET['sel_year']).' Spring': ''}}</h4>
{{--                        <h6 class="card-subtitle"></h6>--}}
                        <div class="table-responsive m-t-40">
                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
{{--                                    <th>S.No</th>--}}
                                    <th>Faculty</th>
                                    <th>Total Admissions</th>
                                    <th>Dropout Admissions</th>
                                    <th>Active Admissions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(isset($data) && $data)
                                    @php
                                    $faculty = \Illuminate\Support\Facades\DB::table('faculties')->where('faculty_id', '=', $_GET['faculty_id'])->first();

                                    $total_add_sum = 0;
                                    $total_drop_ad = 0;
                                    //dd($data[3]);
                              //      isset($data[1]->status) && $data[1]->status === 'Inactive' ? $total_drop_ad += $data[1]->total_enrollment: $total_drop_ad += 0;
                                //    isset($data[2]->status) && $data[2]->status === 'Left' ? $total_drop_ad += $data[2]->total_enrollment: $total_drop_ad += 0;
                                  //  isset($data[3]->status) && $data[3]->status === 'Cancelled' ? $total_drop_ad += $data[3]->total_enrollment: $total_drop_ad += 0;


                                    foreach ( $data as $key => $item ) {
                                        if ($item->status === 'Inactive' || $item->status === 'Left' || $item->status === 'Cancelled')
                                        $total_drop_ad += $item->total_enrollment;
                                    }




                                    foreach ( $data as $key => $item ) {
                                        $total_add_sum += $item->total_enrollment;
                                    }

                                    @endphp

                                        <tr>

                                            <td>{{ $faculty->faculty }}</td>
                                            <td>
                                                {{$total_add_sum}}
                                            </td>
                                            <td>
                                                {{$total_drop_ad}}
                                            </td>
                                            <td>
                                                {{$total_add_sum - $total_drop_ad}}
                                            </td>
                                        </tr>

                                @endif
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
    <script>
        $(document).ready(function() {
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });




    </script>

@endsection
