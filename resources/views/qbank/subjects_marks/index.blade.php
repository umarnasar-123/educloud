@extends('layout.main')
@section('title','Add Marks To Subjects')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add Marks To Subjects</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Marks To Subjects</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Marks To Subjects</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="GET" action="{{route('subjects-marks')}}">
                        @CSRF
                        <div class="row align-items-center">
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Module</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="module_id" id="module_id" required>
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

                            <div class="col-md-1 float-left">
                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                            </div>
{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Subject</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <select class="form-control custom-select select2" name="subject_id" id="subject_id" required>--}}
{{--                                            <option value="" disabled selected>--Select Subject--</option>--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('subject_id') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('subject_id') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}


{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Book Reference</label>--}}
{{--                                    <input type="text" name="book_reference" required--}}
{{--                                           class="form-control" placeholder="Book Reference">--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('book_reference') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('book_reference') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
                        </div>
                    </form>

                    @if(isset($subjects) && $subjects)
                        <form action="{{route('save-or-edit-subjects-marks')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="card-title">Add Or Edit Marks</h4>
                                </div>
                                                {{--                                                                {{dd($subjects)}}--}}
                                @foreach($subjects as $key=>$items)
                                    @php
                                        $marks = \Illuminate\Support\Facades\DB::table('qb_subject_marks')
                                        ->where('module_id', '=', $items->module_id)
                                        ->where('subject_id', '=', $items->course_id)
                                        ->where('sub_subject_id', '=', $items->sub_course_id)
                                        ->first();
                                        //dd($marks);
                                    @endphp
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Subject Name</label>
                                            <input type="text" name="data[{{$key}}][sub_name]" required
                                                   class="form-control" value="{{$items->course_title}}-{{$items->sub_subject_name}}" disabled readonly>
                                        </div>
                                    </div>
                                    <input type="hidden" name="data[{{$key}}][subject_id]" value="{{$items->course_id}}">
                                    <input type="hidden" name="data[{{$key}}][sub_subject_id]" value="{{$items->sub_course_id}}">
                                    <input type="hidden" name="data[{{$key}}][module_id]" value="{{$_GET['module_id']}}">
                                    <input type="hidden" name="data[{{$key}}][offer_no]" value="{{$_GET['offer_no']}}">
                                    <input type="hidden" name="data[{{$key}}][program_id]" value="{{$_GET['program_id']}}">


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Theory marks</label>
                                            <input type="number" step="any" id="theory_marks_{{$key}}"  name="data[{{$key}}][theory_marks]"
                                                   class="form-control" value="{{isset($marks) ? $marks->theory_marks : ''}}" oninput="calculateTotal('{{$key}}')" placeholder="Theory">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>OSPE marks</label>
                                            <input type="number" step="any" id="ospe_marks_{{$key}}" name="data[{{$key}}][ospe_marks]"
                                                   class="form-control" value="{{isset($marks) ? $marks->ospe_marks : ''}}" oninput="calculateTotal('{{$key}}')" placeholder="OSPE">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>I.E marks</label>
                                            <input type="number" step="any" id="ie_marks_{{$key}}" name="data[{{$key}}][ie_marks]"
                                                   class="form-control" value="{{isset($marks) ? $marks->ie_marks : ''}}" oninput="calculateTotal('{{$key}}')" placeholder="I.E">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Total marks</label>
                                            <input type="number" step="any" id="total_marks_{{$key}}" name="data[{{$key}}][total_marks]"
                                                   class="form-control" value="{{isset($marks) ? $marks->total_marks : ''}}" placeholder="Total Marks" disabled readonly>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="col-md-12 text-right mt-2">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
        let modules = document.getElementById('module_id');
        let offer_numbers = document.getElementById('offer_no');
        // let subjects = document.getElementById('subject_id');
        function getModules(e) {
            modules.innerHTML = '';
            // subjects.innerHTML = '';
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
                        // subjects.appendChild(defaultOptionSubject);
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
                        // subjects.appendChild(defaultOptionSubject);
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
            fetch('{{route('getSubject')}}', {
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
                    if(item.sub_subject_name != null) {
                        option.textContent = item.course_title+'-'+item.sub_subject_name;
                    }
                    else {
                        option.textContent = item.course_title;

                    }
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

        function calculateTotal(key) {
    // Get the values of the input fields using their id attributes
    var theoryMarks = document.getElementById('theory_marks_' + key).value;
    var ospeMarks = document.getElementById('ospe_marks_' + key).value;
    var ieMarks = document.getElementById('ie_marks_' + key).value;

    // Convert the input values to numbers
    theoryMarks = parseFloat(theoryMarks) || 0;
    ospeMarks = parseFloat(ospeMarks) || 0;
    ieMarks = parseFloat(ieMarks) || 0;

    // Calculate the total marks
    var totalMarks = theoryMarks + ospeMarks + ieMarks;
            console.log('totalMarks', totalMarks);
    // Set the value of the total_marks input field
    document.getElementById('total_marks_' + key).value = totalMarks;
}

    </script>
@endsection
