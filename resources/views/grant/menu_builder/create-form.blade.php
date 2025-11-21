@extends('layout.main')
@section('title','Menu Builder Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Menu Builder Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('menu-builder-list')}}">Menu Builder</a></li>
                    <li class="breadcrumb-item active">Menu Builder Create</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form" method="POST" action="{{route('menu.builder.store')}}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="name">Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="module_id"
                                                        id="module_id" style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @foreach($modules as $key => $module)
                                                        <option
                                                            value="{{$module->page_no}}">{{$module->responsibility}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('module_id'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('module_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>
                                        <div class="col-6">
                                            <label for="name">Sub Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="sub_module_id"
                                                        id="sub_module_id" style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>

                                                </select>
                                                @if ($errors->has('sub_module_id'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('sub_module_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Name</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="name" id="name" placeholder="Name" required="">
                                                @if ($errors->has('name'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Slug</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="slug" id="slug" placeholder="Slug" required>
                                                @if ($errors->has('slug'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('slug') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Class</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="class" id="class" placeholder="Class">
                                                @if ($errors->has('class'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('class') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Icon</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="icon" id="icon" placeholder="Icon">
                                                @if ($errors->has('icon'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('icon') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>


                                        <div class="col-6">
                                            <label for="name">URL <span style="color: #333f4f;">(do not add domain name) /example/list</span></label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="text" class="form-control" name="url" id="url" placeholder="URL" required>
                                                @if ($errors->has('url'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('url') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Menu Order</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="number" class="form-control" name="menu_order" id="menu_order" placeholder="Menu Order" required>
                                                @if ($errors->has('menu_order'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('menu_order') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>

                                        <div class="col-3">
                                            <label for="name">Is Menu</label>
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <input type="radio" class="" name="is_menu" id="is_menu" value="Y" required>
                                                <label for="html">Menu</label><br>
                                                <input type="radio" class="" name="is_menu" id="is_menu" value="N" required>
                                                <label for="html">Button</label><br>
                                                @if ($errors->has('menu_order'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('menu_order') }}</h4>
                                                    </div>
                                                @endif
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
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).on('change', '#module_id', function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            console.log($(this).val())
            var moduleId = $(this).val();
            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getModule',
                data: {_token: CSRF_TOKEN, moduleId: moduleId},
                success: function (data) {
                    $("#sub_module_id").html(data.html);
                }
            });
        });

        $(document).on('change', '#sub_module_id', function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            console.log($(this).val())
            var sub_module_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getSubModule',
                data: {_token: CSRF_TOKEN, sub_module_id: sub_module_id},
                success: function (data) {
                    $("#ACLTable").html(data.html);
                }
            });
        });

        function assignPermissionsToUser($obj) {
            console.log($obj.dataset.id);
        }
    </script>
@endsection
