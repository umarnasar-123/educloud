<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Studente Registration')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Fee Structure</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Fee Structure</li>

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
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('clg_save_fee')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Program Name</label>
                                    <select class="custom-select form-control " required id="program_id" name="program_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach($programs as $program)
                                            <option value="{{$program->id}}"  {{($clg_fees->program_id == $program->id) ? "selected='true'":''}} >{{$program->name}}</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Class</label>
                                    <select class="custom-select form-control " required id="" name="class">
                                        <option value="">--- Choose ---</option>
                                        @foreach($clg_fees as $fees)
                                        <option value="firstyear" {{($clg_fees->class == "firstyear") ? "selected='true'":''}} >XI</option>
                                        <option value="secondyear" {{($clg_fees->class == "secondyear") ? "selected='true'":''}} >XII</option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                                <div class="col-md-2"></div>
                            </div>

                            <div class="col-md-12">

                                <div class="card wizard-content">
                                    <div class="card-body" style="background: #dee2e6;">

                                        <section>
                                            {{--                            *****************************************************************************--}}

                                            <hr class="m-t-0 m-b-40">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive form-group">
                                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                                               style="text-align: center;">
                                                            <thead>
                                                            <tr align="center">
{{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
{{--                                                                                           class="btn btn-xs btn-success"--}}
{{--                                                                                           href="javascript:void(0);">Add</a></td>--}}
                                                                <td style="width: 300px;">FEE NAME</td>
                                                                <td style="width: 300px;">AMOUNT</td>
                                                                {{--                                                <td style="width: 120px;">TYPE</td>--}}
{{--                                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"--}}
{{--                                                                                           class="btn btn-xs btn-success" href="javascript:void(0);">--}}
{{--                                                                        Add</a></td>--}}
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr id="grid_row_1" data-row_id="1">
{{--                                                                <td>--}}
{{--                                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"--}}
{{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
{{--                                                                </td>--}}
                                                                <td>
                                                                    <input style="min-width: 300px;" type="text" value="{{$clg_fees->name}}" class="form-control " name="student_detail[1][name]"
                                                                           id="namee" required />
                                                                    @if ($errors->has('name'))
                                                                        <div class="alert alert-danger" role="name">
                                                                            <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <input style="min-width: 100px;" type="number" value="{{$clg_fees->amount}}" class="form-control fpDecimal"
                                                                           name="student_detail[1][amount]" id="amounts" value="" />
                                                                </td>
{{--                                                                <td>--}}
{{--                                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"--}}
{{--                                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>--}}
{{--                                                                </td>--}}
                                                            </tr>
                                                            </tbody>
                                                            <tfoot>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row float-lg-right float-md-right">
                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-dark" value="Submit">
                                                </div>
                                            </div>
                                        </section>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>



    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" class="form-control" name="student_detail[' + $grid_row + '][name]" id="namee' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input style="min-width: 100px;"   type="text" class="form-control fpDecimal" name="student_detail[' + $grid_row + '][amount]" id="amounts' + $grid_row + '"  />';
            $html += '</td>';
            $html += '</td>';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            $grid_row++;
            console.log($grid_row)
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }

    </script>
@endsection
