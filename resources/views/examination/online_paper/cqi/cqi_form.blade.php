
@extends('layout.main')
@section('title','CQI Form')

@section('main')
<style>


    /* Style the tab */
    .tab {
        overflow: hidden;
        /* border: 1px solid #ccc; */
        background-color: #f1f1f1;
    }

    /* Style the buttons inside the tab */
    .tab button {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 3px 22px;
        transition: 0.3s;
        font-size: 14px;
    }

    /* Change background color of buttons on hover */
    .tab button:hover {
        color: #0076df;
    }

    /* Create an active/current tablink class */
    .tab button.active {
        border-bottom: 2px solid #006ed0;
        background-color: transparent;
        color: #006ed0;
        box-shadow: 0 0 0 1px #0076df inset;
    }

    .tab button.active2 {
        border: none;
        border-bottom: 2px solid #006ed0;
        background-color: transparent;
        color: #006ed0;
    }

    /* Style the tab content */
    .tabcontent {
        display: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-top: none;
    }

    .t-Region-headerItems--title h2 {
        border-bottom-right-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-bottom: 1px solid rgba(0, 0, 0, .075);
        width: 100%;
        font-size: 1.0rem;
        font-weight: 500;
        line-height: 2.4rem;
        display: flex;
        align-items: center;
    }


</style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">
                Continuous Quality Improvement (CQI) Form
            </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">CQI Form</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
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
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <h2 style="font-weight: 700;">Continuous Quality Improvement (CQI) Form</h2>
                    <hr>
                    <h4 style="color: #800000;">
                      <ul>
                          <li>Continual Quality Improvement (CQI) provides closing the loop of an assessment process.</li>
                          <li>This is done in CQI section where the Lecturers/Instructors of the course would suggest suitable actions to be taken for the next implementation of the course.</li>
                          <li>The suggestion is suggested to improve the quality of CLOs, PLOs, and PEOs according to targeted KPI.</li>
                          <li>The respective lecturer can do the analysis for determining the achievement of related CLO.</li>
                          <li>The analysis results will then determine the appropriate actions for CQI.</li>
                      </ul>
                    </h4>
                </div>
                <div class="tab">
                    <button class="tablinks active2" onclick="openCity(event, 'clo_plo_tab')">Enter CLO / PLO CQI</button>
                    <button class="tablinks" onclick="openCity(event, 'enter_suggestions_tab')">Enter Suggestions / Improvement</button>
                    <button class="tablinks" onclick="openCity(event, 'course_learning_tab')">View Course Learning Outcomes (CLO)</button>
                    <button class="tablinks" onclick="openCity(event, 'course_outline_tab')">View Course Outline</button>
                </div>

                <div id="clo_plo_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                         id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab"
                         aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R224100238082149529_heading">Enter CLO / PLO CQI</h2>
                            </div>
                            <div class="col-md-12">
                                <div class="card wizard-content">
                                    <div class="card-body" style="background: #dee2e6;">
                                        <section>
                                            {{--                            *****************************************************************************--}}
                                            <hr class="m-t-0 m-b-40">
                                            @if(session('error'))
                                                <div class="alert alert-danger">
                                                    {{ session('error') }}
                                                </div>
                                            @endif
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <form method="POST" action="{{route('clo-plo-post')}}">
                                                        @csrf
                                                        <input name="course_id" type="hidden" value="{{request('course_id')}}">
                                                        <input name="offer_no" type="hidden" value="{{request('offer_no')}}">
                                                    <div class="table-responsive form-group">
                                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                                               style="text-align: center;">
                                                            <thead>
                                                            <tr align="center">
                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                                           class="btn btn-xs btn-success"
                                                                                           href="javascript:void(0);">Add</a></td>

                                                                <td style="width: 10px;">CLO / PLO</td>
                                                                <td style="width: 500px;">Remarks</td>


                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                                           class="btn btn-xs btn-success"
                                                                                           href="javascript:void(0);">
                                                                        Add</a></td>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($enter_clo_plo as $key =>$val)

                                                                @php


                                                                   $row =$key+1;

                                                                @endphp
                                                            <tr id="grid_row_1" data-row_id="1" >
                                                                <td>
                                                                    <a onclick="removeRow(this);" title="Remove"
                                                                       style="height:30px"
                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                </td>

                                                                <td style="min-width: 100px;"><div class=""><select style="min-width: 100px;" class="form-control"  name="cqi[{{$row}}][clo_plo]" required="">
                                                                            <option value="">Choose --</option>
                                                                            @foreach($enter_clo_plo_list as $val_list)
                                                                            <option value="{{$val_list->co_id}}" @if($val->co_id==$val_list->co_id) selected @endif>{{$val_list->co_id}} </option>

                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </td>

                                                                <td>
                                                                    <input style="min-width: 300px;" type="text" required
                                                                           class="form-control "
                                                                           name="cqi[{{$row}}][remarks]"
                                                                           value="{{$val->remarks}}"
                                                                           maxlength="100"
                                                                    />
                                                                </td>

                                                                <td>
                                                                    <a onclick="removeRow(this);" title="Remove"
                                                                       style="height:30px"
                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                            </tbody>
{{--                                                            <tfoot>--}}
{{--                                                            </tfoot>--}}
                                                        </table>
                                                    </div>
                                                        <button class="btn btn-primary">submit</button>
                                                    </form>
                                                </div>
                                            </div>

{{--                                            <div class="row">--}}
{{--                                                <div class="col-md-4">--}}
{{--                                                    <div class="form-group ">--}}
{{--                                                        <input type="text" class="form-control" id="total_amounts" name="total_amount"--}}
{{--                                                               placeholder="Total Amount ">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                                <div class="form-group">--}}
{{--                                                    <input type="submit" class="btn btn-dark" value="submit">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <div id="enter_suggestions_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                         id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab"
                         aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
{{--                            <div class="t-Region-headerItems t-Region-headerItems--title">--}}
{{--                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>--}}

{{--                            </div>--}}
                            <div class="col-md-12 m-t-40">
                                <form method="POST" action="{{route('cqi-form-post')}}">
                                    @csrf
                                    <input value="{{$suggestion[0]->offer_no}}" type="hidden" name="offer_no">
                                    <input value="{{$suggestion[0]->course_id}}" type="hidden" name="course_id">
                                <ul style="list-style: none;">
                                    <li><h4>Reason(s) if F's Grade percentage is more than 20.</h4></li>
                                    <li><textarea id="w3review" name="f_grade" rows="4" cols="180">{{$suggestion[0]->comment_fgrade}}</textarea></li>
                                    <li><h4>
                                            Explain how you incorporated suggestions by previous teacher. If any suggestion was not considered, then please justify.</h4></li>
                                    <li><textarea id="w3review" name="pre_cqi_action" rows="4" cols="180">{{$suggestion[0]->previous_cqi_action_taken}}</textarea></li>
                                    <li><h4>Suggest any changes for future delivery of the course to improve student's performance.
                                        </h4></li>
                                    <li><textarea id="w3review" name="sugg_for_further" rows="4" cols="180">{{$suggestion[0]->suggestion_for_further_cqi}}</textarea></li>
                                </ul>
                                    <button class="btn btn-primary">Apply Changes</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>





                <div id="course_learning_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                         id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab"
                         aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems-title m-t-40">
{{--                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>--}}
                                <h2 class="t-Region-title" id="R224100238082149529_heading">View Course Learning Outcomes (CLO)</h2>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table color-bordered-table inverse-bordered-table">
                                                <thead>
                                                <tr>
                                                    <th>COID</th>
                                                    <th>CO Description</th>
                                                    <th>PO1</th>
                                                    <th>PO2</th>
                                                    <th>PO3</th>
                                                    <th>PO4</th>
                                                    <th>PO5</th>
                                                    <th>PO6</th>
                                                    <th>PO7</th>
                                                    <th>PO8</th>
                                                    <th>PO9</th>
                                                    <th>PO10</th>
                                                    <th>PO11</th>
                                                    <th>PO12</th>
                                                    <th>PO13</th>
                                                    <th>PO14</th>
                                                    <th>PO15</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($clo as $key => $val)
                                                <tr>
                                                    <td>{{isset($val->co_id)?$val->co_id:'-'}}</td>
                                                    <td>{{isset($val->co_description)?$val->co_description:'-'}}</td>
                                                    <td>{{isset($val->po1domainid)?$val->po1domainid:'-'}}</td>
                                                    <td>{{isset($val->po2domainid)?$val->po2domainid:'-'}}</td>
                                                    <td>{{isset($val->po3domainid)?$val->po3domainid:'-'}}</td>
                                                    <td>{{isset($val->po4domainid)?$val->po4domainid:'-'}}</td>
                                                    <td>{{isset($val->po5domainid)?$val->po5domainid:'-'}}</td>
                                                    <td>{{isset($val->po6domainid)?$val->po6domainid:'-'}}</td>
                                                    <td>{{isset($val->po6domainid)?$val->po7domainid:'-'}}</td>
                                                    <td>{{isset($val->po8domainid)?$val->po8domainid:'-'}}</td>
                                                    <td>{{isset($val->po9domainid)?$val->po9domainid:'-'}}</td>
                                                    <td>{{isset($val->po10domainid)?$val->po10domainid:'-'}}</td>
                                                    <td>{{isset($val->po11domainid)?$val->po11domainid:'-'}}</td>
                                                    <td>{{isset($val->po12domainid)?$val->po12domainid:'-'}}</td>
                                                    <td>{{isset($val->po13domainid)?$val->po13domainid:'-'}}</td>
                                                    <td>{{isset($val->po14domainid)?$val->po14domainid:'-'}}</td>
                                                    <td>{{isset($val->po15domainid)?$val->po15domainid:'-'}}</td>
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
                </div>





                <div id="course_outline_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                         id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab"
                         aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title m-t-40">
                                {{--                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>--}}
                                <h2 class="t-Region-title" id="R224100238082149529_heading">View Course Learning Outcomes (CLO)</h2>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table color-bordered-table inverse-bordered-table">
                                                <thead>
                                                <tr>
                                                    <th>Week No</th>
                                                    <th>Topic</th>
                                                    <th>Cos</th>
                                                    <th>Delivery Method</th>
                                                    <th>Assessment Method</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($co as $key => $val)
                                                <tr>
                                                    <td>{{$val->week_no}}</td>
                                                    <td><textarea id="1" name="1" rows="4" cols="80" readonly>{{$val->topic}}</textarea></td>
                                                    <td>{{$val->cos}}</td>
                                                    <td><textarea id="2" name="2" rows="4" cols="20" readonly>{{$val->delivery_method}}</textarea></td>
                                                    <td><textarea id="3" name="3" rows="4" cols="20" readonly>{{$val->assessment_method}}</textarea></td>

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

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
<script>
    $('#clo_plo_tab').show();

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



    var $grid_row = size = jQuery('#tblSaleInvoice >tbody >tr').length + 1;

    $(document).on('click', '#btnAddGrid', function () {

        $html = '';
        $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
        $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
        $html += '</td>';
        $html += '<td style="min-width: 100px;">';
        $html += '<div class="">';
        $html += '<select style="min-width: 100px;" class="form-control" id="cqi_' + $grid_row + '"  name="cqi[' + $grid_row + '][clo_plo]" required>';
        $html += '<option value="">Choose --</option>';
        @foreach($enter_clo_plo_list as $val)
            $html += '<option value="{{$val->co_id}}">{{$val->co_id}}</option>';
        @endforeach
        $html += '</select>';
        $html += '</div>';
        $html += '</td>'
        $html += '<td>';
        $html += '<input style="min-width: 100px;"   type="text"  class="form-control fpDecimal" maxlength="100" name="cqi[' + $grid_row + '][remarks]" id="remarks_' + $grid_row + '"  data-row_id="' + $grid_row + '"  required />';
        $html += '</td>';
        $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
        $html += '</tr>';
        $('#tblSaleInvoice tbody').append($html);
        $grid_row++;
    });

    function removeRow($obj) {
        var $row_id = $($obj).parent().parent().data('row_id');
        $('#grid_row_' + $row_id).remove();
        // calculateTotal();
    }
</script>

@endsection
