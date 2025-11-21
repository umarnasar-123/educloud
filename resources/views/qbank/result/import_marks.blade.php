@extends('layout.main')
@section('title', $flagForViewUpload == 'view' ? 'View Mark' : 'Upload Mark')


@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ $flagForViewUpload == 'view' ? 'View' : 'Upload' }} Mark</h4>

        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item active">{{ $flagForViewUpload == 'view' ? 'View' : 'Upload' }} Mark</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $flagForViewUpload == 'view' ? 'View' : 'Upload' }}  Marks</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                             {{-- <form class="form pt-3" method="POST" action="{{ route('q-bank-upload-result-post')}}" enctype="multipart/form-data"> --}}
                    {{-- <form
                        class="form pt-3"
                        method="POST"
                        action="{{ $getEmployeeCategory->category == 'Non Teaching' ? route('q-bank-upload-result-post') : ($getEmployeeCategory->category == 'Teaching' ? route('getStudentsbyOfferNo', ['offer-no' => request('offer_no')]) : '') }}"
                        enctype="multipart/form-data"
                        > --}}
                            <?php
                            $method = 'GET';
                            ?>
                        @if ($getEmployeeCategory->category == 'Non Teaching')
                                <?php
                                    $method = 'GET';
                                ?>
                        @elseif($getEmployeeCategory->category == 'Teaching')
                            <?php
                            $method = 'GET';
                            ?>
                        @endif



                    <form
                        class="form pt-3"
                        method="{{ $method }}"
                        id="dynamic-form"
                        enctype="multipart/form-data"
                        >
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="program_id" required onchange="getModules(this.value), getOfferNoByPorgramId(this.value)">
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
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Subject</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="subject_id" id="subject_id" required onchange="getSubSubjects(this.value)">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Offer No</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="offer_no" id="offer_no" required>
                                            <option value="" disabled selected>--Select Offer No--</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('offer_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('offer_no') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Sub Subject</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="sub_subject_id" id="sub_subject_id">
                                            <option value="" disabled selected>--Select Sub Subject--</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('sub_subject_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('sub_subject_id') }}
                                    </div>
                                @endif
                            </div>
                           @if ($getEmployeeCategory->category =='Non Teaching')
                            {{-- <div class="col-md-3">
                                <div class="form-group">
                                    <label>Result Type</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="result_type" id="result_type" required>
                                            <option value="" disabled selected>--Result Type--</option>
                                            <option value="theory">Theory</option>

                                            <option value="ie">I.E</option>
                                        </select>
                                    </div>
                                </div>

                            </div> --}}



                            @if ($flagForViewUpload == 'view')

                            @else
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Result Type</label>
                                        <div class="input-group mb-3">
                                            <input id="myInputTheory" type="text" name="theory" required class="form-control" value="THEORY">
                                        </div>
                                    </div>

                                </div>
                            @endif

                        @elseif($getEmployeeCategory->category =='Teaching')
                            @if ($flagForViewUpload == 'view')

                            @else
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Result Type</label>
                                    <div class="input-group mb-3">
                                        <input id="myInputOspe" type="text" name="ospe" required class="form-control" value="OSPE">
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Result Type</label>
                                    <div class="input-group mb-3">
                                        <input id="myInputIe" type="text" name="ie" required class="form-control" value="IE">
                                    </div>
                                </div>

                            </div>
                            @endif

                        @endif
                        @if ($flagForViewUpload == 'view')
                            <input type="hidden" name="flagForViewUpload" value="{{ base64_encode('view') }}">
                        @else
                            <input type="hidden" name="flagForViewUpload" value="{{ base64_encode('upload') }}">
                        @endif

                        @if ($getEmployeeCategory->category=='Non Teaching')
                            {{-- <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label for="subject_id" class="form-control-label">Import File</label>
                                    <input type="file" class="form-control mb-3" name="file" required style="padding: 5px;" />
                                </div>
                                @if( $errors->first('question') )
                                    <div class="text-danger">
                                        {{ $errors->first('question') }}
                                    </div>
                                @endif
                            </div> --}}
                        @elseif($getEmployeeCategory->category=='Teaching')
                            {{-- <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label for="subject_id" class="form-control-label">Enter Ospe Marks</label>
                                    <input type="number" step="any" class="form-control mb-3" id="opseMarks" name="opse_marks" placeholder="Enter Ospe Marks" required style="padding: 5px;" min="0" oninput="restrictNegative(this)" />
                                </div>

                            </div> --}}
                        @endif

                        <div class="col-md-3">
                            <div class="form-group">

                                <label>Module Year</label>
                                <div class="input-group mb-3">
                                    <select class="form-control custom-select select2" name="year" required>
                                        <option value="" selected disabled>Select Year</option>
                                        <option value="1">1st Year</option>
                                        <option value="2">2nd Year</option>
                                        <option value="3">3rd Year</option>
                                        <option value="4">4th Year</option>
                                    </select>
                                </div>
                            </div>
                            @if( $errors->first('year') )
                                <div class="text-danger">
                                    {{ $errors->first('year') }}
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
        $(document).ready(function(){
            $("#myInputOspe").prop("disabled", true).prop("readonly", true);
            $("#myInputIe").prop("disabled", true).prop("readonly", true);
            $("#myInputTheory").prop("disabled", true).prop("readonly", true);
        });

        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
        let modules = document.getElementById('module_id');
        let offer_numbers = document.getElementById('offer_no');
        let subjects = document.getElementById('subject_id');
        let sub_subject = document.getElementById('sub_subject_id');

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

         // get Offer No

         function getOfferNoByPorgramId(e) {
            offer_numbers.innerHTML = '';
            // subjects.innerHTML = '';
            let offerNo;
            fetch('{{route('getOfferNoByPorgramId')}}', {
                method: 'post',
                body: JSON.stringify({program_id: e}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    offerNo = data;
                    if(data.length === 0) {
                        let defaultOptionModule = document.createElement('option');
                        defaultOptionModule.value = '';
                        defaultOptionModule.textContent = '--Select Offer No--';
                        offer_numbers.appendChild(defaultOptionModule);

                        // let defaultOptionSubject = document.createElement('option');
                        // defaultOptionSubject.value = '';
                        // defaultOptionSubject.textContent = '--Select Subject--';
                        // subjects.appendChild(defaultOptionSubject);
                    }
                    else {

                        // offer_numbers.innerHTML = '';
                        // subjects.innerHTML = '';
                        let defaultOptionModule = document.createElement('option');
                        defaultOptionModule.value = '';
                        defaultOptionModule.textContent = '--Select Offer No--';
                        offer_numbers.appendChild(defaultOptionModule);

                        // let defaultOptionSubject = document.createElement('option');
                        // defaultOptionSubject.value = '';
                        // defaultOptionSubject.textContent = '--Select Subject--';
                        // subjects.appendChild(defaultOptionSubject);
                        offerNo.forEach((item) => {
                            let option = document.createElement('option');
                            option.value = item?.offer_no;
                            option.textContent = item?.offer_no;
                            offer_numbers.appendChild(option)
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
                function getUniqueListBy(subject, key) {
                    return [...new Map(subject.map(item => [item[key], item])).values()]
                }
                const unique_subjects = getUniqueListBy(subject, 'course_id')
                // console.log(subject, 'subject');
                unique_subjects.forEach((item) => {

                    let option = document.createElement('option');
                    option.value = item.course_id;
                    option.textContent = item.course_title ;

                    subjects.appendChild(option)
                })
            })
                .catch(err => console.error(err));
        }

        // function getSubSubjects(e) {
        //     sub_subject.innerHTML = '';
        //     let SubSubject;
        //     fetch('{{route('getSubSubjectbyCourseId')}}', {
        //         method: 'post',
        //         body: JSON.stringify({subject_id: e}),
        //         headers: {
        //             'Content-Type': 'application/json',
        //             "X-CSRF-Token": csrfToken
        //         }
        //     })
        //         .then(response => response.json())
        //         .then(data => {
        //             SubSubject = data
        //             console.log(data);
        //             if(data.length === 0) {
        //                 let defaultOption = document.createElement('option');
        //                 defaultOption.value = '';
        //                 defaultOption.textContent = '--Select Sub Subject--';
        //                 sub_subject.appendChild(defaultOption);
        //             }

        //         }).then(() => {

        //         // console.log(subject, 'subject');
        //         SubSubject.forEach((item) => {

        //             let option = document.createElement('option');
        //             option.value = item?.id;
        //             option.textContent = item?.sub_subject_name;

        //             sub_subject.appendChild(option)
        //         })
        //     })
        //         .catch(err => console.error(err));

        // }

        function getSubSubjects(e) {
            const sub_subject = document.getElementById('sub_subject_id');
            sub_subject.innerHTML = '';
            let SubSubject;
            fetch('{{ route('getSubSubjectbyCourseId') }}', {
                method: 'post',
                body: JSON.stringify({ subject_id: e }),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    SubSubject = data;
                    console.log(data);
                    if (data.length === 0) {
                        let defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = '--Select Sub Subject--';
                        sub_subject.appendChild(defaultOption);
                        sub_subject.required = false; // Field not required if no data
                    } else {
                        sub_subject.required = true; // Field required if data available
                    }
                })
                .then(() => {
                    SubSubject.forEach((item) => {
                        let option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = item.sub_subject_name;
                        sub_subject.appendChild(option);
                    });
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



        document.getElementById('dynamic-form').addEventListener('submit', function(event) {
            var offerNo = document.getElementById('offer_no').value;
            var formAction;

            if ({{ $getEmployeeCategory->category == 'Non Teaching' ? 'true' : 'false' }}) {
                // formAction = '{{ route('q-bank-upload-result-post') }}';
                if (offerNo) {
                    formAction = '{{ route('getStudentsbyOfferNo') }}';
                } else {
                    formAction = '#'; // Or any fallback URL
                }
            } else if ({{ $getEmployeeCategory->category == 'Teaching' ? 'true' : 'false' }}) {
                if (offerNo) {
                    formAction = '{{ route('getStudentsbyOfferNo') }}';
                } else {
                    formAction = '#'; // Or any fallback URL
                }
            }

            this.action = formAction;
        });

    </script>
@endsection
