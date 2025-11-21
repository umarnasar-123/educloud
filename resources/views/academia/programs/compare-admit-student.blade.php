@extends('layout.main')
@section('title','Admission Comparative Report')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Admission Comparative Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Admission Comparative Report</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">

                    <div class="form-group">
                        <form action="{{route('compare-student-record')}}" style="width: 100%" method="GET">
                            @csrf
                            <div class=" ml-4 row">
                                <div class="col-md-6 mb-3">
                                    <label class="control-label text-end ">Year From</label>

                                    <select class="form-control form-select select2" name="search[from][from_year]" id="" required="required">
                                        <option disabled selected value="">Select Year</option>
                                        <option value="2025" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2025' ? 'selected' : ''}}>2025</option>
                                        <option value="2024" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2024' ? 'selected' : ''}}>2024</option>
                                        <option value="2023" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2023' ? 'selected' : ''}}>2023</option>
                                        <option value="2022" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2022' ? 'selected' : ''}}>2022</option>
                                        <option value="2021" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2021' ? 'selected' : ''}}>2021</option>
                                        <option value="2020" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2020' ? 'selected' : ''}}>2020</option>
                                        <option value="2019" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2019' ? 'selected' : ''}}>2019</option>
                                        <option value="2018" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2018' ? 'selected' : ''}}>2018</option>
                                        <option value="2017" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2017' ? 'selected' : ''}}>2017</option>
                                        <option value="2016" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2016' ? 'selected' : ''}}>2016</option>
                                        <option value="2015" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2015' ? 'selected' : ''}}>2015</option>
                                        <option value="2014" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2014' ? 'selected' : ''}}>2014</option>
                                        <option value="2013" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2013' ? 'selected' : ''}}>2013</option>
                                        <option value="2012" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2012' ? 'selected' : ''}}>2012</option>
                                        <option value="2011" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2011' ? 'selected' : ''}}>2011</option>
                                        <option value="2010" {{isset($_GET['search']['from']['from_year']) && $_GET['search']['from']['from_year'] == '2010' ? 'selected' : ''}}>2010</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="control-label text-end ">Offer Type 1</label>
                                    <select class="form-control form-select select2" name="search[from][from_session]" required="required">
                                        <option value="" disabled selected>Select Session</option>
                                        <option value="Fall" {{isset($_GET['search']['from']['from_session']) && $_GET['search']['from']['from_session'] == 'Fall' ? 'selected' : '' }}>Fall</option>
                                        <option value="Spring" {{isset($_GET['search']['from']['from_session']) && $_GET['search']['from']['from_session'] == 'Spring' ? 'selected' : '' }}>Spring</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
{{--                                    <label for="date" class="control-label text-end col-md-3">Year To</label>--}}
{{--                                    <input type="text" class="form-control" name="search[to][to_year]" id="date" value="{{isset($_GET['search']['to']['to_year']) ? $_GET['search']['to']['to_year'] : ''}}" required>--}}
                                    <label class="control-label text-end ">Year To</label>
                                    <select class="form-control form-select select2" name="search[to][to_year]" id="" required="required">
                                        <option disabled selected value="">Select Year</option>
                                        <option value="2025" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2025' ? 'selected' : ''}}>2025</option>
                                        <option value="2024" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2024' ? 'selected' : ''}}>2024</option>
                                        <option value="2023" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2023' ? 'selected' : ''}}>2023</option>
                                        <option value="2022" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2022' ? 'selected' : ''}}>2022</option>
                                        <option value="2021" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2021' ? 'selected' : ''}}>2021</option>
                                        <option value="2020" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2020' ? 'selected' : ''}}>2020</option>
                                        <option value="2019" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2019' ? 'selected' : ''}}>2019</option>
                                        <option value="2018" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2018' ? 'selected' : ''}}>2018</option>
                                        <option value="2017" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2017' ? 'selected' : ''}}>2017</option>
                                        <option value="2016" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2016' ? 'selected' : ''}}>2016</option>
                                        <option value="2015" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2015' ? 'selected' : ''}}>2015</option>
                                        <option value="2014" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2014' ? 'selected' : ''}}>2014</option>
                                        <option value="2013" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2013' ? 'selected' : ''}}>2013</option>
                                        <option value="2012" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2012' ? 'selected' : ''}}>2012</option>
                                        <option value="2011" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2011' ? 'selected' : ''}}>2011</option>
                                        <option value="2010" {{isset($_GET['search']['to']['to_year']) && $_GET['search']['to']['to_year'] == '2010' ? 'selected' : ''}}>2010</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="control-label text-end col-md-3">Offer Type 2</label>
                                    <select class="form-control form-select select2" name="search[to][to_session]" required>
                                        <option value="0" disabled selected>Select Session</option>
                                        <option value="Fall" {{isset($_GET['search']['to']['to_session']) && $_GET['search']['to']['to_session'] == 'Fall' ? 'selected' : '' }}>Fall</option>
                                        <option value="Spring" {{isset($_GET['search']['to']['to_session']) && $_GET['search']['to']['to_session'] == 'Spring' ? 'selected' : '' }}>Spring</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for=""></label>
                                    <div class="input-form mt-2">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive m-t-40">
                                            <table id="config-table"   class="display nowrap table table-hover table-striped table-bordered"
                                                   cellspacing="0" width="100%">
                                                <thead>
{{--                                                <tr>--}}
{{--                                                    <th colspan="">--}}
{{--                                                        <span><Strong>Year: </Strong> {{isset($_GET['search']['to']['to_year']) ? $_GET['search']['to']['to_year'] : ''}} -- <strong>Offer Type: </strong> {{isset($_GET['search']['to']['to_session']) ? $_GET['search']['to']['to_session'] : ''}}</span>--}}
{{--                                                    </th>--}}
{{--                                                </tr>--}}
                                                <tr>
                                                    <th>S No</th>
                                                    <th>Project</th>
                                                    <th>Faculty</th>
                                                    <th>Program</th>
                                                    <th><strong>{{isset($_GET['search']['from']['from_year']) ? $_GET['search']['from']['from_year'] : ''}}</strong>  {{isset($_GET['search']['from']['from_session']) ? $_GET['search']['from']['from_session'] : ''}} </th>
                                                    <th><strong>{{isset($_GET['search']['to']['to_year']) ? $_GET['search']['to']['to_year'] : ''}}</strong>  {{isset($_GET['search']['to']['to_session']) ? $_GET['search']['to']['to_session'] : ''}} </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if(isset($student_count) && $student_count)
                                                    @foreach($student_count as $key=>$item)

                                                        <tr>
                                                            <td>{{++$key}}</td>
                                                            <td>{{$item->project}}</td>
                                                            <td>{{$item->faculty}}</td>
                                                            <td>{{$item->program}}</td>
                                                            <td>{{$item->res1}}</td>
                                                            <td>{{$item->res2}}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-center">
                            <canvas id="myChart2" style="text-align: center;width:100%;max-width:600px"></canvas>
                        </div>
{{--                        <div class="col-md-4">--}}
{{--                            <canvas id="myChart3" style="width:500px!important;"></canvas>--}}
{{--                        </div>--}}
                    </div>

{{--                    <canvas id="myChart" style=""></canvas>--}}

                </div>
            </div>
        </div>
    </section>

    <!-- // Basic example section end -->

@endsection

@section('script')

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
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

        // const d = new Date();
        // let year = d.getFullYear();
        // var option = function(i, j) {
        //     return $("<option value="+(year - Number(j))+">").append(year - j);
        // };
        //
        // var options = (new Array(50) + "").split(",").map(option);
        //
        // $("#year").append(options);


        $(document).ready(function () {
            // responsive table

            $('#config-table').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                // "paging":   false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


        });


        // $('#config-table').DataTable({
        //     responsive: true,
        //     "paging":   false,
        //
        //
        // });
        // // Handle click on "Expand All" button
        // $('#btn-show-all-children').on('click', function(){
        //     // Expand row details
        //     table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        // });
        //
        // // Handle click on "Collapse All" button
        // $('#btn-hide-all-children').on('click', function(){
        //     // Collapse row details
        //     table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        // });

    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script>

{{--        @dd($student_count_from)--}}

@php
if (isset($student_count)) {

    $opt1 = 0;
    $opt2 = 0;
    foreach ($student_count as $item) {
        $opt1 += $item->res1;
        $opt2 += $item->res2;
    }
@endphp

var xValues2 = [ "{{isset($_GET['search']['from']['from_year']) ? $_GET['search']['from']['from_year'] : ''}}: {{isset($_GET['search']['from']['from_session']) ? $_GET['search']['from']['from_session'] : ''}}", "{{isset($_GET['search']['to']['to_year']) ? $_GET['search']['to']['to_year'] : ''}}: {{isset($_GET['search']['to']['to_session']) ? $_GET['search']['to']['to_session'] : ''}}" ];
var yValues2 = [ <?=$opt1?>,<?=$opt2?> ];
var barColors2 = [ "#5C5CFF", "#FF8A8A" ];

new Chart("myChart2", {
    type: "pie",
    data: {
        labels: xValues2,
        datasets: [{
            backgroundColor: barColors2,
            data: yValues2
        }]
    },
    options: {
        title: {
            display: true,
            text: "Student Records"
        }
    }
});



{{--var xValues3 = [--}}
{{--    <?php--}}
{{--    foreach ($student_count_faculty as $key=>$item) {--}}
{{--            echo '"'.$item->faculty.'"';--}}
{{--        if ( (count($student_count) - 1) === $key){--}}
{{--            break;--}}
{{--        }--}}
{{--        echo ',';--}}
{{--    }--}}
{{--    ?>--}}
{{--];--}}
{{--var yValues3 = [--}}
{{--    <?php--}}
{{--    foreach ($student_count_faculty as $key=>$item) {--}}
{{--        echo $item->std_count;--}}
{{--        if ( (count($student_count) - 1) === $key){--}}
{{--            break;--}}
{{--        }--}}
{{--        echo ',';--}}
{{--    }--}}
{{--    ?>--}}
{{--];--}}
{{--var barColors3 = [--}}
{{--    <?php--}}
{{--    function randomHexColor()--}}
{{--    {--}}
{{--        return '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);--}}
{{--    }--}}
{{--    foreach ($student_count_faculty as $key=>$item) {--}}
{{--        echo ('"'.randomHexColor().'"');--}}
{{--        if ( (count($student_count) - 1) === $key){--}}
{{--            break;--}}
{{--        }--}}
{{--        echo ',';--}}
{{--    }--}}
{{--    ?>--}}
{{--];--}}

{{--new Chart("myChart3", {--}}
{{--    type: "pie",--}}
{{--    data: {--}}
{{--        labels: xValues3,--}}
{{--        datasets: [{--}}
{{--            backgroundColor: barColors3,--}}
{{--            data: yValues3--}}
{{--        }]--}}
{{--    },--}}
{{--    options: {--}}
{{--        title: {--}}
{{--            display: true,--}}
{{--            text: "Student Records"--}}
{{--        }--}}
{{--    }--}}
{{--});--}}

@php
            }
@endphp
    </script>

@endsection

