@extends('layout.main')
@section('title','Create Course')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create Module</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Create Module</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create Module</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('modules-create-post')}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="program_id" required>
                                            <option value="">Select Program</option>
                                            @foreach($programs as $item)
                                                <option value="{{$item->program_id}}">{{$item->program_short_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('program_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('program_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Module Name</label>
                                    <input type="text" name="module_name" required
                                           class="form-control" placeholder="Module Name">

                                </div>
                                @if( $errors->first('module_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('module_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Module Short Name</label>
                                    <input type="text" name="module_short_name" required
                                           class="form-control" placeholder="Module Short Name">

                                </div>
                                @if( $errors->first('module_short_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('module_short_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">

                                    <label>Module Year</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="year" required>
                                            <option value="" selected disabled>Select Year</option>
                                            <option value="1">1st Year</option>
                                            <option value="2">2nd Year</option>
                                            <option value="3">3rd Year</option>
                                            <option value="4">4th Year</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('year') )
                                    <div class="text-danger">
                                        {{ $errors->first('year') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Question Qty</label>
                                    <input type="text" name="max_questions" required
                                           class="form-control" placeholder="Question Qty">

                                </div>
                                @if( $errors->first('max_questions') )
                                    <div class="text-danger">
                                        {{ $errors->first('max_questions') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>

                                        <label class="radio-inline">
                                            <input type="radio" name="status" value="Active" required checked> Active
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status" value="Deactive" required> Deactive
                                        </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

@endsection
