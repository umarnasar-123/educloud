@extends('layout.main')
@section('title','Import Question')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Import Question</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Import Question</li>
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
                    <form class="form pt-3" method="POST" action="{{route('import-questions-post')}}" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        {{-- <select class="form-control custom-select select2" name="program_id" required onchange="getModules(this.value),">
                                            <option value="" disabled selected>--Select Program--</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}">{{$item->program_short_name}}</option>
                                            @endforeach
                                        </select> --}}
                                        <select class="form-control custom-select select2" name="program_id" required onchange="getModules(this.value); checkProgramId(this.value);">
                                            <option value="" disabled selected>--Select Program--</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}">{{$item->program_short_name}}</option>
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


                            <div class="col-md-4" id="sub_subject_div">
                                <label>Sub Subject</label>
                                <div class="input-group mb-3">
                                    <select class="form-control custom-select" name="sub_course_id" id="sub_course_id">
                                        <option value="">Select Sub Subject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <div class="form-group text-end">
                                    <a class="text-decoration-underline" href="{{asset('public/assets/sample_file.xlsx')}}" download>Download Sample File</a>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label for="subject_id" class="form-control-label">Import File</label>
                                    <input type="file" class="form-control mb-3" name="file" required style="padding: 5px;" />
                                </div>
                                @if( $errors->first('question') )
                                    <div class="text-danger">
                                        {{ $errors->first('question') }}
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
                    option.value = item.course_id;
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
    </script>
    <script>
        function checkProgramId(programId) {
            var subjectSelect = document.getElementById('subject_id');
            const arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

            // Saare subject options ko clear karen except default
            while (subjectSelect.options.length > 1) {
                subjectSelect.remove(1);
            }

            // Agar program_id 7 ho, toh CLO options add karein
            const selectedValue = parseInt(programId, 10)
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
                    subjectSelect.add(cloOption);
                });
            }
        }
    </script>

@endsection
