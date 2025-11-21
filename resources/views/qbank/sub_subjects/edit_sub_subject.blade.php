@extends('layout.main')
@section('title','Edit Sub Subject')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Sub Subject</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Edit Sub Subject</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Sub Subject</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('sub-subjects-update', $data->id)}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Subject</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="subject_id" required>
                                            <option value="">Select Course</option>
                                            @foreach($course_offering as $item)
                                                <option value="{{$item->course_id}}" {{$data->subject_id == $item->course_id ? 'selected' : ''}}>{{$item->course_title}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('subject_id') )
                                        <div class="text-danger">
                                        {{ $errors->first('subject_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Sub Subject Name</label>
                                    <input type="text" name="sub_subject_name" required
                                           class="form-control" placeholder="Sub Subject Name" value="{{$data->sub_subject_name}}">
                                </div>
                                @if( $errors->first('sub_subject_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('sub_subject_name') }}
                                    </div>
                                @endif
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
    <script>
        let ques_qty = document.getElementById('ques_qty');
        function checkQty(total, input) {
            if(input > total) {
                alert('Value Can not exceed total question allowed')
                ques_qty.value = '';
            }
        }
    </script>
@endsection
