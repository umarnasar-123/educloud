@extends('layout.main')
@section('title','Q SCAN')

@section('main')

<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Q Scan</h4>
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
                    <h3>Scan this QR Code in your Google Authenticator app:</h3>
                    <div>{!! $QR_Image !!}</div>

                    <p>Or manually enter this key:</p>
                    <h4>{{ $record->google2fa_secret }}</h4>

                    <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="container">
                    <form action="{{ route('fy.dnwclue') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="otp">Enter OTP:</label>
                            <input type="text" name="dnwclue" id="dnwclue" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Verify OTP</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

@endsection
