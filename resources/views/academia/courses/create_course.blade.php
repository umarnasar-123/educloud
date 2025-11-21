@extends('layout.main')
@section('title','Create Course')

@section('main')
    <style>


        /*.frmSearch {*/
        /*    border: 1px solid #a8d4b1;*/
        /*    !*background-color: #c6f7d0;*!*/
        /*    margin: 2px 0px;*/
        /*    padding: 40px;*/
        /*    border-radius: 4px;*/
        /*}*/

        #country-list {
            float: left;
            list-style: none;
            margin-top: -3px;
            padding: 0;
            width: 390px;
            position: absolute;
            z-index: 99 !important;
            overflow-y: scroll;
            height: 200px;
        }

        #country-list li {
            padding: 10px;
            background: #f0f0f0;
            border-bottom: #bbb9b9 1px solid;
        }

        #country-list li:hover {
            background: #ece3d2;
            cursor: pointer;
        }

        #search-box {
            padding: 10px;
            border: #a8d4b1 1px solid;
            border-radius: 4px;
        }

    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create Course</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('courses-list')}}">Course List</a></li>
                    <li class="breadcrumb-item active">Create Course</li>


                </ol>
            </div>
        </div>
    </div>
    </div>
    <div class="row">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create Course</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('courses-create-post')}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Course ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="course_id" value="" readonly required
                                               class="form-control" placeholder="New Course ID">
                                    </div>
                                </div>
                                @if( $errors->first('course_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Course Code</label>
                                    <div class="input-group mb-3">

                                        <input type="text" name="course_code" minlength="1" maxlength="20" required
                                               class="form-control" placeholder="New Course Code">

                                    </div>
                                </div>
                                @if( $errors->first('course_code') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_code') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Course Title</label>

                                        <div class="frmSearch">
                                            <input type="text" id="search-box"  class="form-control" required name="course_title" placeholder="New course title" />
                                            <div id="suggesstion-box"></div>
                                        </div>


                                </div>
                                @if( $errors->first('course_title') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_title') }}
                                    </div>
                                @endif

                            </div>
                            <div class="col-md-3">
                                <div class="form-group">

                                    <label>Theory Or Lab</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="thy_or_lab" required>
                                            <option value="">Select</option>
                                            <option value="Theory">Theory</option>
                                            <option value="Lab">Lab</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('thy_or_lab') )
                                    <div class="text-danger">
                                        {{ $errors->first('thy_or_lab') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Course Type</label>
                                    <select class="form-control custom-select" name="course_type" required>
                                        {{-- <option value="">Select</option> --}}
                                        <option value="Core" selected>Core</option>
                                        <option value="Elective">Elective</option>
                                        <option value="Other Elective">Other Elective</option>
                                        <option value="Group">Group</option>
                                        <option value="Non Credit Hours">Non Credit Hours</option>
                                    </select>
                                </div>
                                @if( $errors->first('course_type') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_type') }}
                                    </div>
                                @endif


                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Without Fee Course</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="without_fee_course" required>
                                            {{-- <option value="">Select</option> --}}
                                            <option value="N" selected>N</option>
                                            <option value="Y">Y</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('without_fee_course') )
                                    <div class="text-danger">
                                        {{ $errors->first('without_fee_course') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Credit Hrs</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="credit_hrs" id="intTextBox1" required
                                               class="form-control" placeholder="Credit Hrs">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('credit_hrs') )
                                    <div class="text-danger">
                                        {{ $errors->first('credit_hrs') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Hrs</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="contact_hrs" id="intTextBox2"
                                               class="form-control" placeholder="Contact Hrs">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('contact_hrs') )
                                    <div class="text-danger">
                                        {{ $errors->first('contact_hrs') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Total Marks</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="tot_marks" id="intTextBox3" required
                                               class="form-control" placeholder="Total marks">
                                    </div>
                                </div>
                                @if( $errors->first('tot_marks') )
                                    <div class="text-danger">
                                        {{ $errors->first('tot_marks') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Parent ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="parent_id" class="form-control"
                                               placeholder="Parent ID">
                                    </div>
                                </div>
                                @if( $errors->first('parent_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('parent_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Parent Title</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="parent_title" class="form-control"
                                               placeholder="Parent title">
                                    </div>
                                </div>
                                @if( $errors->first('parent_title') )
                                    <div class="text-danger">
                                        {{ $errors->first('parent_title') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Faculty ID</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="faculty_id" required>
                                            <option value="">Select</option>
                                            @foreach($faculty as $val)
                                                <option value="{{$val->faculty_id}}">{{$val->faculty}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('faculty_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('faculty_id') }}
                                    </div>
                                @endif

                            </div>
                        </div>
                        <div class="text-right">
                        <a href="{{route('courses-list')}}" class="btn btn-dark mr-2 ml-auto">exit</a>
    <button type="submit" class="btn btn-success mr-2 ml-auto">Add Course</button>

</div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
         $(document).on('click', function() {
        $("#suggesstion-box").hide();
    });
    
        // Restricts input for each element in the set of matched elements to the given inputFilter.
        (function ($) {
            $.fn.inputFilter = function (callback, errMsg) {
                return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function (e) {
                    if (callback(this.value)) {
                        // Accepted value
                        if (["keydown", "mousedown", "focusout"].indexOf(e.type) >= 0) {
                            $(this).removeClass("input-error");
                            this.setCustomValidity("");
                        }
                        this.oldValue = this.value;
                        this.oldSelectionStart = this.selectionStart;
                        this.oldSelectionEnd = this.selectionEnd;
                    } else if (this.hasOwnProperty("oldValue")) {
                        // Rejected value - restore the previous one
                        $(this).addClass("input-error");
                        this.setCustomValidity(errMsg);
                        this.reportValidity();
                        this.value = this.oldValue;
                        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                    } else {
                        // Rejected value - nothing to restore
                        this.value = "";
                    }
                });
            };
        }(jQuery));

        $("#intTextBox1").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $("#intTextBox2").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $("#intTextBox3").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // AJAX call for autocomplete
        $(document).ready(function() {
            $("#search-box").on('keyup',function() {
                // alert($(this).val());
       

                $.ajax({
                    type: "POST",
                    url: "{{route('courses-auto-suggest-post')}}",
                    data: 'keyword=' + $(this).val(),
                    beforeSend: function() {
                        $("#search-box").css("background", "#FFF url(LoaderIcon.gif) no-repeat 165px");
                    },
                    success: function(data) {
                        if (data != "") {
                            $("#suggesstion-box").show();
                        $("#suggesstion-box").html(data);
                        $("#search-box").css("background", "#FFF");
                        } else {
                            $("#suggesstion-box").hide();
                            
                        }
                        
                    }
                });
            });
        });
        //To select a country name
        function selectCountry(val) {
            $("#search-box").val(val);
            $("#suggesstion-box").hide();
        }

    </script>
@endsection
