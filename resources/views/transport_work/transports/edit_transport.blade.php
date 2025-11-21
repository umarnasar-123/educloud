<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Edit Transport')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
    }

    table thead tr th {
        text-transform: capitalize;
    }
</style>

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b> @yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('transport_list') }}">Transport List</a></li>
                        <li class="breadcrumb-item active"> @yield('title')</li>
                    </ol>

                </div>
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
    <br>
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{ url('update_transport') }}/{{ $transport->transport_id }}" id=""
                        class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row align-items-end">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">TRANSPORT ID</label>
                                    <input type="text" class="form-control" name="capacity" id="capacity"
                                        value="{{ $transport->transport_id }}">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>TRANSPORT NAME</label>
                                    <input type="text" class="form-control capacity"
                                        value="{{ $transport->transport_name }}" name="transport_name" id="transport_name">
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label id="active_std1">CAPACITY</label>
                                    <input type="text" class="form-control" name="capacity" id="capacity"
                                        value="{{ $transport->capacity }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="submit" class="btn btn-clr" value="submit">
                            </div>

                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')
@endsection
