@extends('layout.main')
@section('title','Edit Degree Title')

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Degree Title</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('degree-title')}}">Degree Title Listing</a></li>

                    <li class="breadcrumb-item active">Edit Degree Title</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Degree Title Form</h4>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('update-degree-title') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label>Faculty</label>
                                                <div class="input-group mb-3">
                                                    <select id="faculties" name="faculties" class="form-control custom-select">
                                                        <option value="">Choose Faculty</option>
                                                        @foreach( $faculty as $row )
                                                            <option value="{{$row->faculty_id}}" {{ ($row->faculty_id == $record->faculty_id) ? 'selected' : '' }} >{{$row->faculty}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Degree Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="degreeTitle" placeholder="Degree Title" value="{{$record->degree_title}}" required>
                                                    <input type="hidden" name="degree_id" value="{{request('id')}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Academic Council No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="academicCouncilNo" placeholder="Academic Council No" value="{{$record->academic_council_no}}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Approval Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="approvalDate" value="{{date('Y-m-d',strtotime($record->approval_date))}}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Agenda Item No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="agendaItemNo" placeholder="Agenda Item No" value="{{$record->agenda_item_no}}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Program Start Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="program_start" placeholder="Program Start Date" value="{{date('Y-m-d', strtotime($record->program_start))}}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Program End Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="program_end" placeholder="Program End Date" value="{{date('Y-m-d', strtotime($record->program_end))}}" required>
                                                </div>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')


@endsection
