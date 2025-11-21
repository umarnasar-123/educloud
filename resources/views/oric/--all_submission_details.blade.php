@extends('layout.main')
@section('title','Submission List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Submission List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    {{--                    <li class="breadcrumb-item active">HR Blood Group List</li>--}}
                    {{--                    <a href="{{route('hr-settings-add-blood-grp')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Blood Group</a>--}}

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Submission List</h4>
            <h6 class="card-subtitle">Data table example</h6>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Faculty</th>
                        <th>project</th>
                        <th>Research Type</th>
                        <th>Publication/Project/Conference</th>
                        <th>Venue Name</th>
                        <th>Journal Name</th>
                        <th>Fund Req</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Summary</th>

                        <th>Sub Committee Remarks</th>
                        <th>Sub Committee Action</th>
                        <th>HURC Committee Remarks</th>
                        <th>HURC Committee Approval</th>
                        <th>HURC Committee Action</th>
                        <th>Files</th>
                        <th>Created At</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($all_summary_details as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->emp_id}}</td>
                            <td>{{$val->emp_name}}</td>
                            <td>{{$val->emp_desg}}</td>
                            <td>{{$val->emp_dept}}</td>
                            <td>{{$val->faculty}}</td>
                            <td>{{$val->project}}</td>
                            <td>{{$val->research_type}}</td>
                            <td>{{$val->title}}</td>
                            <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                            <td>{{$val->journal_name}}</td>
                            <td>{{$val->fund_req}}</td>
                            <td>

                                {{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}
{{--                                {{date('d M Y',strtotime(explode(' ',$val->start_date)[0]))}}--}}
                            </td>
                            <td>{{date('d M Y',strtotime(explode(' ',$val->end_date)[0]))}}</td>
                            <td>{{$val->summary}}</td>
                            <td>venue</td>
                            <td>{{isset($val->sub_committee_remarks)?$val->sub_committee_remarks:'N/A'}}</td>
                            <td> <button class="btn btn-sm btn-info" id="comments" onclick="openModal({{$val->id}})"  data-toggle="modal" data-target="#myModal" >Sub Committee Comments</button></td>
                            <td>

                                {{isset($val->main_committee_remarks)?$val->main_committee_remarks:'N/A'}}

                            </td>
                            <td>

                                @if($val->main_committee_approval=='P')
                                    <div class=" label label-table label-warning">Pending</div>
                                @elseif($val->main_committee_approval=='approve')
                                    <div class=" label label-table label-success">Approved</div>
                                @else
                                    <div class=" label label-table label-danger">Rejected</div>
                                @endif
                            </td>
                            <td><button class="btn btn-sm btn-info" id="main_comments" onclick="openModalMain({{$val->id}})"  data-toggle="modal" data-target="#myModal" >Main Committee Comments</button></td>
                            <td> <?php
                                if($val->file_path!=null){
                                $file_name = json_decode($val->file_path);
                                ?>
                                @foreach($file_name as $key => $name)

                                    <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                       target="_blank">{{$name}}</a><br>
                                @endforeach
                                <?php
                                }else{

                                    echo '-';
                                }
                                ?></td>

                            <td>{{date('d M Y',strtotime(explode(' ',$val->created_at)[0])) }}</td>



                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <!-- Sub Committee sample modal content -->
        <div id="responsive-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
             aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Sub Committee Remarks  </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <form method="post" action="{{route('oric-sub-committee-remarks-post')}}" >
                            @csrf
                            <input type="hidden" name="id" id="id">
                            <div class="form-group">
                                <label for="recipient-name" class="control-label">Select Approval:</label>


                                <select class="form-control custom-select" name="sub_committee_approval"
                                        data-placeholder="Choose a Category" tabindex="1">
                                    <option value="approve">Approve</option>
                                    <option value="reject">Reject</option>
                                </select>
                            </div>



                                <div class="col-md-12">
                                    <label for="wfirstName2">Sub Committee Remarks: </label>
                                    <textarea id="mymce"  name="sub_committee_area" ></textarea>

                                    </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                <button type="submit"  class="btn btn-danger waves-effect waves-light" >Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- main Committee sample modal content -->
        <div id="responsive-modal-main" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
             aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Main Committee Remarks </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <form method="post" action="{{route('oric-main-committee-remarks-post')}}" >
                            @csrf
                            <input type="hidden" name="id" id="id_main">
                            <div class="form-group">
                                <label for="recipient-name" class="control-label">Select Approval:</label>
                                <select class="form-control custom-select" name="main_committee_approval"
                                        data-placeholder="Choose a Category" tabindex="1">
                                    <option value="approve">Approve</option>
                                    <option value="reject">Reject</option>
                                </select>
                            </div>



                            <div class="col-md-12">
                                <label for="wfirstName2">Remarks: </label>
                                <textarea id="mymce-main"  name="main_committee_area" ></textarea>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                <button type="submit"  class="btn btn-danger waves-effect waves-light" >Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script> $('#myTable').DataTable({
            responsive: true
        });



        function openModal($id) {
            // alert("The paragraph was clicked."+$id);

            $('#id').val($id);
            $('#responsive-modal').modal('show');
        }


        function openModalMain($id) {

            $('#id_main').val($id);
            $('#responsive-modal-main').modal('show');
        }

        $(document).ready(function() {

            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }


            if ($("#mymce-main").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce-main",
                    theme: "modern",
                    height: 200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>



@endsection
