@extends('layout.main')
@section('title','Edit Question')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Question</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Question</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('questions-edit-post', $data->id)}}">
                        @CSRF
                        <div class="row">
{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Program</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <select class="form-control custom-select select2" name="program_id" required onchange="getModules(this.value)">--}}
{{--                                            <option value="" disabled selected>--Select Program--</option>--}}
{{--                                            @foreach($programs as $item)--}}
{{--                                                <option value="{{$item->program_id}}" {{$data->program_id == $item->program_id ? 'selected' : ''}}>{{$item->program_short_name}}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('program_id') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('program_id') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Module</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <select class="form-control custom-select select2" name="module_id" id="module_id" required onchange="getSubjects(this.value)">--}}
{{--                                            <option value="" disabled selected>--Select Module--</option>--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('module_id') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('module_id') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Subject</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <select class="form-control custom-select select2" name="subject_id" id="subject_id" required">--}}
{{--                                        <option value="" disabled selected>--Select Subject--</option>--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('subject_id') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('subject_id') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Question</label>
                                    <textarea  class="form-control" id="" name="question" rows="5" placeholder="Enter Question" onkeyup="checkWordlength(this);">{{$data->question}}</textarea>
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
                                    <input class="form-control mr-2" type="text" name="opt1" value="{{$data->opt1}}"/>
                                    <input  type="radio" value="1" id="1" name="opt_status" {{$data->opt1_status == 1 ? 'checked' : ''}}/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="answer" class="form-control-label">Answer 2</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt2" value="{{$data->opt2}}"/>
                                    <input  type="radio" value="2" id="2" name="opt_status" {{$data->opt2_status == 1 ? 'checked' : ''}}/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="answer" class="form-control-label">Answer 3</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt3" value="{{$data->opt3}}"/>
                                    <input  type="radio" value="3" id="3" name="opt_status" {{$data->opt3_status == 1 ? 'checked' : ''}}/>
                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <label for="answer" class="form-control-label">Answer 4</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt4" value="{{$data->opt4}}"/>
                                    <input  type="radio" value="4" id="4" name="opt_status" {{$data->opt4_status == 1 ? 'checked' : ''}}/>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4 mt-3">
                                <label for="answer" class="form-control-label">Answer 5</label>
                                <div class="d-flex" style="border: 1px solid #acabab;padding: 10px;border-radius: 10px;">
                                    <input class="form-control mr-2" type="text" name="opt5" value="{{$data->opt5}}"/>
                                    <input  type="radio" value="5" id="5" name="opt_status" {{$data->opt5_status == 1 ? 'checked' : ''}}/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Topic Name</label>
                                    <input type="text" name="topic_name" required
                                           class="form-control" placeholder="Topic Name" value="{{$data->topic_name}}">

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
                                           class="form-control" placeholder="Sub Topic Name" value="{{$data->sub_topic_name}}">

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
                                           class="form-control" placeholder="Book Reference" value="{{$data->book_reference}}">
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
                                            <option value="Easy" {{$data->difficulty_index == 'Easy' ? 'selected' : ''}}>Easy</option>
                                            <option value="Hard" {{$data->difficulty_index == 'Hard' ? 'selected' : ''}}>Hard</option>
                                            <option value="Moderate" {{$data->difficulty_index == 'Moderate' ? 'selected' : ''}}>Moderate</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('difficulty_index') )
                                    <div class="text-danger">
                                        {{ $errors->first('difficulty_index') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">

                                    <label>Cognitive Level</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="coginitive_level" required>
                                            <option selected disabled value="">Select Cognitive Level</option>
                                            <option value="c1" {{$data->coginitive_level == 'c1' ? 'selected' : ''}}>c1</option>
                                            <option value="c2" {{$data->coginitive_level == 'c2' ? 'selected' : ''}}>c2</option>
                                            <option value="c3" {{$data->coginitive_level == 'c3' ? 'selected' : ''}}>c3</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('coginitive_level') )
                                    <div class="text-danger">
                                        {{ $errors->first('coginitive_level') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">

                                    <label>Importance</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="importance" required>
                                            <option selected disabled value="">Select Importance</option>
                                            <option value="Essential" {{$data->importance == 'Essential' ? 'selected' : ''}}>Essential</option>
                                            <option value="Supplementary" {{$data->importance == 'Supplementary' ? 'selected' : ''}}>Supplementary</option>
                                            <option value="Moderate" {{$data->importance == 'Moderate' ? 'selected' : ''}}>Moderate</option>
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
                        <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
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
                            item.id == `{{$data->module_id}}` ? option.selected = 'selected' : '';
                            modules.appendChild(option)
                        })
                    }

                }).then(() => {
            })
                .catch(err => console.error(err));
        }

        function getSubjects(e) {
            let subject;
            fetch('{{route('getSubjects')}}', {
                method: 'post',
                body: JSON.stringify({module_id: e}),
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

                subject.forEach((item) => {

                    let option = document.createElement('option');
                    option.value = item.id;
                    item.id == `{{$data->subject_id}}` ? option.selected = 'selected' : '';

                    option.textContent = item.course_title;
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

        }
        getModules({{$data->program_id}});
        getSubjects({{$data->subject_id}});
    </script>
@endsection
