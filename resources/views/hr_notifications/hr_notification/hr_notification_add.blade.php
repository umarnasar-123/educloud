@extends('layout.main')
@section('title','HR Add Notifications')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Notifications</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HR Notifications</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">HR Notifications By Campus</h4>

                    <form class="form pt-3" method="post" action="{{route('hr-notification-add-post')}}"
                          enctype="multipart/form-data" >
                        @csrf
                        <div class="form-group">
                            <label>Title</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-pencil "></i></span>
                                </div>
                                <input type="text" class="form-control"  maxlength="20" required name="title" placeholder="Title" aria-label="Title" aria-describedby="basic-addon33">
                            </div>
                            @if( $errors->first('title') )
                                <div class="text-danger">
                                    {{ $errors->first('title') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-write"></i></span>
                                </div>
                                <input type="text" class="form-control"  maxlength="50" required name="description" placeholder="Description" aria-label="Description" aria-describedby="basic-addon33">
                            </div>
                            @if( $errors->first('description') )
                                <div class="text-danger">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>Upload File PDF Or JPEG</label>
                            <input type="file" name="file" class="form-control">
                            @if( $errors->first('file') )
                                <div class="text-danger">
                                    {{ $errors->first('file') }}
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <h5 class="m-t-30">Multiple select boxes</h5>
                            <select class="form-control select2" name="public_methods[]" multiple>
                                @foreach($project as $key => $val)
                                <option value="{{$val->project_id}}">{{$val->project}}</option>
                                @endforeach

                            </select>
                        </div>
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>



    </div>


@endsection
@section('script')

    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="{{asset('public/assets/node_modules/switchery/dist/switchery.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/dff/dff.js')}}" type="text/javascript"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js')}}" type="text/javascript"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('public/assets/node_modules/select2/dist/js/select2.full.min.js')}}" type="text/javascript"></script>
    <script type="text/javascript" src="{{asset('public/assets/node_modules/multiselect/js/jquery.multi-select.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/select2/dist/js/select2.js')}}"></script>

    <script>

        $(function () {
            // For select 2
            $('.select2').select2({width: '200%'});
            $('.selectpicker').selectpicker();
        });
    </script>
@endsection
