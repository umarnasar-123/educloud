@extends('layout.main')
@section('title', 'Transport Request Location & Amount')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a
                            href="{{ route('transport-req-locationamount-list') }}">@yield('title')</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            {{-- @if (session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif --}}

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('transport-req-locationamount-store') }}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Location</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check_location_name"
                                                        name="location_name" placeholder="Location" required>
                                                </div>
                                                <div class="text-danger" id="location_name_error"></div>
                                                @if ($errors->first('location_name'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('location_name') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Amount</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" id="check_amount"
                                                        name="amount" placeholder="Amount" required>
                                                </div>
                                                <div class="text-danger" id="amount_error"></div>
                                                @if ($errors->first('amount'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('amount') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>

                            <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Location</th>
                                        <th>Amount</th>
                                        <th>Created at</th>
                                        <th>Status</th>
                                        <th>Edit</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($data_list as $key => $row)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $row->location_name }}</td>
                                            <td>{{ $row->amount }}</td>
                                            <td>{{ $row->created_at }}</td>
                                            <td>{{ $row->status }}</td>
                                            <td>
                                                <a href="{{ route('transport-req-locationamount-edit') }}?id={{ base64_encode($row->id) }}"
                                                    class="btn btn-clr">
                                                    Edit
                                                </a>
                                            </td>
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
