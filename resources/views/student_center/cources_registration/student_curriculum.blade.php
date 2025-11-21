@extends('layout.main')
@section('title','Courses Registration Guidelines')

@section('main')

<style>
    .requiredstarcolor{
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
.modalbtnstyle, .addrowbtn, .applychangesbtn, .closebtn{
    background: white;
    color: #2962ff;
    border: none;
}
.modalbtnstyle:hover{
    text-decoration: underline;
}

.addrowbtn:hover, .applychangesbtn:hover, .closebtn:hover {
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
    border: 1px solid rgba(0,0,0,.2);
    border-radius: 0.3rem;
    outline: 0;
}
.modal{
    padding-right: 870px !important;
}
.t-Report-cell, .t-Report-colHead {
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
.t-Button{
    background-color: transparent;
    border: none;
    color: #0076df;
    font-size: 0.8;
    line-height: 1.6rem;
    padding: 0.1rem 0.6rem;
    font-weight: 500;
}

.t-Button:hover{
    box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
    color: #0076df;
    z-index: 100;
    outline: 0!important;
    border: none;
}
Button:focus{
    outline: 0!important;
}
/* .select2-container{
    width: 250px !important;
} */
.t-Button--danger {
    color: #f44336!important;
}
.selectlist{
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

.t-Region-headerItems--title h2{
    border-bottom-right-radius: 0!important;
    border-bottom-left-radius: 0!important;
    border-bottom: 1px solid rgba(0,0,0,.075);
    width: 100%;
    font-size: 1.0rem;
    font-weight: 500;
    line-height: 2.4rem;
    display: flex;
    align-items: center;
}
table{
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

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Courses Registration Guidelines</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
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
                <div class="card-body" style="background: #eeeeee;">
                    <h4 class="text-themecolor heading-blue">Student Curriculum / Approved Course Batch Plan</h4>
        <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view the student approved curriculum.</span>
                </div>
                        <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected" id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab" aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                             <div class="t-Region-headerItems t-Region-headerItems--title">
                               <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                               <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Approved Batch Curriculum</h2>
                             </div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-buttons t-Region-buttons--top">
                                 <div class="t-Region-buttons-left"></div>
                                 <div class="t-Region-buttons-right"></div>
                                </div>
                                <div class="t-Region-body">
                                  <div id="report_173563830996291131_catch"><div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R173563830996291131" data-region-id="R173563830996291131">
                               <div class="t-Report-wrap">
                                 <table class="t-Report-pagination" role="presentation"><tbody><tr><td></td></tr></tbody></table>
                                 <div class="t-Report-tableWrap">
                                 <table class="t-Report-report" aria-label="Approved Batch Curriculum">
                             <tbody><tr><td colspan="10" id="SEMESTER" class="apex_report_break"><span style="color:blue;"><b>I</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID_000">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE_000">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE_000">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS_000">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS_000">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ_000">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8416</td><td class="t-Report-cell" headers="COURSE_CODE_000">MT-110</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Basic Mathematics-1</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8417</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-111</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Islamic Studies/Ethics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8418</td><td class="t-Report-cell" headers="COURSE_CODE_000">NS-111</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Applied Physics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8419</td><td class="t-Report-cell" headers="COURSE_CODE_000">NS-111L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Applied Physics (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8420</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-11X</td><td class="t-Report-cell" headers="COURSE_TITLE_000">University-Elective-1</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8421</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-112</td><td class="t-Report-cell" headers="COURSE_TITLE_000">English Grammar and Comprehension</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8422</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-113</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction to IT and Computing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8423</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-113L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction to IT and Computing (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>18</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>II</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">5710</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-122</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Discrete Structures</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8424</td><td class="t-Report-cell" headers="COURSE_CODE_000">MT-120</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Basic Mathematics-2</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8425</td><td class="t-Report-cell" headers="COURSE_CODE_000">MT-121</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Calculus and Analytical Geometry</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8426</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-121L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Programming Fundamentals (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8427</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-121</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Communication &amp; Presentation Skills</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8428</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-122</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Pakistan Studies</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8721</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-121</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Programming Fundamentals (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>18</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>III</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8432</td><td class="t-Report-cell" headers="COURSE_CODE_000">MT-211</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Probability and Statistics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8433</td><td class="t-Report-cell" headers="COURSE_CODE_000">MT-212</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Linear Algebra</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8434</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-212</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Communications and Computer Networks (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8435</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-212L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Communication and Computer Networks (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8720</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-211</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Object Oriented Programming (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8722</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-211L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Object Oriented Programming (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8426</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8723</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-213</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Digital Logic Design (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8418</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8724</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-213L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Digital Logic Design (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8419</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>18</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>IV</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8436</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-221</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Structures and Algorithms (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8437</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-221L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Structures and Algorithms (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8426</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8438</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-222</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Engineering</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8439</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-22X</td><td class="t-Report-cell" headers="COURSE_TITLE_000">University Elective-2</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8441</td><td class="t-Report-cell" headers="COURSE_CODE_000">SC-221</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Multi-variable Calculus</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8425</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8729</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-223</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Computer Organization and Assembly Language (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8723</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8730</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-223L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Computer Organization and Assembly Language (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8724</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>17</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>V</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8442</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-311</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Database Systems (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8436</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8443</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-311L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Database Systems (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8437</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8444</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-312</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Operating Systems (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8436</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8445</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-312L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Operating Systems (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8437</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8446</td><td class="t-Report-cell" headers="COURSE_CODE_000">SC-311</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Numerical Computing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8447</td><td class="t-Report-cell" headers="COURSE_CODE_000">SC-311L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Numerical Computing (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8450</td><td class="t-Report-cell" headers="COURSE_CODE_000">SC-312</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Graph Theory</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8731</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-313</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Theory Of Automata</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>17</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>VI</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8451</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-321</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Information Security</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8452</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-321</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Professional Practices</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8732</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-322</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Artificial Intelligence (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">5710</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8733</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-322L</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Artificial Intelligence (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">5710</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8734</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-323</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Design and Analysis of Algorithms</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8436</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8735</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-3XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -1 (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>16</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>VII</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8464</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-41X</td><td class="t-Report-cell" headers="COURSE_TITLE_000">University Elective 3</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8736</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-411</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Final Year Project Part -I</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8737</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-412</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Compiler Construction</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8731</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8738</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-413</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Parallel and Distributed Computing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8444</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8739</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -2 (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8740</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -2 (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8741</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -3 (Theory) </td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8742</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -3 (Practical) </td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>18</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>VIII</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8466</td><td class="t-Report-cell" headers="COURSE_CODE_000">GE-421</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Technical and Business Report Writing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8467</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-421</td><td class="t-Report-cell" headers="COURSE_TITLE_000">University-Elective-4</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8743</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-421</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Final Year Project Part -II</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8736</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8744</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -4 (Theory)	</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8745</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -4 (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8746</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -5 (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8747</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-4XX</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Domain Elective -5 (Practical)	</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>15</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td colspan="10" id="#COLUMN_HEADER_NAME#" class="apex_report_break"><span style="color:blue;"><b>Electives</b></span></td></tr>
                             </tbody><thead><tr><th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_ID#REPEAT#">Couse ID</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_CODE#REPEAT#">Course Code</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="COURSE_TITLE#REPEAT#">Course Title</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="CREDIT_HRS#REPEAT#">CrHrs</th>
                             <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead" align="right" id="TOTAL_MARKS#REPEAT#">Total Marks</th>
                             <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="PREREQ#REPEAT#">Prerequisite</th>
                             </tr></thead>
                             <tbody>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">1459</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-465</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Multimedia Communications</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8472</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-111</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Financial Accounting</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8473</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-221</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Financial Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8474</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-222</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Principles of Management and Economics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8475</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-412</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Marketing and Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8476</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-411</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Human Resource Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8477</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-421</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Entrepreneurship</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8478</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-422</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Organizational Behavior</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8479</td><td class="t-Report-cell" headers="COURSE_CODE_000">UE-112</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Foreign Languages</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8748</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-321</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Human Computer Interaction</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8749</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-421</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Decision Support and Organizational Intelligence</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8750</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-411</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Graphics and Visual Computing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8751</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-422</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advanced Web Technologies</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8752</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-322</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Operations Research</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8753</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-323</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Project Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8754</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-412</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Information Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8755</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-413</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Fundamentals of IOT/WSN</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8756</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-423</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in Computer Science</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8757</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-331</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Engineering Economics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8758</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-332</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Requirement Engineering</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8759</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-431</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Project Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8760</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-432</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advance Topics in Software Engineering</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8761</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-433</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Design and Architecture</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8762</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-434</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Software Quality Assurance</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8763</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-333</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Business Process Engineering</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8764</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-435</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Global Software Development</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8765</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-436</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in Software Engineering</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8766</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-441</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Secure IOT</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8767</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-442</td><td class="t-Report-cell" headers="COURSE_TITLE_000">IT Risk Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8768</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-443</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in Cyber Security</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8769</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-444</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Malware Analysis</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8770</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-341</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Block chain Technology</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8771</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-342</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Digital Forensics Tools and Techniques</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8772</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-445</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Information Systems Audit</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8773</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-446</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Intrusion Detection System</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8774</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-343</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Mobile and Wireless Security</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8775</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-351</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Stochastic Processes</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8432</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8776</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-451</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Computer Vision and Pattern Recognition</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8777</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-452</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Natural Language Processing</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8778</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-453</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in AI</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8779</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-352</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Machine Learning</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8780</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-454</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Expert Systems</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8781</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-455</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Deep Learning</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8783</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-353</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction to Robotics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8784</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-457</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Human Computer Interaction</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8438</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8785</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-483</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Warehousing and Data Mining (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">2</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8442</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8786</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-483</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Warehousing and Data Mining (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">50</td><td class="t-Report-cell" headers="PREREQ_000">8442</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8787</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-459</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Introduction To Bioinformatics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8788</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-458</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Virtual and Augmented Reality</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8789</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-361</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in ICT</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8790</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-461</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Fundamentals of IOT</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8791</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-362</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Network Design and Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8792</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-462</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advanced DBMS</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8442</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8793</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-363</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Enterprise Resource Planning</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8794</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-463</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advanced Computer Programming</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8795</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-364</td><td class="t-Report-cell" headers="COURSE_TITLE_000">IT Service Management</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8796</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-466</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Business Intelligence</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8797</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-371</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Web Engineering (Theory)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8798</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-371</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Web Engineering (Practical)</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">1</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8799</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-471</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Mobile Application Development</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8800</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-472</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Semantic Web</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8801</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-372</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advanced Operating Systems</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8444</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8802</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-473</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Mobile Databases</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8442</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8803</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-474</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Computer Graphics</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8804</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-373</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Network Programming</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8805</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-475</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in Mobile and Web Development</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8806</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-476</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Hybrid Programming</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8434</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8807</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-381</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Sciences Fundamentals</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8808</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-383</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Probablity and Statistics for Data Sciences</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8432</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8809</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-484</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Special Topics in Data Sciences</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8810</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-485</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Machine Learning</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8811</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-481</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Analytics using R-Language</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8432</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8812</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-482</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Visualization</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8813</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-382</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Advanced Computer Programming</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8721</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8814</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-486</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Deep Learning</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000"> </td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000">8815</td><td class="t-Report-cell" headers="COURSE_CODE_000">CS-483</td><td class="t-Report-cell" headers="COURSE_TITLE_000">Data Warehousing and Data Mining</td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000">3</td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000">100</td><td class="t-Report-cell" headers="PREREQ_000">8442</td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>223</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                             <tr><td class="t-Report-cell" headers="COURSE_ID_000"><b></b></td><td class="t-Report-cell" headers="COURSE_CODE_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="COURSE_TITLE_000"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="CREDIT_HRS_000"><b>360</b></td><td class="t-Report-cell" align="right" headers="TOTAL_MARKS_000"><b>&nbsp;</b></td><td class="t-Report-cell" headers="PREREQ_000"><b>&nbsp;</b></td></tr>
                                   </tbody>
                                 </table>
                                 </div>
                                 <div class="t-Report-links"></div>
                                 <table class="t-Report-pagination t-Report-pagination--bottom" role="presentation"><tbody><tr><td colspan="10" align="right"><table role="presentation"><tbody><tr><td class="pagination"></td><td class="pagination"></td><td nowrap="nowrap" class="pagination"><span class="t-Report-paginationText">1 - 135</span></td><td class="pagination"></td><td class="pagination"></td></tr></tbody></table></td></tr></tbody></table>
                               </div>
                             </div></div>
                                  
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

    <div class="row">

        <div class="col-12">
            <div class="card">
                        <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected" id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab" aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                             <div class="t-Region-headerItems t-Region-headerItems--title">
                               <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                               <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Grading Criteria</h2>
                             </div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-buttons t-Region-buttons--top">
                                 <div class="t-Region-buttons-left"></div>
                                 <div class="t-Region-buttons-right"></div>
                                </div>
                                <div class="t-Region-body">
                                  <div id="report_173567408074291135_catch"><div class="t-Report t-Report--stretch t-Report--altRowsDefault t-Report--rowHighlightOff" id="report_R173567408074291135" data-region-id="R173567408074291135">
                               <div class="t-Report-wrap">
                                 <table class="t-Report-pagination" role="presentation"><tbody><tr><td></td></tr></tbody></table>
                                 <div class="t-Report-tableWrap">
                                 <table class="t-Report-report" aria-label="Grading Criteria">
                             <thead>
                            <tr>
                            <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="MIN_GRADE">Minimum Marks</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="MAX_GRADE">Maximum Marks</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="GRADE">Grade</th>
                             <th style="background:#f8f9fa;color:black;text-align: center;" class="t-Report-colHead" align="center" id="GPA">GPA</th>
                             </tr>
                            </thead>
                             <tbody>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">85</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">100</td><td class="t-Report-cell" align="center" headers="GRADE">A</td><td class="t-Report-cell" align="center" headers="GPA">4</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">80</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">84.99</td><td class="t-Report-cell" align="center" headers="GRADE">A-</td><td class="t-Report-cell" align="center" headers="GPA">3.66</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">75</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">79.99</td><td class="t-Report-cell" align="center" headers="GRADE">B+</td><td class="t-Report-cell" align="center" headers="GPA">3.33</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">71</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">74.99</td><td class="t-Report-cell" align="center" headers="GRADE">B</td><td class="t-Report-cell" align="center" headers="GPA">3</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">68</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">70.99</td><td class="t-Report-cell" align="center" headers="GRADE">B-</td><td class="t-Report-cell" align="center" headers="GPA">2.66</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">64</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">67.99</td><td class="t-Report-cell" align="center" headers="GRADE">C+</td><td class="t-Report-cell" align="center" headers="GPA">2.33</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">61</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">63.99</td><td class="t-Report-cell" align="center" headers="GRADE">C</td><td class="t-Report-cell" align="center" headers="GPA">2</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">58</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">60.99</td><td class="t-Report-cell" align="center" headers="GRADE">C-</td><td class="t-Report-cell" align="center" headers="GPA">1.66</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">54</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">57.99</td><td class="t-Report-cell" align="center" headers="GRADE">D+</td><td class="t-Report-cell" align="center" headers="GPA">1.33</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">50</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">53.99</td><td class="t-Report-cell" align="center" headers="GRADE">D</td><td class="t-Report-cell" align="center" headers="GPA">1</td></tr>
                             <tr><td class="t-Report-cell" align="center" headers="MIN_GRADE">0</td><td class="t-Report-cell" align="center" headers="MAX_GRADE">49.99</td><td class="t-Report-cell" align="center" headers="GRADE">F</td><td class="t-Report-cell" align="center" headers="GPA">0</td></tr>
                                   </tbody>
                                 </table>
                                 </div>
                                 <div class="t-Report-links"></div>
                                 <table class="t-Report-pagination t-Report-pagination--bottom" role="presentation"><tbody><tr><td colspan="4" align="right"><table role="presentation"><tbody><tr><td class="pagination"></td><td class="pagination"></td><td nowrap="nowrap" class="pagination"><span class="t-Report-paginationText">row(s) 1 - 11 of 11</span></td><td class="pagination"></td><td class="pagination"></td></tr></tbody></table></td></tr></tbody></table>
                               </div>
                             </div></div>
                                  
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
{{-- </form> --}}

@endsection