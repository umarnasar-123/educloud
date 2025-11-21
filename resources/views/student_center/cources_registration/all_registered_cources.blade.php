@extends('layout.main')
@section('title', 'All Registered Courses')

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
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8;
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

        table {
            width: 98%;
            margin-left: 14px;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item">All Registered Courses</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <h4 class="text-themecolor heading-blue">Student All Registered Courses</h4>
                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view student all
                        courses registered during different semesters.</span>
                </div>
                <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected"
                    id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab" aria-live="polite"
                    aria-hidden="false" style="">
                    <div class="t-Region-header">
                        <div class="t-Region-headerItems t-Region-headerItems--title">
                            <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                            <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; All Registered Courses
                            </h2>
                        </div>
                    </div>
                    <div class="t-Region-bodyWrap">
                        <div class="t-Region-buttons t-Region-buttons--top">
                            <div class="t-Region-buttons-left"></div>
                            <div class="t-Region-buttons-right"></div>
                        </div>
                        <div class="t-Region-body">
                            <div id="report_173525147333241148_catch">
                                <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                    id="report_R173525147333241148" data-region-id="R173525147333241148">
                                    <div class="t-Report-wrap">
                                        <table class="t-Report-pagination" role="presentation">
                                            <tbody>
                                                <tr>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="t-Report-tableWrap">
                                            <table class="t-Report-report" aria-label="All Registered Courses">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="18" id="OFFER_TYPE" class="apex_report_break"><span
                                                                style="color:blue;"><b>Fall-2022</b></span></td>
                                                    </tr>
                                                </tbody>
                                                <thead>
                                                    <tr>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="BASE_OFFER_ID_000">
                                                            BaseOfferID</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="OFFER_ID_000">
                                                            OfferID</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="OFFER_NO_000">
                                                            OfferNo</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="COURSE_ID_000">
                                                            CourseID</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="COURSE_TITLE_000">
                                                            Course Title</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="right" id="CRHRS_000">CrHrs
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="center" id="SECTION_000">Section
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="REG_DATE_000">
                                                            RegisterDate</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="right" id="AMOUNT_000">Amount
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="REG_TYPE_000">
                                                            RegType</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="REG_BY_000">RegBy
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41988</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8417</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Islamic
                                                            Studies/Ethics</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">2
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41989</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8418</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Applied
                                                            Physics</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">2
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41990</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8419</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Applied
                                                            Physics (Practical)</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">1
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41991</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8421</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">English
                                                            Grammar And Comprehension</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">3
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41992</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8422</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction
                                                            To It And Computing</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">3
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41993</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8423</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction
                                                            To It And Computing (Practical)</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">1
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000">1462</td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000">41994</td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000">8472</td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000">Financial
                                                            Accounting</td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">3
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">B
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000">22-DEC-22 (12:22)
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            &nbsp;</td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000">Normal</td>
                                                        <td class="t-Report-cell" headers="REG_BY_000">Syed Muhammad
                                                            Waleed</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000"><b></b></td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">
                                                            <b>15</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">
                                                            <b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            <b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_BY_000"><b>&nbsp;</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="t-Report-cell" headers="BASE_OFFER_ID_000"><b></b></td>
                                                        <td class="t-Report-cell" headers="OFFER_ID_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="OFFER_NO_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="COURSE_ID_000"><b>8472</b></td>
                                                        <td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="CRHRS_000">
                                                            <b>15</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="center" headers="SECTION_000">
                                                            <b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_DATE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT_000">
                                                            <b></b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_TYPE_000"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="REG_BY_000"><b>&nbsp;</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="t-Report-links"></div>
                                        <table class="t-Report-pagination t-Report-pagination--bottom"
                                            role="presentation">
                                            <tbody>
                                                <tr>
                                                    <td colspan="18" align="right">
                                                        <table role="presentation">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="pagination"></td>
                                                                    <td class="pagination"></td>
                                                                    <td nowrap="nowrap" class="pagination"><span
                                                                            class="t-Report-paginationText">row(s) 1 - 7 of
                                                                            7</span></td>
                                                                    <td class="pagination"></td>
                                                                    <td class="pagination"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="t-Region-buttons t-Region-buttons--bottom">
                            <div class="t-Region-buttons-left"></div>
                            <div class="t-Region-buttons-right"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
