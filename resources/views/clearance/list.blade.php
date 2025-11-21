@extends('layout.main')
@section('title','Leaves Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Clearance Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Clearance Listing</li>
                </ol>
                @if(!auth()->user()->clearance_status)
                <a href="{{ route('clearance-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Exit Interview Clearance</a>
                @else
                <a href="javascript:void(0);" id="already-apply" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Exit Interview Clearance</a>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="card">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="clearance-list-table"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Emp ID</th>
                                <th>Emp Name</th>
                                <th>Father Name</th>
                                <th>Submitted Date</th>
                                <th>Level 1</th>
                                <th>Level 2</th>
                                <th>Level 3</th>
                                <th>Level 4</th>
                                <th>Level 5</th>
                                <th>Level 6</th>
                                <th>Level 7</th>
                                <th>Level 8</th>
                                <th>Level 9</th>
                                <th>Level 10</th>
                                {{-- <th>Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($clearance_list) > 0)

                                @foreach ( $clearance_list as $row )

                                @php
                                    $hr_level_controller = new \App\Http\Services\ClearanceService();
                                    $level_1_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,1);
                                    $level_2_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,2);
                                    $level_3_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,3);
                                    $level_4_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,4);
                                    $level_5_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,5);
                                    $level_6_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,6);
                                    $level_7_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,7);
                                    $level_8_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,8);
                                    $level_9_auth   = $hr_level_controller->getLevelsAuth($row->emp_id,9);
                                    $level_10_auth  = $hr_level_controller->getLevelsAuth($row->emp_id,10);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{isset($row->emp_id) ? $row->emp_id : '-'}}</td>
                                    <td>{{isset($row->emp_name) ? $row->emp_name : '-'}}</td>
                                    <td>{{isset($row->father_name) ? $row->father_name : '-'}}</td>
                                    <td>{{ Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        @if(!empty($level_1_auth) && $level_1_auth != "NA")

                                                @if ($level_1_auth == "Fatima") HR @else {{$level_1_auth}} @endif <br>
                                            @if($row->level1 == 'P')
                                                    <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level1 == 'A')
                                                    <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level1 == 'R')
                                                    <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                   </td>
                                     <td>
                                        @if(!empty($level_2_auth) && $level_2_auth != "NA")

                                            @if ($level_2_auth == "Fatima") HR @else {{$level_2_auth}} @endif <br>
                                            @if($row->level2 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level2 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level2 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>

                                    <td>
                                        @if(!empty($level_3_auth) && $level_3_auth != "NA")

                                            @if ($level_3_auth == "Fatima") HR @else {{$level_3_auth}} @endif <br>
                                            @if($row->level3 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level3 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level3 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                     <td>
                                        @if(!empty($level_4_auth) && $level_4_auth != "NA")

                                            @if ($level_4_auth == "Fatima") HR @else {{$level_4_auth}} @endif <br>
                                            @if($row->level4 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level4 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level4 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($level_5_auth) && $level_5_auth != "NA")

                                            @if ($level_5_auth == "Fatima") HR @else {{$level_5_auth}} @endif <br>
                                            @if($row->level5 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level5 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level5 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($level_6_auth) && $level_6_auth != "NA")

                                            @if ($level_6_auth == "Fatima") HR @else {{$level_6_auth}} @endif <br>
                                            @if($row->level6 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level6 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level6 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($level_7_auth) && $level_7_auth != "NA")

                                            @if ($level_7_auth == "Fatima") HR @else {{$level_7_auth}} @endif <br>
                                            @if($row->level7 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level7 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level7 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($level_8_auth) && $level_8_auth != "NA")

                                            @if ($level_8_auth == "Fatima") HR @else {{$level_8_auth}} @endif <br>
                                            @if($row->level8 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level8 == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level8 == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($level_9_auth) && $level_9_auth != "NA")

                                            @if ($level_9_auth == "Fatima") HR @else {{$level_9_auth}} @endif <br>
                                                @if($row->level9 == 'P')
                                                    <div class=" label label-table label-warning">Pending</div>
                                                @elseif($row->level9 == 'A')
                                                    <div class=" label label-table label-success">Cleared</div>
                                                @elseif($row->level9 == 'R')
                                                    <div class=" label label-table label-danger">Not Cleared</div>
                                                @endif

                                        @endif
                                    </td>
                                     <td>
                                        @if(!empty($level_10_auth) && $level_10_auth != "NA")

                                            @if ($level_10_auth == "Fatima") HR @else {{$level_10_auth}} @endif <br>
                                            @if($row->level_10_auth == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($row->level_10_auth == 'A')
                                                <div class=" label label-table label-success">Cleared</div>
                                            @elseif($row->level_10_auth == 'R')
                                                <div class=" label label-table label-danger">Not Cleared</div>
                                            @endif

                                        @endif
                                    </td>

                                        {{-- <td><a href="{{route('clearance.view',$row->uuid)}}" class="btn btn-sm btn-warning"><i class="fa fa-eye"></i>&nbsp;View</a></td> --}}
                                </tr>

                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- end - This is for export functionality only -->
    <script>
        $(document).ready(function() {
            // responsive table

            $('#clearance-list-table').DataTable({
                responsive: true,
            });

            $('#already-apply').on('click',function(){

                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Your clearance in process',
                    showConfirmButton: false,
                    timer: 2500
                })

            });
        });
    </script>
@endsection
