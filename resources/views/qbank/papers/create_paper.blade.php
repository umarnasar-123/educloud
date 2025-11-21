@extends('layout.main')
@section('title','Create paper')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create paper</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Create paper</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create paper</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('paper-create-post')}}" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="program_id" required onchange="getModules(this.value)">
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
                            <div class="col-md-6">
                                <label>Subjects</label>
                                <ul id="subjects_list">

                                </ul>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mr-2 float-right disbaledClass">Submit</button>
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
        let subjects_list = document.getElementById('subjects_list');
        function getModules(e) {
            modules.innerHTML = '';
            subjects_list.innerHTML = '';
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

                    }
                    else {
                        // modules.innerHTML = '';
                        // subjects.innerHTML = '';
                        let defaultOptionModule = document.createElement('option');
                        defaultOptionModule.value = '';
                        defaultOptionModule.textContent = '--Select Module--';
                        modules.appendChild(defaultOptionModule);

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
            subjects_list.innerHTML = '';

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

                    console.log(data, 'data');
                    if (data?.length === 0) {
                        $('.disbaledClass').prop("disabled", true);
                        let li = document.createElement('li');
                        li.textContent = 'Please add a subject and the number of questions to this module first';
                        li.style.cssText = 'font-size: 15px; color: red;';
                        subjects_list.appendChild(li)

                    }else{
                        $('.disbaledClass').prop("disabled", false);

                        data.forEach((item) => {

                        let li = document.createElement('li');
                        li.textContent = (item?.clo_column ? item?.clo_column?.toUpperCase() : item?.course_title) + ' Question Quntity '+ item?.ques_qty;
                        li.style.fontSize = '18px';
                        subjects_list.appendChild(li)
                        })
                    }


                }).then(() => {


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
    </script>
@endsection
