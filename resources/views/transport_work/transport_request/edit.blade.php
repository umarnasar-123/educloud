@extends('layout.main')
@section('title', 'Edit Transport Request Location & Amount')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
    }

    table thead tr th {
        text-transform: capitalize;
    }
</style>

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('transport-req-locationamount-list') }}">
                            Transport Request Location & Amount List</a></li>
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
                                    action="{{ route('transport-req-locationamount-update') }}">
                                    @CSRF
                                    <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Location</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check_location_name"
                                                        name="location_name" value="{{ $data->location_name }}"
                                                        placeholder="Location">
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
                                                    <input type="text" class="form-control" id="check_amount"
                                                        name="amount" value="{{ $data->amount }}" placeholder="Amount">
                                                </div>
                                                <div class="text-danger" id="amount_error"></div>
                                                @if ($errors->first('amount'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('amount') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <input type="checkbox" class="form-control" id="status" name="status"
                                                    value="Active" @if ($data->status == 'Active') checked @endif
                                                    style="margin-left:-47px">
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-clr mr-2">Update</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
