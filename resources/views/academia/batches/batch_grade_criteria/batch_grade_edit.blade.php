@extends('layout.main')
@section('title','Batch Grade Criteria')
@section('main')
<style>
      .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }


        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }
/*
        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        } */

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        /* .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8px;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        } */

        /* Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                        width: 250px !important;
                                    } */
        /* .t-Button--danger {
            color: #f44336 !important;
        }  */

</style>
<div class="container-fluid" style="background: white;margin-top: -10px;" id="text17456">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Batch Grade Criteria</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('batch-grade-index')}}">Batches Grade Criteria
                    </a></li>

                    <li class="breadcrumb-item active">Batch Grade Criteria</li>
                </ol>

            </div>
        </div>
    </div>
</div>
<br>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title heading-blue">Batches / Class Codes Grade Criteria</h4>
            <h6 style="color: maroon;"  class="card-subtitle">This page is used to define grade criteria for batch / class code. Every new batch need approved curriculum, grade criteria and Credit Hrs Limit etc. Fee package is also integral part of class codes other wise default fee package will not apply on student during students Enrollment.</h6>
            <hr>
            {{-- <form action="{{route('batch-grade-update', $grades[0]->class_code_id)}}" method="POST">
                @csrf --}}
{{--                <div class="form-group">--}}
{{--                    <label for="" class="form-control-label">Batch Enrollment Date</label>--}}
{{--                    <input type="date" class="form-control" name="BATCH_ENROLLMENT_DATE" placeholder="BATCH ENROLLMENT DATE" >--}}

{{--                </div>--}}

{{-- ************************************************************************************************ --}}
<div class="row" style="margin-top: 2rem;">
    <div class="col-12">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif

        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif
    </div>
</div>
<div class="table-responsive">
    <table class="table color-table primary-table">

        <thead>
        <tr>
            <th></th>
            <th><input type="checkbox" id="selectAllRows">
            </th>
            <th>Class Code</th>
            <th>Min Grade</th>
            <th align="center">Max Grade</th>
            <th align="center">Grade</th>
            <th align="center">GPA</th>
            {{-- <th align="center" colspan="2">Action</th> --}}
        </tr>
        </thead>
        <tbody id="content1">
            <form method="POST" action="{{ route('delete-uadate-grade-criteria') }}">
                @csrf
                <button style="margin-left: 0.5rem;margin-bottom: 0.5rem;" name="delete" onclick="return confirm('Are you sure?')"
                        class="btn btn-danger" type="submit" value="delete">Delete </button>
                    <button style="margin-left: 0.5rem;margin-bottom: 0.5rem;"
                        class="btn btn-primary" typex="submit" name="update"
                        value="update">Update </button>
                        <button name="add" style="margin-left: 0.5rem;margin-bottom: 0.5rem;" type="button" class="modalbtnstyle btn btn-primary" data-toggle="modal"
                        data-target="#extrahostelfeepkgModal"> Add New</button>
        @foreach( $grades as $key=>$row )
        {{-- @foreach($grades as $key=>$item) --}}
            <tr>
                {{-- <form action="{{route('update-batch-grade')}}" method="post">
                    @csrf --}}

                <input type="hidden" name="rowid" value="{{$row->row_id}}">
                <input type="hidden" name="class_code" value="{{$c_code}}">
                <td></td>
                <td><input type="checkbox" name="selectedOfferNumberss[{{ $key }}]"
                    value="{{ $row->row_id }}">
            </td>
<td align="center"><input readonly type="text" name="class_code[{{ $key }}]" class="form-control" value="{{$row->class_code}}"></td>
<td align="center"><input type="text" name="min_grade[{{ $key }}]" class="form-control" value="{{$row->min_grade}}"></td>
<td align="center"><input type="text" name="max_grade[{{ $key }}]" class="form-control" value="{{$row->max_grade}}"></td>
<td align="center"><input type="text" name="grade[{{ $key }}]" class="form-control" value="{{$row->grade}}"></td>
<td align="center"><input type="text" name="gpa[{{ $key }}]" class="form-control" value="{{$row->gpa}}"></td>
             {{-- <td><input name="submit" type="submit" class="btn btn-primary" value="Update"></td> --}}
                <td>
                    {{-- <form action="{{route('delete-batch-grade-criteria')}}" method="get">
                        @csrf
                        <input name="c_c_id" type="hidden" value="{{$c_code}}">
                        <input name="submit" type="submit" class="btn btn-primary" value="Delete">
                    </form> --}}
                </td>
            </tr>
        @endforeach
    </form>

        </tbody>
    </table>
</div>
{{-- ************************************************************************************************ --}}
{{--





                <div class="text-right">
                    <button type="button" class="btn btn-primary" onclick="AddRow(this);">Add Further Grade</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>

            </form> --}}

        </div>
    </div>
{{--************Qualification Model************************************************************--}}
<div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
   <div class="modal-content">
       <div class="modal-header">
           <h5 class="modal-title" id="extrahostelfeepkgModalLabel"> Academic Information</h5>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
           </button>
       </div>
       <div class="modal-body">
           <form action="{{url('add/new/grade/criteria')}}" method='Post'>
               @csrf
               <div class="table-responsive">
                <table class="table color-table primary-table">

                    <thead>
                    <tr>
                        <th>Class Code</th>
                        <th>Min Grade</th>
                        <th align="center">Max Grade</th>
                        <th align="center">Grade</th>
                        <th align="center">GPA</th>
                    </tr>
                    </thead>
                    <tbody id="content1">
                        <form method="POST" action="{{ route('delete-uadate-grade-criteria') }}">
                            @csrf
                            <?php
                            $cc_code=DB::select("select class_code from main_class_codes
                            where class_code_id = '".$c_code."'");
                            ?>
                        <tr>
                            {{-- <input type="hidden" name="rowid" value="{{$row->row_id}}"> --}}
                            <input type="hidden" name="class_code_id" value="{{$c_code}}">
            <td align="center"><input type="text" name="class_code" class="form-control" value="{{$cc_code[0]->class_code}}"></td>
            <td align="center"><input type="text" name="min_grade" class="form-control" value=""></td>
            <td align="center"><input type="text" name="max_grade" class="form-control" value=""></td>
            <td align="center"><input type="text" name="grade" class="form-control" value=""></td>
            <td align="center"><input type="text" name="gpa" class="form-control" value=""></td>
                            <td>
                            </td>
                        </tr>
                </form>

                    </tbody>
                </table>
            </div>
           <div class="col-md-4"></div>
           <div class="col-md-4"></div>
           <div class="col-md-4" style="margin-left: 76rem;">
               <div class='input-group' style="margin-top: 3px;">
                   {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                   <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                       <i
                           class="fa fa-plus-circle"></i>Submit
                   </button>
               </div>

           </div>
           </form>
       </div>

       {{-- <div class="modal-footer">
       <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
       <button type="button" class="addrowbtn add-row">Add Row</button>
       <div style="margin-left: 890px;">
       <button type="button" class="closebtn" data-dismiss="modal">Close</button>
       <button type="button" class="applychangesbtn">Apply changes</button>
   </div>
</div> --}}
   </div>
</div>
</div>
{{--*****************************************************************************--}}
@endsection
@section('script')

    <script>
        function AddRow(e) {

            // let table = document.getElementById('tbl_grade');
            let tbl_row = document.getElementById('tbl_row');
            let row = document.querySelectorAll('tbody .tr_row')[0];

            let tbl_row_len = document.getElementById('tbl_row').children.length;
            let row_length = ++tbl_row_len;
            console.log(tbl_row_len)

            let clone = row.cloneNode(true);

            clone.children[2].children[0].value = 0;
            clone.children[2].children[0].name = 'batch_grade['+row_length+'][min_grade]';
            clone.children[3].children[0].value = 0;
            clone.children[3].children[0].name = 'batch_grade['+row_length+'][max_grade]';
            clone.children[4].children[0].value = '';
            clone.children[4].children[0].name = 'batch_grade['+row_length+'][grade]';
            clone.children[5].children[0].value = 0;
            clone.children[5].children[0].name = 'batch_grade['+row_length+'][gpa]';

            tbl_row.appendChild(clone);
        }

        function delRow(e) {
            let row = e.parentNode.parentNode;
            row.parentNode.removeChild(row);
        }
        document.addEventListener("DOMContentLoaded", function () {
    const selectAllCheckbox = document.getElementById("selectAllRows");
    const rowCheckboxes = document.querySelectorAll("input[name^='selectedOfferNumberss']");

    selectAllCheckbox.addEventListener("change", function () {
        const isChecked = selectAllCheckbox.checked;

        rowCheckboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
    });
});
    </script>

@endsection
