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
                    <h3>Scan this QR Code using Google Authenticator App:</h3>
                    @if ($errors->has('otp'))
    <span class="text-danger">{{ $errors->first('otp') }}</span>
@endif

                    @if($inlineUrl)
                        {!! $inlineUrl !!}
                    @else
                        <p>QR Code not generated. Please try again.</p>
                    @endif

                    <form method="POST" action="{{ route('2fa.enable_sub') }}">
                        @csrf
                        <input type="hidden" name="secret" value="{{ $secretKey }}">
                        <label>Enter OTP:</label>
                        <input type="text" name="otp" required>
                        <button type="submit">Enable 2FA</button>
                    </form>


                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@section('script')

@endsection
