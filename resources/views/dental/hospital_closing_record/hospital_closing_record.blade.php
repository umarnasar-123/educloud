<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Dental Closing Record ')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Dental Closing Record </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Dental Closing Record </li>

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
        <div class="col-md-12">
            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Total amount</th>
                                <th>Closing Date</th>
                                <th>Entry User</th>
                                <th>Rupees One Coin</th>
                                <th>Rupees Two Coin</th>
                                <th>Rupees Five Coin</th>
                                <th>Rupees Ten Note</th>
                                <th>Rupees Twenty Note</th>
                                <th>Rupees Fifty Note</th>
                                <th>Rupees Seventy Five Note</th>
                                <th>Rupees Hundread Note</th>
                                <th>Rupees Five Hundread Note</th>
                                <th>Rupees One Thousand Note</th>
                                <th>Rupees Five Thousand Note</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach( $record as $records)
                            <tr>
                                <td>{{$records->closing_sum}}</td>
                                <td>{{$records->closing_date}}</td>
                                <td>{{$records->entry_user}}</td>
                                <td>{{$records->c_one}}</td>
                                <td>{{$records->c_two}}</td>
                                <td>{{$records->c_five}}</td>
                                <td>{{$records->n_ten}}</td>
                                <td>{{$records->n_twenty}}</td>
                                <td>{{$records->n_fifty}}</td>
                                <td>{{$records->n_seventy_five}}</td>
                                <td>{{$records->n_hundred}}</td>
                                <td>{{$records->n_five_hundred}}</td>
                                <td>{{$records->n_thousand}}</td>
                                <td>{{$records->n_five_thousand}}</td>
                                <td><a class="btn btn-primary" href="{{url('getDentalReport')}}/{{$records->id}}">Print PDF</a></td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('store_closing_record')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Coin One </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="1" name="n_1" id="n_1"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Coin One </label>
                                    <input type="text" style="min-width: 300px;" value="0" class="form-control" name="c_one"  onchange="getOneAmount(this);" id="c_one" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_1" id="c_1" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>

{{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Coin Two </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="2" name="n_2" id="n_2" />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Coin Two </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_two" id="c_two" onchange="getTwoAmount(this);" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_2" id="c_2" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
{{--                        ***************************************************************************--}}

                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Coin Five </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="5" name="n_5" id="n_5"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Coin Five </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_five" onchange="getFiveAmount(this);" id="c_five" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_5" id="c_5" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}
                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Ten </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="10" name="n_10" id="n_10"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Ten Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_ten" id="n_ten" onchange="getTenAmount(this);" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_10" id="c_10" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}
                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Twenty </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="20" name="n_20" id="n_20"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Twenty Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_twenty" id="n_twenty" onchange="getTwentyAmount(this);" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_20" id="c_20" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}

                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Fifty </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="50" name="n_50" id="n_50"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Fifty Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_fifty" id="n_fifty" onchange="getFiftyAmount(this);" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_50" id="c_50" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}

                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Seventy Five </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="75" name="n_75" id="n_75"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Seventy Five Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_seventy_five"  onchange="getSeventyFivedAmount(this);"  id="n_seventy_five" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_75" id="c_75" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}
                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Hundred </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="100" name="n_100" id="n_100"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Hundred Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_hundred" onchange="gethundredAmount(this);"  id="n_hundred" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_100" id="c_100" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}

                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Five Hundred </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="500" name="n_500" id="n_500"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Five Hundred Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_five_hundred" id="n_five_hundred" onchange="getFhundredAmount(this);" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_500" id="c_500" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}
                        {{--                        ****************************************************************************--}}
                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Rupee Thousand </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="1000" name="n_1000" id="n_1000"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Thousand Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_thousand" id="n_thousand"  onchange="getthounsandAmount(this);" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="c_1000" id="c_1000" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}
                        {{--                        ****************************************************************************--}}
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Five Thousand </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="5000" name="n_5000" id="n_5000"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Five Thousand Notes </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="n_five_thousand"  onchange="getFthounsandAmount(this);"  id="n_five_thousand" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="" id="c_5000" value="0" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        {{--                        ***************************************************************************--}}

                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Closing Date </label>
                                    <input type="date" required style="min-width: 300px;" class="form-control" name="closing_date" id="closing_date"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Entry User </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="entry_user" id="entry_user" value="{{$userprofile->emp_name}}"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Total Amount </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="closing_sum" id="closing_sum" value="0"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <br><br>

                                <input type="submit" class="form-control" value="submit">
                            </div>

                        </div>

                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection

@section('script')

<script>

    function getFthounsandAmount($obj) {
        var note = parseInt($('#n_5000').val());
        var total_note = parseInt($('#n_five_thousand' ).val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_5000').val(total_amount);
        getSumAmount()
    }

    function getthounsandAmount($obj) {
        var note = parseInt($('#n_1000').val());
        var total_note = parseInt($('#n_thousand' ).val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_1000').val(total_amount);
        getSumAmount()
    }
    function getFhundredAmount($obj) {
        var note = parseInt($('#n_500').val());
        var total_note = parseInt($('#n_five_hundred').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_500').val(total_amount);
        getSumAmount()
    }
    function gethundredAmount($obj) {
        var note = parseInt($('#n_100').val());
        var total_note = parseInt($('#n_hundred').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_100').val(total_amount);
        getSumAmount()
    }
    function getSeventyFivedAmount($obj) {
        var note = parseInt($('#n_75').val());
        var total_note = parseInt($('#n_seventy_five').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_75').val(total_amount);
        getSumAmount()
    }
    function getFiftyAmount($obj) {
        var note = parseInt($('#n_50').val());
        var total_note = parseInt($('#n_fifty').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_50').val(total_amount);
        getSumAmount()
    }
    function getTwentyAmount($obj) {
        var note = parseInt($('#n_20').val());
        var total_note = parseInt($('#n_twenty').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_20').val(total_amount);
        getSumAmount()
    }
    function getTenAmount($obj) {
        var note = parseInt($('#n_10').val());
        var total_note = parseInt($('#n_ten').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_10').val(total_amount);
        getSumAmount()
    }
    function getFiveAmount($obj) {
        var note = parseInt($('#n_5').val());
        var total_note = parseInt($('#c_five').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_5').val(total_amount);
        getSumAmount()
    }
    function getTwoAmount($obj) {
        var note = parseInt($('#n_2').val());
        var total_note = parseInt($('#c_two').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_2').val(total_amount);
        getSumAmount()
    }
    function getOneAmount($obj) {
        var note = parseInt($('#n_1').val());
        var total_note = parseInt($('#c_one').val());
        var amounts =(note * total_note);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#c_1').val(total_amount);
        getSumAmount()
    }
    function getSumAmount() {
        var note_1 = parseInt($('#c_1').val());
        var note_2 = parseInt($('#c_2').val());
        var note_5 = parseInt($('#c_5').val());
        var note_10 = parseInt($('#c_10').val());
        var note_20 = parseInt($('#c_20').val());
        var note_50 = parseInt($('#c_50').val());
        var note_75 = parseInt($('#c_75').val());
        var note_100 = parseInt($('#c_100').val());
        var note_500 = parseInt($('#c_500').val());
        var note_1000 = parseInt($('#c_1000').val());
        var note_5000 = parseInt($('#c_5000').val());
        var amounts =(note_1 + note_2 + note_5 + note_10 + note_20 + note_50 + note_75 + note_100 + note_500 + note_1000 + note_5000);
        var total_amount = parseFloat(amounts);
        console.log(total_amount);
        $('#closing_sum').val(total_amount);
    }

</script>
<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<!-- end - This is for export functionality only -->

<script>
    $(document).ready(function() {
        // responsive table

        $('#example23').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            order:[1,'desc'],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
    });
</script>

@endsection



