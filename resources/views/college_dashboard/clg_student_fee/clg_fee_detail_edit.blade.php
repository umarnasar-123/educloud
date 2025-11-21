@extends('layout.main')
@section('title', 'Student Fee Detail Edit')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">STUDENT FEE DETAILS EDIT</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Student Fee Detail Edit</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('getFeeDetailseditstore') }}" id="std_id" class="validation-wizard wizard-circle"
                method="post" enctype="multipart/form-data">
                @csrf()
                <div class="row">
                    <input type="hidden" name="std_id" value="{{ $clg_std_feess->std_id }}">
                    <input type="hidden" name="voucher_no" value="{{ $clg_std_feess->voucher_no }}">
                    <input type="hidden" name="v_total_amount" value="{{ $v_total_amount }}">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="wfirstName2"> Fee Amount to paid <span class="danger">*</span> </label>
                            <input type="text" placeholder="Project Name" value="{{ $v_total_amount }}" disabled
                                class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="wfirstName2"> Fee Amount Received from student <span class="danger">*</span>
                            </label>
                            <input type="number" placeholder="Amount Received" value="{{ $clg_std_feess->receive_outstanding }}" class="form-control" name="amount_rec" id="" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-primary" value="submit" style="margin-top: 29px !important;">
                    </div>
                    </div>
            </form>
        </div>
    </div>

@endsection
