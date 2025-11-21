@extends('layout.main')
@section('title','My Profile')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">My Profile</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">My Profile</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Test</h4>

{{--                    <form class="form pt-3" method="post" action="{{route('test-image')}}" enctype="multipart/form-data" >--}}
                    <form class="form pt-3" method="post" action="{{route('test-upload')}}" enctype="multipart/form-data" >
                        @csrf

                        <div class="form-group">
                            <label>Upload Picture</label>
                            <input type="file" name="file" class="form-control">
                            @if( $errors->first('image') )
                                <div class="text-danger">
                                    {{ $errors->first('image') }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="card">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Emp ID</th>
                            <th>Image</th>
                            <th>File</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($files as $row)
                            <tr>
                                <td>{{$row->emp_id}}</td>
                                <td>{{$row->imageeee}}</td>
                                <td>{{$row->filee}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection
