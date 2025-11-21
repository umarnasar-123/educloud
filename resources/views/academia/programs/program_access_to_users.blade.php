@extends('layout.main')
@section('title','Assign Programs to User')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Programs to Users</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Assign Programs to Users</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="form-group">

                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label text-end col-md-3">Employee Name</label>
                                <select class="form-control form-select select2" name="emp_id" id="emp_id" onchange="getProgramsByUser(this)" required>
                                    <option value="0" disabled selected>Select Employee</option>
                                    @foreach($users as $key => $item)
                                        <option
                                            value="{{$item->emp_id}}">{{$item->emp_name}}  --  {{$item->emp_id}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="control-label text-end col-md-3">Add Program to Employee</label>
                                <select class="form-control form-select select2" name="program_id" id="program_id" onchange="addProgramToUser(this)" required>
                                    <option value="0" disabled selected>Select Project</option>
                                    @foreach($programs as $key => $item)
                                        <option
                                            value="{{$item->program_id}}">{{$item->program_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <h4 class="mt-4">Assigned Programs</h4>
                                <img id="loader" src="{{url('/public/assets/images/loader_gif.gif')}}" alt="">
                                <div class="col-md-6" id="program-div" style="height: 500px;max-width: 700px;overflow: hidden;overflow-y: scroll;">


                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- // Basic example section end -->

@endsection

@section('script')

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
    <script>
        $('#program-div').hide();
        $('#loader').hide();
        $("#program_id").attr("disabled","disabled");



        function getProgramsByUser(val) {

            // let is = $('#project_id').val();
            // console.log({is})

            $('#program-div').html('');


            let id = $('#emp_id').val();
            // let id = Number($(el).val());
            // alert(id)
            //
            //

            var $html = '';
            let token = "{{ csrf_token()}}";
            $.ajax({
                url: "{{ route('getProgramsByUser') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,emp_id: id},
                mimeType: "multipart/form-data",
                beforeSend: function () {
                    // $('#partner_id').before('<i id="loader" class="fa fa-refresh fa-spin"></i>');
                    // program-div
                    $('#loader').show();

                },
                complete: function () {
                    $('#loader').hide();
                    $("#program-div").css("display", "block");
                    $("#program_id").prop("disabled", false);

                },
                success: function (res) {
                    // console.log(res);
                    let len = res.length
                    // console.log(res[0]['e_id'])
                    if(res[0]['e_id'] === null || res[0]['e_id'] === '') {
                        $('#program-div').append('<p>No Program Assigned</p>');
                    }
                   else {
                        res.forEach((item) => {
                            $html += '<div class="" style="margin-bottom: 15px;margin-top: 10px">';
                            $html += '<span onclick="deleteAssignedProgram('+item.emp_id+', '+item.prog_id+')" style="cursor: pointer;margin-right: 10px;background: red;padding: 4px 7px;border-radius: 17px;color: white;font-size: 12px;">';
                            $html += '<i class="ti-trash" ></i>';
                            $html += '</span >';
                            $html += '<span >';
                            $html += item.program_name;
                            $html += '</span>';
                            $html += '</div>';
                        })
                        $('#program-div').append($html);
                    }


                    // for(i=0; i< res.length; i++) {
                    //     // console.log(res[i][project])
                    //     // $html += '<h1>';
                    //     // $html += json[i];
                    //     // $html += '</h1>';
                    // }

                    // $('#program-div').append($html);

                    // if (json.success) {
                    //     // $('#emp_id').select2('destroy');
                    //     $('#emp_id').html(json.html);
                    //     // $('#emp_id').select2({width:'100%'});
                    // } else {
                    //     alert(json.error);
                    // }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })


        }

        function deleteAssignedProgram(emp_id, prog_id) {
            // alert(pr_id);
            // alert(prog_id);
            let token = "{{ csrf_token()}}";


            $.ajax({
                url: "{{ route('deleteUserAssignedProgram') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,emp_id: emp_id, prog_id:prog_id},
                mimeType: "multipart/form-data",
                success: function (res) {
                    console.log(res)
                    getProgramsByUser('s')
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })


        }

        function addProgramToUser(el) {
            console.log()

            let program_id = $(el).val();
            let emp_id = $('#emp_id').val();

            // console.log(project_id)

            // check if value exists
            let token = "{{ csrf_token()}}";
            $html = '';
            $.ajax({
                url: "{{ route('add-program-to-user') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,program_id: program_id, emp_id:emp_id},
                mimeType: "multipart/form-data",
                success: function (res) {
                    console.log(res)
                    if(res === 0) {
                        alert("Program already assigned to project")
                        return false;
                    }
                    else {
                        getProgramsByUser('s')
                    }
                    // console.log(res);
                    // let len = res.length
                    // console.log(len)
                    //
                    // res.forEach((item) => {
                    // $html += '<div class="" style="margin-bottom: 15px;margin-top: 10px">';
                    // $html += '<span style="cursor: pointer;margin-right: 10px;background: red;padding: 4px 7px;border-radius: 17px;color: white;font-size: 12px;">';
                    // $html += '<i class="ti-trash"></i>';
                    // $html += '</span >';
                    // $html += '<span >';
                    // $html += 'asdfasdasdsadsa';
                    // $html += '</span>';
                    // $html += '</div>';
                    // // })
                    // $('#program-div').append($html);

                    // for(i=0; i< res.length; i++) {
                    //     // console.log(res[i][project])
                    //     // $html += '<h1>';
                    //     // $html += json[i];
                    //     // $html += '</h1>';
                    // }

                    // $('#program-div').append($html);

                    // if (json.success) {
                    //     // $('#emp_id').select2('destroy');
                    //     $('#emp_id').html(json.html);
                    //     // $('#emp_id').select2({width:'100%'});
                    // } else {
                    //     alert(json.error);
                    // }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })

        }

        // $('#myTable').DataTable({
        //     responsive: true,
        //     order:[[0,'Desc']],
        // });
    </script>

@endsection

