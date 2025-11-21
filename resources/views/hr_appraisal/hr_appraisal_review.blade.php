@extends('layout.main')
@section('title', 'Hr Appraisal Review')
<style>
    .read-only-appraisal {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }

    .read-only-appraisal table {
        background-color: white;
    }

    .read-only-appraisal input[type="radio"] {
        cursor: not-allowed;
    }

    .read-only-appraisal input[type="text"],
    .read-only-appraisal input[type="date"],
    .read-only-appraisal textarea {
        background-color: #e9ecef;
        border: none;
        cursor: not-allowed;
    }

    .dean-assessment {
        background-color: #e8f4f8;
        padding: 20px;
        border-radius: 5px;
        border: 1px solid #b8daff;
    }

    .well {
        background-color: #f8f9fa;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .progress {
        margin-top: 10px;
        margin-bottom: 5px;
    }
</style>

@section('main')
    <?php
    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
                                                                                                                                                                                                                                                                                                                            ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Hr Appraisal Review</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Hr Appraisal Review</li>
                </ol>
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
                <div class="card-header bg-info text-white">
                    <h5>Appraisal Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6>Employee Information</h6>
                            <p><strong>Name:</strong> {{ $appraisal_emp->emp_name }}</p>
                            <p><strong>ID:</strong> {{ $appraisal_emp->emp_id }}</p>
                            <p><strong>Department:</strong> {{ $emp_dept }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6>HOD Evaluation Details</h6>
                            <p><strong>HOD Name:</strong> {{ $hod_filled_data->reporting_authority }}</p>
                            <p><strong>Evaluation Submition Date:</strong>
                                {{ \Carbon\Carbon::parse($hod_filled_data->sub_date)->format('d-m-Y') }}</p>
                            <p><strong>Performance Grade:</strong> {{ $hod_filled_data->performance_grade }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6>Scores</h6>
                            <p><strong>Grand Total:</strong> {{ $hod_filled_data->grand_totals }} /
                                {{ $hod_filled_data->out_of }}
                            </p>
                            <p><strong>Normalized Score:</strong> {{ $hod_filled_data->normalized_scores }} / 125</p>

                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body" style="background: #f8f9fa;">
                    <form id="deanForm" class="validation-wizard" action="{{route("employee-appraisal-review-post")}}"
                        method="post">
                        @csrf()
                        <input type="hidden" name="ha_id" value="{{ $appraisal_emp->id }}" />

                        <!-- Section 1: Read-only HOD Appraisal -->
                        <h5 class="mb-3">HOD Appraisal (Read-only)</h5>

                        <!-- Read-only version of the HOD form -->
                        <div class="read-only-appraisal">
                            <!-- Display all the sections of the HOD form in read-only mode -->
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                                    <h3><b>Competence Assesment Sheet</b><br>
                                        (Completed by Reporting Authority)</h3>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                                    <h5><b>Employee Evaluated:
                                            {{ $appraisal_emp->emp_name . '(' . $appraisal_emp->emp_id . ')' }}</b><br></h5>
                                </div>
                            </div>

                            <!-- Display all sections with read-only scores -->
                            <!-- For brevity, I'm showing one section. In practice, all sections would be implemented similarly -->
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Leadership</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Leading by example</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 0 ? 'checked' : '' }} disabled
                                                    style="accent-color: #007bff; opacity: 1;">
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q1 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Solution oriented</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q2 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Bringing out the best in team members</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q3 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Providing necessary resources</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q4 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Self_reliance</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q5 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Productivity</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Task Completion</label></td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q6 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Efficiency</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q7 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Costs Management</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q8 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Realistic Target Setting</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 0 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 5 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 4 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 3 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 2 ? 'checked' : '' }} disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q9 == 1 ? 'checked' : '' }} disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Resourcefulness</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q10 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            {{--
                            *********************RELATIONSHIPS********************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Relationships</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Professional Relationship</label></td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q11 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Cooperation and Tact</td>


                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q12 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Ability to advise</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q13 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Fostering loyalty</td>


                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q14 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Attitude</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q15 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>


                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            {{--
                            ***************************COMMUNICATIONS**************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Communication</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Processing of received information</label></td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q16 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Listening to others</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q17 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Verbal and Written Skills</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q18 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Interpersonal Skills</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q19 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>Telephone and E-mail etiquette</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q20 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            {{-- ***************************PERSONAL
                            DEVELOPMENT****************************************************--}}
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table border="1" class="col-md-12">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                                Personal Development</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>NA</th>
                                            <th>(5)=Exceptional</th>
                                            <th>(4)=Exceeds Requirements</th>
                                            <th>(3)=Meets Requirements</th>
                                            <th>(2)=Marginal</th>
                                            <th>(1)=Needs Work</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td><label for="flat-radio-1">Professional Ability</label></td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q21 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Personal Attributes</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q22 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Integrity</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q23 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Discipline</td>

                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q24 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>Self-development</td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 0 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 5 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 4 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 3 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 2 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="radio" {{ $hod_filled_data->q25 == 1 ? 'checked' : '' }}
                                                    disabled>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="form-group col-md-12">
                                                    <label>Grand Total: {{ $hod_filled_data->grand_totals }}</label>
                                                    <label>out of {{ $hod_filled_data->out_of }}</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-group col-md-12">
                                                    <label>Normalized Score:
                                                        {{ $hod_filled_data->normalized_scores }}</label>
                                                    <label>out of 125</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>



                            <!-- Personality and Character Traits -->
                            <div class="row mt-4">
                                <h5>Personality and Character Traits</h5>
                                <div class="well p-3 bg-light">
                                    {{ $hod_filled_data->personality_traits }}
                                </div>
                            </div>

                            <!-- Performance Pen Picture -->
                            <div class="row mt-4">
                                <h5>Performance Pen Picture</h5>
                                <div class="table-responsive form-group col-md-12">
                                    <table border="1" class="col-md-12">
                                        <thead>
                                            <tr style="text-align: center;">
                                                <th>Performance Exceeds Expectations</th>
                                                <th>Performance up to Expectations</th>
                                                <th>Performance below Expectations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'exceeds' ? 'checked' : '' }} disabled>
                                                </td>
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'upto' ? 'checked' : '' }} disabled>
                                                </td>
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'below' ? 'checked' : '' }} disabled>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Agreed Targets -->
                            <div class="row mt-4">
                                <h5>Agreed Targets for Next Year</h5>
                                <div class="table-responsive form-group col-md-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Target</th>
                                                <th>Target Completion Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // Convert JSON string to PHP array
                                                $agreedTargets = json_decode($hod_filled_data->agreed_targets, true);
                                            @endphp

                                            @if(is_array($agreedTargets) && count($agreedTargets))
                                                @foreach($agreedTargets as $target)
                                                    <tr>
                                                        <td>{{ $target['target'] }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($target['target_dates'])->format('d M Y') }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="2">No targets found</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Promotion Criteria -->
                            <div class="row mt-4">
                                <h5>Promotion Criteria</h5>
                                <div class="table-responsive form-group col-md-12">
                                    <table border="1" class="col-md-12">
                                        <tbody>
                                            <tr style="text-align: center;">
                                                <td>Fit for Promotion</td>
                                                <td>Recently Promoted</td>
                                                <td>Not Yet Fit for Promotion</td>
                                                <td>Further Promotion not possible</td>
                                            </tr>
                                            <tr style="text-align: center;">
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->promotion_criteria == 'fit_pro' ? 'checked' : '' }} disabled>
                                                </td>
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->promotion_criteria == 'recently_pro' ? 'checked' : '' }} disabled>
                                                </td>
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->promotion_criteria == 'not_yet' ? 'checked' : '' }} disabled>
                                                </td>
                                                <td>
                                                    <input type="radio" {{ $hod_filled_data->promotion_criteria == 'not_possible' ? 'checked' : '' }} disabled>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Recommendations -->
                            <div class="row mt-4">
                                <h5>Recommendations for Awards/Rewards/Further Action</h5>
                                <div class="well p-3 bg-light">
                                    {{ $hod_filled_data->recommendations_for }}
                                </div>
                            </div>

                            <!-- Reporting Authority -->
                            <div class="row mt-4">
                                <h5>Reporting Authority</h5>
                                <div class="col-md-4">
                                    <p><strong>Name:</strong> {{ $hod_filled_data->reporting_authority }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Designation:</strong> {{ $hod_filled_data->reporting_authority_desig }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Date:</strong>
                                        {{ \Carbon\Carbon::parse($hod_filled_data->sub_date)->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Dean's Assessment -->
                        <div class="dean-assessment mt-5">
                            <h5 class="mb-3">Final Assessment</h5>

                            <div class="row">
                                <div class="form-group col-md-12">
                                    <div class="mb-1">
                                        <label for="dean_comment">Comments *</label>
                                        <small class="text-danger d-block">2500 max characters are allowed</small>
                                    </div>
                                    <textarea id="dean_comment" maxlength="2500" name="level2_comment" rows="5"
                                        class="form-control" required></textarea>
                                    <small class="form-text text-muted">Provide your assessment comments regarding the HOD's
                                        appraisal.</small>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="form-group col-md-6">
                                    <small class="form-text text-muted">(If want to update score type here)</small>
                                    <label for="updated_normalized_score">Updated Normalized Score</label>
                                    <input type="number" id="updated_normalized_score" name="updated_normalized_score"
                                        class="form-control" min="0" max="125" step="1"
                                        value="{{ $hod_filled_data->normalized_scores }}" required>
                                    <input type="number" id="updated_grand_totals" name="updated_grand_totals"
                                        class="form-control" min="0" max="125" step="1" hidden value="">
                                    <small class="form-text text-muted">Enter updated score (0-125)</small>

                                    <!-- Performance grade indicator -->
                                    <div class="mt-2">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 30%;">
                                                Unsatisfactory</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%;">
                                                Borderline</div>
                                            <div class="progress-bar bg-info" role="progressbar" style="width: 20%;">Average
                                            </div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%;">Good
                                            </div>
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 10%;">
                                                Excellent</div>
                                        </div>
                                        <small class="text-muted">Performance Grade: <span id="performance-grade-indicator">

                                            </span></small>
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Current Scores</label>
                                    <div class="card">
                                        <div class="card-body">
                                            <p><strong>HOD's Score:</strong> {{ $hod_filled_data->normalized_scores }}</p>
                                            <p><strong>HOD's Grade:</strong> {{ $hod_filled_data->performance_grade }}</p>
                                            <hr>
                                            <p><strong>Level 2 Updated Score:</strong>
                                                <span id="current-updated-score">

                                                </span>
                                            </p>
                                            <p><strong>Level 2 Grade:</strong>
                                                <input type="text" id="updated_performance_grade"
                                                    name="updated_performance_grade"
                                                    value="{{ $hod_filled_data->performance_grade }}" hidden>
                                                <span id="current-updated-grade">

                                                </span>
                                            </p>

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-6 mt-3">
                                    <label>Normalized Score Ranges</label>
                                    <div class="card">
                                        <div class="card-body p-2">
                                            <table class="table table-bordered table-sm mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Normalized Score</th>
                                                        <th>Performance Grade</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>&lt; 38</td>
                                                        <td>Unsatisfactory</td>
                                                    </tr>
                                                    <tr>
                                                        <td>38 - 63</td>
                                                        <td>Borderline</td>
                                                    </tr>
                                                    <tr>
                                                        <td>64 - 89</td>
                                                        <td>Average</td>
                                                    </tr>
                                                    <tr>
                                                        <td>90 - 115</td>
                                                        <td>Good</td>
                                                    </tr>
                                                    <tr>
                                                        <td>&gt; 115</td>
                                                        <td>Excellent</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Dean's signature -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Level 2 Approval</h5>
                            </div>

                            <!-- <div class="form-group col-md-4">
                                                                                                                    <label>Id:</label> -->
                            <input type="text" class="form-control" name="reporting_authority_id" hidden readonly
                                value="{{ $emp_id }}">
                            <!-- </div> -->

                            <div class="form-group col-md-4">
                                <label>Name:</label>
                                <input type="text" class="form-control" name="reporting_authority" readonly
                                    value="{{ $emp_name }}">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Designation:</label>
                                <input type="text" class="form-control" name="reporting_authority_desig" readonly
                                    value="{{ $emp_desg }}">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Date:</label>
                                <input type="date" class="form-control" name="sub_date" value="{{ date('Y-m-d') }}"
                                    readonly>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary">Submit Dean's Assessment</button>
                                <!-- <button type="button" class="btn btn-secondary ml-2">Save Draft</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const normalizedScoreInput = document.getElementById('updated_normalized_score');
            const grandTotalsInput = document.getElementById('updated_grand_totals');

            grandTotalsInput.value = normalizedScoreInput.value;

            normalizedScoreInput.addEventListener('input', function () {
                grandTotalsInput.value = this.value;
            });
        });
    </script>
    <script>
        document.getElementById('updated_normalized_score').addEventListener('input', function () {
            document.getElementById('updated_grand_totals').value = this.value;
        });
        document.getElementById('updated_normalized_score').addEventListener('input', function (e) {
            this.value = this.value.replace(/\D/g, ''); // Remove non-digits
        });
        $(document).ready(function () {
            // Calculate performance grade based on score
            function calculatePerformanceGrade(score) {
                if (score < 38) return 'Unsatisfactory';
                if (score <= 63) return 'Borderline';
                if (score <= 89) return 'Average';
                if (score <= 115) return 'Good';
                return 'Excellent';
            }

            // Update performance grade when score changes
            $('#updated_normalized_score').on('input', function () {
                const score = parseFloat($(this).val()) || 0;
                const grade = calculatePerformanceGrade(score);
                $('#performance-grade-indicator').text(grade);
                $('#current-updated-score').text(score);
                $('#current-updated-grade').text(grade);
                $('#updated_performance_grade').val(grade);
            });

            // Initialize performance grade
            const initialScore = parseFloat($('#updated_normalized_score').val()) ||
                parseFloat("{{ $hod_filled_data->normalized_scores }}");
            if (initialScore) {
                const grade = calculatePerformanceGrade(initialScore);
                $('#performance-grade-indicator').text(grade);
            }
        });
    </script>
@endsection