@extends('layout.main')
@section('title', 'Verify ONE-TIME-PASS')

@section('main')
    {{-- Header and Breadcrumb --}}


    {{-- OTP Card without white background --}}
    <div class="container-fluid" style="background-color: #f4f6f9; min-height: 100vh; padding-top: 40px;">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg rounded-lg" style="background-color: transparent; border: none;">
                    <div class="card-header bg-primary text-white text-center rounded-top">
                        <h4 class="mb-0">Verify One-Time Password (OTP)</h4>
                    </div>
                    <div class="card-body" style="background-color: transparent;">
                        <p class="text-center text-muted mb-4">
                            Please enter the 6-digit OTP from your Google Authenticator app.
                        </p>

                        @if ($errors->has('error'))
                            <div class="alert alert-danger text-center">
                                {{ $errors->first('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('uqfg.post.verify') }}" class="text-center">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="otp" class="form-control form-control-lg text-center"
                                    maxlength="6" placeholder="123456" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Verify</button>
                        </form>
                    </div>
                </div>
            </div>
        </div> 
    </div>


@endsection

@section('script')
@endsection
