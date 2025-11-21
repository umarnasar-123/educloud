@extends('layout.main')
@section('title','Missing Email List')

@section('main')
    <style>
        /* Style the tab */
        .tab {
            overflow: hidden;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 7px 15px;
            transition: 0.3s;
            font-size: 14px;
            margin-left:25px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #ffffff;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #000000;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #000000;
        }
        .tab button {
            color: #ffffff;
            background: #008000 !important;
        }

        /* Style the tab content */
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Missing Email List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Missing Email List</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success')}}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{$errors->first('email') }}
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data Export</h4>
                    <div class="tab">
                        <button class="tablinks btn btn-primary active2" onclick="openCity(event, 'missing_email')">Missing Emails</button>
                        <button class="tablinks btn btn-primary" onclick="openCity(event, 'all_emails')">All Emails</button>
                    </div>
                    <div id="missing_email" class="tabcontent">
                        <div class="table-responsive m-t-40">
<h2>Missing Emails</h2>
                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Official Email</th>
                                    <th>Designation</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Joining Date</th>
                                    <th>Update Here</th>
                                </tr>
                                </thead>
                                <tfoot>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Official Email</th>
                                    <th>Designation</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Joining Date</th>
                                    <th>Update Here</th>
                                </tr>
                                </tfoot>
                                <tbody>
                                @foreach($missing_email as $key => $val)
                                    <tr>
                                        <td>{{$val->emp_id}}</td>
                                        <td>{{$val->emp_name}}</td>
                                        <td>{{isset($val->official_email)?$val->official_email:'-'}}</td>
                                        <td>{{$val->designation}}</td>
                                        <td>{{$val->project}}</td>
                                        <td>{{$val->faculty}}</td>
                                        <td>{{isset($val->initial_joining_date)?date('d M Y',strtotime($val->initial_joining_date)):'-'}}</td>
                                        <td><a href="{{url('/missing/email/update'.'/'.$val->emp_id)}}" class="btn btn-primary">Update</a></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <div id="all_emails" class="tabcontent" style="display: none">
                        <div class="table-responsive m-t-40">
                            <h2>All Emails</h2>
                            <table id="example24"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Official Email</th>
                                    <th>Designation</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Joining Date</th>
                                    <th>Update Here</th>
                                </tr>
                                </thead>
                                <tfoot>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Official Email</th>
                                    <th>Designation</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Joining Date</th>
                                    <th>Update Here</th>
                                </tr>
                                </tfoot>
                                <tbody>
                                @foreach($all_emails_data as $key => $val)
                                    <tr>
                                        <td>{{$val->emp_id}}</td>
                                        <td>{{$val->emp_name}}</td>
                                        <td>{{isset($val->official_email)?$val->official_email:'-'}}</td>
                                        <td>{{$val->designation}}</td>
                                        <td>{{$val->project}}</td>
                                        <td>{{$val->faculty}}</td>
                                        <td>{{isset($val->initial_joining_date)?date('d M Y',strtotime($val->initial_joining_date)):'-'}}</td>
                                        <td><button class="btn btn-primary all-email" data-id="{{$val->emp_id}}" data-name="{{$val->emp_name}}" data-email="{{$val->official_email}}" > Update</button></td>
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




                <!-- sample modal content -->
                <div id="myModal" class="modal my-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel">Email Update</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="card" >
                                            <div class="card-body">
                                                <form class="form pt-3" method="post" action="{{route('email-form-post')}}">

                                                    @CSRF
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Emp ID</label>
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                                    </div>

                                                                    <input type="text" name="emp_id" readonly value="" id="myid" placeholder="Emp ID" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                                                    {{--                                        <input type="text" name="mobile"  pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}"  required class="form-control" placeholder="Mobile No">--}}
                                                                    <span class="validity"></span>
                                                                </div>
                                                            </div>
                                                            @if( $errors->first('emp_id') )
                                                                <div class="text-danger">
                                                                    {{ $errors->first('emp_id') }}
                                                                </div>
                                                            @endif


                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Name</label>
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                                    </div>
                                                                    <input type="text" name="name" id="emp_name" readonly value=""  required class="form-control" placeholder="Name">
                                                                    <span class="validity"></span>
                                                                </div>
                                                            </div>
                                                            @if( $errors->first('name') )
                                                                <div class="text-danger">
                                                                    {{ $errors->first('name') }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Email</label>
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                                    </div>
                                                                    <input type="email" required id="emp_email" name="email" class="form-control" placeholder="Email">
                                                                    <span class="validity"></span>
                                                                </div>
                                                                @if( $errors->first('email') )
                                                                    <div class="text-danger">
                                                                        {{ $errors->first('email') }}
                                                                    </div>
                                                                @endif
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-success mr-2">Submit</button>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>

@endsection

@section('script')
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(function () {

            // responsive table
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('#example24').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });



            function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active2", "");
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }



            $(".all-email").click(function () {
                var id = $(this).attr('data-id');
                var name = $(this).attr('data-name');
                var email = $(this).attr('data-email');

                $(".my-modal").modal("show");
                $("#myid").val(id);
                $("#emp_name").val(name);
                $("#emp_email").val(email);

            });


    </script>
                        @if (isset($_GET['all_emails']))
                            <script>
                                $(document).ready(function() {

                                    $('.tablinks').removeClass('active2');
                                    $('.missing_email').addClass('active');
                                    $('#all_emails').css("display", "block");
                                    $('#missing_email').css("display", "none");
                                });
                            </script>
    @endif
@endsection

