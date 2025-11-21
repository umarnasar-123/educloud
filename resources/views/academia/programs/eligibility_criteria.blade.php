@extends('layout.main')
@section('title',' Programs Eligibility Criteria')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor"> Programs Eligibility Criteria</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"> Programs Eligibility Criteria</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <form action="{{route('updateEligibilityCriteria')}}" method="post" width="100">
                        @csrf
                    <div class="form-group">

                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label text-end col-md-3">Faculty Name</label>
                                <select class="form-control form-select select2" onchange="getDept();" name="faculty_id" id="faculty_id" required>
                                    <option value="0" disabled selected>- Select Project -</option>
                                    @foreach($faculties  as $key => $item)
                                        <option value="{{$item->faculty_id}}">{{$item->faculty}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Department</label>
                                    <select class="custom-select form-control select2" onchange="getPrg();" name="department" id="department">
                                        <option value="">- Select Department -</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Program</label>
                                    <select class="custom-select form-control select2" onchange="eligibilityCriteria(this.value)" name="programs" id="programs">
                                        <option value="">- Select Program -</option>

                                    </select>
                                </div>
                            </div>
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

                            <div class="col-md-12 table-responsive">
                                <table class="table">
                                    <thead class="thead-dark">
                                    <tr>
                                        <th scope="col" style="width: 7%">Action</th>
                                        <th scope="col" style="width: 4%">S.NO</th>
{{--                                        <th scope="col">S.No</th>--}}
                                        <th scope="col" style="width: 35%">Qualification</th>
                                        <th scope="col" style="width: 34%">Subject</th>
                                        <th scope="col" style="width: 10%">Minimum Per</th>
                                        <th scope="col" style="width: 10%">Minimum GPA</th>
                                    </tr>
                                    </thead>
                                    <tbody id="t_body">

                                    </tbody>
                                </table>

                            <div class="row">
                                <div class="col-md-12 p-2 text-right" id="buttons">

                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    </form>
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

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getDept() {
            // console.log();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamdept')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(v.offer_id);
                        // console.log(html);
                        $("#department").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
                    })
                }
            });
        }
        function getPrg() {
            // console.log();
            $('#program').html('');
            let department = $('#department').val();
            console.log(department);
            $option = '<option selected disabled>-- Select Program --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamprg')}}',
                data: {department: department},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_name+"</option>");
                    })
                }
            });
        }

        function eligibilityCriteria(e) {
            // console.log(e)
            const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
            let t_body = document.getElementById('t_body');

            t_body.innerHTML = '';

            //Add New Tr
            let buttons = document.getElementById('buttons');
            buttons.innerHTML = '';

            let btnAdd = document.createElement('button');
            btnAdd.className = 'btn btn-primary btn-clone mr-2';
            btnAdd.type = 'button';
            btnAdd.textContent = "Create New Row";
            btnAdd.onclick = cloneTr;
            let plusIcon = document.createElement('i');
            plusIcon.className = 'ti-plus';
            btnAdd.appendChild(plusIcon);

            let btnSubmit = document.createElement('button');
            btnSubmit.type = 'Submit';
            btnSubmit.className = 'btn btn-success btn-clone';
            btnSubmit.textContent = 'Submit';

            buttons.appendChild(btnAdd);
            buttons.appendChild(btnSubmit)

            const postData = {pr_id: e}
                        let el_data;
                        let qual;
                        let sub;
                        fetch('{{route('getEligibilityCriteria')}}', {
                            method: 'post',
                            body: JSON.stringify(postData),
                            headers: {
                                'Content-Type': 'application/json',
                                "X-CSRF-Token": csrfToken
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                el_data = data.response.data.el_data
                                qual = data.response.data.qual
                                sub = data.response.data.subj
                                console.log(data);

                            }).then(() => {

                                if(el_data == null || el_data == '') {

                                    let tr = document.createElement('tr');
                                    let td0 = document.createElement('td');
                                    let td1 = document.createElement('td');
                                    let td2 = document.createElement('td');
                                    let td3 = document.createElement('td');
                                    let td4 = document.createElement('td');
                                    let td5 = document.createElement('td');


                                    let btnDel = document.createElement('button');
                                    btnDel.className = 'btn btn-sm btn-danger';
                                    btnDel.style.marginRight = '5px';
                                    btnDel.onclick = () => {

                                        let root = btnDel.parentNode.parentNode;
                                        root.parentNode.removeChild(root)
                                        console.log(root)
                                    };
                                    let trashIcon = document.createElement('i');
                                    trashIcon.className = 'ti-trash';
                                    btnDel.appendChild(trashIcon);

                                    let qual_select1 = document.createElement('select');
                                    qual_select1.className = 'custom-select form-control ';

                                    qual_select1.setAttribute('name', 'data[1][1]')


                                    // let qual_optionText = document.createTextNode('Select Qualification');
                                    qual.forEach(qual_item => {

                                        let qual_option = document.createElement('option');
                                        qual_option.value = qual_item.qualification_id;

                                        let qual_optionText = document.createTextNode(qual_item.qualification);
                                        qual_option.appendChild(qual_optionText);
                                        qual_select1.appendChild(qual_option);

                                    })

                                    let sub_select1 = document.createElement('select');
                                    sub_select1.className = 'custom-select form-control '

                                    sub_select1.setAttribute('name', 'data[1][2]')

                                    sub.forEach(sub_item => {
                                        let sub_option = document.createElement('option');
                                        sub_option.value = sub_item.sub_id;

                                        let sub_optionText = document.createTextNode(sub_item.sub_name);
                                        sub_option.appendChild(sub_optionText);
                                        sub_select1.appendChild(sub_option);

                                    })

                                    let percentage = document.createElement('input');
                                    percentage.className = 'form-control'
                                    percentage.value = ''
                                    percentage.setAttribute('name', 'data[1][3]')

                                    // percentage.value = item.minimum_per;
                                    let cgpa = document.createElement('input');
                                    cgpa.value = '';
                                    cgpa.className = 'form-control'
                                    cgpa.setAttribute('name', 'data[1][4]')

                                    let s_no = document.createElement('input');
                                    s_no.type = 'number'
                                    s_no.value = 1;
                                    s_no.className = 'form-control';
                                    s_no.setAttribute('name', 'data[1][0]')

                                    s_no.readOnly = 'readonly';
                                    td0.appendChild(s_no);
                                    td1.scope = 'row';
                                    td1.appendChild(btnDel);
                                    td2.appendChild(qual_select1);
                                    td3.appendChild(sub_select1);
                                    td4.appendChild(percentage);
                                    td5.appendChild(cgpa);
                                    tr.appendChild(td1);
                                    tr.appendChild(td0);
                                    tr.appendChild(td2);
                                    tr.appendChild(td3);
                                    tr.appendChild(td4);
                                    tr.appendChild(td5);

                                    t_body.appendChild(tr);
                                }

                            el_data.forEach((item, index) => {

                                let tr = document.createElement('tr');
                                let td0 = document.createElement('td');
                                let td1 = document.createElement('td');
                                let td2 = document.createElement('td');
                                let td3 = document.createElement('td');
                                let td4 = document.createElement('td');
                                let td5 = document.createElement('td');


                                let btnDel = document.createElement('button');
                                btnDel.className = 'btn btn-sm btn-danger';
                                btnDel.style.marginRight = '5px';
                                btnDel.onclick = () => {
                                    let root = btnDel.parentNode.parentNode;
                                    root.parentNode.removeChild(root)
                                    console.log(root)
                                };
                                let trashIcon = document.createElement('i');
                                trashIcon.className = 'ti-trash';
                                btnDel.appendChild(trashIcon);

                                let qual_select1 = document.createElement('select');
                                qual_select1.className = 'custom-select form-control ';
                                qual_select1.setAttribute('name', 'data['+index+'][1]')
                                // let qual_optionText = document.createTextNode('Select Qualification');
                                qual.forEach(qual_item => {

                                    let qual_option = document.createElement('option');
                                    qual_option.value = qual_item.qualification_id;
                                    if(item.qualification_id === qual_option.value) {
                                        qual_option.selected = 'selected';
                                    }

                                    let qual_optionText = document.createTextNode(qual_item.qualification);
                                    qual_option.appendChild(qual_optionText);
                                    qual_select1.appendChild(qual_option);

                                })

                                let sub_select1 = document.createElement('select');
                                sub_select1.className = 'custom-select form-control ';
                                sub_select1.setAttribute('name', 'data['+index+'][2]')


                                sub.forEach(sub_item => {
                                    let sub_option = document.createElement('option');
                                     sub_option.value = sub_item.sub_id;
                                    if(item.sub_id === sub_option.value) {
                                        sub_option.selected = 'selected';
                                    }

                                    let sub_optionText = document.createTextNode(sub_item.sub_name);
                                    sub_option.appendChild(sub_optionText);
                                    sub_select1.appendChild(sub_option);
                                });

                                let percentage = document.createElement('input');
                                percentage.className = 'form-control'
                                percentage.setAttribute('name', 'data['+index+'][3]')
                                percentage.value = (item.minimum_per) === null ? '' : item.minimum_per
                                // percentage.value = item.minimum_per;
                                let cgpa = document.createElement('input');
                                cgpa.value = (item.minimum_gpa) === null ? '' : item.minimum_gpa
                                cgpa.className = 'form-control'
                                cgpa.setAttribute('name', 'data['+index+'][4]')

                                let s_no = document.createElement('input');
                                s_no.className = 'form-control';
                                s_no.setAttribute('name', 'data['+index+'][0]')
                                s_no.value = item.sno;
                                s_no.readOnly = 'readonly';
                                td0.appendChild(s_no);
                                td1.scope = 'row';
                                td1.appendChild(btnDel);
                                td2.appendChild(qual_select1);
                                td3.appendChild(sub_select1);
                                td4.appendChild(percentage);
                                td5.appendChild(cgpa);
                                tr.appendChild(td1);
                                tr.appendChild(td0);
                                tr.appendChild(td2);
                                tr.appendChild(td3);
                                tr.appendChild(td4);
                                tr.appendChild(td5);

                                t_body.appendChild(tr);
                            })
                        })
                            .catch(err => console.error(err));

                function cloneTr() {
                    let rowCount = document.querySelector('table').rows.length;

                    let tr = document.querySelectorAll('tbody tr')[0];
                    let clone = tr.cloneNode(true);
                    clone.childNodes[0].childNodes[0].onclick = () => {
                            let root = clone.childNodes[0].childNodes[0].parentNode.parentNode;
                            root.parentNode.removeChild(root)
                    };
                    clone.childNodes[1].childNodes[0].value = rowCount;
                    clone.childNodes[1].childNodes[0].setAttribute('name', 'data['+rowCount+'][0]');

                    clone.childNodes[2].childNodes[0].value = '';
                    clone.childNodes[2].childNodes[0].setAttribute('name', 'data['+rowCount+'][1]');

                    clone.childNodes[3].childNodes[0].value = '';
                    clone.childNodes[3].childNodes[0].setAttribute('name', 'data['+rowCount+'][2]');

                    clone.childNodes[4].childNodes[0].value = '';
                    clone.childNodes[4].childNodes[0].setAttribute('name', 'data['+rowCount+'][3]');

                    clone.childNodes[5].childNodes[0].value = '';
                    clone.childNodes[5].childNodes[0].setAttribute('name', 'data['+rowCount+'][4]');

                    // console.log(clone.childNodes[1].childNodes[0])
                    t_body.appendChild(clone);
                }


            // const t_body = document.getElementById('t_body');
            // let t_body_o = t_body[0];

            // let tr = document.createElement('tr');
            // let td1 = document.createElement('td');
            // let td2 = document.createElement('td');
            // let td3 = document.createElement('td');
            // let td4 = document.createElement('td');
            // let td5 = document.createElement('td');
            //
            // let btnAdd = document.createElement('button');
            // btnAdd.className = 'btn btn-sm btn-success';
            // let plusIcon = document.createElement('i');
            // plusIcon.className = 'ti-plus';
            // btnAdd.appendChild(plusIcon);
            //
            // let btnDel = document.createElement('button');
            // btnDel.className = 'btn btn-sm btn-danger';
            // btnDel.style.marginRight = '5px';
            // let trashIcon = document.createElement('i');
            // trashIcon.className = 'ti-trash';
            // btnDel.appendChild(trashIcon);
            //
            // let qual_select1 = document.createElement('select');
            // qual_select1.className = 'custom-select form-control select2'
            //
            // let qual_option = document.createElement('option');
            // let qual_optionText = document.createTextNode('Select Option');
            // qual_option.appendChild(qual_optionText);
            //
            // qual_select1.appendChild(qual_option);
            //
            //
            // let sub_select1 = document.createElement('select');
            // sub_select1.className = 'custom-select form-control select2'
            //
            // let sub_option = document.createElement('option');
            // let sub_optionText = document.createTextNode('Select Option');
            // sub_option.appendChild(sub_optionText);
            //
            // sub_select1.appendChild(sub_option);
            //
            // let input = document.createElement('input');
            // input.className = 'form-control'
            // let input2 = document.createElement('input');
            // input2.className = 'form-control'
            //
            // td1.scope = 'row';
            // td1.appendChild(btnDel);
            // td1.appendChild(btnAdd);
            //
            // td2.appendChild(qual_select1);
            // td3.appendChild(sub_select1);
            // td4.appendChild(input);
            // td5.appendChild(input2);
            // tr.appendChild(td1);
            // tr.appendChild(td2);
            // tr.appendChild(td3);
            // tr.appendChild(td4);
            // tr.appendChild(td5);
            //
            // t_body.appendChild(tr);

            //     <td scope="row">
            //         <button class="btn btn-sm btn-danger">
            //             <i class="ti-trash"></i>
            //         </button>
            //         <button class="btn btn-sm btn-success">
            //             <i class="ti-plus"></i>
            //         </button>
            //     </td>
            //     <th scope="row">1</th>
            //     <td>Mark</td>
            //     <td>Otto</td>
            //     <td>@mdo</td>
            //     <td>@mdo</td>
            // </tr>
            //
        }

            // document.getElementById('assigned').innerHTML = '';
            // document.getElementById('not_assigned').innerHTML = '';

            // const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
            // let assigned = document.querySelector('#assigned');
            // let not_assigned = document.querySelector('#not_assigned');

        {{--    let AssignedSemester;--}}
        {{--    let NotAssignedSemester;--}}
        {{--    fetch('{{route('AssignedAndNotSemester')}}', {--}}
        {{--        method: 'post',--}}
        {{--        body: JSON.stringify(e),--}}
        {{--        headers: {--}}
        {{--            'Content-Type': 'application/json',--}}
        {{--            "X-CSRF-Token": csrfToken--}}
        {{--        }--}}
        {{--    })--}}
        {{--        .then(response => response.json())--}}
        {{--        .then(data => {--}}
        {{--            AssignedSemester = data.response.data.AssignedSemester--}}
        {{--            NotAssignedSemester = data.response.data.NotAssignedSemester--}}
        {{--        }).then(() => {--}}

        {{--        NotAssignedSemester.forEach((item) => {--}}
        {{--            let li = document.createElement("li");--}}
        {{--            let a = document.createElement("button");--}}
        {{--            a.style.background = 'none';--}}
        {{--            a.style.border = 'none';--}}
        {{--            a.style.fontSize = '16px';--}}
        {{--            a.id = item.semester_id;--}}
        {{--            let t = document.createTextNode(item.semester_name);--}}
        {{--            li.appendChild(a);--}}
        {{--            a.appendChild(t);--}}
        {{--            not_assigned.appendChild(li);--}}
        {{--        })--}}

        {{--        function assign_li() {--}}
        {{--            let status;--}}
        {{--            console.log(this.children[0].id)--}}
        {{--            console.log(e)--}}
        {{--            const postData = {sem_id: this.children[0].id, pr_id: e}--}}

        {{--            fetch('{{route('assignProgramSemester')}}', {--}}
        {{--                method: 'post',--}}
        {{--                body: JSON.stringify(postData),--}}
        {{--                headers: {--}}
        {{--                    'Content-Type': 'application/json',--}}
        {{--                    "X-CSRF-Token": csrfToken--}}
        {{--                }--}}
        {{--            })--}}
        {{--                .then(response => response.json())--}}
        {{--                .then(data => {--}}
        {{--                    status = data.response.data.status--}}
        {{--                }).then(() => {--}}
        {{--                if(status === true) {--}}
        {{--                    refresh_div();--}}
        {{--                }--}}
        {{--            })--}}
        {{--                .catch(err => console.error(err));--}}
        {{--        }--}}
        {{--        let not_ass = not_assigned.querySelectorAll('li');--}}
        {{--        not_ass.forEach(lis => lis.addEventListener('dblclick', assign_li));--}}

        {{--        AssignedSemester.forEach((item) => {--}}

        {{--            //Not Assigned--}}
        {{--            let li = document.createElement("li");--}}
        {{--            let a = document.createElement("button");--}}
        {{--            a.style.background = 'none';--}}
        {{--            a.style.border = 'none';--}}
        {{--            a.style.fontSize = '16px';--}}
        {{--            a.id = item.semester_id;--}}
        {{--            let t = document.createTextNode(item.semester_name);--}}
        {{--            li.appendChild(a);--}}
        {{--            a.appendChild(t);--}}
        {{--            assigned.appendChild(li);--}}
        {{--        })--}}
        {{--        function delete_li() {--}}
        {{--            console.log(this.children[0].id)--}}
        {{--            console.log(e)--}}

        {{--            let status;--}}
        {{--            console.log(this.children[0].id)--}}
        {{--            console.log(e)--}}
        {{--            const postData = {sem_id: this.children[0].id, pr_id: e}--}}

        {{--            fetch('{{route('deleteProgramSemester')}}', {--}}
        {{--                method: 'post',--}}
        {{--                body: JSON.stringify(postData),--}}
        {{--                headers: {--}}
        {{--                    'Content-Type': 'application/json',--}}
        {{--                    "X-CSRF-Token": csrfToken--}}
        {{--                }--}}
        {{--            })--}}
        {{--                .then(response => response.json())--}}
        {{--                .then(data => {--}}
        {{--                    // console.log(data)--}}
        {{--                    status = data--}}
        {{--                }).then(() => {--}}
        {{--                if(status === 1) {--}}
        {{--                    refresh_div();--}}
        {{--                }--}}
        {{--            })--}}
        {{--                .catch(err => console.error(err));--}}
        {{--        }--}}
        {{--        let ass = assigned.querySelectorAll('li');--}}
        {{--        ass.forEach(lis => lis.addEventListener('dblclick', delete_li));--}}
        {{--    })--}}
        {{--        .catch(err => console.error(err));--}}
        {{--    // console.log(AssignedSemester);--}}
        {{--}--}}

        {{--function refresh_div() {--}}
        {{--    let drp = document.getElementById('programs');--}}
        {{--    let val = drp.value--}}
        {{--    semesterInfo(val);--}}
        {{--}--}}

    </script>

@endsection

