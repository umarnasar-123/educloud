@extends('layout.main')
@section('title', 'Filled Appraisal List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <?php
    use Carbon\Carbon;
    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;

    $appointmentDate = Carbon::parse($userprofile->initial_joining_date);
    $cutoffDate = Carbon::parse('2025-01-01');
    $appraisals_list = DB::table('hr_appraisals')
        ->where('emp_id', $emp_id)
        ->get();
    // dd($appraisals_list);  
    $appraisal_hierarchy = DB::table('hr_appraisal_hierarchy')
        ->where('emp_id', $emp_id)
        ->get();
    // dd($appraisal_hierarchy);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ?>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Appraisal List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active"> Appraisal Form Filled List</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Appraisal Form Filled List</h4>

                <!-- @if ($appraisals_list->isEmpty() && $userprofile->category === 'Non Teaching' && $appointmentDate->lessThan($cutoffDate))
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="{{ route('employee-appraisal') }}" class="btn btn-primary">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <i class="fa fa-plus"></i> Add Appraisal
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @elseif ($appraisals_list->isEmpty() && $userprofile->category === 'Teaching' && $appointmentDate->lessThan($cutoffDate))
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="{{ route('employee-appraisal-teaching') }}" class="btn btn-primary">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <i class="fa fa-plus"></i> Add Appraisal
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @endif -->
                @if ($appraisals_list->isEmpty())
                    @if ($appointmentDate->lessThan($cutoffDate))
                        <!-- User joined before cutoff — eligible -->
                        @if ($userprofile->category === 'Non Teaching')
                            <a href="{{ route('employee-appraisal') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add Appraisal
                            </a>
                        @elseif ($userprofile->category === 'Teaching')
                            <a href="{{ route('employee-appraisal-teaching') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add Appraisal
                            </a>
                        @endif
                    @else
                        <!-- User joined on or after cutoff — NOT eligible -->
                        <h5 class="card-title text-danger mt-3 mb-0">You are Not eligible for appraisal </h5>
                    @endif
                @endif
            </div>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Emp ID</th>
                            <th>Appraisal Year</th>
                            <th>Designation</th>
                            @if ($userprofile->category === 'Non Teaching')
                                <th>Hereby</th>
                            @endif
                            <th>Date APPOINT</th>
                            <th>Emp Nature</th>
                            <th>Grade</th>
                            <th>Payscale</th>
                            <th>Submission Date</th>
                            <th>Submition by Staff</th>
                            @foreach($appraisal_hierarchy as $hierarchy)
                                <th>Level {{ $hierarchy->level_no }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <?php
    $hierarchy_levels = DB::table('hr_appraisal_hierarchy')
        ->where('emp_id', $emp_id)
        ->orderBy('level_no')
        ->get()
        ->keyBy('level_no');?>
                        @foreach($appraisals_list as $key => $appraisal)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $appraisal->emp_id }}</td>
                                <td>{{ $appraisal->appraisal_year }}</td>
                                <td>{{ $appraisal->position }}</td>
                                @if ($userprofile->category === 'Non Teaching')
                                    <td>{{ $appraisal->hereby }}</td>
                                @endif
                                <td>{{  date('d-m-Y', strtotime($appraisal->appointment_date)) }}</td>
                                <td>{{ $appraisal->nature_of_employment }}</td>
                                <td>{{ $appraisal->pay_grade }}</td>
                                <td>{{ $appraisal->payscale }}</td>
                                <td>{{ date('d-m-Y', strtotime($appraisal->created_at)) }}</td>
                                @if ($userprofile->category === 'Non Teaching')
                                    <td><a href="{{ route('appraisal-print', $appraisal->id) }}" target="_blank"
                                            class="btn btn-sm btn-info">View</a></td>
                                @else
                                    <td><a href="{{ route('appraisal-teaching-print', $appraisal->id) }}" target="_blank"
                                            class="btn btn-sm btn-info">View</a></td>
                                @endif
                                @foreach($hierarchy_levels as $level)
                                    <td>
                                        <div class="border p-1 mb-1">
                                            @if($level->level_status == 'completed' || $level->level_status == 'reviewed')
                                                @if($level->level_no == 1)
                                                    <div class="label label-success" style="font-size:large">Evaluated</div>
                                                @else
                                                    <div class="label label-success" style="font-size:large">Reviwed</div>
                                                @endif
                                            @else
                                                <div class="label label-warning" style="color: black;font-size:large">Pending</div>
                                            @endif
                                            <br>
                                            @php
                                                $emp_name = DB::table('employees')->where('emp_id', $level->level_emp_id)->value('emp_name');
                                            @endphp
                                            <small><strong>Approved By:</strong> {{ $emp_name ?? $level->level_emp_id }}</small>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script> $('#myTable').DataTable({
            responsive: true
        });</script>

@endsection