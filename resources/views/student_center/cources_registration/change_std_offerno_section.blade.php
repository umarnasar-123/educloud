@extends('layout.main')
@section('title', 'Change Student Offer No / Section')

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

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        }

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
            font-weight: 600;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: #0076df;
            border: none;
            border-radius: 2px;
            color: white;
            font-size: 0.8;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            background-color: #ffffff;
            color: #0076df;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                                            width: 250px !important;
                                                        } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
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

        table {
            width: 98%;
            margin-left: 14px;
        }

        .heading-maroon {
            border-bottom: 1px solid #CCC;
            padding-bottom: 5px;
            margin-bottom: 10px;
            color: #800000;
            font-size: 20px;
            font-weight: 400;
            text-shadow: 3px 3px 5px #999;
        }

        .card {
            margin-bottom: 50px;
            margin-top: 20px;
            padding: 17px;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Change Student Offer No / Section</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card-body" style="background: #eeeeee;">
                <h4 class="text-themecolor heading-blue">Change Student Offer No / Section</h4>
                <span style="text-align: justify;color: maroon;margin-top: -5px;">For Chagne Offer No you need to Enter
                    old Offer No,New Offer No and check it schedule if valid then continue.<br>
                    Attendance will shipt to new offer no automatically.<br></span>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <label for="">Old Offer No</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-4">
                    <label for="">New Offer No</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-4">
                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--small t-Button--hot"
                        style="margin-top:34px;" type="button" id="B90156362825948675">
                        <span class="t-Icon t-Icon--left fa fa-spinner" aria-hidden="true"></span> <span
                            class="t-Button-label">Go</span>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card">
                <div class="t-Region-bodyWrap">
                    <div class="t-Region-body">
                        <h4 class="heading-maroon">Student Classes Schedule</h4>
                        <div style="margin-top: 27px;">
                            <span class="nodatafound">
                                <span style="color: red;">'Sorry! we did not find any recent schedule against your
                                    accout</span>
                            </span>
                        </div>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tbody>
                                <tr>
                                    <td align="right">
                                        <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--hot"
                                            type="button" id="B90163457105948700">
                                            <span class="fa fa-spinner" aria-hidden="true"></span>
                                            <span class="t-Button-label">Transfer
                                                Now</span>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card">
                <div class="t-Region-bodyWrap">
                    <div class="t-Region-body">
                        <h4 class="heading-maroon">New Offer No Schedule</h4>
                        <div style="margin-top: 27px;">
                            <span class="nodatafound">
                                <span style="color: red;">'Sorry! we did not find any recent schedule against your
                                    accout</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
