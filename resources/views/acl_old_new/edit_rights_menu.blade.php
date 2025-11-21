@extends('layout.main')
@section('title', 'Edit Rights Form')

@section('main')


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
            <h4 class="text-themecolor">Edit Rights</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">Edit Rights</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">

            <div class="col-12" id="url_option">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form" method="POST" action="{{ route('rights.update') }}">
                                @csrf
                                <input type="hidden" name="page_no" value="{{ encrypt($data->page_no) }}">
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
                                                        <option value="{{ $item->module_id }}"
                                                            @if ($data->module_id == $item->module_id) selected @endif>
                                                            {{ $item->responsibility }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>

                                            </fieldset>

                                        </div>
                                        <div class="col-4">
                                            <label for="name">Sub Module</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                @php
                                                    $get_submodule_list = DB::table('all_rights')
                                                        ->select('*')
                                                        ->where([
                                                            'module_id' => $data->module_id,
                                                            'description' => 'Sub Module',
                                                        ])
                                                        ->orderby('page_no', 'asc')
                                                        ->get();
                                                @endphp
                                                <select class="form-control form-select select2" name="sub_module_id"
                                                    id="sub_module_id2" style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>
                                                    @forelse ($get_submodule_list as $item)
                                                        <option value="{{ $item->page_no }}"
                                                            @if ($data->child_page_no == $item->page_no) selected @endif>
                                                            {{ $item->responsibility }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>

                                            </fieldset>
                                        </div>
                                        <div class="col-4">
                                            <label for="name">Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="responsibility"
                                                    id="responsibility" value="{{ $data->responsibility }}"
                                                    placeholder="Name" required="">

                                            </fieldset>
                                        </div>
                                        <div class="col-2">
                                            <label for="name">Icon Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon_name" id="icon_name"
                                                    value="{{ $data->icon_name }}" placeholder="Icon Name">

                                            </fieldset>

                                        </div>


                                        <div class="col-8">
                                            <label for="name">URL</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="url" id="url"
                                                    placeholder="URL" value="{{ $data->url }}">
                                            </fieldset>
                                        </div>

                                        <div class="col-2">
                                            <label for="name">View on Navbar</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select" name="main_screen_view"
                                                    id="main_screen_view" style="width: 100% auto;">
                                                    <option value="">Select</option>
                                                    <option value="Y"
                                                        @if ($data->main_screen_view_ums == 'Y') selected @endif>Y</option>
                                                    <option value="N"
                                                        @if ($data->main_screen_view_ums == 'N') selected @endif>N</option>
                                                </select>
                                            </fieldset>
                                        </div>

                                        <div class="col-12">
                                            <input type="submit" class="btn btn-primary mr-1 mb-1" value="Submit">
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
                    // $("#sub_module_id2").empty();
                    $("#sub_module_id2").html(data.response.sub_module_dropdown);
                }
            });
        })
    </script>

@endsection
