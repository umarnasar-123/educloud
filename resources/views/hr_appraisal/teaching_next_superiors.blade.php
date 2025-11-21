@extends('layout.main')
@section('title',"Next Superior's Rating")

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Next Superior's Rating</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Next Superior's Rating</li>

                </ol>
            </div>
        </div>
    </div>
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
    </div>
    <div class="card wizard-content">
        <div class="card-body" style="background: #f8f9fa;">
            <section>
                <h2 style="text-align: center;">Part VIII: Next Superior's Rating</h2>
                <div class="row">
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="2"  >
                            <thead>
                            {{--                <th style="text-align: center;background: #343a40;color: white;" colspan="3">Perfromance Pen Picture--}}
                            {{--                    (for deployment(s) during reporting period) y the reporting authority</th>--}}
                            </thead>
                            <tbody style="margin-top: 1rem;">
                            <tr ><td colspan="5" >
                                    <div class="row" style="margin-top:1rem;">
                                        <div class="col-md-11"><p>1. Evaluation of the quality of assessment made by the Reporting Authority</p></div></div></td></tr>
                            <tr style="text-align: center;">
                                <td colspan="2">Exaggerated</td>
                                <td>Fair</td>
                                <td colspan="2">Biased</td>
                            </tr>
                            <hr>
                            <tr style="text-align: center;">
                                <td colspan="2"><input type="radio" class="check" id="flat-radio-2" name="r"  data-radio="iradio_flat-red" checked></td>
                                <td><input type="radio" class="check" id="flat-radio-2" name="r"  data-radio="iradio_flat-red"></td>
                                <td colspan="2"><input type="radio" class="check" id="flat-radio-2" name="r"  data-radio="iradio_flat-red"></td>
                            </tr>
                            <tr style="margin-top: 1rem;">
                                <td colspan="5" >     <div class="row" style="margin-top:1rem;">
                                        <div class="col-md-11"><label>2. How well do you know the Reporting Authority? If you disagree with the assessment of the
                                                Reporting Authority, please give reasons.</label></div></div>
                                    <textarea rows="5" cols="209" style="margin-top: 1rem;" name="reason"></textarea>
                                    <div class="row" style="margin-top:1rem;">
                                        <div class="col-md-11">
{{--                                            <label>3. In case of disagreement with the Final Performance Grade given by the Reporting Authority</label></div></div>--}}
{{--                                </td>--}}
{{--                            </tr>--}}
{{--                            <tr style="margin-top: 1rem;">--}}
{{--                                <td style="text-align: center;">Excellent</td>--}}
{{--                                <td style="text-align: center;">Good</td>--}}
{{--                                <td style="text-align: center;">Average</td>--}}
{{--                                <td style="text-align: center;">Borderline</td>--}}
{{--                                <td style="text-align: center;">Unsatisfactory</td>--}}
{{--                            </tr>--}}
{{--                            <tr style="text-align: center;">--}}
{{--                                <td><input type="radio" class="check" id="flat-radio-2" name="s"  data-radio="iradio_flat-red" checked></td>--}}
{{--                                <td><input type="radio" class="check" id="flat-radio-2" name="s"  data-radio="iradio_flat-red"></td>--}}
{{--                                <td><input type="radio" class="check" id="flat-radio-2" name="s"  data-radio="iradio_flat-red"></td>--}}
{{--                                <td><input type="radio" class="check" id="flat-radio-2" name="s"  data-radio="iradio_flat-red"></td>--}}
{{--                                <td><input type="radio" class="check" id="flat-radio-2" name="s"  data-radio="iradio_flat-red"></td>--}}
{{--                            </tr>--}}

                            <tr>
                                <td colspan="5" >
                                    <div class="row" style="margin-top: 3rem;">
                                        <div class="form-group col-md-8">
                                            <label><b>Countersigning Authority</b></label>
{{--                                            <input type="text" name="name" class="form-control col-md-4">--}}
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 3rem;">
                                        <div class="form-group col-md-8">
                                            <label>Name:</label>
                                            <input type="text" name="name" class="form-control col-md-4">
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 1rem;">
                                        <div class="form-group col-md-8">
                                            <label>Designation:</label>
                                            <input type="text" name="designation" class="form-control col-md-4">
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 1rem;">
                                        <div class="form-group col-md-4">
                                            <label>Date:</label>
                                            <input type="date" name="emp_date" class="form-control col-md-4">
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="2" class="col-md-12">
                            <thead></thead>
                            <tbody>
                            <td>
                                <div class="row" style="margin-top:1rem;">
                                    <div class="col-md-11">
{{--                                        <h4><b>Countersigning Authority</b></h4>--}}
                                        <h5><b>Remarks of the 2<sup>nd</sup> Countersigning Authority:</b></h5>
                                        <textarea rows="4" cols="200"></textarea>
                                    </div></div>
                                <div class="row" style="margin-top: 3rem;">
                                    <div class="form-group col-md-8">
                                        <label>Name:</label>
                                        <input type="text" name="name" class="form-control col-md-4">
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 1rem;">
                                    <div class="form-group col-md-8">
                                        <label>Designation:</label>
                                        <input type="text" name="designation" class="form-control col-md-4">
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 1rem;">
                                    <div class="form-group col-md-4">
                                        <label>Date:</label>
                                        <input type="date" name="emp_date" class="form-control col-md-4">
                                    </div>
                                </div>
                            </td>
                            </tbody>
                        </table>
                    </div>
                </div>
                <center><b>Instructions for Filling-up PAR</b></center>
                <label>1. &nbsp; PAR is the most significant record of assessment of the faculty. At the same time,
                the quality of PAR is a measure of the competence of the Reportng Authority (Head of Department/Dy Director/
                    Principal/Director/Dean) and coutersigning authority (Principal/Director/Dean/Vice Chancellor).It is
                therefore essential that all reporting and countersigning authorities exercise utmost care.</label>
            </section>
        </div>
    </div>
@endsection
