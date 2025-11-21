@extends('layout.main')
@section('title','Result Management')

@section('main')
    <style>
        /* Applying styles to the table element */
        table {
            border-collapse: collapse; /* Collapsing borders */
            width: 100%;
        }

        /* Applying styles to table headers */
        th {
            background-color: #f2f2f2; /* Setting background color */
            border: 1px solid #dddddd; /* Adding border */
            text-align: left; /* Aligning text to the left */
            padding: 8px; /* Adding padding */
        }
        .f-weight {
            font-weight: 600;
        }

        /* Applying styles to table rows */
        tr {
            border: 1px solid #dddddd; /* Adding border */
        }

        /* Applying styles to table cells */
        td {
            padding: 8px; /* Adding padding */
        }

        input[type="text"] {
            width: 100%;
            border: 0!important;
            border-bottom: 1px solid!important;
        }

        input[type="number"] {
            width: 100%;
            border: 0!important;
            border-bottom: 1px solid!important;
        }
        td {
            padding: 4px;
            font-weight: 400;

        }


        /*!* Applying different background color to even rows *!*/
        /*tr:nth-child(even) {*/
        /*    background-color: #f2f2f2;*/
        /*}*/
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Result Management</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Result Management</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">MBBS Final Result</h4>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="form-group">
                                <label for="year" style="font-weight: 400; font-size: 20px">Year</label>
                                <br>
                                <form action="{{route('q-bank-result')}}" method="GET">
{{--                                    <input type="number" class="w-25 mb-5" name="year" id="year" value="{{isset($_GET['year']) && $_GET['year'] ? $_GET['year'] : ''}}" placeholder="Search By Class Code ID" style="border: 1px solid #6e6e6e!important;padding: 6px;border-radius: 5px;" required>--}}
                                    <select name="year" id="year" class="form-control select2 w-25">
                                        <option value="" selected disabled>Select Year</option>
                                        <option value="1" {{isset($_GET['year']) && $_GET['year'] == '1' ? 'selected' : ''}}>1-2023</option>
                                        <option value="2" {{isset($_GET['year']) && $_GET['year'] == '2' ? 'selected' : ''}}>2-2023</option>
                                        <option value="3" {{isset($_GET['year']) && $_GET['year'] == '3' ? 'selected' : ''}}>3-2023</option>
                                        <option value="4" {{isset($_GET['year']) && $_GET['year'] == '4' ? 'selected' : ''}}>4-2023</option>
                                        <option value="5" {{isset($_GET['year']) && $_GET['year'] == '5' ? 'selected' : ''}}>5-2023</option>
                                    </select>
                                    <button class="btn btn-primary" type="submit">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @if(isset($_GET['year']) && $_GET['year'])
                    <table border="1">
                        <tr>
                            <td rowspan="3" colspan="1" class="f-weight">S.No</td>
                            <td rowspan="3" colspan="1" class="f-weight">CMS ID</td>
                            <td rowspan="3" colspan="1" class="f-weight" style="border-right: 1px solid #767676">Students Name</td>
{{--                            @if(isset($enrollments) && $enrollments)--}}
                                    @php
                                    /*if ($enrollments[0]->semester_id == 11) {
                                        $modules = array(
                                          '1323' => 'Orientation',
                                          '1325' => 'Foundation',
                                          '1322' => 'Blood',
                                          '1318' => 'Musculoskeletal',
                                          '1312' => 'Cardiovascular System',
                                          '1314' => 'Respiratory System-I'
                                        );
                                    }*/

                                //dd($modules);
                                $modules = \Illuminate\Support\Facades\DB::table('qb_modules')
                                ->where('year', '=', $_GET['year'])->get();
                                //dd($modules);
                                foreach ($modules as $index => $module){
                                @endphp
                                <td rowspan="1" colspan="5" class="f-weight">{{$module->module_name}}</td>
                                @php
                                    }
                                @endphp
{{--                            @endif--}}

                            <td rowspan="1" colspan="3" class="f-weight" style="border-left: 1px solid #767676">Final Prof Results</td>
                        </tr>

                        <tr>
                            @if(isset($modules) && $modules)

                            @php
                                foreach ($modules as $index => $module){
                            @endphp

                            <td class="f-weight">Theory</td>
                            <td class="f-weight">OSPE</td>
                            <td class="f-weight">I.E</td>
                            <td class="f-weight">Total</td>
                            <td class="f-weight"></td>
                            @php
                                }
                            @endphp
                            @endif
                            <td class="f-weight" style="border-left: 1px solid #767676">Grand Total</td>
                            <td class="f-weight">Status</td>
                            <td class="f-weight">Position</td>
                        </tr>
                        <tr>
                            @if(isset($modules) && $modules)

                            @php
                                $mod_all_total = 0;

foreach ($modules as $index => $module){
    $mod_total_marks = \Illuminate\Support\Facades\DB::table('qb_subject_marks')
            ->where('module_id', '=', $module->id)->get();
    //dd($mod_total_marks);
    $mod_theory_marks = 0;
    $mod_ospe_marks = 0;
    $mod_ie_marks = 0;
    $mod_final_marks = 0;

    foreach ($mod_total_marks as $mod_total_mark){
        $mod_theory_marks += $mod_total_mark->theory_marks;
        $mod_ospe_marks += $mod_total_mark->ospe_marks;
        $mod_ie_marks += $mod_total_mark->ie_marks;
    }
    $mod_final_marks = $mod_theory_marks+$mod_ospe_marks+$mod_ie_marks;
    $mod_all_total +=$mod_final_marks;
    //dd($mod_theory_marks,$mod_ospe_marks, $mod_ie_marks,$mod_final_marks);
                            @endphp

                            <td class="f-weight">{{$mod_theory_marks}}</td>
                            <td class="f-weight">{{$mod_ospe_marks}}</td>
                            <td class="f-weight">{{$mod_ie_marks}}</td>
                            <td class="f-weight">{{$mod_final_marks}}</td>
                            <td class="f-weight">Status</td>

                            @php
                                }
                            @endphp
                            @endif
                            <td class="f-weight" style="border-left: 1px solid #767676">{{$mod_all_total}}</td>
                            <td></td>
                            <td></td>
                        </tr>

{{--                            @foreach($modules as $key=>$items)--}}
                            @php
                                $data = \Illuminate\Support\Facades\DB::table('qb_results')
     //->leftJoin('qb_results', 'qb_results.module_id', '=','qb_modules.id')
     ->leftJoin('students_enrollment_report', 'students_enrollment_report.student_id', '=', 'qb_results.student_id')
     ->where('qb_results.module_year', '=', $_GET['year'])
     ->where('qb_results.module_id', '=', $modules[0]->id)
     ->select('qb_results.*', 'students_enrollment_report.student_id as std_id', 'students_enrollment_report.student_name')
     ->get();
                               // dd($data);
                    $all_total = 0;

                            @endphp
{{--                            {{dd($enrollments)}}--}}
            @foreach($data as $key=>$item)
                <tr>
                <td>{{++$key}}</td>
                <td>{{$item->student_id}}</td>
                <td>{{$item->student_name}}</td>

            @foreach($modules as $module)
                @php
                        $marks = \Illuminate\Support\Facades\DB::table('qb_modules')
                ->leftJoin('qb_results', 'qb_results.module_id', '=','qb_modules.id')
                //->leftJoin('students_enrollment_report', 'students_enrollment_report.student_id', '=', 'qb_results.student_id')
                ->where('qb_modules.id', '=', $module->id)
                ->where('qb_results.student_id', '=', $item->student_id)
                ->select('qb_results.*', 'qb_modules.id as mod_id')
                ->first();
                //        dd($marks)
                    $theory_marks = isset($marks->theory_marks) ? $marks->theory_marks : 0;
                    $opse_marks = isset($marks->opse_marks) ? $marks->opse_marks : 0;
                    $ie_marks = isset($marks->ie_marks) ? $marks->ie_marks : 0;
                    $total = $theory_marks+$opse_marks+$ie_marks;

                    $all_total += $total;
                    $mod_total_marks = \Illuminate\Support\Facades\DB::table('qb_subject_marks')
                                                ->where('module_id', '=', $module->id)->get();
                                        //dd($mod_total_marks);
                                        $mod_theory_marks = 0;
                                        $mod_ospe_marks = 0;
                                        $mod_ie_marks = 0;
                                        $mod_final_marks = 0;

                                        foreach ($mod_total_marks as $mod_total_mark){
                                            $mod_theory_marks += $mod_total_mark->theory_marks;
                                            $mod_ospe_marks += $mod_total_mark->ospe_marks;
                                            $mod_ie_marks += $mod_total_mark->ie_marks;
                                        }
                                        $mod_all_total +=$mod_final_marks;
                @endphp
                <td>{{isset($marks->theory_marks) ? $marks->theory_marks : ''}}</td>
                <td>{{isset($marks->opse_marks) ? $marks->opse_marks : ''}}</td>
                <td>{{isset($marks->ie_marks) ? $marks->ie_marks : ''}}</td>

                <td>{{$total == 0 ? '' : $total}}</td>
                <td>{{$total ==0 ? '' : ($total < $mod_final_marks/2 ? 'Fail' : 'Pass')}}</td>
            @endforeach
                <td>{{$all_total}}</td>
                <td>{{$total==0 ? '' : ($all_total < 720/2 ? 'Fail' : 'Pass')}}</td>
                <td></td>
            </tr>
                @php
                    $all_total = 0;
                @endphp
            @endforeach

{{--                        <tr>--}}
{{--                            <td>{{++$key}}</td>--}}
{{--                            <td>{{$data->student_id}}</td>--}}
{{--                            <td style="border-right: 1px solid #767676" >{{$data->student_name}}</td>--}}


{{--                            @php--}}
{{--                                $firstThreeChars = substr($data->module_name, 0, 3);--}}
{{--                                //dd($firstThreeChars)dd($data->theory_marks)--}}

{{--                            @endphp--}}
{{--                            {{dd($data->theory_marks)}}--}}
{{--                            <td><input type="number" id="{{$firstThreeChars}}_{{$key}}_theory"  value="{{isset($data->theory_marks) && $data->theory_marks ? $data->theory_marks : ''}}" onkeyup="checklength(this,100);sumMarks(this, '{{$firstThreeChars}}_{{$key}}',document.querySelectorAll('.total_marks_{{$key}}'),  'obtained_marks_{{$key}}')" onblur="savemarks(this.value, '{{$data->student_id}}', '{{$_GET['year']}}', '{{$index}}', 'theory')"></td>--}}
{{--                            <td><input type="number" id="{{$firstThreeChars}}_{{$key}}_ospe"  value="{{isset($data->opse_marks) && $data->opse_marks ? $data->opse_marks : ''}}" onkeyup="checklength(this,100);sumMarks(this, '{{$firstThreeChars}}_{{$key}}',document.querySelectorAll('.total_marks_{{$key}}'),  'obtained_marks_{{$key}}')" onblur="savemarks(this.value, '{{$data->student_id}}', '{{$_GET['year']}}', '{{$index}}', 'ospe')"></td>--}}
{{--                            <td><input type="number" id="{{$firstThreeChars}}_{{$key}}_ie"  value="{{isset($data->ie_marks) && $data->ie_marks ? $data->ie_marks : ''}}" onkeyup="checklength(this,50);sumMarks(this, '{{$firstThreeChars}}_{{$key}}',document.querySelectorAll('.total_marks_{{$key}}'),  'obtained_marks_{{$key}}')" onblur="savemarks(this.value, '{{$data->student_id}}', '{{$_GET['year']}}', '{{$index}}', 'ie')"></td>--}}
{{--                            <td><input type="number" class="total_marks_{{$key}}" id="{{$firstThreeChars}}_{{$key}}_result" value="{{isset($data->total_marks) && $data->total_marks ? $data->total_marks : ''}}" readonly></td>--}}
{{--                            <td><input type="text"   id="{{$firstThreeChars}}_{{$key}}_stauts" value="{{isset($data->status) && $data->status ? $data->status : ''}}" readonly></td>--}}

{{--                            @php--}}


{{--                                $total_marks = \Illuminate\Support\Facades\DB::table('qb_results')->where('student_id','=', $items->student_id)--}}
{{--                                        ->where('student_id', '=', $items->student_id)->get();--}}
{{--                                //dd($total_marks);--}}
{{--                                $sum = 0;--}}
{{--                            foreach($total_marks as $total_mark){--}}
{{--                                $sum = $sum+$total_mark->total_marks;--}}
{{--                            }--}}
{{--                            @endphp--}}


{{--                            <td style="border-left: 1px solid #767676"><input type="text" id="obtained_marks_{{$key}}" value="999"></td>--}}
{{--                            <td><input type="text"></td>--}}
{{--                            <td><input type="text"></td>--}}
{{--                        </tr>--}}
{{--                            @endforeach--}}

                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>

        function checklength(curr_val,all_val) {
            // console.log(curr_val.value)
            if(curr_val.value > all_val) {
                alert('Marks should be less thank or equal to '+all_val+' marks');
                curr_val.value = ''
                return false;
            }
        }

        function sumMarks(val, Id,all_total, grand_total) {
            // alert(Id)

            let theory = Number(document.getElementById(Id+'_theory').value);

            let ospe = Number(document.getElementById(Id+'_ospe').value);
            let ie = Number(document.getElementById(Id+'_ie').value);
            let result = document.getElementById(Id+'_result');
            let stauts = document.getElementById(Id+'_stauts');
            let result_status = 'Pass';

            result.value = Number(theory+ospe+ie);
            if(result.value < 250 /2) {
                result_status = 'Fail';
            }
            stauts.value = result_status;


            let totalInputs = all_total

            // Initialize a variable to hold the sum
            let sum = 0;

            // Iterate through the input elements and sum their values
            totalInputs.forEach(function(input) {
                var value = parseFloat(input.value); // Parse the value as a float
                if (!isNaN(value)) {
                    sum += value;
                }
            });

            document.getElementById(grand_total).value = sum
            // console.log(sum)

        }
        function savemarks(val, student_id, class_code_id,course_id, res_type ) {
            // alert(e)

            let route = "{{ route('q-bank-result-store') }}";
            let token = "{{ csrf_token()}}";
            let values;
            if(res_type == 'theory') {
                values = {
                    _token:token,
                    theory_marks: val,
                    student_id: student_id,
                    class_code_id: class_code_id,
                    course_id: course_id
                };
            }else  if(res_type == 'ospe') {
                values = {
                    _token:token,
                    ospe_marks: val,
                    student_id: student_id,
                    class_code_id: class_code_id,
                    course_id: course_id

                };
            }else  if(res_type == 'ie') {
                values = {
                    _token:token,
                    ie_marks: val,
                    student_id: student_id,
                    class_code_id: class_code_id,
                    course_id: course_id

                };
            }

            $.ajax({
                url: route,
                type: 'POST',
                data: values,
                success: function(response) {
                    console.log(response)

                },
                error: function(xhr) {
                    //Do Something to handle error
                }});

        }


    </script>
@endsection
