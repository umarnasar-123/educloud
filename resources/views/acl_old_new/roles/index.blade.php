@extends('layout.main')
@section('title', 'Role')

@section('main')

    <style>
        #error_message {
            display: none;
        }

        thead tr {
            background: #00c282;
            color: #fff;
            font-weight: 600 !important;
            font-size: 16px;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .modal-content {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .modal h5 {
            color: #00c282;
            font-weight: 500;
            font-size: 18px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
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

            <div class="alert alert-danger" id="error_message">
                First Delete Role Rights.
            </div>

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <div>
                                    <div class="row">
                                        <div class="col-md-1 offset-11 text-right mb-2">
                                            <!-- Button to trigger the add role modal -->
                                            <button type="button" class="btn btn-clr" data-toggle="modal"
                                                data-target="#addRoleModal">
                                                Add Role
                                            </button>
                                        </div>
                                    </div>

                                    <table class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Name</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($roles as $role)
                                                <tr>
                                                    <td class="text-center">{{ $role->name }}</td>
                                                    <td class="text-center">
                                                        <!-- Button to trigger the edit role modal -->
                                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                                            data-target="#editRoleModal" data-role-id="{{ $role->id }}"
                                                            data-role-name="{{ $role->name }}">
                                                            Edit
                                                        </button>
                                                        <!-- Form for deleting a role -->
                                                        <form id="deleteRoleForm_{{ $role->id }}"
                                                            action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                            style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                        </form>

                                                        <!-- Button to redirect to the assign permissions page -->
                                                        <a href="{{ route('roles.permissions.assign', $role->id) }}"
                                                            class="btn btn-dark">Assign Rights</a>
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
        </div>
    </div>

    <!-- Add Role Modal -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" role="dialog" aria-labelledby="addRoleModalLabel"
        aria-hidden="true">
        <!-- Modal content here -->
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRoleModalLabel">Add Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Add role form -->
                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="role_name">Role Name</label>
                            <input type="text" class="form-control" id="role_name" name="name">
                        </div>
                        <button type="submit" class="btn btn-clr">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editRoleModal" tabindex="-1" role="dialog" aria-labelledby="editRoleModalLabel"
        aria-hidden="true">
        <!-- Modal content here -->
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRoleModalLabel">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Edit role form -->
                    <form id="editRoleForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="edit_role_name">Role Name</label>
                            <input type="text" class="form-control" id="edit_role_name" name="name">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
    {{-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script> --}}

    <script>
        // Handle the edit role modal
        $('#editRoleModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var roleId = button.data('role-id');
            var roleName = button.data('role-name');

            var modal = $(this);
            modal.find('.modal-title').text('Edit Role');
            modal.find('#edit_role_name').val(roleName);
            modal.find('#editRoleForm').attr('action', '{{ url('/') }}/roles/' + roleId);
        });

        // Handle the delete role action
        $('form[id^="deleteRoleForm_"]').submit(function(event) {
            event.preventDefault();
            if (confirm('Are you sure you want to delete this role?')) {
                var form = $(this);
                var url = form.attr('action');
                var method = form.attr('method');
                $.ajax({
                    url: url,
                    type: method,
                    data: form.serialize(),
                    success: function(response) {
                        if (response.error) {
                            $('#error_message').show();
                        } else {
                            window.location.href = '{{ route('roles.index') }}';
                            $('#error_message').hide();
                        }
                    }
                });
            }
        });
    </script>
@endsection
