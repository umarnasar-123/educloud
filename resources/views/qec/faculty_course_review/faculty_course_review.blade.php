@extends('layout.main')
@section('title', 'Faculty Course Review')

@section('main')

    <style>
        /* .attendance_show_std tr td:first-child {
            font-size: 0;
        }

        .attendance_show_std tr:nth-child(2) td:first-child {
            display: block;
            font-size: 15px !important;
        }

        .attendance_show_std tr:nth-child(1) td {
            font-size: 15px !important;
        } */

        b {
            font-size: 700;
        }

        .tblhcolor thead tr th {
    background-color: #008000 !important;
}
    </style>

    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Faculty Course Review</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Faculty Course Review</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">

                <div class="row">
                    <div class="col-12">
                        @if (session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                        @endif

                        @if (session()->has('errors'))
                            <div class="alert alert-danger">
                                {{ session()->get('errors') }}
                            </div>
                        @endif
                    </div>
                </div>
                @php
                $userprofile = session()->get('userinfo');
                    $offer_type_list=DB::select("select
                    a.offer_id
from all_offerings a
where offer_type in ('Spring-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                     'Summer-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                     'Fall-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                      'Spring-'||to_char(sysdate,'YYYY'),
                      'Summer-'||to_char(sysdate,'YYYY'),
                      'Fall-'||to_char(sysdate,'YYYY')
                     )
and emp_id='".$userprofile->emp_id."'
group by a.offer_id
order by a.offer_id desc");
                @endphp
                @if ($offer_type_list != null)
                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive">
                            <table class="table color-table primary-table tblhcolor">
                                <h3><b>Faculty Course Review</b></h3>
                                <label><div style="text-align:justify;color:maroon">
                                    It is mandatory for each faculty member to fill the faculty course review form at end of semester for each course.<br>
                                    Please Fill and Print this form after you completed the Examination Sheet for this course becuase it shows Grades &amp; Assessment Methods from there.
                                    </div></label>

                                    <h4><b>Current & Last year Teacher Schedule</b></h4>
                                @foreach ($offer_type_list as $val)
                                    <thead>
                                        <tr>
                                            <th>Offer No</th>
                                            <th>Course Title</th>
                                            <th>CrHrs</th>
                                            <th>Faculty Review</th>
                                            <th>Print Review</th>
                                        </tr>
                                    </thead>

                                    <tbody class="attendance_show_std">
                                        <tr style="color: red;font-weight: 600;">
                                            @php
                                                            $offer_type_get=DB::select("select offer_type from course_offering where offer_id='".$val->offer_id."'");
                                                        @endphp
                                                        <td colspan="4"><label><b>{{ $offer_type_get[0]->offer_type }}</b></label></td>
                                        </tr>

                                        @php
                                            $data_list=DB::select("select
offer_type,
course_id,
(select initcap(course_title) from courses where course_id=a.course_id) as course_title,
(select credit_hrs from courses where course_id=a.course_id) as credit_hrs,
project_id,
faculty_id,
emp_id,
offer_id,
offer_no,
'Print' print,
Case
 when (select count(*) from Faculty_Course_Rev_gen_done where emp_id='".$userprofile->emp_id."' and offer_no=a.offer_no)=0 then
      'Pending'
 when (select count(*) from Faculty_Course_Rev_gen_done where emp_id='".$userprofile->emp_id."' and offer_no=a.offer_no
       and CURRICULUM is not null and ASSESSMENT is not null and ENHANCEMENT is not null and OUTLINE is not null)>0 then
       'Completed'
 else
       'Incomplete'
end statistics
from all_offerings a
where offer_type in ('Spring-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                     'Summer-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                     'Fall-'||to_char(to_number(to_char(sysdate,'YYYY'))-1),
                      'Spring-'||to_char(sysdate,'YYYY'),
                      'Summer-'||to_char(sysdate,'YYYY'),
                      'Fall-'||to_char(sysdate,'YYYY')
                     )
and emp_id='".$userprofile->emp_id."' and a.offer_id='".$val->offer_id."'
order by a.offer_id desc");
                                        @endphp
                                        @foreach ($data_list as $data)
                                                <tr>
                                                    {{-- <td><a href="{{ url('/studentcenter/attendance/view/pdf') . '/' . encrypt($student_id) . '/' . encrypt($class_schedules->base_offer_id) }}"
                                                            target="_blank">{{ $class_schedules->print }}</a></td> --}}
                                                    <td>{{ $data->offer_no }}</td>
                                                    <td>{{ $data->course_title }}</td>
                                                    <td>{{ $data->credit_hrs }}</td>
                                                    <td>
                                                        @if ($data->statistics=="Pending")
                                                        <a href="{{ url('/faculty/course/review/form') . '/' . encrypt($data->offer_id) . '/' . encrypt($data->offer_no) . '/' . encrypt($data->course_id) . '/' . encrypt($data->course_title) }}">{{ $data->statistics }}</a>
                                                        @else
                                                        <a href="{{ url('/faculty/course/review/view') . '/' . encrypt($data->offer_id) . '/' . encrypt($data->offer_no) . '/' . encrypt($data->course_id) . '/' . encrypt($data->course_title) }}">{{ $data->statistics }}</a>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($data->statistics!="Pending")
                                                        <a href="{{ url('/faculty/course/review/print/view') . '/' . encrypt($data->project_id) . '/' . encrypt($data->faculty_id) . '/' . encrypt($data->offer_no) . '/' . encrypt($data->offer_id) }}" target="_blank">{{ $data->print }}</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                        @endforeach
                                        
                                @endforeach
                               

                                </tbody>

                            </table>
                        </div>
                    </div>

                    @else 
                    <h4 style="color: red;">Sorry! we did not find any Schedule against your account
                        If you have any concerned please contact administrator</h4>
                @endif
            </div>
        </div>
    </div>

@endsection
