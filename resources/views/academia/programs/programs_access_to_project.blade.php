@extends('layout.main')
@section('title','Assign Programs to Project')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Programs to Projects</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Assign Programs to Projects</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Basic example section start -->
<br>
<section id="basic-examples">
  <div class="card">
    <div class="card-content">
      <div class="card-body">
          <div class="form-group">

              <div class="row">
                  <div class="col-md-4">
                      <label class="form-control-label ">Campus Name</label>
                      <select class="form-control form-select select2" name="project_id" id="project_id" onchange="getProgramsByProject(this);getNotAssignedProgram()" required>
                          <option value="" disabled selected>Select Project</option>
                          @foreach($projects as $key => $item)
                              <option
                                  value="{{$item->project_id}}">{{$item->project}}</option>
                          @endforeach
                      </select>
                  </div>
                  <div class="col-md-4">
                      <div class="form-group">
                          <label for="" class="form-control-label">Faculty</label>
                          <select name="faculty_id" class="form-control select2" id="faculty_id" onchange="getNotAssignedProgramByFaculty()">
                              <option value="" selected disabled>Select Facluty</option>
                              @foreach($faculties as $item)
                                  <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option>
                              @endforeach
                          </select>
                      </div>
                  </div>
              </div>
                  <div class="col-md-6"></div>
{{--                  <div class="col-md-6">--}}
{{--                      <label class="control-label text-end col-md-3">Add Program to campus</label>--}}
{{--                      <select class="form-control form-select select2" name="program_id" id="program_id" onchange="addProgramToProject(this);" required>--}}
{{--                          <option value="0" disabled selected>Select Program</option>--}}
{{--                          @foreach($programs as $key => $item)--}}
{{--                              <option--}}
{{--                                  value="{{$item->program_id}}">{{$item->program_name}}</option>--}}
{{--                          @endforeach--}}
{{--                      </select>--}}
{{--                  </div>--}}

          </div>
      </div>
    </div>
  </div>
</section>

    <div class="card" id="data-tab">
        <div class="card-content">
            <div class="row">
                <div class="col-md-6">
                    <p class="mt-4 p-2" style="font-size: 20px;font-weight: 500;">Assigned Programs</p>
                    <!-- <img id="loader" src="{{url('/public/assets/images/loader_gif.gif')}}" alt=""> -->
                    <div class="col-md-6 p-2" id="program-div" style="max-width:100%;height: 500px;overflow: hidden;overflow-y: scroll;">

                    </div>
                </div>
                <div class="col-md-6" id="pr_div">
                    <p class="mt-4 p-2" style="font-size: 20px;font-weight: 500;">Programs</p>

                    <ul id="prog" class="list-unstyled p-2" style="max-width:100%;height: 500px;overflow: hidden;overflow-y: scroll;">
                        {{--                          @foreach($programs as $item)--}}
                        {{--                          <li>--}}
                        {{--                              <a ondblclick="addProgramToProject({{$item->program_id}})">{{$item->program_name}}</a>--}}
                        {{--                          </li>--}}
                        {{--                          @endforeach--}}
                    </ul>
                </div>
            </div>
        </div>
    </div>

<!-- // Basic example section end -->

@endsection

@section('script')

{{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
{{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
    <script>
        $('#data-tab').css('display', 'none')

        $('#program-div').hide();
        $('#loader').hide();
        $("#program_id").attr("disabled","disabled");
        $("#pr_div").hide();

        function getProgramsByProject(val) {

            // let is = $('#project_id').val();
            // console.log({is})

            $('#program-div').html('');


            let id = $('#project_id').val();
            // let id = Number($(el).val());
            // alert(id)
            //
            //

            var html = '';
            let token = "{{ csrf_token()}}";
            $.ajax({
                url: "{{ route('getProgramsByProject') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,project_id: id},
                mimeType: "multipart/form-data",
                beforeSend: function () {
                    // $('#partner_id').before('<i id="loader" class="fa fa-refresh fa-spin"></i>');
                    // program-div
                    $('#loader').show();
                    $("#pr_div").show();

                },
                complete: function () {
                    $('#loader').hide();
                    $("#program-div").css("display", "block");

                },
                success: function (res) {
                    console.log(res, 'access');
                    

                    let len = res.length
                    // console.log(res)

                    if(res === null || res === '') {
                        $('#program-div').append('<p>No Program Assigned</p>');
                    }


                    res.forEach((item) => {
                        html += '<div class="" style="margin-bottom: 15px;margin-top: 10px;border-bottom: 1px solid #bebebe; padding-bottom: 5px">';
                        html += '<span onclick="deleteAssignedProgram(' + item.pr_id + ', ' + item.prog_id + ')" style="cursor: pointer;margin-right: 10px;background: red;padding: 4px 7px;border-radius: 17px;color: white;font-size: 12px;">';
                        html += '<i class="ti-trash""></i>';
                        html += '</span >';
                        html += '<span style="font-size: 16px;">';
                        html += item.program_name;
                        html += '</span>';
                        html += '</div>';
                    })
                    $('#program-div').append(html);
                    $('#data-tab').css('display', 'block')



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
        function getNotAssignedProgram() {
            //    Get not assigned projects
            // let is = $('#project_id').val();
            // console.log({is})

            $('#prog').html('');


            let id = $('#project_id').val();
            // let id = Number($(el).val());
            // alert(id)
            //
            //

            var $html2 = '';
            let token = "{{ csrf_token()}}";
            $.ajax({
                url: "{{ route('getNotAssignedPrograms') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,project_id: id},
                mimeType: "multipart/form-data",

                success: function (res) {
                    console.log(res);
                    let len = res.length
                    // console.log(res)
                    // if(res === null || res === '') {
                    //     $('#program-div').append('<p>No Program Assigned</p>');
                    // }
                    res.forEach((item) => {

                        $html2 += '<li style="border-bottom: 1px solid #bebebe;padding: 5px">';
                        $html2 +=  '<a style="font-size: 16px;cursor: pointer" ondblclick="addProgramToProject('+item.program_id+')">'+item.program_name+'</a>';
                        $html2 += '</li>';
                    })
                    $('#prog').append($html2);
                    $('#data-tab').css('display', 'block')

                    //

                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        }
        function getNotAssignedProgramByFaculty() {
            //    Get not assigned projects
            // let is = $('#project_id').val();
            // console.log({is})

            $('#prog').html('');


            let id = $('#faculty_id').val();
            let project_id = $('#project_id').val();
            // let id = Number($(el).val());
            // alert(id)
            //
            //

            var $html2 = '';
            let token = "{{ csrf_token()}}";
            $.ajax({
                url: "{{ route('get-programs-by-faculty') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,faculty_id: id,project_id: project_id},
                mimeType: "multipart/form-data",

                success: function (res) {
                    console.log(res);
                    let len = res.length
                    // console.log(res)
                    // if(res === null || res === '') {
                    //     $('#program-div').append('<p>No Program Assigned</p>');
                    // }
                    res.forEach((item) => {

                        $html2 += '<li style="border-bottom: 1px solid #bebebe;padding: 5px">';
                        $html2 +=  '<a style="font-size: 16px;cursor: pointer" ondblclick="addProgramToProject('+item.program_id+')">'+item.program_name+'</a>';
                        $html2 += '</li>';
                    })
                    $('#prog').append($html2);
                    //

                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        }
        function deleteAssignedProgram(pr_id, prog_id) {
            // alert(pr_id);
            // alert(prog_id);
            let token = "{{ csrf_token()}}";

            let result = confirm("Do you want to delete assigned program?");
            if (result) {
                $.ajax({
                    url: "{{ route('deleteAssignedProgram') }}",
                    dataType: 'json',
                    type: 'post',
                    data: { _token:token,pr_id: pr_id, prog_id:prog_id},
                    mimeType: "multipart/form-data",
                    success: function (res) {
                        // console.log(res)
                        getProgramsByProject(pr_id)
                        getNotAssignedProgram()
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        console.log(xhr.responseText);
                    }
                })            }





        }

        function addProgramToProject(el) {
            // console.log()

            let program_id = el;
            let project_id = $('#project_id').val();

            // console.log(project_id)

            // check if value exists
            let token = "{{ csrf_token()}}";
            $html = '';
            $.ajax({
                url: "{{ route('add-program') }}",
                dataType: 'json',
                type: 'post',
                data: { _token:token,program_id: program_id, project_id:project_id},
                mimeType: "multipart/form-data",
                success: function (res) {
                    // console.log(res)
                    if(res === 0) {
                        alert("Program already assigned to project")
                        return false;
                    }
                    else {
                        getProgramsByProject(project_id)
                        getNotAssignedProgram()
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

