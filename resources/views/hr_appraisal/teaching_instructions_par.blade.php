@extends('layout.main')
@section('title', 'Employee Appraisal')
<style>
    <!--
    /* Font Definitions */
    @font-face {
        font-family: Wingdings;
        panose-1: 5 0 0 0 0 0 0 0 0 0;
    }

    @font-face {
        font-family: "Cambria Math";
        panose-1: 2 4 5 3 5 4 6 3 2 4;
    }

    @font-face {
        font-family: Calibri;
        panose-1: 2 15 5 2 2 2 4 3 2 4;
    }

    /* Style Definitions */
    p.MsoNormal,
    li.MsoNormal,
    div.MsoNormal {
        margin-top: 0in;
        margin-right: 0in;
        margin-bottom: 8.0pt;
        margin-left: 0in;
        line-height: 107%;
        font-size: 12pt;
        font-family: "Calibri", sans-serif;
    }

    p.MsoListParagraph,
    li.MsoListParagraph,
    div.MsoListParagraph {
        margin-top: 0in;
        margin-right: 0in;
        margin-bottom: 8.0pt;
        margin-left: .5in;
        line-height: 107%;
        font-size: 12pt;
        font-family: "Calibri", sans-serif;
    }

    p.MsoListParagraphCxSpFirst,
    li.MsoListParagraphCxSpFirst,
    div.MsoListParagraphCxSpFirst {
        margin-top: 0in;
        margin-right: 0in;
        margin-bottom: 0in;
        margin-left: .5in;
        line-height: 107%;
        font-size: 12pt;
        font-family: "Calibri", sans-serif;
    }

    p.MsoListParagraphCxSpMiddle,
    li.MsoListParagraphCxSpMiddle,
    div.MsoListParagraphCxSpMiddle {
        margin-top: 0in;
        margin-right: 0in;
        margin-bottom: 0in;
        margin-left: .5in;
        line-height: 107%;
        font-size: 12pt;
        font-family: "Calibri", sans-serif;
    }

    p.MsoListParagraphCxSpLast,
    li.MsoListParagraphCxSpLast,
    div.MsoListParagraphCxSpLast {
        margin-top: 0in;
        margin-right: 0in;
        margin-bottom: 8.0pt;
        margin-left: .5in;
        line-height: 107%;
        font-size: 12pt;
        font-family: "Calibri", sans-serif;
    }

    .MsoChpDefault {
        font-family: "Calibri", sans-serif;
    }

    .MsoPapDefault {
        margin-bottom: 8.0pt;
        line-height: 107%;
    }

    @page WordSection1 {
        size: 8.5in 11.0in;
        margin: 1.0in 1.0in 1.0in 1.0in;
    }

    div.WordSection1 {
        page: WordSection1;
    }

    /* List Definitions */
    ol {
        margin-bottom: 0in;
    }

    ul {
        margin-bottom: 0in;
    }
    -->
    /*
    Font
    Definitions
    */
    @font-face
    {
    font-family:
    Wingdings;
    panose-1:5
    0
    0
    0
    0
    0
    0
    0
    0
    0;
    }
    @font-face
    {
    font-family:
    "Cambria
    Math";
    panose-1:2
    4
    5
    3
    5
    4
    6
    3
    2
    4;
    }
    @font-face
    {
    font-family:
    Calibri;
    panose-1:2
    15
    5
    2
    2
    2
    4
    3
    2
    4;
    }
    /*
    Style
    Definitions
    */
    p.MsoNormal,
    li.MsoNormal,
    div.MsoNormal
    {
    margin-top:
    0in;
    margin-right:0in;
    margin-bottom:8.0pt;
    margin-left:0in;
    line-height:107%;
    font-size:11.0pt;
    font-family:"Calibri",
    sans-serif;
    }
    p.MsoListParagraph,
    li.MsoListParagraph,
    div.MsoListParagraph
    {
    margin-top:
    0in;
    margin-right:0in;
    margin-bottom:8.0pt;
    margin-left:.5in;
    line-height:107%;
    font-size:12pt;
    font-family:"Calibri",
    sans-serif;
    }
    p.MsoListParagraphCxSpFirst,
    li.MsoListParagraphCxSpFirst,
    div.MsoListParagraphCxSpFirst
    {
    margin-top:
    0in;
    margin-right:0in;
    margin-bottom:0in;
    margin-left:.5in;
    line-height:107%;
    font-size:11.0pt;
    font-family:"Calibri",
    sans-serif;
    }
    p.MsoListParagraphCxSpMiddle,
    li.MsoListParagraphCxSpMiddle,
    div.MsoListParagraphCxSpMiddle
    {
    margin-top:
    0in;
    margin-right:0in;
    margin-bottom:0in;
    margin-left:.5in;
    line-height:107%;
    font-size:11.0pt;
    font-family:"Calibri",
    sans-serif;
    }
    p.MsoListParagraphCxSpLast,
    li.MsoListParagraphCxSpLast,
    div.MsoListParagraphCxSpLast
    {
    margin-top:
    0in;
    margin-right:0in;
    margin-bottom:8.0pt;
    margin-left:.5in;
    line-height:107%;
    font-size:11.0pt;
    font-family:"Calibri",
    sans-serif;
    }
    .MsoChpDefault
    {
    font-family:
    "Calibri",
    sans-serif;
    }
    .MsoPapDefault
    {
    margin-bottom:
    8.0pt;
    line-height:107%;
    }
    @page
    WordSection1
    {
    size:
    8.5in
    11.0in;
    margin:1.0in
    1.0in
    1.0in
    1.0in;
    }
    div.WordSection1
    {
    page:
    WordSection1;
    }
    /*
    List
    Definitions
    */
    ol
    {
    margin-bottom:
    0in;
    }
    ul
    {
    margin-bottom:
    0in;
    }
</style>
@section('main')

    <?php

    use Illuminate\Support\Facades\DB;

    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
    $emp_project = $userinfo->project;
    $faculty = $userinfo->faculty;
    $current_designationName = DB::table('employees as e')
        ->join('emp_designation as d', 'e.designation_id', '=', 'd.designation_id')
        ->where('e.emp_id', $emp_id)
        ->value('d.designation');



    //$date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    //    $diffDays = $date->diffInDays($now);
    //    $diffMonth = $date->diffInMonths($now);
    //    $diffYear = $date->diffInYears($now);
                                                                                                                                        ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">New Submission</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Employee Appraisal</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-12">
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
            <div class="card wizard-content">
                <div class="card-body" style="background: #f8f9fa;">
                    <form id="empForm" class="validation-wizard wizard-circle"
                        action="{{route('employee-teaching-appraisal-post')}}" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf

                        <input type="hidden" value="{{$emp_id}}" name="emp_id">
                        <h6>Instructions for Filling-up PAR</h6>
                        <section>
                            <h3
                                style="text-align: center;margin-top:1rem;font-style: italic;background: rgb(0 0 0 / 20%);color: white;font-size:37px;">
                                Instructions for Filling-up Staff PAR</h3>
                            <div class=WordSection1>

                                <p class=MsoListParagraph style='text-indent:-.25in'>1.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>PAR is the most significant record of assessment of the faculty. At the
                                    same time, the quality of PAR is a measure of the competence of the<br>
                                    Reporting Authority and counter-signing authority (Head of Department/Dy Director/
                                    Principle/Director/Dean) and countersigning authority
                                    (Principle/Director/Dean/Vice Chancellor).It is therefore essential that all
                                    reporting and countersigning authorities exercise utmost care</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>2.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>The reporting and countersigning authorities should a be as objective as
                                    possible b be clear and direct, not ambiguous or evasive in their remarks and</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>3.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>avoid vague impression based on inadequate knowledge or isolated
                                    incidents The faculty will fill Part TV along with signature at the end of each
                                    part (Part V will be counter signed by the Reporting Authority as well</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraphCxSpFirst style='text-indent:-.25in'>4.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>Attach
                                    documents as evidence for targets/achievements/accomplishments.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpLast style='text-indent:-.25in'>5.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span> The
                                    Reporting Authority (Head of Department/Dy Director/Principal/Director/Dear)
                                    will fill Part VII and VIII and Countersigning Authorities
                                    (Principal/Director/Dean/Vice Chancellor) will fill Part VIII.</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>6.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>The PAR is to be repeated twice a year i.e, once for Mid-Year review and the
                                    other at the end of the year (Annual Review)</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraphCxSpFirst style='text-indent:-.25in'>7.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span>Each
                                    faculty member will fill out his/her PAR and submit the completed PAR (Part
                                    1-VI) to his/her Reporting Authority by 15th of January.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpMiddle style='text-indent:-.25in'>8.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>The
                                    Reporting Authority will send all the PARS (duly completed) to the Next Superior
                                    of the concerned faculty by 31 January.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpMiddle style='text-indent:-.25in'>9.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>On
                                    receipt of PAR from the Reporting Authority, the Next Superior will countersign
                                    the PARs in the prescribed manner and forward the same to the 2 Countersigning
                                    by 10 February.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpLast style='text-indent:-.25in'>10.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp; </span>Assessment in the PAR
                                    should be confined to the performance of the faculty reported upon during the
                                    period covered by the report.</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraphCxSpFirst style='text-indent:-.25in'>11.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp; </span>The PAR should be
                                    filed in a neat and tidy manner. Cuttings/Erasers should be avoided and must be
                                    initialed, where made.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpLast style='text-indent:-.25in'>12.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp; </span>The Reporting
                                    Authority is expected to counsel the faculty (officer being reported upon)
                                    about the weak areas and suggest ways and means to improve. Adverse remarks
                                    should be recorded in the Pen Picture and only when the faculty fails to
                                    improve despite counseling</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraphCxSpFirst style='text-indent:-.25in'>13.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp; </span>The Countersigning
                                    Authority should underline remarks (in red ink), which in his/her opinion are
                                    adverse and should be communicated to the faculty reported upon.</p>

                                <p class=MsoListParagraphCxSpMiddle>&nbsp;</p>

                                <p class=MsoListParagraphCxSpLast style='text-indent:-.25in'>14.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp; </span>If the Countersigning
                                    Authority disagrees with the adverse remarks given by the Reporting Authority,
                                    he/she should strike off these r e remarks.</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>15.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                    </span>If the tenure of the Reporting Authority is less than the three
                                    months, then he/she is not competent to write the PAR of any faculty member.</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>16.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                    </span> In addition to regular PARS (Annual/Mid-Year), the
                                    University/Faculty/Department may ask for special PAR to be raised in respect
                                    of some faculty member.</p>

                                <p class=MsoNormal>&nbsp;</p>

                                <p class=MsoListParagraph style='text-indent:-.25in'>17.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                    </span>Overall Rating:</p>

                                {{-- <p class=MsoNormal>&nbsp;</p>--}}

                                <p class=MsoListParagraphCxSpFirst style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Excellent:                                  &gt;130</p>

                                <p class=MsoListParagraphCxSpMiddle style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Good:                                        130-90</p>

                                <p class=MsoListParagraphCxSpMiddle style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Satisfactory                               89-50</p>

                                <p class=MsoListParagraphCxSpLast style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Unsatisfactory:                          &lt;50</p>

                                {{-- <p class=MsoNormal>&nbsp;</p>--}}

                                <p class=MsoNormal>&nbsp;</p>
                                <p class=MsoListParagraph style='text-indent:-.25in'>18.<span
                                        style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                    </span>'Excellent' Rating in Teaching and Research</p>
                                {{-- <p class=MsoNormal>&nbsp;</p>--}}

                                <p class=MsoListParagraphCxSpFirst style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Teaching: Research:                      &gt;100 </p>

                                <p class=MsoListParagraphCxSpMiddle style='margin-left:1.0in;text-indent:-.25in'><span
                                        style='font-family:"Courier New"'>o<span
                                            style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;
                                        </span></span>Research:                                        &gt;90</p>

                                <p class=MsoListParagraphCxSpMiddle style='margin-left:1.0in;text-indent:-.25in'>


                                <p class=MsoNormal>&nbsp;</p>

                            </div>
                        </section>
                        <!-- Step 2 -->
                        <h6>Definitions and Interpretations</h6>
                        <section>
                            <h3
                                style="text-align: center;margin-top:1rem;font-style: italic;background: rgb(0 0 0 / 20%);color: white;font-size:37px;">
                                Definitions and Interpretations</h3>
                            <div
                                style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                {{-- <ul style="margin-bottom:0in;list-style-type: decimal;">--}}
                                    <strong><b>Academic Discipline:</b></strong>
                                    <ul style="list-style-type: circle;margin-left:0.5in;">
                                        <li><strong>Attitude to Work:</strong> Commitment dedication.</li>
                                        <li><strong>Punctuality:</strong> Keeps appointment, achiever targets in time,
                                            attends university/class on time.</li>
                                        <li><strong>Sense of responsibility and integrity:</strong> Professional &amp;
                                            General.</li>
                                    </ul>

                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Assessment of students&apos; learning:</b></strong> Quality of grading
                                        Quizzes/Tests/Assignments/Course Project/Lab Work.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Authored Research:&nbsp;</b></strong>Required details-author, title of
                                        publication, date of publication, publisher, edition etc.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>CIS and CPMS:</b></strong> Course Information Sheet (CIS)/Lecture Plan,
                                        Course Progress Monitoring Sheet (CPMS)
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Conduct of Short Courses:</b></strong> Conduct short courses in summer as
                                        CPE program for industry/Govt. employees.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Conferences:</b></strong> Symposia/Workshops/Seminars/Exhibitions
                                        International National organized/attended
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Contribution at National/International level:</b></strong> as member of a
                                        Committee &nbsp;Board
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Contribution and Impact of Research</b></strong>: On either the
                                        discipline or practice or both
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Course and Teacher evaluation:</b></strong> Student Feedback.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Disposal of Administrative Work:</b></strong> Disposes assigned
                                        administrative work with efficiency and accuracy. <strong>Faculty-Group
                                            Interaction:</strong> Can stimulate, direct, and pace interaction with the
                                        class, encourages independent thought and accepts criticism, uses wit and humor
                                        effectively, is a good public speaker, knows whether or not the class is following
                                        the material and is sensitive to students motivation, is concerned about the quality
                                        of his/her teaching.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Faculty-Individual Student Interaction:</b></strong> Is perceived as
                                        fair, especially in his/her methods of evaluation, is seen by students as
                                        approachable and a valuable source of advice even on matters not directly related to
                                        course.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Membership of Departmental Committee:&nbsp;</b></strong>Membership of
                                        Departmental Committee (s) and Committee Reports written.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Collaboration:</b></strong> Collaboration Partnership/Exchange Program
                                        with National/International HEIs.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Publishing Research:&nbsp;</b></strong>Required details-(author&apos;s
                                        name, title of the publication, date of publication title of journal, publisher,
                                        volume number, etc.)
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Quality of lab work:</b></strong> Ability to supervise conduct lab work,
                                        development of lab manuals, utilization of lab equipment and judicious use of
                                        lab-session time.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Relevance of research to societal needs:&nbsp;</b></strong>Social Impact
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        &nbsp;</p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Resourcefulness:</b></strong> Initialization of actions and ideas,
                                        improvise solutions to problems.
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:2pt;margin-left:0in;line-height:90%;font-size:2px;font-family:"Calibri",sans-serif;'>
                                        <strong>&nbsp;</strong>
                                    </p>
                                    <p
                                        style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                        <strong><b>Teaching Effectiveness:</b></strong>
                                    </p>
                                    <ul style="list-style-type: circle;margin-left:0.5in;">
                                        <li><strong><b>Organization and Clarity:&nbsp;</b></strong>Explains clearly, is well
                                            prepared, makes difficult topics easy to understand, uses examples, details,
                                            analogies, metaphors, and variety in modes of explanation to make material not
                                            only understandable but memorable, makes the objectives of the course and each
                                            class clear, and establishes a context for material</li>
                                        <li><strong><b>Dynamism and Enthusiasm:&nbsp;</b></strong>Is energetic, dynamic
                                            person seen in enjoy teaching conveys a love of the field, and has an aura of
                                            self-confidence.</li>
                                        <li><strong><b>Analytic/Synthetic Approach:</b></strong> Has thorough command of the
                                            field contrasts the implications of various theories, gives students a sense of
                                            the field, its past, present, and future directions, origins of ideas and
                                            concepts, presents facts and concepts from related fields, discusses viewpoints
                                            other than his/her own.</li>
                                    </ul>
                                    {{-- </li>--}}
                                    {{-- <li>--}}
                                        <p
                                            style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'>
                                            <strong><b>Volunteer Service:</b></strong> Membership of Community Service
                                            Committees/Advisory Boards, participation in community outreach programs, civil
                                            engagements.
                                        </p>
                                        {{--
                                    </li>--}}
                                    {{--
                                </ul>--}}
                            </div>

                        </section>
                        <!-- Step 3 -->
                        <h6>Performance Appraisal Report (PAR4):Faculty</h6>
                        <section>

                            <h3 style="text-align: center;margin-top:1rem;font-style: italic;"><b>Hamdard University</b>
                            </h3>
                            <center style="margin-top: 1rem;">Performance Appraisal Report (PAR): Faculty</center>
                            <div class="row" style="margin-top: 1rem;margin-left:3rem;">
                                <div class="col-md-4"></div>
                                <div class="form-group col-md-7">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check" id="flat-radio-1" name="appraisal_type" value="annual"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Annual</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check" id="mid-year" name="appraisal_type"
                                        data-radio="iradio_flat-red" value="mid-year">
                                    <label for="mid-year">Mid-Year Review</label>
                                    <input type="radio" class="check" id="flat-radio-3" name="appraisal_type"
                                        value="special" data-radio="iradio_flat-red">
                                    <label for="flat-radio-3">Special</label>
                                </div>
                                {{-- <div class="col-md-4"></div>--}}
                            </div>
                            <div class="row justify-content-center" style="margin-top: 2rem;">
                                <div class="col-md-6 col-sm-12 form-group text-center">
                                    <label>Report Period:</label>
                                    <p id="periodText" style="margin-top: 0.5rem; font-weight: bold;"></p>

                                    <input type="hidden" name="appraisal_date_from" id="appraisal_date_from">
                                    <input type="hidden" name="appraisal_date_to" id="appraisal_date_to">
                                </div>
                            </div>
                            <!-- <div class="row" style="margin-top: 1rem;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="col-md-4 col-sm-12 col-lg-4"></div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="col-md-4 col-sm-12 col-lg-4 form-group">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>Report Period: from</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <input class="" type="date" name="appraisal_date_from">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>To</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <input class="" type="date" name="appraisal_date_to">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1 col-lg-1 col-sm-1">
                                    {{-- <p style="width: 10px;color: transparent">jdn</p>--}}
                                </div>
                                <div class="col-md-10 col-lg-10 col-sm-12">
                                    <p>(The document has significant importance for your professional as well as personal
                                        development in your career as a
                                        Faculty Memeber at Hamdard University. It has been designed to measure acheivements
                                        an the improvements you are required to make, both in qualitative ana quantative
                                        terms. You are advised to fill this documnet carefully with your valid data and
                                        enable the superiors to review the performance and to provide you with the feedback
                                        for improvements.)</p>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                                    <h3><b>Part I: Personal Data</b><br>
                                        (To be filled-in by the faculty)</h3>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1 col-lg-1 col-sm-1">
                                </div>
                                <div class="col-md-11 col-lg-11 col-sm-12">
                                    <ol>
                                        <li>
                                            <div class="form-group col-md-9"><label>Name:</label> <input readonly
                                                    class="form-control col-md-4" name="emp_name"
                                                    value="{{$userprofile->emp_name}}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>Academic Bank</label><input readonly
                                                    class="form-control col-md-4" name="academic_bank" value="" type="text">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-6"><label>Post(s) held during the reporting
                                                    period: </label><input readonly class="form-control col-md-4"
                                                    name="designation" value="{{$userprofile->designation}}" type="text">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-7"><label>Date of Appoinment in the present
                                                    position </label><input readonly class="form-control col-md-4"
                                                    name="appointment_date"
                                                    value="{{\Carbon\Carbon::parse($userprofile->appointment_date)->format('j F, Y') ?? ''}}"
                                                    type="text"></div>
                                        </li>
                                        <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="form-group col-md-4"><label>Date of Employment</label><input
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        readonly class="form-control col-md-4" name="initial_joining_date"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        value="{{\Carbon\Carbon::parse($userprofile->initial_joining_date)->format('j F, Y') ?? ''}}"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        type="text"></div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->
                                        <li>
                                            <div class="form-group col-md-4"><label>Date of Employment</label><input
                                                    class="form-control col-md-4" name="employment_date" readonly
                                                    value="{{ \Carbon\Carbon::parse($userprofile->initial_joining_date)->format('Y-m-d') ?? '' }}"
                                                    type="date"></div>
                                        </li>
                                        <!-- <li><label>Nature of Appoinment: </label>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            {{-- <ul class="icheck-list">--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                {{-- <li>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="form-group">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input readonly type="radio" class="check" id="flat-radio-1"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="r" value="{{$userprofile->appointment_nature}}"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            data-radio="iradio_flat-red" checked>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <label for="flat-radio-1">Permenant (Full
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Time)</label>&nbsp;&nbsp;&nbsp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input readonly type="radio" class="check" id="flat-radio-2"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="r" value="{{$userprofile->appointment_nature}}"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            data-radio="iradio_flat-red">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <label for="flat-radio-2">contract(Full Time)</label>&nbsp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input readonly type="radio" class="check" id="flat-radio-2"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="r" value="{{$userprofile->appointment_nature}}"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            data-radio="iradio_flat-red">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <label for="flat-radio-2">contract(TTS)</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    {{--
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </li>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                {{-- <p style="margin-left: 8rem;">OR</p>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                {{-- <li>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    {{-- <input type="radio" class="check" id="flat-radio-2" name="r"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        data-radio="iradio_flat-red">--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    {{-- <label for="flat-radio-2">contract(Full Time)</label>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    {{-- </li>--}}

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                {{-- </ul>--}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->
                                        <li>
                                            <div class="form-group col-md-4"><label>Nature of Employment:</label><input
                                                    class="form-control col-md-4" readonly name="nature_emp" readonly
                                                    value="{{ $userprofile->appointment_nature }}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-6"><label>Department/Section:</label><input
                                                    readonly class="form-control col-md-4" name="department_name"
                                                    value="{{$userprofile->department_name}}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-6"><label>Department Designation(if
                                                    any):</label><input readonly class="form-control col-md-4"
                                                    value="{{$current_designationName}}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-11"><label>Academic Qualification(highest
                                                    degree)</label><input readonly class="form-control col-md-4"
                                                    type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>Salary Group/Scale</label><input
                                                    readonly class="form-control col-md-4" name="payscale"
                                                    value="{{$userprofile->payscale}}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>PayGrade</label><input readonly
                                                    class="form-control col-md-4" name="pay_grade"
                                                    value="{{$userprofile->grade}}" type="text"></div>
                                        </li>
                                        </li>
                                        {{-- <li>--}}
                                            {{-- <div class="form-group">--}}
                                                {{-- --}}{{-- <label for="wfirstName2">Institute : </label>--}}
                                                {{-- <label>Staff Development Training received during the reporting
                                                    period:(Give details of training)</label>--}}
                                                {{-- <input type="text" maxlength="2500" class="form-control " id=""
                                                    name="designation" readonly value="{{$userprofile->designation}}">--}}
                                                {{-- </div>--}}
                                            {{-- </li>--}}
                                        <li>
                                            <label>CPD Training received during the reporting period:(Give details of
                                                training)</label>
                                            <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                                                <table id="tblTraining" class="table table-striped table-bordered table-sm "
                                                    style="text-align: center;">
                                                    <thead>
                                                        <tr align="center">
                                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-success"
                                                                    href="javascript:void(0);">Add</a></td>
                                                            <td style="width: 120px;">Course/Training Details</td>
                                                            <td style="width: 300px;">Name of the Institute & its location
                                                            </td>
                                                            <td style="width: 120px;">From Date</td>
                                                            <td style="width: 120px;">Till Date</td>

                                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-success"
                                                                    href="javascript:void(0);">
                                                                    Add</a></td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </li>
                                        <li>
                                            <label>Faculty Resume: (Attach latest Resume as per HEC format)</label>
                                            <input type="file" class="form-control col-md-4" id="resume"
                                                name="faculty_resume" accept=".pdf,.doc,.docx" required>
                                        </li>
                                    </ol>
                                </div>

                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1"></div>
                                <label>Date</label>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        {{-- <label for="wfirstName2">Institute : </label>--}}
                                        <input type="date" class="form-control " id="" name="date_sub" readonly
                                            value="{{date('Y-m-d', time())}}">
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 4 -->
                        <h6>PartII: Targets of Report Period and Job Description</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:1rem;font-style: italic;"><b>Part II: Targets of Report
                                    Period and Job Description</b></h3>
                            <p>1. <b>Targets</b>(Completion/actual performance against targets during the report period)</p>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                <table id="tbltargets" class="table table-striped table-bordered table-sm "
                                    style="text-align: center;">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th><b>Targets</b></th>
                                            <th><b>Target Domain</th>
                                            <th><b>Target Weightage</b></th>
                                            <th><b>Target Completion Date/Completion(%)</b></th>
                                            <th><b>Reason for short fall</b>(if any)
                                                (e.g Non availibility of resources, academic/administrative support)</th>
                                            <th></th>
                                        </tr>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGridTargets" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>
                                            <td style="width: 120px;background-color: black;color: white;">1</td>
                                            <td style="width: 120px;background-color: black;color: white;">2</td>
                                            <td style="width: 120px;background-color: black;color: white;">3</td>
                                            <td style="width: 120px;background-color: black;color: white;">4</td>
                                            <td style="width: 120px;background-color: black;color: white;">5</td>

                                            <td style="width: 3px;"><a id="btnAddGridTargets" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <!-- <tr id="grid_row_1" data-row_id="1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                name="targets[1][targets_title]" id="targets_title_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <input style="min-width: 300px;" type="text" class="form-control "
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                name="targets[1][target_domain]" id="target_domain_1"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                pattern="[a-zA-Z'-'\s]*" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                name="targets[1][target_weightage]" id="target_weightage_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <input style="min-width: 100px;" type="date" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                name="targets[1][target_completion]" id="target_completion_1"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                name="targets[1][reason]" id="reason_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </tr> -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-10">
                                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                        <table border="1" class="col-md-12">
                                            <thead>
                                                <th style="background: black"></th>
                                                <th style="text-align: center;background: #343a40;color: white;" colspan="">
                                                    Fixed Weightage(A)</th>
                                                <th style="text-align: center;background: #343a40;color: white;" colspan="">
                                                    Adjustable Weightage(B)</th>
                                                <th style="text-align: center;background: #343a40;color: white;" colspan="">
                                                    Total A + B</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Teaching</td>
                                                    <td name="teaching_fixed_weightage" value="20">20%</td>
                                                    <td><input type="number" id="teaching_weightage_input"
                                                            name="teaching_weightage" class="form-control" min="0" max="80">
                                                    </td>
                                                    <td><input type="number" readonly class="form-control"
                                                            id="teaching_weightage_total"></td>
                                                </tr>
                                                <tr>
                                                    <td>Research</td>
                                                    <td name="research_fixed_weightage" value="10">10%</td>
                                                    <td><input type="number" id="research_weightage_input"
                                                            name="research_weightage" class="form-control" min="0" max="90">
                                                    </td>
                                                    <td><input type="number" id="research_weightage_total" readonly
                                                            class="form-control" total></td>
                                                </tr>
                                                <tr>
                                                    <td>Professional Services</td>
                                                    <td name="professional_services_fixed_weightage" value="10">10%</td>
                                                    <td><input type="number" id="professional_services_weightage_input"
                                                            name="professional_services_weightage" class="form-control"
                                                            min="0" max="90"></td>
                                                    <td><input type="number" readonly class="form-control"
                                                            id="professional_services_weightage_total"></td>
                                                </tr>
                                                <tr>
                                                    <td>Total</td>
                                                    <td>40%</td>
                                                    <td>
                                                        <div class="" name="adjustable_weightage_total"
                                                            id="adjustable_weightage_total_id">60%</div>
                                                    </td>
                                                    <td>
                                                        <div class="" name="total_weightage_total"
                                                            id="total_weightage_total_id">100%</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                            <div class="form-group">
                                <p>2. <b>Job Description</b>(Set out in order of importance key responsibilities
                                    assigned/performed)</p>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="7" name="targets_job_description" cols="160"></textarea>
                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1"></div>
                                <label>Date</label>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        {{-- <label for="wfirstName2">Institute : </label>--}}
                                        <input type="date" class="form-control " id="" name="date_sub" readonly
                                            value="{{date('Y-m-d', time())}}">
                                    </div>
                                </div>
                            </div>

                        </section>
                        <!-- Step 5 -->
                        <h6>Part III: Teaching</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:1rem;font-style: italic;"><b>Part III: Teaching</b>
                            </h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <div class="row">
                                <div class="col-md-5">
                                    <p>Have you <bee></bee>n given teaching assignment during the reporting period?</p>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r"
                                            data-radio="iradio_flat-red" value="no">
                                        <label for="flat-radio-2">No</label>
                                    </div>

                                </div>
                            </div>
                            {{-- <p>Have you brrn given teaching assignment during the reporting period?</p>--}}
                            <p>If 'Yes', please provide the following information in the Table below.</p>
                            <p><b>1.1. Spring Semester, Summer Semester, Fall Semester</b></p>
                            <h5 style="text-align: center;margin-top:1rem;font-style: italic;margin-bottom: 1rem;"><b>Spring
                                    Semester</b></h5>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                <table id="tblSaleInvoice1" class="table table-striped table-bordered table-sm "
                                    style="text-align: center;">
                                    <thead>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid1" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>
                                            <td><b>Course Code</b></td>
                                            <td><b>Course Title</b></td>
                                            <td><b>Cr Hrs</b>(3+1 or 3+0 etc.)</td>
                                            <td><b>Course Level</td>
                                            <td><b>No of Students</b></td>
                                            <td><b>No. of Sections</b></td>
                                            <td><b>*No of Lectures Delivered</b></td>
                                            <td><b>No of Labs Conducted</b></td>

                                            <td style="width: 3px;"><a id="btnAddGrid1" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr id="grid_row_1" data-row_id="1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="number"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="form-control fpDecimal" name="spring_sem[1][course_code]"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            id="course_code_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][course_title]" id="course_title_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][cr_hrs]" id="cr_hrs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <select style="min-width: 100px;" class="form-control"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][course_level]" id="course_level_1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="">Select Level</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Under Graduate">Under Graduate(UG)</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Graduate">Graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Post Graduate">Post-graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </select>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][no_of_students]" id="no_of_students_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][no_of_sections]" id="no_of_sections_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][no_of_lectures]" id="no_of_lectures_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="spring_sem[1][no_of_labs]" id="no_of_labs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </tr> -->
                                    </tbody>
                                </table>
                            </div>
                            {{-- ************SUMMER SEMESTER***********************************************************--}}
                            <h5 style="text-align: center;margin-top:1rem;font-style: italic;margin-bottom: 1rem;"><b>Summer
                                    Semester</b></h5>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                <table id="tblSaleInvoice2" class="table table-striped table-bordered table-sm "
                                    style="text-align: center;">
                                    <thead>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid2" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>
                                            <td><b>Course Code</b></td>
                                            <td><b>Course Title</b></td>
                                            <td><b>Cr Hrs</b>(3+1 or 3+0 etc.)</td>
                                            <td><b>Course Level</td>
                                            <td>No of Students</td>
                                            <td><b>No. of Sections</b></td>
                                            <td><b>*No of Lectures Delivered</b></td>
                                            <td><b>No of Labs Conducted</b></td>

                                            <td style="width: 3px;"><a id="btnAddGrid2" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr id="grid_row_1" data-row_id="1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="number"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="form-control fpDecimal" name="summer_sem[1][course_code]"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            id="s_course_code_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][course_title]" id="s_course_title_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][cr_hrs]" id="s_cr_hrs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <select style="min-width: 100px;" class="form-control"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][course_level]" id="s_course_level_1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="">Select Level</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Under Graduate">Under Graduate(UG)</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Graduate">Graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Post Graduate">Post-graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </select>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][no_of_students]" id="s_no_of_students_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][no_of_sections]" id="s_no_of_sections_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][no_of_lectures]" id="s_no_of_lectures_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="summer_sem[1][no_of_labs]" id="s_no_of_labs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>                                                
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </tr> -->
                                    </tbody>
                                </table>
                            </div>
                            {{-- **********************FALL SEMESTER*******************************************--}}
                            <h5 style="text-align: center;margin-top:1rem;font-style: italic;margin-bottom: 1rem;"><b>Fall
                                    Semester</b></h5>
                            <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                                <table id="tblSaleInvoice3" class="table table-striped table-bordered table-sm "
                                    style="text-align: center;">
                                    <thead>
                                        <tr align="center">
                                            <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>
                                            <td><b>Course Code</b></td>
                                            <td><b>Course Title</b></td>
                                            <td><b>Cr Hrs</b>(3+1 or 3+0 etc.)</td>
                                            <td><b>Course Level</td>
                                            <td><b>No of Students</b></td>
                                            <td><b>No. of Sections</b></td>
                                            <td><b>*No of Lectures Delivered</b></td>
                                            <td><b>No of Labs Conducted</b></td>

                                            <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                    class="btn btn-xs btn-success" href="javascript:void(0);">
                                                    Add</a></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr id="grid_row_1" data-row_id="1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="number"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="form-control fpDecimal" name="fall_sem[1][course_code]"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            id="f_course_code_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][course_title]" id="f_course_title_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][cr_hrs]" id="f_cr_hrs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <select style="min-width: 100px;" class="form-control"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][course_level]" id="f_course_level_1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="">Select Level</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Under Graduate">Under Graduate(UG)</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Graduate">Graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value="Post Graduate">Post-graduate</option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </select>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][f_no_of_students]" id="no_of_students_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][f_no_of_sections]" id="no_of_sections_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][f_no_of_lectures]" id="no_of_lectures_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <input style="min-width: 100px;" type="text" class="form-control fpDecimal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            name="fall_sem[1][no_of_labs]" id="f_no_of_labs_1" value="" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>                                            
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </tr> -->
                                    </tbody>
                                </table>
                            </div>
                            <h4>Course Relevance</h4>

                            <div class="row">
                                <div class="col-md-5">
                                    <p>Have the course(s) been within your area of interest & expertise?</p>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r1" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r1" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <p>If 'No' please give the reason for choosing the course</p>
                            <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500"
                                rows="3" cols="160" name="r1_no_reason"></textarea>
                        </section>
                        {{-- Step 6--}}
                        <h6>Part III: Teaching</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:1rem;font-style: italic;"><b>Part III: Teaching</b>
                            </h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <label><b>1.2. &nbsp; Lab Work and Tutorials:</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">Do you conduct lab work?</div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r2" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r2" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-6"><label>If 'No', specify reasons</label>
                                    <input type="text" maxlength="2500" class="form-control col-md-4" name="r2_no_reason">
                                </div>
                            </div>
                            <div class="row" STYLE="margin-top: 2rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">Do you conduct tutorials?</div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r3" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r3" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-7"><label>a. &nbsp; If 'Yes',how many?</label>
                                    <input type="text" maxlength="2500" class="form-control col-md-2" name="r3_yes_reason">
                                </div>
                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-2"></div>
                                <div class="col-md-5"><label>b. &nbsp; How the tutorials have been helpful in solving the
                                        problems of weak students
                                        &nbsp;&nbsp;&nbsp;&nbsp; and improving the quality of education?</label>
                                    {{-- <input type="text" maxlength="2500" class="form-control col-md-4"></div>--}}
                            </div>
                            <!-- </div> -->
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1"></div>
                                <div class="form-group">
                                    <textarea maxlength="2500" rows="3" cols="160" name="r3_text_area"></textarea>

                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                {{-- <div class="col-md-1"></div>--}}
                                <div class="col-md-6">Do you moderate discussions in class session or during out-of-class
                                    learning session?</div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r65" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r65" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label><b>1.3. &nbsp;Course Project/Final Year Project (FYP):</b></label>
                                <br />
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-5">Do you assign course project and ask for project report relevant
                                        to
                                        the
                                        subjects you taught to the students?</div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r4" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r4" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <label>If 'Yes', how many?</label>
                                        <input type="text" maxlength="2500" class="form-control col-md-2"
                                            name="r4_yes_reason">
                                        <label>(Attach a course-wise list of projects assigned)</label>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:1rem;">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-5">Did you supervise any Final Year Project(FYP)?</div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r5" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r5" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <label>If 'Yes', how many?</label>
                                        <input class="form-control col-md-2" type="text" maxlength="2500"
                                            name="r5_yes_reason">
                                        <label>Attach list of projects supervised </label>

                                    </div>
                                </div>
                                <label><b>1.4. &nbsp;Quality of:tests/examinations/lab work: </b></label>
                                <div class="row" style="margin-top:1rem;">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-5">Do you design your tests/examinations/lab work according to Course
                                        Objectives
                                        and Course Learning Outcomes(CLOs)?</div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r6" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r6" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <label>If 'Yes', </label>
                                        <input class="form-control col-md-2" type="text" maxlength="2500"
                                            name="r6_yes_reason">
                                        <label>please(Attach of a test as evidence)</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <label>If 'No', please specify reasons </label>
                                        <input class="form-control col-md-4" type="text" maxlength="2500"
                                            name="r6_no_reason">
                                    </div>
                                </div>
                                <label><b>1.5. &nbsp;Assessment of Students'learning:</b></label>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-5">Do you grade students tests by the given time and share results
                                        with
                                        your
                                        students?</div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r7" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r7" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <label><b>2. &nbsp; Teaching Effectiveness</b></label>
                                <p>(For attribute to be asessed, please refer to Para 18 of 'Instructions for filling-up
                                    PAR')
                                </p>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-3">Is quality of teaching your primary concern?</div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r8" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r8" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <label>If 'Yes', what method did you adopt to improve it further?</label>
                                        <input class="form-control col-md-4" type="text" maxlength="2500"
                                            name="r8_yes_reason">
                                    </div>
                                </div>
                                <label><b>3. &nbsp; Course Management:</b></label>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-4">
                                        <label><b>Course Sheets/Reports</b></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4"><label><b>a. &nbsp; Course Information Sheet(CIS)/Lecture
                                                Plan</b></label></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <label>Do you distribute Course Information sheet(CIS)/Lecture Plan
                                            (in the first session) to your students?</label>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r9" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r9" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8">
                                        <p>If 'Yes',(Attach copy of CIS/Lecture Plan of taught courses as evidence)</p>
                                        <input type="file" class="form-control col-md-4" id="cis" name="r9_file"
                                            accept=".pdf,.doc,.docx">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4"><label><b>b. &nbsp; Course Progress Monitoring Sheet
                                                (CPMS)</b></label></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4"><label>Do you maintain Course Progress Monitoring sheet (CPMS) as
                                            per
                                            your given
                                            format?</label></div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="radio" class="check" id="flat-radio-1" name="r10" value="yes"
                                                data-radio="iradio_flat-red" checked>
                                            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="check" id="flat-radio-2" name="r10" value="no"
                                                data-radio="iradio_flat-red">
                                            <label for="flat-radio-2">No</label>&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8">
                                        <label>If 'Yes', (Attach copy of CPMS of taught courses as evidence)</label>
                                        <input type="file" class="form-control col-md-4" id="cis" name="r10_file"
                                            accept=".pdf,.doc,.docx">
                                    </div>
                                </div>
                        </section>
                        {{-- Step 7--}}
                        <h6>Part III: Teaching</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part III: Teaching</b>
                            </h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-2"></div>
                                <div class="col-md-4"><label><b>
                                            c. &nbsp; End of Course Review Report
                                        </b></label></div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-2"></div>
                                <div class="col-md-4">Do you submit End of Course Review Report for taught courses?</div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r11" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r11" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <label>
                                        If 'Yes', (Attach copy of End of Course Review Report(s) as evidence)
                                    </label>
                                    <input type="file" class="form-control col-md-4" id="cis" name="r11_file"
                                        accept=".pdf,.doc,.docx">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>3.2. &nbsp; Use of Teaching Aids</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>
                                        Have you been using teaching aids in the taught course(s)?
                                    </label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r12" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r12" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'No', give reasons</label>
                                    <input type="text" maxlength="2500" class="form-control col-md-4" name="r12_no_reason">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>If 'Yes', what type?</label>
                                    <input class="form-control col-md-4" type="text" maxlength="2500" name="r12_yes_reason">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>3.3. &nbsp; Student Feedback</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Do you have a mechanism to get feedback of students' learning
                                        during
                                        lecturing?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r13" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r13" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', please eleborate? </label>
                                    <input class="form-control col-md-4" maxlength="2500" type="text" name="r13_yes_reason">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>3.4. &nbsp; Course-Teacher Evaluation</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">Was the students' Feedback of Course-Teacher evaluation communicated
                                    to you?
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r14" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r14" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">
                                    <label>If 'Yes',what was students' Feedback of Course-Teacher evaluation, in your
                                        case?</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="5" cols="160" name="r14_yes_reason"></textarea>
                            </div>
                            <hr>
                            <label style="margin-top:1rem;"><b>3.5. &nbsp; Review/Update of Taught Course(s)</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Did you update (Course Objectives, CLOs and Course Contents)
                                        of any of the courses taught during the reporting period?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r15" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r15" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', how many?</label>
                                    <label>(attach updated CIS/Lecture Plan as evidence)</label>
                                    <input type="file" class="form-control col-md-4" id="cis" name="r15_file"
                                        accept=".pdf,.doc,.docx">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>4. &nbsp; Faculty-Group and Faculty-Indivisual Student
                                    Interaction:
                                </b></label>
                            <br>
                            <label>(For attributes to be assessed, please refer to Para 18 of 'Instructions for
                                filling-up-PAR')</label><br>
                            <label style="margin-top:2rem;"><b>5. &nbsp; Academic Descipline:</b></label>
                            <br><label>(For attribute to be assessed,please refer to Para 18 of 'Instructions for filling-up
                                PAR'
                                )</label>


                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Do you consider yourself as a part of a disciplined
                                        team?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r16" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r16" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Do you take your classess regularly and examine students at
                                        designated
                                        inetrvals?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r17" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r17" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                {{-- <div class="col-md-1"></div>--}}
                                <div class="col-md-5"><label>Have you faced difficulties in the execution of your role as a
                                        teacher?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r18" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r18" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <label>If 'Yes', please elaborate</label><br>
                            <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500"
                                rows="5" cols="160" name="r18_yes_reason"></textarea>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1"></div>
                                <label>Date</label>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        {{-- <label for="wfirstName2">Institute : </label>--}}
                                        <input type="date" class="form-control " id="" name="date_sub" readonly
                                            value="{{date('Y-m-d', time())}}">
                                    </div>
                                </div>
                            </div>
                        </section>
                        {{-- Step 8--}}
                        <h6>Part IV: Research</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part IV: Research</b></h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <h3 style="margin-top:1rem;">Research Interests</h3>
                            <br><label>What are your research interests? Specify:</label>
                            <br> <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                maxlength="2500" rows="4" cols="160" name="research_interests"></textarea><br>
                            <label style="margin-top:1rem;"><b>1. &nbsp;Research Work:</b></label>
                            <br> <label>(Attach documentary evidence of your research work during reporting
                                period)</label><br>
                            <label><b>1.1. &nbsp; Sponsored Research/Unsponsored Research</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Have you undertaken any sponsored research and development
                                        project(s)
                                        as an indivisual during the reporting period?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r20" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r20" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', indicate area of R & D:</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r20_yes_reason">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Have you undertaken any unsponsored research work
                                        as an indivisual during the reporting period?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r21" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r21" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', indicate area of reasearch work:</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r21_yes_reason">
                                </div>
                            </div>
                            <label><b>1.2. &nbsp; Presentation of research findings</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Have you presented any research findings during the reporting
                                        period?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r22" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r22" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', please specify when and where:</label>
                                    <input class="form-control col-md-4" type="text" maxlength="2500" name="r22_yes_reason">
                                </div>
                            </div>
                            <label><b>1.3. &nbsp; Research Grant and Completion Status</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Do you receive any research grant (internal/external) during
                                        the
                                        reporting period?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r23" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r23" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', specify the amount received:</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r23_yes_reason">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>What is the completion status of the project and status of
                                        spending the
                                        grant?</label>
                                </div>
                                <input class="form-control col-md-3" type="text" maxlength="2500" name="r23_status_text">
                            </div>
                            <label><b>1.4. &nbsp; Registered Patents/Technologies/Creative Work</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Do you have any Registered Patents/technologies/Creative
                                        Work?</label>
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r24" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r24" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes',please provide details</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r24_yes_reason">
                                </div>
                            </div>
                            <label><b>2. &nbsp; Quality of Research (Impact and Social Relevance):</b></label><br>
                            <label><b>2.1. &nbsp; Contribution of Research</b></label><br>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Have you contributes to the knowledge base or conducted
                                        empirical study
                                        (confirmatory or exploration) or carried out applied research?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r25" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r25" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', specify impact of research on either the discipline
                                        or
                                        practice or both:</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r25_yes_reason">
                                </div>
                            </div>
                        </section>
                        {{-- step9--}}
                        <h6>Part IV: Research</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part IV: Research</b></h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <label><b>2.2. &nbsp; Relevance/Imoact of research</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Is your research work relevant to social needs?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r26" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r26" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11"><label>If 'Yes', specify the social Impact of your research
                                        work</label>
                                    <!-- <input class="form-control col-md-3" type="text" name="r26_yes_reason"> -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="4" cols="160" name="r26_yes_reason"></textarea>
                            </div>

                            <br>
                            <hr>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>Citations of research work (during reporting period, attach documentary
                                    evidence):</label>

                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>Total citations</label>
                                    <input class="form-control col-md-1" maxlength="10" type="text"
                                        name="research_citations_total">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>Citations per article</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="research_citation_per_article">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>2.3. &nbsp; Publishing Research in Impact Factor
                                    Journals</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Did you publish your research work in any ISI indexed Impact
                                        Factor journal or HEC recognized 'W' category journals?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r27" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r27" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>If 'Yes', please specify details:</label>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="5" cols="160" name="r27_yes_reason"></textarea>
                            </div>

                            <label style="margin-top:1rem;"><b>2.4. &nbsp; Publishing Research in HEC recognized
                                    Journals</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Did you publish your research work in any HEC recognized
                                        scholarly
                                        refereed
                                        journals('X' category)? If 'Yes', please specify details: </label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r28" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r28" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Did you publish your research work in any HEC recognized
                                        ('Y' category)Journals? </label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r29" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r29" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>If 'Yes', please specify details:(applicable to Social Sciences only)</label>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="5" cols="160" name="r29_yes_reason"></textarea>
                            </div>
                            <label style="margin-top:1rem;"><b>2.5. &nbsp; Authored Research:</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Do you have any authored research?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r30" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r30" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>If 'Yes', please specify details:</label>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="5" cols="160" name="r30_yes_reason"></textarea>
                            </div>
                            <label style="margin-top:1rem;"><b>3. &nbsp; Quantum of Research</b></label><br>
                            <label>(During Reporting Period)</label>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.1. &nbsp; No.of journal publications</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_journal_publications">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.2. &nbsp; No.of conference papers/articles</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_conference_papers">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.3. &nbsp; No.of authored books/book chapters</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_authored_books">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.4. &nbsp; No.of Surveys of academic importance</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_academic_surveys">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.5. &nbsp; No.of travel grants won</label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_no_travel_grants">
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>3.6. &nbsp; No.of research articles In-progress </label>
                                    <input class="form-control col-md-1" type="text" maxlength="10"
                                        name="total_no_research_articles_in_progress">
                                </div>
                            </div>
                        </section>
                        {{-- step10--}}
                        <h6>Part IV: Research</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part IV: Research</b></h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <label style="margin-top:1rem;"><b>Supervision of Research: </b></label><br>
                            <label>(During Reporting Period)</label>
                            <br><label style="margin-top:1rem;"><b>4.1. &nbsp; Doctoral/Masters Research
                                    Supervision</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Have you Supervised any Doctoral/Masters level
                                        research?</label></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="radio" class="check" id="flat-radio-1" name="r31" value="yes"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check" id="flat-radio-2" name="r31" value="no"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">No</label>&nbsp;
                                    </div>
                                </div>
                            </div>
                            <label>If 'Yes',please specify details:</label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="7" cols="160" name="r31_yes_reason"></textarea>

                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label><b>Results obtained:</b></label>
                                    {{-- <div class="form-group ">--}}
                                        <input type="radio" class="check " id="flat-radio-1" name="r32" value="Completed"
                                            data-radio="iradio_flat-red" checked>
                                        <label for="flat-radio-1">Completed</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="check " id="flat-radio-2" name="r32" value="In-progress"
                                            data-radio="iradio_flat-red">
                                        <label for="flat-radio-2">In-progress</label>&nbsp;
                                        {{--
                                    </div>--}}
                                </div>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label><b>No of students supervised:</b></label>
                                    <input type="radio" class="check " id="flat-radio-1" name="r33" value="Doctoral"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Doctoral</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r33" value="Masters"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">Masters</label>&nbsp;
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>4.2. &nbsp; Graduate/Post-graduate research projects
                                </b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5"><label>Have you successfully completed/supervised
                                        graduate/post-graduate level
                                        research projects?</label></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-4"><input type="radio" class="check " id="flat-radio-1" name="r34"
                                        value="yes" data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r34" value="no"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">No</label>&nbsp;
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <label>If 'Yes', please provide details:</label>
                                    <input class="form-control col-md-3" type="text" maxlength="2500" name="r34_yes_reason">
                                </div>
                            </div>
                            <label style="margin-top:1rem;"><b>4.3. &nbsp; Review/Evaluation of scholarly research
                                    work</b></label>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Did you review or evaluate any scholary research work?</label>
                                </div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <input type="radio" class="check " id="flat-radio-1" name="r35" value="yes"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r35" value="no"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">No</label>&nbsp;
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>If 'Yes', please specify details:</label>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="4" cols="160" name="r35_yes_reason"></textarea>
                            </div>
                            <hr>
                            <label><b>5.1. &nbsp; Creation/Modification of instructional modules and pedagogies:</b></label>
                            <!-- <br><label>5.1. &nbsp; Creation/Modification of instructional module(s)</label> -->
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Have you created/modified any intructional module?</label>
                                </div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <input type="radio" class="check " id="flat-radio-1" name="r36" value="yes"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r36" value="no"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">No</label>&nbsp;
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <label>If 'Yes', please specify details:</label>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <span style="color:red"> maximum characters limit is 2500</span> <br><textarea
                                    maxlength="2500" rows="4" cols="160" name="r36_yes_reason"></textarea>
                            </div>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-5"> <label>Have you faced difficulties in the execution of your role as a
                                        researcher?</label>
                                </div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <input type="radio" class="check " id="flat-radio-1" name="r37" value="yes"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r37" value="no"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">No</label>&nbsp;
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12"><label>If 'Yes', please elaborate</label></div>
                            </div>
                            <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500"
                                rows="7" cols="160" name="r37_yes_reason"></textarea>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1"></div>
                                <label>Date</label>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        {{-- <label for="wfirstName2">Institute : </label>--}}
                                        <input type="date" class="form-control " id="" name="date_sub" readonly
                                            value="{{date('Y-m-d', time())}}">
                                    </div>
                                </div>
                            </div>
                        </section>
                        {{-- Step 11--}}
                        <h6>Part V: Professional Services</h6>
                        <section>
                            <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part V: Professional
                                    Services</b>
                            </h3>
                            <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
                            <label><b>Advisory:</b></label><br>
                            <label>(During Reporting Period)</label>
                            <label><b>1.1. Student Counseling/Mentoring</b></label>
                            <div class="row" style="margin-top:1rem;">
                                <div class="col-md-1"></div>
                                <div class="col-md-4"><label>Do you conduct student counseling/mentoring sessions?</label>
                                </div>
                                <div class="col-md-3"></div>
                                <div class="col-md-4">
                                    <input type="radio" class="check " id="flat-radio-1" name="r38" value="yes"
                                        data-radio="iradio_flat-red" checked>
                                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="check " id="flat-radio-2" name="r38" value="no"
                                        data-radio="iradio_flat-red">
                                    <label for="flat-radio-2">No</label>&nbsp;
                                </div>
                            </div>
                            {{--
                </div>--}}
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-11"><label>If 'Yes', how often</label>
                        <input class="form-control col-md-3" type="text" maxlength="2500" name="r38_yes_reason">
                    </div>
                </div>
                <div class="row" style="margin-top:1rem;">
                    <div class="col-md-1"></div>
                    <div class="col-md-4"><label>Where you able to achieve the objectives set for counseling/mentoring
                            session?</label>
                    </div>
                    <div class="col-md-3"></div>
                    <div class="col-md-4">
                        <input type="radio" class="check " id="flat-radio-1" name="r39" value="yes"
                            data-radio="iradio_flat-red" checked>
                        <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                        <input type="radio" class="check " id="flat-radio-2" name="r39" value="no"
                            data-radio="iradio_flat-red">
                        <label for="flat-radio-2">No</label>&nbsp;
                    </div>
                </div>
                {{--
            </div>--}}
            <div class="row" style="margin-top:1rem;">
                <div class="col-md-1"></div>
                <div class="col-md-11"><label>If 'No', please specify reasons</label>
                    <input class="form-control col-md-4" type="text" maxlength="2500" name="r39_no_reason">
                </div>
            </div>
            <hr>
            <label style="margin-top:1rem;"><b>1.2. &nbsp; Faculty Advisory</b></label>
            <div class="row" style="margin-top:1rem;">
                <div class="col-md-1"></div>
                <label>Did you work with student groups as a faculty advisor?</label>
                <!-- &nbsp;&nbsp;&nbsp;<label>Group Strength</label>&nbsp;
                                                                                                                                                                                                                                                                                                                                                                                                                        <input class="form-control col-md-1" type="text"> -->
                <div class="col-md-2"></div>
                <div class="col-md-3"> <input type="radio" class="check " id="flat-radio-1" name="r40" value="yes"
                        data-radio="iradio_flat-red" checked>
                    <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                    <input type="radio" class="check " id="flat-radio-2" name="r40" value="no" data-radio="iradio_flat-red">
                    <label for="flat-radio-2">No</label>&nbsp;
                </div>
            </div>
            {{--
        </div>-}}
        {{--
    </div>--}}
    <div class="row" style="margin-top:1rem;">
        <div class="col-md-1"></div>
        <div class="col-md-11"><label>If 'Yes', please specify need/purpose/outcome</label>
            <input class="form-control col-md-3" type="text" maxlength="2500" name="r40_yes_reason">
        </div>
    </div>
    <hr>
    <label><b>2. &nbsp; Community Service:</b></label><br>
    <label>During Reporting Period</label>
    <br><label style="margin-top:1rem;"><b>2.1. &nbsp; Volunteering Services</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-4"><label>Have you served on any of the community service commitee or Advisory Board?</label>
        </div>
        <div class="col-md-3"></div>
        <div class="col-md-4">
            <input type="radio" class="check " id="flat-radio-1" name="r41" value="yes" data-radio="iradio_flat-red"
                checked>
            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
            <input type="radio" class="check " id="flat-radio-2" name="r41" value="no" data-radio="iradio_flat-red">
            <label for="flat-radio-2">No</label>&nbsp;
        </div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <label>If 'Yes', please list them and indicate the nature of work involved</label>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4" cols="160"
            name="r41_yes_reason"></textarea>
    </div>
    <hr>
    <label><b>2.2. &nbsp; Contribution as member Commitee or Board</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5"><label>Do you have any contribution as a member of a commitee or Board
                at local/national/international level?</label></div>
        <div class="col-md-2"></div>
        <div class="col-md-3">

            <input type="radio" class="check " id="flat-radio-1" name="r42" value="yes" data-radio="iradio_flat-red"
                checked>
            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
            <input type="radio" class="check " id="flat-radio-2" name="r42" value="no" data-radio="iradio_flat-red">
            <label for="flat-radio-2">No</label>&nbsp;
        </div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <label>If 'Yes', please indicate the nature of contribution:(with dates and forum) </label>
    </div>

    <div class="row">
        <div class="col-md-1"></div>
        <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4" cols="160"
            name="r42_yes_reason"></textarea>
    </div>
    <hr>
    <label><b>2.3. &nbsp; Community Surveys/Chairing/Participation in Community Projects</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-4">Have you chaired or participated in a community project or conducted a community survey?
        </div>
        <div class="col-md-3"></div>
        <div class="col-md-4">

            <input type="radio" class="check " id="flat-radio-1" name="r43" value="yes" data-radio="iradio_flat-red"
                checked>
            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
            <input type="radio" class="check " id="flat-radio-2" name="r43" value="no" data-radio="iradio_flat-red">
            <label for="flat-radio-2">No</label>&nbsp;
        </div>
    </div>
    {{-- </div>--}}
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11">
            <label>If 'Yes', please specify details </label>
            <input class="form-control col-md-4" type="text" maxlength="2500" name="r43_yes_reason">
        </div>
    </div>
    <hr>
    <label><b>2.4. &nbsp; Conduct of Short Courses</b></label>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5"><label>Did you conduct any short course during Summer in continuing
                education program for industry/Govt.employees?</label></div>
        <div class="col-md-2"></div>
        <div class="col-md-4">
            <input type="radio" class="check " id="flat-radio-1" name="r44" value="yes" data-radio="iradio_flat-red"
                checked>
            <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
            <input type="radio" class="check " id="flat-radio-2" name="r44" value="no" data-radio="iradio_flat-red">
            <label for="flat-radio-2">No</label>&nbsp;
        </div>
    </div>
    {{-- </div>--}}
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-11"><label>If 'Yes', please mention purpose and outcome</label>
            <input class="form-control col-md-3" type="text" maxlength="2500" name="r44_yes_reason">
        </div>
    </div>
    <hr>
    </section>
    {{-- step12--}}
    <h6>Part V: Professional Services</h6>
    <section>
        <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part V: Professional Services</b></h3>
        <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
        <label style="margin-top:1rem;"><b>3. &nbsp; Consultancy Engagements:</b></label><br>
        <label>(During Reporting Period)</label>
        <br> <label><b>3.1. &nbsp; Earning/Supervising Industry Projects</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Did you earn/supervise any industry project or received any professional
                    assignment from the industry?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">
                <input type="radio" class="check " id="flat-radio-1" name="r45" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r45" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', provide details</label>
                <input class="form-control col-md-4" type="text" maxlength="2500" name="r45_yes_reason">
            </div>
        </div>
        <hr>
        <label style="margin-top:1rem;"><b>3.2. &nbsp; University-Industry Linkage through ORIC</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you establish any university-industry linkage in your capacity as faculty?
                </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r46" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r46" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type=" text" maxlength="2500" name="r46_yes_reason">
            </div>
        </div>
        <hr>

        <label style="margin-top:1rem;"><b>3.3. &nbsp; Collaboration/Partnership</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Do you have any Collaboration/Partnership/Exchange program with
                    National/International HEIs?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r47" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r47" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type=" text" maxlength="2500" name="r47_yes_reason">
            </div>
        </div>
        <hr>
        <label><b>4. &nbsp; Conferences, Seminars, Symposia, Workshops, Exhibitions, Guest Speaker Session:</b></label><br>
        <label>(During Reporting Period)</label>
        <br><label><b>4.1. &nbsp; Conferences, Seminar, Symposia, workshops, Exhibitions</b></label> <br>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-6"><label>Have you organized or managed or participated in any conference/seminar/symposia/
                    workshop/exhibition?
                </label></div>
            <div class="col-md-1"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r48" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r48" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>
                    If 'Yes', please provide details:
                </label></div>
        </div>
        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>1) &nbsp; Conferences</label>
                <input class="form-control col-md-4" type="text" maxlength="500" name="r48_conferences">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>2) &nbsp; Symposia</label>
                <input class="form-control col-md-4" type="text" maxlength="500" name="r48_symposia">
            </div>
        </div>



        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>3) &nbsp; Seminars</label>
                <input class="form-control col-md-4" type="text" maxlength="500" name="r48_seminars">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>4) &nbsp; Workshops</label>
                <input class="form-control col-md-4" type="text" maxlength="500" name="r48_workshops">
            </div>
        </div>


        <div class="row" style="margin-top:1rem;">
            <div class="col-md-2"></div>
            <div class="col-md-10">
                <label>5) &nbsp; Exhibitions</label>
                <input class="form-control col-md-4" type="text" maxlength="500" name="r48_exhibitions">
            </div>
        </div>
        <label style="margin-top:1rem"><b>4.2. Invitation for Chairmanship</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you received an invitation to act as a chairperson of a session
                    in a conference?(Please attach a copy)</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r49" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r49" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please attach evidence</label>
                <input class="form-control col-md-3" type="file" name="r49_file">
            </div>
        </div>
        {{-- </div>--}}
        <label style="margin-top:1rem;"><b>4.3. &nbsp; Conduct of Guest Speaker Session/Invitation as Guest Speaker
            </b></label>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you conducted a Guest Speaker Session?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r50" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r50" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', please provide details</label>
                <input class="form-control col-md-3" type="text" maxlength="2500" name="r50_yes_reason">
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4"><label>Have you received an invitation as Guest Speaker?</label></div>
            <div class="col-md-3"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r51" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r51" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        {{-- </div>--}}
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <labe>If 'Yes', (Please attach a copy)</labe>
            <input class="form-control col-md-3" type="file" name="r51_file">
        </div>
    </section>
    {{-- step13--}}
    <h6>Part V: Professional Services</h6>
    <section>

        <h3 style="text-align: center;margin-top:2rem;font-style: italic;"><b>Part V: Professional Services</b></h3>
        <center style="margin-top: 1rem;">(To be filled-in by the faculty)</center>
        <label><b>5. &nbsp; Part-time Administrative Appoinments/Services:</b></label><br>
        <br><label>(During Reporting Period)</label> <br>


        <label style="margin-top:1rem;"><b>5.1. &nbsp; Membership of Departments Commitee (s)</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Are you a member or chairperson of any Departmental Faculty Commitee (s)?</label>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r52" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r52" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-"><label>If 'Yes', mention name of the commitee(s) and describe your role?</label>
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div><span style="color:red"> maximum characters limit is 2500</span> <br><span
                style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4"
                cols="160" name="r52_yes_reason"></textarea>
        </div>
        <hr>


        <label style="margin-top:1rem;"><b>5.2. &nbsp; New Ideas/Resolution of Academic Issues</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Did you come forward with any new idea/proposal for organizational
                    development/resolution of academic
                    issues?</label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r53" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r53" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        {{-- </div>--}}{{-- --}}
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11"><label>If 'Yes', describe briefly:</label>
                <input class="form-control col-md-4" type="text" maxlength="2500" name="r53_yes_reason">
            </div>
        </div>
        <hr>
        <label><b>5.3. &nbsp; Contribution to Success of the Department/Faculty</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you contributed to the success of your Department/Faculty? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r54" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r54" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? Provide brief description</label>
                <input class="form-control col-md-4" type="text" maxlength="2500" name="r54_yes_reason">
            </div>
        </div>
        <hr>

        <label><b>5.4. &nbsp; Extra-Curricular/Co-Curricular Activities</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you been assigned responsibilities to look after
                    extra-curricular/co-curricular activities? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r55" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r55" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? describe them briefly: </label>
                <input class="form-control col-md-4" type="text" maxlength="2500" name="r55_yes_reason">
            </div>
        </div>
        <hr>


        <label><b>5.5. &nbsp; Field Trip/Invigilation Duties</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you been assigned responsibilities to conduct field trips/perform invigilation
                    duties? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r56" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r56" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', how? describe them briefly: </label>
                <input class="form-control col-md-4" type="text" maxlength="2500" name="r56_yes_reason">
            </div>
        </div>
        <hr>


        <label><b>5.6. &nbsp; Membership of Professional Body/Society</b></label>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Are you a member of any professional body/society? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r57" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r57" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <label>If 'Yes', provide details: </label>
                <!-- <input class="form-control col-md-4" type="text" name="r57_yes_reason"> -->
            </div>

        </div>

        <div class="row">
            <div class="col-md-1"></div>
            <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4"
                cols="160" name="r57_yes_reason"></textarea>
        </div>
        <!-- <label style="margin-top:1rem;">Have you faced difficulties in the execution of your role in professional
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            services?</label> <br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <label>If 'Yes', please elaborate</label> -->
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-5"><label>Have you faced difficulties in the execution of your role in professional
                    services? </label></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">

                <input type="radio" class="check " id="flat-radio-1" name="r58" value="yes" data-radio="iradio_flat-red"
                    checked>
                <label for="flat-radio-1">Yes</label>&nbsp;&nbsp;&nbsp;
                <input type="radio" class="check " id="flat-radio-2" name="r58" value="no" data-radio="iradio_flat-red">
                <label for="flat-radio-2">No</label>&nbsp;
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-11">
                <br><label>If 'Yes', provide details: </label>
                <!-- <input class="form-control col-md-4" type="text" name="r57_yes_reason"> -->
            </div>

        </div>
        <span style="color:red"> maximum characters limit is 2500</span> <br><textarea maxlength="2500" rows="4" cols="160"
            name="r58_yes_reason"></textarea>
        <hr>
        <div class="row" style="margin-top: 1rem;">
            <div class="col-md-1"></div>
            <label>Date</label>
            <div class="col-md-2">
                <div class="form-group">
                    {{-- <label for="wfirstName2">Institute : </label>--}}
                    <input type="date" class="form-control " id="" name="date_sub" readonly
                        value="{{date('Y-m-d', time())}}">
                </div>
            </div>
        </div>
    </section>
    </form>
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
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>



    <script>

        $(document).ready(function () {

            // Basic
            $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

            $("#ResearchType").on('change', function () {

                if (this.value == "publication") {

                    var title_name = 'Publication';

                    $('#journalnameinput').removeClass('d-none');
                    $('#journalname').removeClass('d-none');
                    $("[name='journal_name']").attr('required', true);
                    $("[name='end_date']").attr('required', true);

                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');

                    $('#start_date').addClass('d-none');
                    $("[name='start_date']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');

                    $("[name='fund_request_amt']").attr('readonly', true);

                    $('input[name=journal_name]').val('');

                    $('input[name=start_date]').val('');

                    $('input[name=fund_request_amt]').val('');
                    $('input[name=title]').val('');

                    $('#example-publication').removeClass('d-none');
                    $('#publication_lable').removeClass('d-none');


                    $('#author').removeClass('d-none');

                    $('#publication_cat_amt').removeClass('d-none');
                    $('#pub_cate_amt_list').removeClass('d-none');
                    $('#pub_cate').removeClass('d-none');
                    $('#if_1_author').removeClass('d-none');
                    $('#end_date').removeClass('d-none');

                    $('#venue').addClass('d-none');

                    // $('#if_1_author').addClass('d-none');
                    $('#1_author').on('change', function () {
                        if (this.value == "1_author") {

                            $('#if_1_author').removeClass('d-none');

                        } else {

                            $('#if_1_author').addClass('d-none');

                            setTimeout(function () {
                                var pub_cat_amt_set = $('#pub_cat_amt_set').val();
                                $('#total_amt').val(pub_cat_amt_set);
                            }, 500);

                        }

                    })

                    $("#if_1_author").on('keyup', function () {
                        var pub_cat_amt_set = $("#pub_cat_amt_set").val();
                        var amt2 = $("#amt2").val();

                        var NewValue = eval(pub_cat_amt_set) + eval(amt2);

                        $("#total_amt").val(NewValue);
                    });

                    $('#pub_cate_amt_list').on('change', function () {

                        var dataValue = $('option:selected', this).attr('data-value');
                        $("#typeCharacter").val(dataValue);

                        if (this.value == "15000") {
                            $('input[name=publication_cat_amt]').val('15000');


                        } else if (this.value == "30000") {
                            $('input[name=publication_cat_amt]').val('30000');

                        } else if (this.value == "50000") {
                            $('input[name=publication_cat_amt]').val('50000');

                        } else {
                            $('input[name=publication_cat_amt]').val('');

                        }

                        $('#1_author').on('change', function () {


                            $('input[name=fund_request_amt]').val('');


                        })

                        if ($('#1_author').val() == "1_author") {

                            var amt1 = $('#pub_cat_amt_set').val();
                            var amt2 = $('#amt2').val();

                            var total_amt = eval(amt1) + eval(amt2);

                            $('#total_amt').val(total_amt);
                        } else {

                            var amt1 = $('#pub_cat_amt_set').val();

                            var total_amt = eval(amt1);
                            $('#total_amt').val(total_amt);
                        }


                    })


                }
                else if (this.value == "projects") {

                    var title_name = 'Projects';


                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=title]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=end_date]').val('');
                    $('input[name=journal_name]').val('');
                    $('#journalnameinput').addClass('d-none');
                    $("[name='journal_name']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');
                    $("[name='publication_cat_amt']").removeAttr('required');
                    $("[name='end_date ']").attr('required', true);

                    $('#start_date').removeClass('d-none');
                    $('#end_date').removeClass('d-none');
                    $("[name='start_date']").attr('required', true);

                    $("[name='fund_request_amt']").removeAttr('readonly');

                    $('#example-publication').addClass('d-none');

                    $('#pub_cate').addClass('d-none');

                    $('#publication_cat_amt').addClass('d-none');

                    $('#if_1_author').addClass('d-none');
                    $('#pub_cate').addClass('d-none');

                    $('#author').addClass('d-none');

                    $('#venue').addClass('d-none');
                    $('#attachment').removeClass('d-none');



                } else if (this.value == "conference") {

                    var title_name = 'Conference Name:';
                    $('#attachment').html('Evidence (Receipt)');

                    $('#venue').removeClass('d-none');
                    $('#publication_lable').addClass('d-none');

                    $('#journalnameinput').addClass('d-none');
                    $('#journalname').addClass('d-none');
                    $('#end_date').addClass('d-none');
                    $('#start_date').removeClass('d-none');
                    $('#if_1_author').addClass('d-none');
                    $('#pub_cate').addClass('d-none');

                    $('#pub_cate_amt_list').addClass('d-none');
                    $('#publication_cat_amt').addClass('d-none');
                    $('#author').addClass('d-none');
                    $("[name='fund_request_amt']").attr('readonly', false);
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=start_date]').val('');
                    $('input[name=title]').val('');
                    $('input[name=journal_name]').val('');
                    $('input[name=end_date]').val('');


                    $("[name='venue_name']").attr('required', true);
                    $("[name='publication_cat_amt']").removeAttr('required', true);
                    $("[name='end_date ']").removeAttr('required', true);

                }
                $('#title').html(title_name);

            })


        });



        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            enableAllSteps: 'false',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {


            }
        });


        $(document).ready(function () {

            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 300,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>
    <script>
        var row_index_courses = $('#tblTraining >tbody >tr').length; // start from 0 or existing row count

        $(document).on('click', '#btnAddGrid', function () {
            var $html = '';
            $html += '<tr id="grid_row_' + row_index_courses + '" data-row_id="' + row_index_courses + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '<td><input type="text" maxlength="2500"  class="form-control" name="training[' + row_index_courses + '][course]" id="course_' + row_index_courses + '" /></td>';
            $html += '<td><input type="text" maxlength="2500"  class="form-control" name="training[' + row_index_courses + '][institute]" id="institute_' + row_index_courses + '" /></td>';
            $html += '<td><input type="date" class="form-control" name="training[' + row_index_courses + '][from_date]" id="d_from_date_' + row_index_courses + '" /></td>';
            $html += '<td><input type="date" class="form-control" name="training[' + row_index_courses + '][till_date]" id="d_till_date_' + row_index_courses + '" /></td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblTraining tbody').append($html);

            row_index_courses++;
        });
        // console.log($('form').serializeArray(), 'forrrm');
        function removeRow($obj) {
            $($obj).closest('tr').remove();
            renumberRows();
        }

        function renumberRows() {
            row_index_courses = 0; // reset counter
            $('#tblTraining tbody tr').each(function () {
                $(this).attr('id', 'grid_row_' + row_index_courses);
                $(this).attr('data-row_id', row_index_courses);
                $(this).find('input').each(function () {
                    // replace the index in name and id
                    var name = $(this).attr('name');
                    if (name) {
                        var newName = name.replace(/\[\d+\]/, '[' + row_index_courses + ']');
                        $(this).attr('name', newName);
                    }
                    var id = $(this).attr('id');
                    if (id) {
                        var newId = id.replace(/_\d+$/, '_' + row_index_courses);
                        $(this).attr('id', newId);
                    }
                });
                row_index_courses++;
            });
        }
    </script>
    <!-- Target Add btn  -->
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 1;

        $(document).on('click', '#btnAddGridTargets', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="text" class="form-control fpDecimal" name="targets[' + $grid_row + '][targets_title]" id="targets_title_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += ' <select style="min-width: 180px;" class="form-control fpDecimal" name="targets[' + $grid_row + '][target_domain]" id="target_domain_' + $grid_row + '">';
            $html += '<option value="">Select Level</option>';
            $html += '<option value="Teaching">Teaching</option>';
            $html += '<option value="Reasearch">Reasearch</option>';
            $html += '<option value="Professional Services">Professional Services</option>';
            $html += '</select > ';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="text" class="form-control fpDecimal" name="targets[' + $grid_row + '][target_weightage]" id="target_weightage_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="date" class="form-control fpDecimal" name="targets[' + $grid_row + '][target_completion]" id="target_completion_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="text" class="form-control fpDecimal" name="targets[' + $grid_row + '][reason]" id="reason_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tbltargets tbody').append($html);
            // setFieldFormat();
            $('#student_work_' + $grid_row).select2({ width: 'resolve' });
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
        var $grid_row = size = jQuery('#tbl_posts1 >tbody >tr').length + 1;

        $(document).on('click', '#btnAddGrid1', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="number" class="form-control fpDecimal" name="spring_sem[' + $grid_row + '][course_code]" id="course_code_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" maxlength="2500"  style="min-width: 300px;" class="form-control" name="spring_sem[' + $grid_row + '][course_title]" id="course_title_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][cr_hrs]" id="cr_hrs_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';

            $html += ' <select style="min-width: 180px;" class="form-control" name="spring_sem[' + $grid_row + '][course_level]" id="course_level_' + $grid_row + '">';
            $html += '<option value="">Select Level</option>';
            $html += '<option value="Under Graduate">Under Graduate(UG)</option>'
            $html += '<option value="Graduate">Graduate</option>'
            $html += '<option value="Post Graduate">Post-graduate</option>'
            $html += '</select > ';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][course_level]" id="course_level_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][no_of_students]" id="no_of_students_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][no_of_sections]" id="no_of_sections_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][no_of_lectures]" id="no_of_lectures_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="spring_sem[' + $grid_row + '][no_of_labs]" id="no_of_labs_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice1 tbody').append($html);
            // setFieldFormat();
            $('#student_work1_' + $grid_row).select2({ width: 'resolve' });
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    {{--*****************Summer Semester***********************************************--}}
    <script>
        var $grid_row = size = jQuery('#tbl_posts1 >tbody >tr').length + 1;

        $(document).on('click', '#btnAddGrid2', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="number" class="form-control fpDecimal" name="summer_sem[' + $grid_row + '][course_code]" id="s_course_code_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" maxlength="2500"  style="min-width: 300px;" class="form-control" name="summer_sem[' + $grid_row + '][course_title]" id="s_course_title_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][cr_hrs]" id="s_cr_hrs_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += ' <select style="min-width: 180px;" class="form-control" name="summer_sem[' + $grid_row + '][course_level]" id="s_course_level_' + $grid_row + '">';
            $html += '<option value="">Select Level</option>';
            $html += '<option value="Under Graduate">Under Graduate(UG)</option>';
            $html += '<option value="Graduate">Graduate</option>';
            $html += '<option value="Post Graduate">Post-graduate</option>';
            $html += '</select > ';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][course_level]" id="s_course_level_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][no_of_students]" id="s_no_of_students_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][no_of_sections]" id="s_no_of_sections_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][no_of_lectures]" id="s_no_of_lectures_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="summer_sem[' + $grid_row + '][no_of_labs]" id="s_no_of_labs_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice2 tbody').append($html);
            // setFieldFormat();
            $('#student_work1_' + $grid_row).select2({ width: 'resolve' });
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    </script>
    {{--*****************Fall Semester***********************************************--}}
    <script>
        var $grid_row = size = jQuery('#tbl_posts1 >tbody >tr').length + 1;

        $(document).on('click', '#btnAddGrid3', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"  type="number" class="form-control fpDecimal" name="fall_sem[' + $grid_row + '][course_code]" id="f_course_code_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" maxlength="2500"  style="min-width: 300px;" class="form-control" name="fall_sem[' + $grid_row + '][course_title]" id="f_course_title_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][cr_hrs]" id="f_cr_hrs_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<select style="min-width: 180px;" class="form-control" name="fall_sem[' + $grid_row + '][course_level]" id="f_course_level_' + $grid_row + '">';
            $html += '<option value="">Select Level</option>';
            $html += '<option value="Under Graduate">Under Graduate(UG)</option>';
            $html += '<option value="Graduate">Graduate</option>';
            $html += '<option value="Post Graduate">Post-graduate</option>';
            $html += '</select > ';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][course_level]" id="f_course_level_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][no_of_students]" id="f_no_of_students_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][no_of_sections]" id="f_no_of_sections_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][no_of_lectures]" id="f_no_of_lectures_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="fall_sem[' + $grid_row + '][no_of_labs]" id="f_no_of_labs_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice3 tbody').append($html);
            // setFieldFormat();
            $('#student_work1_' + $grid_row).select2({ width: 'resolve' });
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
        // Get current year and compute from & to dates
        let currentYear = new Date().getFullYear();
        let fromYear = currentYear - 1;
        let fromDate = fromYear + '-07-01';
        let toDate = currentYear + '-06-30';

        // Set values in hidden inputs
        document.getElementById('appraisal_date_from').value = fromDate;
        document.getElementById('appraisal_date_to').value = toDate;

        // Display formatted period to user
        document.getElementById('periodText').innerText = `From 1 July ${fromYear} to 30 June ${currentYear}`;
    </script>
    <!-- <script>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const fixed_teaching_weightage_Value = 20;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const teachingInput = document.getElementById('teaching_weightage_input');
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const teachingTotal = document.getElementById('teaching_weightage_total');

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                teachingInput.addEventListener('input', () => {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let adjustableValue = Number(teachingInput.value); // safer than parseInt
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (isNaN(adjustableValue)) adjustableValue = 0;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let total = fixed_teaching_weightage_Value + adjustableValue;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (total > 100) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        alert("Total cannot exceed 100%");
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        teachingInput.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        teachingTotal.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        teachingTotal.value = total;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                });
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </script>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <script>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const fixed_research_weightage_Value = 10;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const ResearchInput = document.getElementById('research_weightage_input');
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const ResearchTotal = document.getElementById('research_weightage_total');

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                ResearchInput.addEventListener('input', () => {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let adjustableValue = Number(ResearchInput.value); // safer than parseInt
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (isNaN(adjustableValue)) adjustableValue = 0;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let total = fixed_research_weightage_Value + adjustableValue;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (total > 100) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        alert("Total cannot exceed 100%");
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ResearchInput.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ResearchTotal.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ResearchTotal.value = total;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                });
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </script>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <script>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const fixed_professional_services_weightage_Value = 10;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const professionalInput = document.getElementById('professional_services_weightage_input');
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                const professionalTotal = document.getElementById('professional_services_weightage_total');

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                professionalInput.addEventListener('input', () => {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let adjustableValue = Number(professionalInput.value); // safer than parseInt
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (isNaN(adjustableValue)) adjustableValue = 0;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    let total = fixed_professional_services_weightage_Value + adjustableValue;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    if (total > 100) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        alert("Total cannot exceed 100%");
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        professionalInput.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        professionalTotal.value = '';
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        professionalTotal.value = total;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                });
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </script> -->

    <script>
        const fixed_teaching_weightage_Value = 20;
        const fixed_research_weightage_Value = 10;
        const fixed_professional_services_weightage_Value = 10;

        const teachingInput = document.getElementById('teaching_weightage_input');
        const researchInput = document.getElementById('research_weightage_input');
        const professionalInput = document.getElementById('professional_services_weightage_input');

        const teachingTotal = document.getElementById('teaching_weightage_total');
        const researchTotal = document.getElementById('research_weightage_total');
        const professionalTotal = document.getElementById('professional_services_weightage_total');

        // const adjustableTotalDiv = document.getElementById('adjustable_weightage_total_id');
        // const totalWeightageDiv = document.getElementById('total_weightage_total_id');

        function calculateTotals() {
            const teachingAdjustable = Number(teachingInput.value) || 0;
            const researchAdjustable = Number(researchInput.value) || 0;
            const professionalAdjustable = Number(professionalInput.value) || 0;

            const teaching = fixed_teaching_weightage_Value + teachingAdjustable;
            const research = fixed_research_weightage_Value + researchAdjustable;
            const professional = fixed_professional_services_weightage_Value + professionalAdjustable;

            // Update individual total columns
            teachingTotal.value = teaching;
            researchTotal.value = research;
            professionalTotal.value = professional;

            // Sum of B (adjustable)
            // const adjustableSum = teachingAdjustable + researchAdjustable + professionalAdjustable;

            // Sum of total A+B
            // const totalWeightageSum = teaching + research + professional;

            // Set final values in bottom row
            // adjustableTotalDiv.innerText = adjustableSum + "%";
            // totalWeightageDiv.innerText = totalWeightageSum + "%";
        }

        // Add event listeners
        teachingInput.addEventListener('input', calculateTotals);
        researchInput.addEventListener('input', calculateTotals);
        professionalInput.addEventListener('input', calculateTotals);
    </script>
@endsection