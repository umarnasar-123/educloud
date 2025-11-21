@extends('layout.main')
@section('title','Edit Course')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Module</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Edit Module</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Module</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('modules-update-post',$module->id)}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        {{-- <select class="form-control custom-select select2" name="program_id" required>
                                            <option value="">Select Program</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}" {{$module->program_id == $item->program_id ? 'selected' : ''}}>{{$item->program_short_name}}</option>
                                            @endforeach
                                        </select> --}}

                                        <select class="form-control custom-select select2" name="program_id" id="program_id" required onchange="checkProgramId()">
                                            <option value="">Select Program</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}" {{$module->program_id == $item->program_id ? 'selected' : ''}}>{{$item->program_short_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('program_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('program_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Module Name</label>
                                    <input type="text" name="module_name" required
                                           class="form-control" placeholder="Module Name" value="{{$module->module_name}}">

                                </div>
                                @if( $errors->first('module_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('module_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Module Short Name</label>
                                    <input type="text" name="module_short_name" required
                                           class="form-control" placeholder="Module Short Name" value="{{$module->module_short_name}}">

                                </div>
                                @if( $errors->first('module_short_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('module_short_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">

                                    <label>Module Year</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2"  name="year" required>
                                            <option value="" selected disabled>Select Year</option>
                                            <option value="1" {{$module->year == 1 ? 'selected' : ''}}>1st Year</option>
                                            <option value="2" {{$module->year == 2 ? 'selected' : ''}}>2nd Year</option>
                                            <option value="3" {{$module->year == 3 ? 'selected' : ''}}>3rd Year</option>
                                            <option value="4" {{$module->year == 4 ? 'selected' : ''}}>4th Year</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('year') )
                                    <div class="text-danger">
                                        {{ $errors->first('year') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Question Qty</label>
                                    <input type="text" name="max_questions" required
                                           class="form-control" placeholder="Question Qty" id="max_questions" value="{{$module->max_questions}}">

                                </div>
                                @if( $errors->first('max_questions') )
                                    <div class="text-danger">
                                        {{ $errors->first('max_questions') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                     </div>
                                        <label class="radio-inline">
                                            <input type="radio" name="status" value="Active" required {{ $module->status ==1 ? 'checked' : '' }}> Active
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status" value="Deactive" {{ $module->status ==0 ? 'checked' : '' }} required> Deactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Subject</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('modules-add-subject',$module->id)}}">
                        @CSRF

                        @php
                            $sumQuestion = 0;
                        @endphp
                        @foreach($subjects as $key => $item)
                        @php
                            $sumQuestion +=  $item->ques_qty;
                        @endphp
                        @endforeach
                        @php
                            $totalQ =   $module->max_questions - $sumQuestion;
                        @endphp

                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Subject</label>
                                    {{-- <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="course_id" id="course_id" required {{$module->max_questions == $sumQuestion ? 'disabled' : ''}} onchange="subSubjects(this.value);">
                                            <option value="">Select Subject</option>
                                            @foreach($course_offering as $item)
                                                <option value="{{$item->course_id}}">{{$item->course_title }} ({{$item->course_code}})</option>
                                                @endforeach
                                            </select>
                                    </div> --}}
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="course_id" id="course_id" required {{$module->max_questions == $sumQuestion ? 'disabled' : ''}} onchange="subSubjects(this.value);">
                                            <option value="">Select Subject</option>
                                            @foreach($course_offering as $item)
                                                <option value="{{$item->course_id}}">{{$item->course_title }} ({{$item->course_code}})</option>
                                            @endforeach
                                            @php
                                                 $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

                                            @endphp
                                            @if ((in_array($module->program_id,$arrayOfEngineeringProgramIds)))
                                            <option value="clo1">CLO-1</option>
                                            <option value="clo2">CLO-2</option>
                                            <option value="clo3">CLO-3</option>
                                            <option value="clo4">CLO-4</option>
                                            <option value="clo5">CLO-5</option>
                                            <option value="none-clo">NONE-CLO</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('course_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3" id="sub_subject_div" >
                                <label>Sub Subject</label>
                                <div class="input-group mb-3">
                                    <select class="form-control custom-select" name="sub_course_id" id="sub_course_id">
                                        <option value="">Select Sub Subject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Question Qty</label>
                                    <input type="number" name="ques_qty" required
                                           class="form-control" placeholder="Questions Quantity" {{$module->max_questions == $sumQuestion ? 'disabled' : ''}} id="ques_qty" onkeyup="checkQty(`{{$totalQ}}`,this.value)">
                                </div>
                                @if( $errors->first('ques_qty') )
                                    <div class="text-danger">
                                        {{ $errors->first('ques_qty') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <label for=""></label>
                                <button type="submit" id="subject_btn" class="btn btn-success mr-2" {{$module->max_questions == $sumQuestion ? 'disabled' : ''}}>Submit</button>
                            </div>
                        </div>
                    </form>


                    <div class="table-responsive">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Subject</th>
                                <th>Sub Subject</th>
                                <th>Question Qty</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalSubjectQuestions = 0;
                                $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

                                ?>
                            @foreach($subjects as $key => $item)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{ in_array($module->program_id, $arrayOfEngineeringProgramIds) ? strtoupper($item->clo_column) : $item->course_title}}</td>
                                    <td>{{$item->sub_subject_name}}</td>
                                    <td>{{$item->ques_qty}}</td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="{{route('module-subject-edit', [$module->id,$item->id])}}">Edit</a>
                                    </td>
                                </tr>
                                <?php
                                $totalSubjectQuestions += $item->ques_qty;
                                 ?>
                            @endforeach
                            <tr>
                                <td colspan="4" style="text-align: right;">Total Questions: {{ $totalSubjectQuestions }}</td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let ques_qty = document.getElementById('ques_qty');

        function checkQty(total, input) {
            // console.log(total- input)
            // if(input > total) {
            //     alert('Value Can not exceed total question allowed')
            //     ques_qty.value = '';
            // }
        }
        let sub_subject_div = $('#sub_subject_div');
        sub_subject_div.css({'display': 'none'})

        function subSubjects(e) {
            let course_id = $('#course_id');
            let sub_course_id = $('#sub_course_id');

            $.ajax({
                type:'POST',
                url:"{{ route('fetch-sub-subjects') }}",
                data:{subject_id:e},
                success:function(data){
                    // console.log(data);
                    if(data.length > 0) {
                        sub_course_id.html('')
                        course_id.attr('readonly', 'readonly')
                        sub_course_id.attr('required', 'required')
                        sub_subject_div.css({'display': 'block'})
                        sub_course_id.append('<option value="" disabled selected>Select Sub Course</option>');
                        data.forEach((item, index) => {
                            sub_course_id.append('<option value="'+item.id+'">'+item.sub_subject_name+'</option>');
                        })

                    }
                    else if (data.length <= 0) {
                        sub_course_id.html('')
                        sub_subject_div.css({'display': 'none'})
                        sub_course_id.removeAttr('required');
                    }

                }
            });
        }
    </script>
 <script>
    function checkProgramId() {
        var programSelect = document.getElementById('program_id');
        var courseSelect = document.getElementById('course_id');
        const arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];
        // Saare course options ko clear karen
        while (courseSelect.options.length > 1) {
            courseSelect.remove(1);
        }

        // Course options dobara add karein
        @foreach($course_offering as $item)
            var option = document.createElement("option");
            option.value = "{{$item->course_id}}";
            option.text = "{{$item->course_title}} ({{$item->course_code}})";
            courseSelect.add(option);
        @endforeach
        console.log(programSelect.value);
        const selectedValue = parseInt(programSelect.value, 10)
        // Agar program_id 7 ho, toh CLO options add karein
        if (arrayOfEngineeringProgramIds.includes(selectedValue)) {
            var cloOptions = [
                { value: "clo1", text: "CLO-1" },
                { value: "clo2", text: "CLO-2" },
                { value: "clo3", text: "CLO-3" },
                { value: "clo4", text: "CLO-4" },
                { value: "clo5", text: "CLO-5" },
                { value: "none-clo", text: "NONE-CLO" }
            ];

            cloOptions.forEach(function(clo) {
                var cloOption = document.createElement("option");
                cloOption.value = clo.value;
                cloOption.text = clo.text;
                courseSelect.add(cloOption);
            });
        }
    }
</script>


@endsection
