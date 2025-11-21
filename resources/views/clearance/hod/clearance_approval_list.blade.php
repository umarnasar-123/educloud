@extends('layout.main')
@section('title','Clearance List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Clearance List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Clearance List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4 class="card-title">Clearance List</h4>
                <div>
                    <a href="{{ route('clearance.hod.cleared') }}?status=c" class="btn btn-light border-success mx-2">Cleared Clearance</a>
                    <a href="{{ route('clearance.hod.cleared') }}?status=nc" class="btn btn-light border-danger">Not Cleared Clearance</a>

                </div>
            </div>
            <div class="table-responsive m-t-40">
                <table id="resign-table" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Level 1</th>
                            <th>Level 1 Approved Date</th>
                            <th>Level 2</th>
                            <th>Level 2 Approved Date</th>
                            <th>Level 3</th>
                            <th>Level 3 Approved Date</th>
                            <th>Level 4</th>
                            <th>Level 4 Approved Date</th>
                            <th>Level 5</th>
                            <th>Level 5 Approved Date</th>
                            <th>Level 6</th>
                            <th>Level 6 Approved Date</th>
                            <th>Level 7</th>
                            <th>Level 7 Approved Date</th>
                            <th>Level 8</th>
                            <th>Level 8 Approved Date</th>
                            <th>Level 9</th>
                            <th>Level 9 Approved Date</th>
                            <th>Level 10</th>
                            <th>Level 10 Approved Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                   @if(count($clearance_levels) > 0)

                        @foreach($clearance_levels as $val)

                            @php
                                 $hr_level_controller = new \App\Http\Services\ClearanceService();
                                    $level_1_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,1);
                                    $level_2_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,2);
                                    $level_3_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,3);
                                    $level_4_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,4);
                                    $level_5_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,5);
                                    $level_6_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,6);
                                    $level_7_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,7);
                                    $level_8_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,8);
                                    $level_9_auth   = $hr_level_controller->getLevelsAuth($val->emp_id,9);
                                    $level_10_auth  = $hr_level_controller->getLevelsAuth($val->emp_id,10);
                            @endphp

                            <tr title="{{$val->id}}">
                                <td>{{$loop->iteration}}</td>
                                <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                <td>
                                    @if($val->level_no == 1 && $val->level_id == auth()->id() && $level_1_auth != "NA")
                                        @if ($level_1_auth == "Fatima") HR @else {{isset($level_1_auth) ? $level_1_auth : '-'}} @endif <br>

                                            @if($val->level1 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level1 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level1_approval_date))}})
                                            @elseif($val->level1 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 1 && $val->level_id == auth()->id() && $level_1_auth != "NA")
                                    @if(!empty($val->level1_approval_date)) {{\Carbon\Carbon::parse($val->level1_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 2 && $val->level_id == auth()->id() && $level_2_auth != "NA")
                                        @if($level_2_auth == "Fatima") HR @else {{isset($level_2_auth) ? $level_2_auth : '-'}} @endif <br>

                                            @if($val->level2 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level2 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level2_approval_date))}})
                                            @elseif($val->level2 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 2 && $val->level_id == auth()->id() && $level_2_auth != "NA")
                                    @if(!empty($val->level2_approval_date)) {{\Carbon\Carbon::parse($val->level2_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 3 && $val->level_id == auth()->id() && $level_3_auth != "NA")
                                        @if($level_3_auth == "Fatima") HR @else {{isset($level_3_auth) ? $level_3_auth : '-'}} @endif <br>
                                            @if($val->level3 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level3 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level3_approval_date))}})
                                            @elseif($val->level3 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 3 && $val->level_id == auth()->id() && $level_3_auth != "NA")

                                        @if(!empty($val->level3_approval_date)) {{\Carbon\Carbon::parse($val->level3_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 4 && $val->level_id == auth()->id() && $level_4_auth != "NA")
                                        @if($level_4_auth == "Fatima") HR @else {{isset($level_4_auth) ? $level_4_auth : '-'}} @endif <br>

                                            @if($val->level4 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level4 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level4_approval_date))}})
                                            @elseif($val->level4 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 4 && $val->level_id == auth()->id() && $level_4_auth != "NA")
                                    @if(!empty($val->level4_approval_date)) {{\Carbon\Carbon::parse($val->level4_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 5 && $val->level_id == auth()->id() && $level_5_auth != "NA")
                                        @if($level_5_auth == "Fatima") HR @else {{isset($level_5_auth) ? $level_5_auth : '-'}} @endif <br>

                                            @if($val->level5 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level5 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level5_approval_date))}})
                                            @elseif($val->level5 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 5 && $val->level_id == auth()->id() && $level_5_auth != "NA")
                                    @if(!empty($val->level5_approval_date)) {{\Carbon\Carbon::parse($val->level5_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>


                                <td>
                                    @if($val->level_no == 6 && $val->level_id == auth()->id() && $level_6_auth != "NA")
                                        @if ($level_6_auth == "Fatima") HR @else {{isset($level_6_auth) ? $level_6_auth : '-'}} @endif <br>

                                            @if($val->level6 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level6 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level6_approval_date))}})
                                            @elseif($val->level6 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 6 && $val->level_id == auth()->id() && $level_6_auth != "NA")
                                    @if(!empty($val->level6_approval_date)) {{\Carbon\Carbon::parse($val->level6_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 7 && $val->level_id == auth()->id() && $level_7_auth != "NA")
                                        @if($level_7_auth == "Fatima") HR @else {{isset($level_7_auth) ? $level_7_auth : '-'}} @endif <br>

                                            @if($val->level7 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level7 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level7_approval_date))}})
                                            @elseif($val->level7 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 7 && $val->level_id == auth()->id() && $level_7_auth != "NA")
                                    @if(!empty($val->level7_approval_date)) {{\Carbon\Carbon::parse($val->level7_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 8 && $val->level_id == auth()->id() && $level_8_auth != "NA")
                                        @if($level_8_auth == "Fatima") HR @else {{isset($level_8_auth) ? $level_8_auth : '-'}} @endif <br>
                                            @if($val->level8 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level8 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level8_approval_date))}})
                                            @elseif($val->level8 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 8 && $val->level_id == auth()->id() &&  $level_8_auth != "NA")
                                    @if(!empty($val->level8_approval_date)) {{\Carbon\Carbon::parse($val->level8_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 9 && $val->level_id == auth()->id() && $level_9_auth != "NA")
                                        @if($level_9_auth == "Fatima") HR @else {{isset($level_9_auth) ? $level_9_auth : '-'}} @endif <br>

                                            @if($val->level9 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level9 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level9_approval_date))}})
                                            @elseif($val->level9 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 9 && $val->level_id == auth()->id() && $level_9_auth != "NA")
                                    @if(!empty($val->level9_approval_date)) {{\Carbon\Carbon::parse($val->level9_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    @if($val->level_no == 10 && $val->level_id == auth()->id() && $level_10_auth != "NA")
                                        @if($level_10_auth == "Fatima") HR @else {{isset($level_10_auth) ? $level_10_auth : '-'}} @endif <br>

                                            @if($val->level10 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level10 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{date('d-M-Y',strtotime($val->level10_approval_date))}})
                                            @elseif($val->level10 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>
                                    @if($val->level_no == 10 && $val->level_id == auth()->id() && $level_10_auth != "NA")
                                    @if(!empty($val->level10_approval_date)) {{\Carbon\Carbon::parse($val->level10_approval_date)->format('d-M-y')}}  @else {{'-'}} @endif
                                    @endif
                                </td>

                                <td>
                                    <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-id="{{$val->id}}">Action</button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="resign-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"  aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{route('clearance.hod.status')}}" id="clearance-form" method="POST">
                @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Clearance Approval Form</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_name" class="control-label">Emp Name:</label>
                                    <input type="text" name="emp_name"  id="emp_name" readonly class="form-control emp_name" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="father_name" class="control-label">Emp Father Name:</label>
                                    <input type="text" name="father_name"  id="father_name" readonly class="form-control father_name" />
                                </div>
                            </div>
                        </div>

                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_no" class="control-label">Emp No:</label>
                                    <input type="text" name="emp_no"  id="emp_no" readonly class="form-control emp_no" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_designation" class="control-label">Designation:</label>
                                    <input type="text" name="emp_designation"  id="emp_designation" readonly class="form-control emp_designation" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_dept" class="control-label">Department:</label>
                                    <input type="text" name="emp_dept"  id="emp_dept" readonly class="form-control emp_dept" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_mobile" class="control-label">Mobile:</label>
                                    <input type="text" name="emp_mobile"  id="emp_mobile" readonly class="form-control emp_mobile" />
                                </div>
                            </div>
                        </div>

                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_address" class="control-label">Address:</label>
                                    <input type="text" name="emp_address"  id="emp_address" readonly class="form-control emp_address" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emp_faculty" class="control-label">Faculty:</label>
                                    <input type="text" name="emp_faculty"  id="emp_faculty" readonly class="form-control emp_faculty" />
                                </div>
                            </div>
                        </div>
                            <div class="form-group">
                                <label for="emp_address" class="control-label">Status:</label>
                                <select name="status" id="clearance-status" class="form-control">
                                    <option value="" selected>Select Option</option>
                                    <option value="A">Cleared</option>
                                    <option value="R">Not Cleared</option>
                                </select>
                                <div class="alert alert-danger d-none" id="status_error">  </div>
                            </div>

                            <div class="form-group">
                                <label for="emp_remarks" class="control-label">Remarks:(Optional)</label>
                                <textarea rows="4" maxlength="500" required name="emp_remarks" class="emp_remarks form-control"></textarea>
                                <span class="txt-limit"  style=" float: right;">Characters 500</span>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="cl_id" name="cl_id"/>
                            <input type="hidden" id="emp_id" name="emp_id"/>
                            <input type="hidden" id="level_id" name="level_id" value="{{auth()->id()}}"/>
                            <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                            <button id="submit-resign" type="submit" class="btn waves-effect waves-light btn-success">Save&nbsp; <i class="fa fa-check"></i></button>
                        </div>
            </div>
        </form>
        </div>
    </div>
    <!-- Modal -->
@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script>

        $(document).ready(function () {

            $('#resign-table').DataTable({
                responsive: true
            });

            $('.emp_remarks').on('keyup',function(e){

                let _this = $(this),
                    typeLength = _this.val().length,
                    maxLen = 500,
                    AmountLeft = maxLen - typeLength;;
                    $('.txt-limit').html('Characters '+AmountLeft);
                if(typeLength >= maxLen)   $('.txt-limit').css('color','red'); else  $('.txt-limit').css('color','#333')



            });

            $(document).on('click','.btn-action', function (e) {

                e.preventDefault();

                let id = $(this).data('id'),
                    hod_id = '{{auth()->id()}}';
                $.ajax({

                    method : "POST",
                    url : "{{route('clearance.hod.update')}}",
                    data : {  'id' : id ,'_token' : '{{csrf_token()}}' },
                    success : function(response){

                        $('#resign-modal').modal('show');
                       let data = response.data;
                       $('#cl_id').val(id)
                       $('#emp_id').val(data.employee.emp_id)
                       $('#emp_faculty').val(data.faculities.faculty)
                       $('#emp_dept').val(data.departments.department_name)
                       $('#emp_name').val(data.employee.emp_name)
                       $('#father_name').val(data.employee.father_name)
                       $('#emp_no').val(data.employee.emp_id)
                       $('#emp_designation').val(data.designation.designation)
                       $('#emp_mobile').val(data.employee.cell_no)
                       $('#emp_address').val(data.employee.permanent_address)
                    }
                });

            });

            $(document).on('click','#submit-resign', function (e) {

                e.preventDefault();
                let status = $('#clearance-status').val();

                if(status == ''){

                    $('#status_error').text('Please select clearance option status');
                    $('#status_error').removeClass('d-none');

                }else{

                    $('#status_error').addClass('d-none');
                    $('#clearance-form').submit();
                }

            });


        });

    </script>

@endsection
