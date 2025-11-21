@extends('layout.main')
@section('title', 'Faculty Course Review')

@section('main')

    <style>
        /* .attendance_show_std tr td:first-child {
            font-size: 0;
        }

        .attendance_show_std tr:nth-child(2) td:first-child {
            display: block;
            font-size: 15px !important;
        }

        .attendance_show_std tr:nth-child(1) td {
            font-size: 15px !important;
        } */

        b {
            font-size: 700;
        }

        .tblhcolor thead tr th {
    background-color: #008000 !important;
}
    </style>

    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Faculty Course Review</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Faculty Course Review</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                    <div class="card-body">
                                <h3><b>Faculty Course Review</b></h3>
                                <label><div style="text-align:justify;color:maroon">
                                    It is mandatory for each faculty member to fill the faculty course review form at end of semester for each course.<br>
                                    Please Fill and Print this form after you completed the Examination Sheet for this course becuase it shows Grades &amp; Assessment Methods from there.
                                    </div></label>
                                    <div class="row">
                                        <div class="col-md-1 offset-11 text-right">
                                            <a href="{{ url('/faculty/course/review') }}" class="btn btn-secondary">Exit</a>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 style="font-weight: 600">Offer No</h5>
                                            <h6 style="color: red;font-weight: 500">{{ $offer_no }}</h6>

                                        </div>
                                        <div class="col-md-6">
                                            <h5 style="font-weight: 600">Course Review for</h5>
                                            <h6 style="color: red;font-weight: 500">{{ $course_title }}</h6>

                                        </div>
                                        
                                        <div class="col-md-12">
                                            <h5 style="font-weight: 600">Please start your review for <span style="color: red;font-weight: 500">{{ $course_title }}</span></h5>
                                        </div>

                                        <div class="col-md-6">
                                            <form action="{{ url('faculty/course/review/form/store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="offer_id" value="{{ encrypt($offer_id) }}">
                                                <input type="hidden" name="offer_no" value="{{ encrypt($offer_no) }}">
                                                <input type="hidden" name="course_id" value="{{ encrypt($course_id) }}">
                                                <input type="hidden" name="course_title" value="{{ encrypt($course_title) }}">
                                                <button type="submit" class="btn btn-primary">Start Faculty Review</button>
                                            </form>
                                        </div>
                                    </div>
                               
                    </div>
            </div>
        </div>
    </div>

@endsection
