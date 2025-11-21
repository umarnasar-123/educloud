@extends('layout.finance_main')
@section('title', 'Edit Chart of Account')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Chart of Account</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('chart-list') }}">Chart of Account List</a></li>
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
                                    action="{{ route('chart-update') }}">
                                    @CSRF
                                    <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart of Account Id</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check_acc_id"
                                                        name="acc_id" value="{{ $data->acc_id }}"
                                                        placeholder="Chart of Account Id">
                                                </div>
                                                <div class="text-danger" id="acc_id_error"></div>
                                                @if ($errors->first('acc_id'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('acc_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart of Account Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check_acc_title"
                                                        name="acc_title" value="{{ $data->acc_title }}"
                                                        placeholder="Chart of Account Title">
                                                </div>
                                                <div class="text-danger" id="acc_title_error"></div>
                                                @if ($errors->first('acc_title'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('acc_title') }}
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
    <script>
        //Check Head Chart of Account ID
        $("#check_acc_id").on("keyup", function() {
            checkheadaccountidtitle();
        })

        //Check Head Chart of Account Title
        $("#check_acc_title").on("keyup", function() {
            checkheadaccountidtitle();
        })

        function checkheadaccountidtitle() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var acc_id = $('#check_acc_id').val();
            var acc_title = $('#check_acc_title').val();
            $.ajax({
                url: "{{ url('/acc/chart/check-accountidtitle') }}",
                method: "POST",
                data: {
                    'acc_id': acc_id,
                    'acc_title': acc_title,
                },
                success: function(data) {

                    if (data.response.errortitle == 200) {
                        $('#acc_title_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled', true);
                    }
                    if (data.response.errortitle == 201) {
                        $('#acc_title_error').html('');
                        $('#submitBtn').attr('disabled', false);
                    }
                    if (data.response.errorid == 200) {
                        $('#acc_id_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled', true);
                    }
                    if (data.response.errorid == 201) {
                        $('#acc_id_error').html('');
                        $('#submitBtn').attr('disabled', false);
                    }

                    if (data.response.errorid == 200 || data.response.errortitle == 200) {
                        $('#submitBtn').attr('disabled', true);
                    }

                }
            });
        }
    </script>
@endsection
