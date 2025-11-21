@extends('layout.finance_main')
@section('title', 'Edit Bank Instrument Types')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Bank Instrument Types</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Bank Instrument Types</li>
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

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Code List</label>
                                                <select class="custom-select form-control select2 comp_code_check"
                                                    id="comp_code" aria-label="Floating label select example"
                                                    name="comp_code">
                                                    <option selected disabled>Select Company Code</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->company_code }}">
                                                            {{ $company->company_code }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('comp_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('comp_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" required
                                                        readonly id="c_name" name="company_name"
                                                        placeholder="Company Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('company_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('company_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Bank Code For Company Code List</label>
                                                <select class="custom-select form-control select2" id="company_code_list"
                                                    required id="" name="company_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>

                                                </select>
                                            </div>

                                            @if ($errors->first('company_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('company_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Bank Code Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="company_name" name="company_name"
                                                        placeholder="Bank Code Company Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('company_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('company_name') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Instrument Type Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="ins_type_code"
                                                        id="ins_type_code" placeholder="Bank Instrument Type Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('ins_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('ins_type_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Instrument Types</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="ins_type"
                                                        id="ins_type" placeholder="Bank Instrument Types">
                                                </div>
                                            </div>
                                            @if ($errors->first('ins_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('ins_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="flexRadioDefault1">
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Active
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="flexRadioDefault2" checked>
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        In-Active
                                                    </label>
                                                </div>
                                            </div>

                                            @if ($errors->first('status'))
                                                <div class="text-danger">
                                                    {{ $errors->first('status') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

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
        $('#comp_code').change(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            console.log($(this).val());
            var companyAccId = $(this).val();
            if (companyAccId == '') {
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{ url('/acc/company/name') }}",
                method: "POST",
                data: {
                    'companyAccId': companyAccId
                },

                success: function(data) {
                    $("#c_name").val(data.html.company_name);
                }
            });

        });


        $(".comp_code_check").change(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{ url('/acc/company/code/check') }}",
                method: "POST",
                data: {
                    'comp_code': comp_code
                },
                success: function(data) {

                    if (data.response.code == 200) {

                        $('#company_code_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled', true);
                    }

                    if (data.response.code == 201) {

                        $('#company_code_error').html('');
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })
    </script>

@endsection

