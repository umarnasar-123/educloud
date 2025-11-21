@extends('layout.main')
@section('title','Create Question')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create Question</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Create Question</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create Question</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    {{-- <form class="form pt-3" method="POST" action="{{route('questions-create-post')}}"> --}}
                         <form class="form pt-3" method="POST" action="{{route('qbank_offerno_list_post')}}" onsubmit="disableButton(this)">
                        @CSRF
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="program_id" id="program_id" required onchange="getModules(this.value)">
                                            <option value="" disabled selected>--Select Program--</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}" {{$item->program_id == 14 ? 'selected' : ''}}>{{$item->program_short_name}}</option>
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Module</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="module_id" id="module_id" required onchange="getSubjects(this.value)">
                                            <option value="" disabled selected>--Select Module--</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('module_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('module_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Subject</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="subject_id" id="subject_id" required onchange="subSubjects(this.value);">
                                            <option value="" disabled selected>--Select Subject--</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('subject_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('subject_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3" id="sub_subject_div">
                                <label>Sub Subject</label>
                                <div class="input-group mb-3">
                                    <select class="form-control custom-select" name="sub_course_id" id="sub_course_id">
                                        <option value="">Select Sub Subject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Question</label>
                                    <textarea  class="form-control" id="" name="question" rows="5" placeholder="Enter Question" onkeyup="checkWordlength(this);"></textarea>

                                </div>
                                @if( $errors->first('question') )
                                    <div class="text-danger">
                                        {{ $errors->first('question') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label for="answer" class="form-control-label">Answer 1</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt1" value="{{ old('opt1') }}"/>
                                    <input  type="radio" value="1" id="1" name="opt_status" onclick="selectOnlyThis(this.id)"/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="answer" class="form-control-label">Answer 2</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt2" value="{{ old('opt2') }}"/>
                                    <input  type="radio" value="2" id="2" name="opt_status"/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="answer" class="form-control-label">Answer 3</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt3" value="{{ old('opt3') }}"/>
                                    <input  type="radio" value="3" id="3" name="opt_status"/>
                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <label for="answer" class="form-control-label">Answer 4</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt4" value="{{ old('opt4') }}"/>
                                    <input  type="radio" value="4" id="4" name="opt_status"/>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4 mt-3">
                                <label for="answer" class="form-control-label">Answer 5</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt5" value="{{ old('opt5') }}"/>
                                    <input  type="radio" value="5" id="5" name="opt_status"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Topic Name</label>
                                    <input type="text" name="topic_name" required
                                           class="form-control" placeholder="Topic Name">

                                </div>
                                @if( $errors->first('topic_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('topic_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sub Topic Name</label>
                                    <input type="text" name="sub_topic_name" required
                                           class="form-control" placeholder="Sub Topic Name">

                                </div>
                                @if( $errors->first('sub_topic_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('sub_topic_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Book Reference</label>
                                    <input type="text" name="book_reference" required
                                           class="form-control" placeholder="Book Reference">
                                </div>
                                @if( $errors->first('book_reference') )
                                    <div class="text-danger">
                                        {{ $errors->first('book_reference') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <label>Difficulty Index</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="difficulty_index" required>
                                            <option selected disabled value="">Select Difficulty Index</option>
                                            <option value="Easy">Easy</option>
                                            <option value="Hard">Hard</option>
                                            <option value="Moderate">Moderate</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('difficulty_index') )
                                    <div class="text-danger">
                                        {{ $errors->first('difficulty_index') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <label>Cognitive Level</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="coginitive_level" required>
                                            <option selected disabled value="">Select Cognitive Level</option>
                                            <option value="c1">c1</option>
                                            <option value="c2">c2</option>
                                            <option value="c3">c3</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('coginitive_level') )
                                    <div class="text-danger">
                                        {{ $errors->first('coginitive_level') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <label>Importance</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="importance" required>
                                            <option selected disabled value="">Select Importance</option>
                                            <option value="Essential">Essential</option>
                                            <option value="Supplementary">Supplementary</option>
                                            <option value="Moderate">Moderate</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('importance') )
                                    <div class="text-danger">
                                        {{ $errors->first('importance') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <input type="hidden" name="offer_no" value="{{ $offer_no }}"  id="offer_no">

                        {{-- <button type="submit" class="btn btn-success mr-2 float-right">Submit</button> --}}
                        <button id="addQuestionButton" type="submit" class="btn btn-success mr-2 float-right">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
         function disableButton(form) {
        var submitButton = document.getElementById('addQuestionButton');
        submitButton.disabled = true;
        setTimeout(() => { submitButton.disabled = false; }, 5000); // Re-enable after 5 seconds in case of client-side validation errors
    }


        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
        let modules = document.getElementById('module_id');
        let subjects = document.getElementById('subject_id');
        function getModules(e) {
            modules.innerHTML = '';
            subjects.innerHTML = '';
            let module;
            fetch('{{route('getModules')}}', {
                method: 'post',
                body: JSON.stringify({program_id: e}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    module = data
                    if(data.length === 0) {
                        let defaultOptionModule = document.createElement('option');
                        defaultOptionModule.value = '';
                        defaultOptionModule.textContent = '--Select Module--';
                        modules.appendChild(defaultOptionModule);

                        let defaultOptionSubject = document.createElement('option');
                        defaultOptionSubject.value = '';
                        defaultOptionSubject.textContent = '--Select Subject--';
                        subjects.appendChild(defaultOptionSubject);
                    }
                    else {
                        // modules.innerHTML = '';
                        // subjects.innerHTML = '';
                        let defaultOptionModule = document.createElement('option');
                        defaultOptionModule.value = '';
                        defaultOptionModule.textContent = '--Select Module--';
                        modules.appendChild(defaultOptionModule);

                        let defaultOptionSubject = document.createElement('option');
                        defaultOptionSubject.value = '';
                        defaultOptionSubject.textContent = '--Select Subject--';
                        subjects.appendChild(defaultOptionSubject);
                        module.forEach((item) => {
                            let option = document.createElement('option');

                            option.value = item.id;
                            option.textContent = item.module_name;
                            modules.appendChild(option)
                        })
                    }

                }).then(() => {
            })
                .catch(err => console.error(err));
        }

        function getSubjects(e) {
            $('#subject_id').html('');
            var offer_no = $('#offer_no').val();
            console.log(offer_no, 'offer_no');

            let subject;
            fetch('{{route('getSubjectsbyOfferno')}}', {
                method: 'post',
                body: JSON.stringify({
                    module_id: e,
                    offer_no : offer_no
                }),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    subject = data
                    if(data.length === 0) {
                        let defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = '--Select Subject--';
                        modules.appendChild(defaultOption);
                    }

                }).then(() => {

                // function getUniqueListBy(subject, key) {
                //     return [...new Map(subject.map(item => [item[key], item])).values()]
                // }
                // const unique_subjects = getUniqueListBy(subject, 'course_id')
                // console.log(arr1);

                subject.forEach((item) => {
                    console.log(item)

                    let option = document.createElement('option');
                    option.value = item.course_id;
                    let sub_sub_name = item.sub_subject_name != null ? item.sub_subject_name : '';
                    option.textContent = item.course_title+'--'+sub_sub_name;
                    subjects.appendChild(option)
                })
            })
                .catch(err => console.error(err));
        }

        function checkWordlength(el) {

            let str = $(el).val()
            let w_count = str.match(/(\w+)/g).length
            // alert(w_count)
            $('#wordcount').html('Word Count '+w_count);
            if(w_count >= 100) {
                alert('Words count can not be greater than 100');
                // return false;

            }
            // asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa ds adasd asd a sad a
            // var value = $.trim($(this).text()); // Trim spaces
            //
            // if (value.length === 0) {
            //     $('#question').text(0);
            //     return;
            // }
            //
            // var wordCount = value.replace(/\s+/g, ' ').split(' ').length;
            // // $('#wordCount').text(wordCount);
            // alert(wordCount);
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let sub_subject_div = $('#sub_subject_div');
        sub_subject_div.css({'display': 'none'})

        function subSubjects(e) {

            let sub_course_id = $('#sub_course_id');

            $.ajax({
                type:'POST',
                url:"{{ route('fetch-sub-subjects') }}",
                data:{subject_id:e},
                success:function(data){
                    console.log(data);
                    if(data.length > 0) {
                        sub_course_id.html('')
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

        getModules(document.getElementById('program_id').value);
    </script>
@endsection
