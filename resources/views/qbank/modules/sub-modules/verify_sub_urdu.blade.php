@extends('layout.main')
@section('title','Q Verify')

@section('main')

<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Q Verify</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="container">
                    <h2>Enter OTP to Continue</h2>
                    @if ($errors->has('otp'))
    <span class="text-danger">{{ $errors->first('otp') }}</span>
@endif


                    <form method="POST" action="{{ route('otp.verify_sub_urdu') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ request('id') }}">
                        <input type="hidden" name="program" value="{{ request('program') }}">
                        <input type="hidden" name="faculty" value="{{ request('faculty') }}">
                        <input type="hidden" name="offer_no" value="{{ request('offer_no') }}">
                        <input type="hidden" name="course_title" value="{{ request('course_title') }}">

                        <input type="text" name="otp" placeholder="Enter OTP" required>
                        <button type="submit">Verify</button>
                    </form>


                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@section('script')

@endsection
