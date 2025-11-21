{{--@extends('layout.main')--}}
{{--@section('title','Assign Programs to User')--}}

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Enrolled Student Record</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Enrolled Student Record</li>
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
                        <form action="{{route('student-record-data')}}" style="width: 100%" method="POST">
                            @csrf
                            <div class=" ml-4 row">
                                <div class="col-md-4">
                                    <label for="date" class="control-label text-end col-md-3">Date</label>
                                    <input type="date" class="form-control" name="date" id="date">
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label text-end col-md-3">Session</label>
                                    <select class="form-control form-select select2" name="std_session">
                                        <option value="0" disabled selected>Select Session</option>
                                        <option value="Fall">Fall</option>
                                        <option value="Spring">Spring</option>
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
                                            <table id="config-table" class="table display table-bordered table-striped no-wrap">
                                                <thead>
                                                <tr>
                                                    <th>S No</th>
                                                    <th>Project</th>
                                                    <th>Facluty</th>
                                                    <th>Program</th>
                                                    <th>Student Count</th>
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
                                                                <td>{{$item->std_count}}</td>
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
                </div>
            </div>
        </div>
    </section>

    <!-- // Basic example section end -->

@endsection

@section('script')

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}

    <script>
        $('#config-table').DataTable({
            responsive: true
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });

    </script>

@endsection

