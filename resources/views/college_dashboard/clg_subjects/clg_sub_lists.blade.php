@extends('layout.main')
@section('title','Subject list')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Subject list</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('clg_dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Program list</li>
                    <a href="{{url('clg_create_sub')}}" class="btn btn-success m-l-15"><i class="fa fa-plus-circle"></i>Add New Subject </a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Subject list</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Subject Name</th>
                        <th>Program </th>
                        <th>Class </th>
                        <th colspan="2" >Operations</th>


                    </tr>
                    </thead>
                    @foreach($subjects as $key => $subject)
                        <tbody>

                        <tr>
                            <td>{{ $subject->id }}</td>
                            <td>{{ $subject->sub_name }}</td>
                            <td>
                                @if($subject->program_id=='1')
                                    <button class='btn btn-success'>Pre-Engineering</button>
                                @elseif($subject->program_id=='2')
                                    <button class="btn btn-primary">Pre-Medical</button>
                                @elseif($subject->program_id=='3')
                                    <button class="btn btn-danger">Computer</button>
                                @else
                                    <button class="btn btn-warning">Commerce</button>
                                @endif
                            </td>
                            <td>{{$subject->class_id == '1' ? 'First Year' : 'Second Year'}}</td>
                            <td ><a href="{{url('edit_program')}}/{{$subject->id}} ">edit</a>&nbsp;&nbsp;&nbsp;
                                <a href="{{url('delete_program')}}/{{$subject->id}}">delete</a></td>
                        </tr>

                        {{--                    <?php--}}
                        {{--                    $array=[2,3,4,5,7,17,22,24,28,31,32,33];--}}
                        {{--                    $i=1;--}}
                        {{--                    $j=1;--}}

                        {{--                    ?>--}}
                        {{--                    @foreach($policies as $key => $val)--}}
                        {{--                        <?php--}}

                        {{--                        if(!in_array($i,$array)){--}}
                        {{--                        ?>--}}

                        {{--                        <tr>--}}
                        {{--                            <td>{{$j}}</td>--}}
                        {{--                            <td>{{$val->doc_name}}</td>--}}
                        {{--                            <td><a href="<?=url('/public/privacy_policy')?>{{explode('DOC',$val->doc_file_loc)[1]}}" target="_blank">View</a></td>--}}
                        {{--                        </tr>--}}

                        {{--                        <?php--}}
                        {{--                        $j++;--}}
                        {{--                        }--}}
                        {{--                        $i++;--}}
                        {{--                        ?>--}}
                        {{--                    @endforeach--}}
                        </tbody>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->


    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                console.log(this.value);
            });

        });


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })

    </script>

@endsection


