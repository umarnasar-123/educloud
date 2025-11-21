<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Drop Student Hostel ')

@section('main')
<style>
            .color-table.primary-table thead th {
    background-color: #343a40 !important;
    color: #fff !important;
}

table td {
    font-size: 16px;
    font-weight: 500;
}
</style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="card-title heading-blue">Drop Student Hostel</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Drop Student Hostel</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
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

    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <form action="{{url('/hostel/drop/reason')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">STUDENT ID </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly  value="{{$student_data[0]->student_id}}" name="student_id" id="student_id"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">STUDENT NAME </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly  value="{{$student_data[0]->student_name}}" name="student_name" id="student_name"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">CONTACT NUMBER </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly  value="{{$student_data[0]->student_cell_no}}" name="student_cell_no" id="student_cell_no"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>




                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">CLASS </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{$student_data[0]->semester}}" name="class" id="class"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Program  </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{$student_data[0]->program_short_name}}" name="program" id="program"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Hostel Admission Date </label>

                                    <input type="date" style="min-width: 300px;" class="form-control" readonly value="{{date('Y-m-d', time())}}" name="hostel_admission_date" id="hostel_admission_date"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                        </div>

                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Hostel </label>

                                    <select class="custom-select form-control select2" id="hostel_id" name="hostel_id" disabled>

                                        <option value="">--- Choose ---</option>
                                        @foreach($hostels_types as $hostels_type)
                                            <option value="{{$hostels_type->hostel_id}}"{{$student_data[0]->hostel_id == $hostels_type->hostel_id ? 'selected':''}}>{{$hostels_type->hostel_name}}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Hostel Status </label>
                                    <select class="custom-select form-control select2" readonly id="hostel_status" name="hostel_status" >
                                        <option value="">--- Choose ---</option>
                                        <option value="Active" {{$student_data[0]->hostel_status == 'Active' ? 'selected' : ''}}>Active</option>
                                        <option value="Left" {{$student_data[0]->hostel_status == 'Left' ? 'selected' : ''}}>Left</option>
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Dropped Reason </label>
                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="hostel_dropped_reason" id="hostel_dropped_reason"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Dropped Date </label>
                                    <input type="date" style="min-width: 300px;" class="form-control"  value="{{date('Y-m-d')}}" name="hostel_dropped_date" id="hostel_dropped_date"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <br><br>
                                <input type="submit" class="btn btn-dark mb-2 d-lg-block m-l-15">
                            </div>
                        </div>
                    </form>
                    </table>


                </div>
            </div>
            <div class="card hidethis">
                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <h2 class="card-title heading-blue">Hostel Previous Drop and Activate History</h2>
                    <hr>
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                @php
                                    // Get Student Deactivation History
                                    if (isset($student_data[0]->student_id)) {
                                        $std_deactivation_history_list = DB::table('std_hostel_drop_and_activate_history')
                                            ->where('student_id', $student_data[0]->student_id)
                                            ->get();
                                            // dd('a');
                                    }
                                @endphp
                                 <table class="table color-table primary-table">
                                    <thead>
                                        <tr>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="STUDENT_ID">Student ID</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="STATUS">Status</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ADMISSION_DATE">Admission Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="DROP_DATE">Drop Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="REASON">Reason</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ENTRY_DATE">Entry Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ENTRY_BY">Entry By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($std_deactivation_history_list))
                                            @forelse ($std_deactivation_history_list as $item)
                                                <tr style="font-size: 12px;">
                                                    <td class="t-Report-cell" headers="STUDENT_ID">{{ $item->student_id }}</td>
                                                    <td class="t-Report-cell" headers="STATUS">{{ $item->status }}</td>
                                                    <td class="t-Report-cell" headers="ADMISSION_DATE">
                                                        {{ $item->hostel_admission_date ? date('d-M-Y', strtotime($item->hostel_admission_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="DROP_DATE">
                                                        {{ $item->hostel_dropped_date ? date('d-M-Y', strtotime($item->hostel_dropped_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="REASON">{{ $item->reason }}</td>
                                                    <td class="t-Report-cell" headers="ENTRY_DATE">
                                                        {{ $item->entry_date ? date('d-M-Y', strtotime($item->entry_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="ENTRY_BY">
                                                        @php
                                                        if (isset($item->entry_user)) {
                                                            $get_emp_info = DB::table('employees')
                                                                ->where('emp_id', $item->entry_user)
                                                                ->first();
                                                            $entry_emp_name = $get_emp_info->emp_name;
                                                        } else {
                                                            $entry_emp_name = '';
                                                        }
                                                        @endphp
                                                        {{ $entry_emp_name }}
                                                    </td>
                                                </tr>
                                            @empty
                                
                                            @endforelse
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
@endsection


