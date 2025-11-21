<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Add New Transport Station')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Add New Transport Station</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('transport-station-list')}}">Transport Station List</a></li>
                        <li class="breadcrumb-item active">Add New Transport Station</li>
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
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <form action="{{route('save_transport_station')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TRANSPORT STATION </label>
                                    <input type="text" style="" class="form-control"  value="" name="transport_station" id="transport_station"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FEE AMOUNT </label>
                                    <input type="text" style="" class="form-control"  value="" name="fee_amount" id="fee_amount"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div style="margin-top: 10px;" class="col-md-2">
                                <input style="margin-top: 20px;color: white;" type="submit" class="btn btn-primary" value="submit">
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

