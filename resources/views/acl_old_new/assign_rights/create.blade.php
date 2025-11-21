@extends('layout.main')
@section('title','Assign Rights to Role')

@section('main')
    <!-- Other head elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
     .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }
        .profiledata {
            /* display: none; */
        }

        input[type="checkbox"] {
        width: 18px;
        height: 18px;
        }
        .role_name {
        display: flex;
        align-items: center;
        gap: 8px;
        }

        .role_name h2 {
            margin: 0px !important;
        }
</style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles d-none">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Rights</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('roles.index')}}">Role</a>
                    </li>
                    <li class="breadcrumb-item active">Assign Rights</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row">
           
            <div class="col-md-4 role_name mb-3">
                <span style="font-weight: 600;color: #2370c2">Role Name:</span> <h2 style="color: #2370c2">{{ $role->name }}</h2>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{route('roles.index')}}">Role</a>
                        </li>
                        <li class="breadcrumb-item active">Assign Rights</li>
                    </ol>
                </div>
            </div>
        </div>
      
        <h4 class="heading-blue pb-3" style="margin-top:-10px; font-weight: bold ;color:#2370c2;">
            <i class="fa fa-legal" style="margin-top: 6px; font-size: 1em;"></i>
            Assign Rights
        </h4>
        <h6 class="pt-3" style="text-align:justify;color:maroon;margin-top:-5px;">
            This page is an administrative control page where administrator can grant different types of rights to
            selected Role.<br><br>
        </h6>
        <div class="col-12 profiledata">
            <div class="row">

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-content">
                                <div class="card-header">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                            aria-hidden="true"></span></span>
                                    <h5 class="t-Region-title" style="font-weight: 500;">Rights already assigned to Role</h5>
                                </div>
                                <div class="card-body">
                                    <div class="col-lg-12">
                                        {{-- {{route('assign.rights.to.user.store')}} --}}
                                        <form>
                                            <input type="hidden" name="role_id" id="role_id" value="{{ $role->id }}">
                                            <div class="col-md-3 offset-9">
                                                <a href="#" class="btn-xs btn btn-danger pull-right" id="delete-selected">Delete</a>
                                                <button class="btn-xs btn btn-success pull-right" id="submitButton">Apply Changes</button>
                                            </div>
                                           
                                            <table class="table table-bordered " style="width: 100%;margin-top: 11px;">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th><input type="checkbox" id="checkedAll"></th>
                                                    <th>Right</th>
                                                    <th>Role</th>
                                                    <th>Insert</th>
                                                    <th>Update</th>
                                                    <th>Delete</th>
                                                </tr>
                                                </thead>
                                                @php
                                                $userprofile = session()->get('userinfo');
                                               
                                                    if ($role->id) {

                                                    $register_already_list=DB::select("select 
                                                    ROWIDTOCHAR(rowid) as row_id,
                                                    emp_id,
                                                    entry_user,
                                                    (select responsibility from all_rights where page_no=a.page_no) responsibility,
                                                    page_no,
                                                    view_right,
                                                    insert_right,
                                                    update_right,
                                                    delete_right,
                                                    role_id,
                                                    (select name from aclon_roles where id=a.role_id) role_name
                                                    from aclon_role_rights a
                                                    where role_id='".$role->id."'
                                                    order by page_no");

                                                    } else {
                                                        $register_already_list=[];
                                                    }
                                                    
                                                @endphp
                                                <tbody class="already_assign_tbody">
                                                    @forelse ($register_already_list as $item)
                                                    <input type="hidden" name="page_no[]" class="pagenocheckbox" value="{{ $item->page_no }}">
                                                    <tr>
                                                    <td><input type="checkbox" class="delete-checkbox checkSingle" value="{{ $item->page_no }}"></td>
                                                    <td style="font-weight:400;">{{ $item->responsibility }}</td>
                                                    <td>{{ $item->role_name }}</td>
                                                    <td><input type="checkbox" class="insertcheckbox" name="insert_right[]" @if($item->insert_right=='Y') checked @endif value="Y"></td>
                                                    <td><input type="checkbox" class="updatecheckbox" name="update_right[]" @if($item->update_right=='Y') checked @endif value="Y"></td>
                                                    <td><input type="checkbox" class="deletecheckbox" name="delete_right[]" @if($item->delete_right=='Y') checked @endif value="Y"></td>
                                                    </tr>
                                                    @empty
                                                        
                                                    @endforelse

                                                
                                            </table>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="col-lg-6 ">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-header">
                                <span class="t-Region-headerIcon"><span class="t-Icon "  aria-hidden="true"></span></span>
                                <h5 class="t-Region-title" style="font-weight: 500;">Rights not yet assigned to Role</h5>
                            </div>
                            <div class="card-body">
                                    <div class="col-sm-12 ib-ACL-modules">
                                        <div class="col-6">
                                            <label for="name">Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                @php
                                                    $module_list=DB::select("select responsibility,module_id from all_Rights
                                                    where child_page_no is null and module_id is not null
                                                    order by module_id");
                                                @endphp
                                                <select class="form-control form-select select2" name="module_id" id="module_id" required style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @forelse ($module_list as $item)
                                                    <option value="{{ $item->module_id }}">{{ $item->responsibility }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                                
                                            </fieldset>

                                        </div>
                                        <div class="col-6">
                                            <label for="name">Sub Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="sub_module_id"
                                                        id="sub_module_id" required style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>

                                                </select>
                                                
                                            </fieldset>

                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <table class="table table-bordered ">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th style="width:100% auto">Add Right</th>
                                                {{-- <th style="width:100% auto">End Date</th> --}}
                                                <th style="width:100% auto">Responsibility</th>
                                            </tr>
                                            </thead>
                                            <tbody id="permission_tbody">

                                            </tbody>
                                        </table>
                                    </div>

                            </div>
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

@if (isset($show_all_view))
@if ($show_all_view == true)
    <script>
        $('.profiledata').show();
    </script>
@endif
@endif

    <script>
       $("#module_id").change(function(e) {
            e.preventDefault();
           
            var module_id=$(this).val();
            $.ajax({
                url: "{{ url('/acl/oldnew/assign-rights-to-role/create/getdata') }}",
                method: "GET",
                data: {
                    'module_id': module_id,
                },
                success: function(data) {
                    $("#sub_module_id").html(data.response.sub_module_dropdown);
                    $("#permission_tbody").empty();
                   
                }
            });
        })


        $("#sub_module_id").change(function(e) {
            e.preventDefault();
           
            var page_no=$(this).val();
            var role_id=$('#role_id').val();

            $.ajax({
                url: "{{ url('/acl/oldnew/assign-rights-to-role/create/getdata/forpermisson') }}",
                method: "GET",
                data: {
                    'page_no': page_no,
                    'role_id': role_id,
                },
                success: function(data) {
                    $("#permission_tbody").html(data.response.permission_dropdown);
                   
                }
            });
        })


        

        $(document).on('click', '.assignpermission', function () {
            var role_id=$(this).attr('data-role_id');
                var page_no=$(this).attr('data-pageno');
                var button = $(this);
                var row = button.closest('tr');
                $.ajax({
                    url: "{{ url('/acl/oldnew/assign-rights-to-role/store') }}",
                    type: "GET",
                    data: {
                    'page_no': page_no,
                    'role_id': role_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            // Slide up and remove the row
                            row.slideUp('slow', function() {
                                row.remove();
                                
                                // Append the item row to the table body
                                $('.already_assign_tbody').empty();
                                $('.already_assign_tbody').append(response.itemRow);

                                // Show toastr success message
                                toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                                }
                                toastr.success('Added successfully.');
                            });
                        }
                        if (response.error) {
                            toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                            }
                            toastr.error('Page number not provided. Please provide a valid page number before assigning rights.');
                        }
                    }
                });
        });


        $('#delete-selected').click(function() {
            var role_id=$('#role_id').val();
    var selectedItems = [];
    $('.delete-checkbox:checked').each(function() {
        selectedItems.push($(this).val());
    });
    // Perform AJAX request to delete the selected items
    $.ajax({
        url: "{{ url('/acl/oldnew/assign-rights-to-role/delete') }}",
        type: "GET",
        data: {
        'selectedItems': selectedItems,
        'role_id': role_id,
        },
        success: function(response) {
            if (response.success) {
                // Perform any necessary actions on success
                // (e.g., remove the deleted items from the UI)
                toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                            }
                toastr.error('Deleted Successfully.');
                $('.delete-checkbox:checked').closest('tr').remove();
                $('#sub_module_id').empty();
                $('#sub_module_id').append('<option value="">Select Sub Module</option>');
                $('#module_id').empty();
                $('#module_id').html(response.module_list);
                // $('#module_id').append('<option value="" selected>Select Module</option>');
                $('#permission_tbody').empty();
            }
            if (response.error) {
                toastr.options = {
                "showDuration": "300",
                "hideDuration": "6000",
                "timeOut": "9000",
                }
                toastr.error('Page number not provided. Please provide a valid page number before delete rights.');
            }
        }
    });
});



$(document).ready(function() {
    $("#checkedAll").change(function() {
        if (this.checked) {
            $(".checkSingle").each(function() {
                this.checked=true;
            });
        } else {
            $(".checkSingle").each(function() {
                this.checked=false;
            });
        }
    });

    $(".checkSingle").click(function () {
        if ($(this).is(":checked")) {
            var isAllChecked = 0;

            $(".checkSingle").each(function() {
                if (!this.checked)
                    isAllChecked = 1;
            });

            if (isAllChecked == 0) {
                $("#checkedAll").prop("checked", true);
            }     
        }
        else {
            $("#checkedAll").prop("checked", false);
        }
    });
});
    </script>

<script>
    $(document).ready(function() {
        $('#submitButton').on('click', function(e) {
            e.preventDefault(); // Prevent the default form submission

            var role_id=$('#role_id').val();

            var insertitem = [];
            $('.insertcheckbox').each(function() {
            if ($(this).is(':checked')) {
                insertitem.push($(this).val());
            } else {
                insertitem.push('null');
            }
            });

            var updateitem = [];
            $('.updatecheckbox').each(function() {
            if ($(this).is(':checked')) {
                updateitem.push($(this).val());
            } else {
                updateitem.push('null');
            }
            });

            var deleteitem = [];
            $('.deletecheckbox').each(function() {
            if ($(this).is(':checked')) {
                deleteitem.push($(this).val());
            } else {
                deleteitem.push('null');
            }
            });
           
            var pagenoitem = [];
            $('.pagenocheckbox').each(function() {
                pagenoitem.push($(this).val());
            });
            
            $.ajax({
                url: "{{ url('/acl/oldnew/assign-rights-to-role/update-checkboxes') }}",
                type: "GET",
                data: {
                'insertitem': insertitem,
                'updateitem': updateitem,
                'deleteitem': deleteitem,
                'pagenoitem': pagenoitem,
                'role_id': role_id,
                },
                success: function(response) {
                    if (response.success) {
                // Perform any necessary actions on success
                // (e.g., remove the deleted items from the UI)
                toastr.options = {
                            "showDuration": "300",
                            "hideDuration": "6000",
                            "timeOut": "9000",
                            }
                toastr.success('Updated Successfully.');
            }
            if (response.error) {
                toastr.options = {
                "showDuration": "300",
                "hideDuration": "6000",
                "timeOut": "9000",
                }
                toastr.error('Page number not provided. Please provide a valid page number before Update rights.');
            }
                }
            });
        });
    });
    </script>
    
@endsection
