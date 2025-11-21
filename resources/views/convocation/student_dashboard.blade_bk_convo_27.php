@extends('layout.convocationmain')
@section('title','Convocation Dashboard')

@section('convocationmain')

    <style>
        .page-wrapper {
            background-color: #fff;
        }


        .one_sf {
            background: #0080001a !important;
            border-radius: 10px !important;
            height: 400px;
            /* vertical-align: middle !important; */
            /* position: relative; */
            flex: 0 0 49%;
            max-width: 49%;
        }

        .one_sf_row {
            gap: 10px;
            padding-top: 50px !important;
        }

        .one_sf_row .one_sf:nth-child(1) {
            flex: 0 0 25%;
            max-width: 25%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .one_sf_row .one_sf:nth-child(2) {
            flex: 0 0 74%;
            max-width: 74%;
            padding: 0px 50px;
            margin: 0;
        }

        .one_sf_row .one_sf:nth-child(2) table tr td {
            padding: 15px 0;
            border-bottom: 1px solid #fff;
        }

        .one_sf_row .one_sf:nth-child(2) table tr:last-child td {
            border: 0;
        }

        .one_sf .img21 {
            border-radius: 10px;
        }

        @media screen and (max-width: 1024px) {
            .one_sf_row .one_sf:nth-child(2) {
                flex: 0 0 73%;
                max-width: 73%;
            }

            .one_sf_row .one_sf:nth-child(4) {
                flex: 0 0 100%;
                max-width: 100%;
                height: 100%;
            }

            .one_sf_row .one_sf:nth-child(4) {
                margin-top: 0px !important;
                padding-bottom: 20px !important;
            }
        }

        @media screen and (max-width: 768px) {
            /* Add this on 768 */
            .one_sf_row .one_sf:nth-child(1) p strong {
                display: block;
                font-weight: 600 !important;
            }

            .one_sf_row .one_sf:nth-child(1) p:not(:last-child) {
                margin-bottom: 14px !important;
            }

            center.print_btn {
                display: flex;
                gap: 10px;
                justify-content: center;
            }

            center.print_btn a {
                font-size: 12px;
            }
        }

        @media screen and (max-width: 600px) {
            /*.img21{*/
            /*    margin-top: 76px;*/
            /*    width: 220px;*/
            /*    height: 150px;*/
            /*}*/
            /*.one_sf_row .one_sf:nth-child(1) {*/
            /*    flex: 0 0 25%;*/
            /*    max-width: 100%;*/
            /*    display: flex;*/
            /*    align-items: center;*/
            /*    justify-content: center;*/
            /*}*/
            /*.one_sf:nth-child(2) {*/
            /*    flex: 0 0 74%;*/
            /*    max-width: 100%;*/
            /*    !* padding: 0px 50px; *!*/
            /*    margin: 0;*/
            /*}*/
            .one_sf_row .one_sf:nth-child(1) {
                padding: 20px;
            }

            .one_sf_row .one_sf:nth-child(1), .one_sf_row .one_sf:nth-child(2) {
                flex: 0 0 100%;
                max-width: 100%;
                height: 100%;
            }

            .one_sf_row .one_sf:nth-child(2) h3 {
                font-size: 20px;
            }


        }


    </style>

    {{--    @foreach($students as $key =>$project)--}}

    @php
        $date_hard_code='2024-02-13';
        $to_date =date('Y-m-d');

       // dd($userdata[0]->project_id);
    @endphp
    <div class="container-fluid" style="background-color: white">
        <div class="row one_sf_row">
            <div class="col-lg-3 col-md-9 col-sm-12 one_sf">
                <div class="white-box text-center" data-aos="fade-down"
                     data-aos-easing="linear" data-aos-duration="2000">
                    <?php

                    $image = '';
                    //if ($val->ticket_owner_type == 'Student'  ){
                    $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                        ->where('student_id', $userdata[0]->student_id)
                        ->first();

                    isset($image_blob) ? $image = $image_blob->pic : '';
                    ?>
                    <img class="img21"
                         src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}">
                    <p style="margin-bottom: 0; margin-top: 30px;">
                        <strong>Email:</strong> {{$userdata[0]->student_email}}</p>
                    <p style="margin-bottom: 0;"><strong>Roll No:</strong> {{$userdata[0]->roll_no}}</p>

                </div>
            </div>
            <div class="col-lg-9 col-md-9 col-sm-12 empinfo one_sf">

                <h3 class="box-title m-t-40">Personal Information</h3>
                <div class="table-responsive">
                    <table class="table" style="overflow: hidden;">
                        <tbody>
                        <tr>
                            <td width="390">Student Name :</td>
                            <td> {{$userdata[0]->student_name}} </td>
                        </tr>
                        <tr>
                            <td>Father Name :</td>
                            <td> {{$userdata[0]->father_name}} </td>
                        </tr>
                        <tr>
                            <td>Date Of Birth :</td>
                            <td> {{date('d-M-Y',strtotime($userdata[0]->dob))}} </td>
                        </tr>
                        <tr>
                            <td>Gender :</td>
                            <td> {{$userdata[0]->gender}} </td>
                        </tr>
                        <tr>
                            <td>Cell :</td>
                            <td> {{$userdata[0]->student_cell_no}} </td>
                        </tr>
                        <tr>
                            <td>Student CNIC (Enter without dash) :</td>
                            <!-- <td>  -->
                            <!-- $user_profile->nic | -->
                            <!-- <div class=" label label-table label-danger">Expire Date :</div> -->
                            <td>{{$userdata[0]->student_nic}} </td>
                            <!-- </td> -->
                        </tr>
                        <tr>
                            <td>Student Status :</td>
                            <td> {{$userdata[0]->status}} </td>
                        </tr>


                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12"></div>


            @if($userdata[0]->convocation == 'Yes')
                <center>
                    <div class="col-lg-12 col-md-12 col-sm-12" style="margin-top: 40px;">
                        <h3>You Have Already Submitted Your Response Thanks</h3>
                    </div>
                    @elseif($userdata[0]->convocation == 'No')
                        <h3>You Have Already Submitted Your Response Thanks</h3>
                </center>
            @else

                {{--        @if($to_date<=$date_hard_code && $userdata[0]->project_id!=4)--}}
                <div class="col-lg-3 col-md-4 col-sm-12 one_sf" style="margin-top: 40px;">
                    {{--                <center> <h4 style="font-weight: bolder;padding-top: 22px;"> Are you willing to attend this Degree Award Ceremony</h4></center>--}}
                    <center><h4 style="font-weight: bolder;padding-top: 22px;"> Are you willing to attend Convocation
                            2025</h4></center>
                    <center>

                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-4 form-select required" style="padding-bottom: 28px;">
                                {{--                            <label>Degree Award Status</label>--}}
                                <label>Convocation Status</label>
                                <form class="form" method="post" action="{{route('convocation-save')}}">
                                    @CSRF
                                    <select class="form-control" id="transaction_mode" name="transaction_mode" required>
                                        <option value="slct">Select Option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                    @if( $errors->first('transaction_mode') )
                                        <div class="text-danger">
                                            {{ $errors->first('transaction_mode') }}
                                        </div>
                                @endif
                            </div>

                            <div class="col-md-4">

                                <label>Convocation </label>
                                <input type="text" readonly class="form-control" value="27th Convocation">
                                {{--                            <input type="text"  readonly class="form-control" value="18th Degree Awarding Ceremony">--}}
                                <input type="hidden" name="convo" class="form-control" value="29">
                            </div>

                        </div>


                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-4">
                                <label>Student CNIC (Enter without dash)</label>
                                <input type="text" class="form-control" value="{{$userdata[0]->student_nic}}">
                            </div>
                            <div class="col-md-4">
                                <label>Student Email</label>
                                <input type="text" class="form-control" value="{{$userdata[0]->student_email}}">
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8" style="padding-bottom: 20px;">
                                <label>Student Address</label>
                                <input type="text" class="form-control" value="{{$userdata[0]->current_address}}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                            </div>
                            <div class="col-md-8">

                                @php
                                    $std_info_1=DB::table('students_enrollment_report')->where('student_id',$userdata[0]->student_id)->first();
                                                        $std_banks_list = DB::select("select detail_account_title,detail_account_id
                                                        from detail_chart_of_accounts
                                                        where detail_account_id in (select bank_id from sp_std_voucher_banks
                                                        where project_id=".$std_info_1->project_id." and status='Active')");
                                @endphp
                                <select class="form-select form-control select2" id="check_transport_voucher_bank_id"
                                        name="convo_voucher_bank_id" required>
                                    <option value="">--- Choose Bank---</option>
                                    @foreach ($std_banks_list as $key => $val)
                                        <option
                                            value="{{ $val->detail_account_id }}">{{ $val->detail_account_title }}</option>
                                    @endforeach
                                </select>
                                @if( $errors->first('convo_voucher_bank_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('convo_voucher_bank_id') }}
                                    </div>
                                @endif
                            </div>

                        </div>
                    </center>
                </div>
                {{--            @elseif($userdata[0]->project_id==4)--}}

                {{--                <div class="col-lg-3 col-md-4 col-sm-12 one_sf" style="margin-top: 40px;">--}}
                {{--                    <center> <h4 style="font-weight: bolder;padding-top: 22px;"> Are you willing to attend this Degree Award Ceremony</h4></center>--}}
                {{--                    <center>--}}

                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-2"></div>--}}
                {{--                            <div class="col-md-4 form-select required" style="padding-bottom: 28px;">--}}
                {{--                                <label>Degree Award Status</label>--}}
                {{--                                <form class="form" method="post" action="{{route('convocation-save')}}">--}}
                {{--                                    @CSRF--}}
                {{--                                    <select class="form-control" id="transaction_mode" name="transaction_mode" required>--}}
                {{--                                        <option value="slct">Select Option</option>--}}
                {{--                                        <option value="Yes" >Yes</option>--}}
                {{--                                        <option value="No">No</option>--}}
                {{--                                    </select>--}}
                {{--                                    @if( $errors->first('transaction_mode') )--}}
                {{--                                        <div class="text-danger">--}}
                {{--                                            {{ $errors->first('transaction_mode') }}--}}
                {{--                                        </div>--}}
                {{--                                @endif--}}
                {{--                            </div>--}}

                {{--                            <div class="col-md-4">--}}

                {{--                                <label>Convocation </label>--}}
                {{--                                <input type="text"  readonly class="form-control" value="26th Convocation">--}}
                {{--                                <input type="hidden" name="convo"  class="form-control" value="28">--}}
                {{--                            </div>--}}

                {{--                        </div>--}}


                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-2"></div>--}}
                {{--                            <div class="col-md-4">--}}
                {{--                                <label>Student Nic</label>--}}
                {{--                                <input type="text" class="form-control" value="{{$userdata[0]->student_nic}}">--}}
                {{--                            </div>--}}
                {{--                            <div class="col-md-4">--}}
                {{--                                <label>Student Email</label>--}}
                {{--                                <input type="text" class="form-control" value="{{$userdata[0]->student_email}}">--}}
                {{--                            </div>--}}

                {{--                        </div>--}}
                {{--                        <br>--}}
                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-2"></div>--}}
                {{--                            <div class="col-md-8" style="padding-bottom: 20px;">--}}
                {{--                                <label>Student Address</label>--}}
                {{--                                <input type="text" class="form-control" value="{{$userdata[0]->current_address}}">--}}
                {{--                            </div>--}}
                {{--                        </div>--}}

                {{--                        <div class="row">--}}
                {{--                            <div class="col-md-2">--}}
                {{--                            </div>--}}
                {{--                            <div class="col-md-8">--}}

                {{--                                @php--}}
                {{--                                    $std_info_1=DB::table('students_enrollment_report')->where('student_id',$userdata[0]->student_id)->first();--}}
                {{--                                                        $std_banks_list = DB::select("select detail_account_title,detail_account_id--}}
                {{--                                                        from detail_chart_of_accounts--}}
                {{--                                                        where detail_account_id in (select bank_id from sp_std_voucher_banks--}}
                {{--                                                        where project_id=".$std_info_1->project_id." and status='Active')");--}}
                {{--                                @endphp--}}
                {{--                                <select class="form-select form-control select2" id="check_transport_voucher_bank_id" name="convo_voucher_bank_id" required>--}}
                {{--                                    <option value="">--- Choose Bank---</option>--}}
                {{--                                    @foreach ($std_banks_list as $key => $val)--}}
                {{--                                        <option value="{{ $val->detail_account_id }}">{{ $val->detail_account_title }}</option>--}}
                {{--                                    @endforeach--}}
                {{--                                </select>--}}
                {{--                                @if( $errors->first('convo_voucher_bank_id') )--}}
                {{--                                    <div class="text-danger">--}}
                {{--                                        {{ $errors->first('convo_voucher_bank_id') }}--}}
                {{--                                    </div>--}}
                {{--                                @endif--}}
                {{--                            </div>--}}

                {{--                        </div>--}}
                {{--                    </center>--}}
                {{--                </div>--}}
                {{--            @endif--}}

            @endif


        </div>
    </div>


    {{--    ****************************Attendance*************************************************--}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary">


                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>
                                    <div class="table-responsive m-t-40 d-none" id="coa_account"
                                         style="margin-top: -8px;">
                                        <h1 style="text-align: center">Fill the Information Below For Convocation</h1>
                                        {{--                                        <sub>Only Allow Blood Relatives i.e Parents, Siblings, </sub>--}}

                                        <input type="hidden" name="std_id" value="{{$userdata[0]->student_id}}">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive form-group">
                                                    <table id="tblSaleInvoice"
                                                           class="table table-striped table-bordered table-sm "
                                                           style="text-align: center;">
                                                        <thead>
                                                        <tr align="center">
                                                            {{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
                                                            {{--                                                                                           class="btn btn-xs btn-success"--}}
                                                            {{--                                                                                           href="javascript:void(0);">Add</a></td>--}}
                                                            <td style="width: 300px;">Guest Name</td>
                                                            <td style="width: 300px;">Guest Nic</td>
                                                            <td style="width: 120px;">Relationship With Guest</td>
                                                            {{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
                                                            {{--                                                                                           class="btn btn-xs btn-success" href="javascript:void(0);">--}}
                                                            {{--                                                                        Add</a></td>--}}
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <div id="grid_row_1" data-row_id="1">
                                                            <tr>

                                                                <td>
                                                                    <input style="min-width: 200px;" required
                                                                           placeholder="1st Guest Name" type="text"
                                                                           class="form-control " name="s_name"
                                                                           id="student_detail_description_1"/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" required
                                                                           type="text" pattern="\d*" maxlength="13"
                                                                           oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                                                           class="form-control fpDecimal" name="s_nic"
                                                                           placeholder="CNIC No accept only 13 digit without dashes"
                                                                           id="student_detail_rate_1" value=""/>
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 200px;" required
                                                                           type="text" class="form-control" name="s_rel"
                                                                           id="student_detail_rate_1" value=""
                                                                           placeholder="Relationship With Guest"/>
                                                                </td>


                                                            </tr>
                                                            {{--                                                            <tr >--}}
                                                            {{--                                                                <td>--}}
                                                            {{--                                                                    <input style="min-width: 200px;" placeholder="2nd Guest Name" type="text" class="form-control " name="s_name_2" id="student_detail_description_2"/>--}}
                                                            {{--                                                                </td>--}}
                                                            {{--                                                                <td>--}}
                                                            {{--                                                                    <input style="min-width: 200px;" type="text" pattern="\d*" maxlength="13" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control fpDecimal" name="s_nic_2" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_1" value=""/>--}}
                                                            {{--                                                                </td>--}}
                                                            {{--                                                                <td>--}}
                                                            {{--                                                                    <input style="min-width: 200px;" type="text" class="form-control" name="s_rel_2" id="student_detail_rate_2" value="" placeholder="Relationship With Guest"/>--}}
                                                            {{--                                                                </td>--}}
                                                            {{--                                                            </tr>--}}
                                                        </div>

                                                        {{--                                                            <tr id="grid_row_1" data-row_id="1">--}}
                                                        {{--                                                                <td style="vertical-align: middle;">--}}
                                                        {{--                                                                    <a onclick="removeRow(this);" title="Remove"--}}
                                                        {{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
                                                        {{--                                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" required  placeholder="Guest Name" type="text" class="form-control " name="student_detail[1][s_name]" id="student_detail_description_1" pattern="[a-zA-Z'-'\s]*"/>--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" required type="text" pattern="\d*" maxlength="13" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control fpDecimal" name="student_detail[1][s_nic]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_1" value=""/>--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" required type="text" class="form-control" name="student_detail[1][s_rel]" id="student_detail_rate_1" value="" placeholder="Relationship With Guest"/>--}}
                                                        {{--                                                                      </td>--}}




                                                        {{--                                                                <td style="vertical-align: middle;">--}}
                                                        {{--                                                                    <a onclick="removeRow(this);" title="Remove"--}}
                                                        {{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
                                                        {{--                                                                    </td>--}}
                                                        {{--                                                            </tr>--}}
                                                        {{--                                                            <tr id="grid_row_2" data-row_id="2">--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" placeholder="Guest Name" type="text" class="form-control " name="student_detail[2][s_name_2]" id="student_detail_description_2" pattern="[a-zA-Z'-'\s]*"/>--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" type="text" pattern="\d*" maxlength="13" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control fpDecimal" name="student_detail[2][s_nic_2]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_1" value=""/>--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                                <td>--}}
                                                        {{--                                                                    <input style="min-width: 200px;" type="text" class="form-control" name="student_detail[2][s_rel_2]" id="student_detail_rate_2" value="" placeholder="Relationship With Guest"/>--}}
                                                        {{--                                                                </td>--}}
                                                        {{--                                                            </tr>--}}
                                                        </tbody>
                                                        <tfoot>
                                                        </tfoot>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <center class="print_btn">
                                        @if($userdata[0]->convocation == 'No')

                                            <div class="btn btn-primary">

                                            </div>

                                        @elseif($userdata[0]->convocation == 'Yes')

                                            <!--                                            --><?php //if($to_date<=$date_hard_code && $userdata[0]->project_id!=4){ ?>
                                            <div class="btn btn-primary">
                                                @php
                                                    $get_voucher_no=DB::table('student_bank_voucher_detail')
                                                    ->where(['student_id'=>$userdata[0]->student_id,'detail_account_id'=>13])->orderby('voucher_no','desc')->first();
                                                @endphp


                                                <a href="{{url('convo/req/voucher').'/'.encrypt($get_voucher_no->voucher_no)}}/Fee"
                                                   target="_blank" class="btn btn-success">Print Voucher</a>
                                                {{--                                                <?php } elseif($userdata[0]->project_id==4){ ?>--}}

                                                {{--                                                    <a href="{{url('convo/req/voucher').'/'.encrypt($get_voucher_no->voucher_no)}}/Fee" class="btn btn-success">Print Voucher</a>--}}

                                                {{--                                              <?php } ?>--}}

                                            </div>
                                            {{--                                            <div class="btn btn-primary">--}}

                                            {{--                                                @php--}}
                                            {{--                                                    //Token Generation--}}
                                            {{--                                                    $curl = curl_init();--}}

                                            {{--                                                    curl_setopt_array($curl, array(--}}
                                            {{--                                                    // CURLOPT_URL => 'https://testcheckout.kuickpay.com/api/KPToken',--}}
                                            {{--                                                    CURLOPT_URL => 'https://checkout.kuickpay.com/api/KPToken',--}}
                                            {{--                                                    CURLOPT_RETURNTRANSFER => true,--}}
                                            {{--                                                    CURLOPT_ENCODING => '',--}}
                                            {{--                                                    CURLOPT_MAXREDIRS => 10,--}}
                                            {{--                                                    CURLOPT_TIMEOUT => 0,--}}
                                            {{--                                                    CURLOPT_FOLLOWLOCATION => true,--}}
                                            {{--                                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,--}}
                                            {{--                                                    CURLOPT_CUSTOMREQUEST => 'POST',--}}
                                            {{--                                                    CURLOPT_POSTFIELDS =>'{--}}
                                            {{--                                                    "institutionID": "00140",--}}
                                            {{--                                                    "kuickpaySecuredKey": "o8epOhXEMIOMgS/EAa/dYgw0txVwmdexds82KUlYIMk="--}}
                                            {{--                                                    }',--}}
                                            {{--                                                    CURLOPT_HTTPHEADER => array(--}}
                                            {{--                                                    'Content-Type: application/json'--}}
                                            {{--                                                    ),--}}
                                            {{--                                                    ));--}}

                                            {{--                                                    $response = curl_exec($curl);--}}
                                            {{--                                                    //dd($response);--}}
                                            {{--                                                    $token_decode=json_decode($response);--}}
                                            {{--                                                    //dd($token_decode,$token_decode->auth_token);--}}
                                            {{--                                                    //$token= isset($response->auth_token)?$response->auth_token:'-';--}}
                                            {{--                                                    $token= $token_decode->auth_token;--}}
                                            {{--                                                    //curl_close($curl);--}}


                                            {{--                                                    //Signature Generation--}}
                                            {{--                                                    //$InstitutionID = "01234";--}}
                                            {{--                                                    $InstitutionID = "00140";--}}
                                            {{--                                                    $OrderID = $get_voucher_no->voucher_no;--}}
                                            {{--                                                    $Amount = 10;--}}
                                            {{--                                                    //$KuickpaySecuredKey = "xWX+A8qbYkLgHf3e/pu6PZiycOGc0C/YXOr3XislvxI=";--}}
                                            {{--                                                    $KuickpaySecuredKey = "o8epOhXEMIOMgS/EAa/dYgw0txVwmdexds82KUlYIMk=";--}}

                                            {{--                                                    // Concatenate the values--}}
                                            {{--                                                    $data_to_hash = $InstitutionID . $OrderID . $Amount . $KuickpaySecuredKey;--}}

                                            {{--                                                    // Calculate the MD5 hash--}}
                                            {{--                                                    $md5_hash = isset($data_to_hash)?md5($data_to_hash):'-';--}}
                                            {{--                                                @endphp--}}




                                            {{--                                                        <form method="POST"--}}
                                            {{--                                                              action="https://checkout.kuickpay.com/api/Redirection">--}}
                                            {{--                                                            <input type="hidden" name="OrderID"--}}
                                            {{--                                                                   value="{{$get_voucher_no->voucher_no}}">--}}
                                            {{--                                                            <input type="hidden" name="MerchantName"--}}
                                            {{--                                                                   value="HU">--}}
                                            {{--                                                            <input type="hidden" name="InstitutionID"--}}
                                            {{--                                                                   value="{{$InstitutionID}}">--}}

                                            {{--                                                            <input type="hidden" name="Amount"--}}
                                            {{--                                                                   value="{{$Amount}}">--}}
                                            {{--                                                            <input type="hidden"--}}
                                            {{--                                                                   name="TransactionDescription"--}}
                                            {{--                                                                   value="N/A">--}}
                                            {{--                                                            <input type="hidden" name="CustomerMobileNumber"--}}
                                            {{--                                                                   value="{{isset($userdata[0]->student_cell_no)?$userdata[0]->student_cell_no:'-'}}">--}}
                                            {{--                                                            <input type="hidden" name="CustomerEmail"--}}
                                            {{--                                                                   value="{{isset($userdata[0]->student_email)?$userdata[0]->student_email:'-'}}">--}}
                                            {{--                                                            <input type="hidden" name="SuccessUrl"--}}
                                            {{--                                                                   value="{{route('success-page')}}">--}}
                                            {{--                                                            <input type="hidden" name="FailureUrl"--}}
                                            {{--                                                                   value="fail.com">--}}
                                            {{--                                                            <input type="hidden" name="OrderDate"--}}
                                            {{--                                                                   value="{{date('d-M-Y')}}">--}}
                                            {{--                                                            <input type="hidden" name="CheckoutUrl"--}}
                                            {{--                                                                   value="check.com">--}}
                                            {{--                                                            <input type="hidden" name="Token"--}}
                                            {{--                                                                   value="{{$token}}">--}}

                                            {{--                                                            <input type="hidden" name="GrossAmount"--}}
                                            {{--                                                                   value="{{$Amount}}">--}}
                                            {{--                                                            <input type="hidden" name="TaxAmount" value="0">--}}
                                            {{--                                                            <input type="hidden" name="Discount" value="0">--}}
                                            {{--                                                            <input type="hidden" name="Signature"--}}
                                            {{--                                                                   value="{{$md5_hash}}">--}}
                                            {{--                                                            --}}{{--                                                                        @if($amount_total==$balance_total)--}}
                                            {{--                                                            <button type="submit" class="btn btn-primary">--}}
                                            {{--                                                                Pay Now KuickPay--}}
                                            {{--                                                            </button>--}}
                                            {{--                                                            --}}{{--                                                                        @else--}}
                                            {{--                                                            --}}{{--                                                                        <h1>Please contact SFC</h1>--}}
                                            {{--                                                            --}}{{--                                                                        @endif--}}

                                            {{--                                                        </form>--}}
                                            {{--                                            </div>--}}

                                            <div class="btn btn-primary">
                                                <a href="{{route('convocation-pdf')}}" target="_blank"
                                                   class="btn btn-success">Print Form</a>
                                            </div>

                                        @else
                                            {{--                                            @if($to_date<=$date_hard_code && $userdata[0]->project_id!=4)--}}
                                            <div class="btn btn-primary">
                                                <input type="submit" value="Submit" class="btn btn-success">
                                            </div>
                                            {{--                                            @elseif($userdata[0]->project_id==4)--}}
                                            {{--                                                <div class="btn btn-primary">--}}
                                            {{--                                                    <input type="submit" value="Submit" class="btn btn-success">--}}
                                            {{--                                                </div>--}}
                                            {{--                                            @endif--}}
                                        @endif
                                    </center>
                                    </form>
                                </div>


                                {{--                                *******************************************************--}}


                            </div>


                        </div>


                        {{--                        *************************************************************--}}


                        {{--                        **************************************************--}}

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--            *****************************************************************************--}}


    </div>


    </div>






    <div id="responsive-modal2" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Important
                        Notice!</h4>
                    {{--                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--}}
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>


                <div class="modal-body" style="overflow: auto; ">


                    <img
                        style="width: 100%; "
                        src="{{url('/')}}/public/convo2025/convo_2025.jpeg"></img>

                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>

@endsection




@section('script')

    {{--    ************************************************************--}}

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    {{--    *******************************************************--}}




    <script>

        $("#transaction_mode").on('change', function () {

            if (this.value == "Yes") {
                $('#coa_account').removeClass('d-none');
                // $("[name='official_doc']").attr('required',true);


                // $('input[name=official_doc]').val('');
                // $('input[name=start_date]').val('');
            } else {
                $('#coa_account').addClass('d-none');

                // $("[name='official_doc']").removeAttr('required');

                // $('#start_date').removeClass('d-none');
                // $("[name='start_date']").attr('required',true);

            }


        })

        // $(document).on('change', '#transaction_mode', function () {
        //     let transaction_mode = $('#transaction_mode').val();
        //
        //     const data = {
        //         transaction_mode: transaction_mode
        //     };
        //     if(transaction_mode == "slct") {
        //         $('#coa_account').removeClass('d-none');
        //
        //         $('#coa_account').addClass('d-none');
        //
        //     }
        //     if (transaction_mode == "MDF") {
        //         $('#coa_account').removeClass('d-none');
        //
        //     }
        //     if (transaction_mode == "withoutmdf") {
        //
        //         $('#coa_account').addClass('d-none');
        //     }
        //     $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     $.ajax({
        //         type: 'POST',
        //         url: '/ums_hamdard/public/ord/transactionMode',
        //         data: data,
        //         success: function (data) {
        //             $().html(data.html);
        //         }
        //     });
        // });

        $(document).ready(function () {
            // responsive table
            $("#responsive-modal2").modal('show');
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 200px;" placeholder="Guest Name" type="text" class="form-control "  name="student_detail[' + $grid_row + '][s_name]" id="student_detail_description_' + $grid_row + '" />';
            $html += '</td>';
            $html += '<td>';
            // $html += '<input style="min-width: 100px;" onchange="calculateRowTotal(this);"  type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][dob]" id="student_detail_rate_' + $grid_row + '" value="" />';
            $html += '<input style="min-width: 200px;" type="text" maxlength="13" class="form-control" name="student_detail[' + $grid_row + '][s_nic]" placeholder="CNIC No accept only 13 digit without dashes" id="student_detail_rate_' + $grid_row + '" value=""/>';
            $html += '</td>';
            $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][check]" id="student_detail_qty_' + $grid_row + '" value="" />';
            $html += '<input style="min-width: 200px;" type="text" class="form-control" name="student_detail[' + $grid_row + '][s_rel]" id="student_detail_qty_' + $grid_row + '" value="" placeholder="Relationship With Guest"/>';
            $html += '</td>';

            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            setFieldFormat();
            $('#student_detail_product_id_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    <script>
        $(document).ready(function () {
            // responsive table

            $('#example26').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

    </script>
@endsection
