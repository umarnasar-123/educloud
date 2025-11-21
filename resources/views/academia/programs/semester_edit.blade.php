@extends('layout.main')
@section('title','Semester Create')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Semester Create</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
{{--                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>--}}
                    <li class="breadcrumb-item active">Semester Create</li>
                </ol>

            </div>
        </div>
    </div>
    </div>
    <br>
    <div class="card">
        <div class="card-body">
            <form action="{{route('semester-update', $data->semester_id)}}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="form-control-label">Semester Name</label>
                            <input type="text" class="form-control" name="semester_name" placeholder="Semester Name" value="{{$data->semester_name}}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="form-control-label">S.No</label>
                            <input type="text" class="form-control" name="sno" placeholder="S.No" value="{{$data->sno}}" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

@endsection
@section('script')


@endsection
