@extends('layout.main')
@section('title','Assign Role Create')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Role Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('acl-assign-role-list')}}">Assign Role List</a></li>
                    <li class="breadcrumb-item active">ACL Role Create</li>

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
                            <form class="form" method="POST" action="{{route('assign.role.store')}}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <fieldset class="form-label-group form-group position-relative has-icon-left">
                                                <label for="branch_id">Employee</label>
                                                <i data-feather="slack"></i>
                                                <select class="form-select select2" id="emp_id" name="emp_id"  required>
                                                    <option value="">Select Employee</option>
                                                    @foreach($employees as $key => $employee )
                                                        <option value="{{$employee->emp_id}}">{{$employee->emp_name}}</option>
                                                    @endforeach
                                                    @if ($errors->has('branch_id'))
                                                        <div class="alert alert-danger" role="branch_id">
                                                            <h4 class="alert-heading">{{ $errors->first('branch_id') }}</h4>
                                                        </div>
                                                    @endif
                                                </select>
                                            </fieldset>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class='form-group'>
                                            <h2>Roles</h2>
                                        </div>
                                       <div class="row">
                                           @foreach ($roles as $role)
                                               <div class="col-lg-3">

                                                   <div class="vs-checkbox-con vs-checkbox-primary">
                                                       <input type="checkbox" name="roles[]"
                                                              value={{$role->id}} class="roles"
                                                              onchange="checkPermission(this);" id="{{$role->id}}">
                                                       <span class="vs-checkbox">
                                            <span class="vs-checkbox--check">
                                              <i class="vs-icon feather icon-check"></i>
                                            </span>
                                          </span>
                                                       <span class="">{{ucfirst($role->name)}}</span>
                                                   </div>

                                                   <hr>
                                               </div>
                                           @endforeach
                                       </div>
                                    </div>
                                    <div class="row">
                                        <div class='form-group'>
                                            <h2>Permissions</h2>
                                        </div>
                                        <div class="row" id="RolePermission">
                                            @foreach ($permissions as $permission)
                                                <div class="col-md-3">
                                                    <div class="col">
                                                        <div class="vs-checkbox-con vs-checkbox-primary">
                                                            <input type="checkbox" name="permissions[]"
                                                                   value={{$permission->id}}>
                                                            <span class="vs-checkbox">
                                                                  <span class="vs-checkbox--check">
                                                                    <i class="vs-icon feather icon-check"></i>
                                                                  </span>
                                                                </span>
                                                            <span class="">{{ucfirst($permission->name)}}</span>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row">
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
    {{-- Page js files --}}
<script>

$(document).on('click','#btndetailModel', function() {

    $.ajax({
        url: "/user/"+$(this).data("value"),
        type:"GET",

        success:function(response){
            $('#detailModelTitle').append('<h4 align="center">User Details</h4>');
            $('#detailModelBody').append('<h5> <span class="badge badge-primary">Name</span> : '+ response[0].name+'<hr><span class="badge badge-primary">Email </span> :  '+ response[0].email+'</span><hr><span class="badge badge-primary">Created At </span> : '+ response[0].created_at+'</span><hr><span class="badge badge-primary">Updated At  </span> :  '+ response[0].updated_at+'</span></h5>');
            var card_accordion ='<div class="accordion" id="accordionExample" data-toggle-hover="true">';
            card_accordion += '<div class="collapse-margin">';
            card_accordion += ' <div class="card-header collapsed" id="headingOne" data-toggle="collapse" role="button" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">';
            card_accordion += ' <span class="lead collapse-title collapsed">';
            card_accordion += ' Roles';
            card_accordion += ' </span>';
            card_accordion += ' </div>';
            card_accordion += ' <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample" style="">';
            card_accordion += '<div class="card-body">';
            card_accordion += '<ul class="list-group">';
            for (let i = 0; i < response[0].roles.length; i++) {
                let role_name = response[0].roles[i].name;

                card_accordion += ' <li class="list-group-item" > <span class="badge badge-success">'+ role_name.toUpperCase()+'</span></li></hr>';


            }
            card_accordion += '</ul>';
            card_accordion += '</div>';
            card_accordion += '</div>';
            card_accordion += '</div>';
            card_accordion += '</div>';

            $('#detailModelBody').append(card_accordion);
        },
    });



});

$('#detailModel').on('hidden.bs.modal', function () {
    $('#detailModelTitle').empty();
    $('#detailModelBody').empty();


});

// Listen for click on toggle checkbox
function checkPermission(obj){
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    var id =$(obj).attr('id');
    var roles = [];
    $(".roles").each(function(){
        // Test if the checked element is empty
        if($(this).prop("checked") == true){
            roles.push($(this).attr('id'));
        }
    });
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type:'POST',
        url:'/assign/role/getRolePermission',
        data: {_token: CSRF_TOKEN, roleId:roles},
        success:function(data) {
            $("#RolePermission").html(data.html);
        }
    });


}


</script>
@endsection

