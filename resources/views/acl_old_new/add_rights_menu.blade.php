@extends('layout.main')
@section('title', 'Create Rights')

@section('main')
    <style>
        #module_option,
        #sub_module_option,
        #inner_sub_module_option,
        #url_option {
            display: none;
        }
    </style>

    <div class="row page-titles">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-2 offset-5">
                <label style="font-weight:500;" for="name">Select What You Want To Create</label>
                <select class="form-control form-select select_option" name="select_option" id="select_option"
                    style="width: 100% auto;">
                    <option value="">Select</option>
                    <option value="Module">Module</option>
                    <option value="Sub_Module">Sub Module</option>
                    <option value="inner_sub_module">Inner Sub Module</option>
                    <option value="Url">Route</option>
                </select>
            </div>

            <div class="col-12 mt-2" id="module_option">
                <div class="card">
                    <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;"
                        class="card-content">
                        <div class="card-body">

                            <form class="form" method="POST" action="{{ route('module.rights.store') }}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-3">
                                            <label for="name">Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="responsibility"
                                                    id="responsibility" placeholder="Module" required="">
                                            </fieldset>
                                        </div>
                                        <div class="col-3">
                                            <label for="name">Icon Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon_name" id="icon"
                                                    placeholder="Icon Name">
                                            </fieldset>
                                        </div>
                                        <div class="col-12">
                                            <input type="submit" class="btn btn-clr mr-1 mb-1" value="Submit">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-2" id="sub_module_option">
                <div class="card">
                    <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;"
                        class="card-content">
                        <div class="card-body">

                            <form class="form" method="POST" action="{{ route('sub.module.rights.store') }}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="name">Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                @php
                                                    $module_list = DB::select("select responsibility,module_id from all_Rights
                                                    where child_page_no is null and module_id is not null
                                                    order by module_id");
                                                @endphp
                                                <select class="form-control form-select select2" name="module_id"
                                                    id="module_id" required style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @forelse ($module_list as $item)
                                                        <option value="{{ $item->module_id }}">{{ $item->responsibility }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>

                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Sub Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="responsibility"
                                                    id="responsibility" placeholder="Sub Module" required="">
                                            </fieldset>
                                        </div>

                                        <div class="col-3">
                                            <label for="name">Icon Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon_name" id="icon_name"
                                                    placeholder="Icon Name">
                                            </fieldset>
                                        </div>

                                        <div class="col-12">
                                            <input type="submit" class="btn btn-clr mr-1 mb-1" value="Submit">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-2" id="inner_sub_module_option">
                <div class="card">
                    <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;"
                        class="card-content">
                        <div class="card-body">

                            <form class="form" method="POST" action="{{ route('inner.sub.module.rights.store') }}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="name">Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                @php
                                                    $module_list = DB::select("select responsibility,module_id from all_Rights
                                                    where child_page_no is null and module_id is not null
                                                    order by module_id");
                                                @endphp
                                                <select class="form-control form-select select2" name="module_id"
                                                    id="module_id3" required style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @forelse ($module_list as $item)
                                                        <option value="{{ $item->module_id }}">{{ $item->responsibility }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>

                                            </fieldset>

                                        </div>

                                        <div class="col-4">
                                            <label for="name">Sub Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2" name="sub_module_id"
                                                    id="sub_module_id3" required style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>

                                                </select>

                                            </fieldset>
                                        </div>
                                        <div class="col-4">
                                            <label for="name">Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="responsibility"
                                                    id="responsibility" placeholder="Name" required="">

                                            </fieldset>
                                        </div>
                                        <div class="col-2">
                                            <label for="name">Icon Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon_name"
                                                    id="icon_name" placeholder="Icon Name">

                                            </fieldset>

                                        </div>

                                        <div class="col-12">
                                            <input type="submit" class="btn btn-clr mr-1 mb-1" value="Submit">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-2" id="url_option">
                <div class="card">
                    <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;"
                        class="card-content">
                        <div class="card-body">
                            <form class="form" method="POST" action="{{ route('url.module.rights.store') }}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-4">
                                            <label for="name">Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                @php
                                                    $module_list = DB::select("select responsibility,module_id from all_Rights
                                                    where child_page_no is null and module_id is not null
                                                    order by module_id");
                                                @endphp
                                                <select class="form-control form-select select2" name="module_id"
                                                    id="module_id2" required style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @forelse ($module_list as $item)
                                                        <option value="{{ $item->module_id }}">
                                                            {{ $item->responsibility }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>

                                            </fieldset>

                                        </div>
                                        <div class="col-4">
                                            <label for="name">Sub Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2" name="sub_module_id"
                                                    id="sub_module_id2" required style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>

                                                </select>

                                            </fieldset>
                                        </div>
                                        <div class="col-4">
                                            <label for="name">Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="responsibility"
                                                    id="responsibility" placeholder="Name" required="">

                                            </fieldset>
                                        </div>
                                        <div class="col-2">
                                            <label for="name">Icon Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon_name"
                                                    id="icon_name" placeholder="Icon Name">

                                            </fieldset>
                                        </div>

                                        <div class="col-8">
                                            <label for="name">Route</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="url" id="url"
                                                    placeholder="Route" required>
                                            </fieldset>
                                        </div>

                                        <div class="col-2">
                                            <label for="name">View on Navbar</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select" name="main_screen_view"
                                                    id="main_screen_view" required style="width: 100% auto;">
                                                    <option value="">Select</option>
                                                    <option value="Y">Y</option>
                                                    <option value="N">N</option>
                                                </select>
                                            </fieldset>
                                        </div>

                                        <div class="col-12">
                                            <input type="submit" class="btn btn-clr mr-1 mb-1" value="Submit">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Floating Label Form section end -->
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $("#module_id2").change(function(e) {
            e.preventDefault();

            var module_id = $(this).val();
            $.ajax({
                url: "{{ url('/acl/oldnew/assign-rights-to-user/create/getdata') }}",
                method: "GET",
                data: {
                    'module_id': module_id,
                },
                success: function(data) {
                    $("#sub_module_id2").html(data.response.sub_module_dropdown);
                }
            });
        })


        $("#module_id3").change(function(e) {
            e.preventDefault();

            var module_id = $(this).val();
            $.ajax({
                url: "{{ url('/acl/oldnew/assign-rights-to-user/create/getdata') }}",
                method: "GET",
                data: {
                    'module_id': module_id,
                },
                success: function(data) {
                    $("#sub_module_id3").html(data.response.sub_module_dropdown);
                }
            });
        })




        $("#select_option").change(function(e) {
            e.preventDefault();
            var option_select = $(this).val();
            // alert(option_select);
            if (option_select == "Module") {
                $('#module_option').show();
                $('#sub_module_option').hide();
                $('#inner_sub_module_option').hide();
                $('#url_option').hide();
            } else if (option_select == "Sub_Module") {
                $('#module_option').hide();
                $('#sub_module_option').show();
                $('#inner_sub_module_option').hide();
                $('#url_option').hide();
            } else if (option_select == "inner_sub_module") {
                $('#module_option').hide();
                $('#sub_module_option').hide();
                $('#inner_sub_module_option').show();
                $('#url_option').hide();
            } else if (option_select == "Url") {
                $('#module_option').hide();
                $('#sub_module_option').hide();
                $('#inner_sub_module_option').hide();
                $('#url_option').show();
            } else {
                $('#module_option').hide();
                $('#sub_module_option').hide();
                $('#inner_sub_module_option').hide();
                $('#url_option').hide();
            }
        })
    </script>

@endsection
