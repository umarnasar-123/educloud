@extends('layout.main')
@section('title','Leaves Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Resign Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Resign Listing</li>
                </ol>

                @if(!auth()->user()->resign_status)
                <a href="{{ route('resign.index') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Apply Resign</a>
                @else
                <a href="javascript:void(0);" id="already-resign" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Apply Resign</a>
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
                    <table id="resign-list-table"
                        class="emp-resign display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Emp ID</th>
                                <th>Emp Name</th>
                                <th>Reason</th>
                                <th>Created Date</th>
                                <th>Level 1</th>
                                <th>Level 2</th>
                                <th>Level 3</th>
                                <th>Level 4</th>
                                <th>Level 5</th>
                                <th>Level 6</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ( $resign_list as $row )
                            @php
                                $hr_leve_controller= new \App\Http\Controllers\HrAllLeavesController();
                                $level_1_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,1);
                                $level_2_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,2);
                                $level_3_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,3);
                                $level_4_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,4);
                                $level_5_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,5);
                                $level_6_auth   = $hr_leve_controller->get_approval_authority($row->emp_id,6);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{isset($row->emp_id) ? $row->emp_id : '-'}}</td>
                                <td>{{isset(auth()->user()->emp_name) ? auth()->user()->emp_name : '-'}}</td>
                                <td>{{isset($row->reason) ? substr($row->reason,0,50)  : '-'}}
                                    <span class="btnreadmore_dataTb"> {{substr($row->reason,50)}}</span>
                                    <a href="javascript:;"  class="btnreadmoreTb">Read more</a>
                                </td>
                                <td>{{ Carbon\Carbon::parse($row->created_at)->format('d-M-Y') }}</td>

                                <td>
                                    @if( $level_1_auth != "NA")
                                            @if ($level_1_auth == "Fatima") HR @else {{$level_1_auth}} @endif <br>
                                        @if($row->level1 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level1 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level1 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>

                                <td>
                                    @if( $level_2_auth != "NA")
                                        @if ($level_2_auth == "Fatima") HR @else {{$level_2_auth}} @endif <br>
                                        @if($row->level2 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level2 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level2 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>

                                <td>
                                    @if( $level_3_auth != "NA")
                                        @if ($level_3_auth == "Fatima") HR @else {{$level_3_auth}} @endif <br>
                                        @if($row->level3 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level3 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level3 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>

                                <td>
                                    @if( $level_4_auth != "NA")
                                        @if ($level_4_auth == "Fatima") HR @else {{$level_4_auth}} @endif <br>
                                        @if($row->level4 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level4 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level4 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>

                                <td>
                                    @if( $level_5_auth != "NA")
                                        @if ($level_5_auth == "Fatima") HR @else {{$level_5_auth}} @endif <br>
                                        @if($row->level5 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level5 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level5 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>
                                <td>
                                    @if( $level_6_auth != "NA")
                                        @if ($level_6_auth == "Fatima") HR @else {{$level_6_auth}} @endif <br>
                                        @if($row->level6 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($row->level6 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($row->level6 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                        @endif

                                    @endif
                                </td>
                                <td>
                                    @if(!empty($row->attachment))

                                    <a href="{{asset('/public/resignations/document/'.$row->attachment)}}"
                                        target="_blank">{{$row->attachment}}</a><br>

                                    @else
                                        --
                                    @endif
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


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        $(document).ready(function() {

            $('#resign-list-table').DataTable({
                responsive: true,
            });

            $('#already-resign').on('click',function(){

                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Your resignation in process',
                    showConfirmButton: false,
                    timer: 2500
                })

            });
        });
    </script>
@endsection
