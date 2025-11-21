@extends('layout.main')
@section('title','All Notification')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">All Notification</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Notification</li>
                </ol>
                {{--                <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}
            </div>
        </div>
    </div>

    <div class="col-lg-12 col-md-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">

                                <h4 class="card-title">All Notifications</h4>

                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table color-table success-table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Date/Time</th>
                                    {{-- <th>File</th> --}}
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($all_notification as $key => $value)
                                    <tr>
                                        <td>{{++$key}}</td>
                                        <td>{{$value->title}}</td>
                                        <td>{{$value->notification_message}}</td>
                                        <?php $Weddingdate = new DateTime($value->created_at); ?>
                                        <td>{{$Weddingdate->format('d-m-Y H:i')}}</td>
                                        {{-- <td></td> --}}
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
