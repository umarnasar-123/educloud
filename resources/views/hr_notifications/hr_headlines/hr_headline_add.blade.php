@extends('layout.main')
@section('title','Latest Headline')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Latest News Headline</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('hr-headline-list')}}">Headline List</a></li>
                    <li class="breadcrumb-item active">Latest Headline</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Latest Headline</h4>

                    <form class="form pt-3" method="post" action="{{route('hr-headline-add-post')}}"
                          enctype="multipart/form-data" >
                        @csrf
                        <div class="form-group">
                            <label>Add New</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class=" ti-comment-alt"></i></span>
                                </div>
                                <input type="text" class="form-control" maxlength="75" required name="description" placeholder="Latest Headline maximum 75 characters only..." >
                            </div>
                            @if( $errors->first('description') )
                                <div class="text-danger">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection
