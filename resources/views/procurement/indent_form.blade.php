@extends('layout.main')
@section('title','Indent Form')

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Indent Request Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>


                    <li class="breadcrumb-item "><a href="{{route('indent-list-user')}}">Indent List</a></li>
                    <li class="breadcrumb-item active">Indent Form</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form class="form pt-3" method="POST" action="{{route('indent.store')}}">
                        @CSRF
                        <div class="form-body">
                            @php
                                $month = Carbon\Carbon::now();
                            @endphp
                            <h4>Request For Month <strong> {{$month->format('M')}} {{$month->year}} </strong></h4>
                            <div class="row">

                                <div class="col-md-4 m-b-10">
                                    {{--                                    <a href="user/indent/list/{{$departments[0]->department_id}}" class="btn btn-primary">View Assign Quota</a>--}}

                                    <a type="button" data-toggle="modal" data-target="#exampleModalCenter" class="btn btn-primary">View Assign Quota</a>
                                </div>
                            </div>
                            <hr class="m-t-0 m-b-40">
                            <div class="row">
                                {{--                                <div class="col-md-12">--}}
                                {{--                                    <div class="form-group">--}}
                                {{--                                        <div class="row">--}}
                                {{--                                            <div class="col-md-4">--}}
                                {{--                                                <div class="form-group row">--}}
                                {{--                                                    <label class="control-label text-end col-md-3">Department</label>--}}
                                {{--                                                    <div class="col-md-9">--}}
                                {{--                                                        <select class="form-control form-select select2" name="department_id"--}}
                                {{--                                                                id="department_id" required>--}}
                                {{--                                                            <option value="">Select Department</option>--}}
                                {{--                                                            @foreach($departments as $key => $department)--}}
                                {{--                                                                <option--}}
                                {{--                                                                    value="{{$department->department_id}}">{{$department->department_name}}--}}
                                {{--                                                                    -- {{$department->department_id}}</option>--}}
                                {{--                                                            @endforeach--}}
                                {{--                                                        </select>--}}
                                {{--                                                        @if ($errors->has('department_id'))--}}
                                {{--                                                            <div class="alert alert-danger" role="department_id">--}}
                                {{--                                                                <h4 class="alert-heading"> {{ $errors->first('department_id') }}</h4>--}}
                                {{--                                                            </div>--}}
                                {{--                                                        @endif--}}
                                {{--                                                    </div>--}}
                                {{--                                                </div>--}}
                                {{--                                            </div>--}}
                                {{--                                            <!--/span-->--}}
                                {{--                                            <!--/span-->--}}
                                {{--                                            <div class="col-md-4">--}}
                                {{--                                                <div class="form-group row">--}}
                                {{--                                                    <label class="control-label text-end col-md-3">Employee</label>--}}
                                {{--                                                    <div class="col-md-9">--}}
                                {{--                                                        <select class="form-control form-select select2" name="emp_id" id="emp_id"--}}
                                {{--                                                                required>--}}
                                {{--                                                            <option value="">Select Employee</option>--}}
                                {{--                                                            @foreach($employees as $key => $employee)--}}
                                {{--                                                                <option value="{{$employee->emp_id}}">{{$employee->emp_name}}--}}
                                {{--                                                                    -- {{$employee->emp_id}}</option>--}}
                                {{--                                                            @endforeach--}}
                                {{--                                                        </select>--}}
                                {{--                                                        @if ($errors->has('emp_id'))--}}
                                {{--                                                            <div class="alert alert-danger" role="emp_id">--}}
                                {{--                                                                <h4 class="alert-heading"> {{ $errors->first('emp_id') }}</h4>--}}
                                {{--                                                            </div>--}}
                                {{--                                                        @endif--}}
                                {{--                                                    </div>--}}
                                {{--                                                </div>--}}
                                {{--                                            </div>--}}
                                {{--                                            <!--/span-->--}}
                                {{--                                        </div>--}}

                                <div class="col-md-6" id="journalnameinput">
                                    <div class="form-group">
                                        <label id="department_id">Department Name :</label>
                                        <input type="hidden"  class="form-control"   value="{{$departments[0]->department_id}}" readonly  placeholder="Department Name" required name="department_id" >
                                        <input type="text"  class="form-control"  value="{{$departments[0]->department_name}} -- {{$departments[0]->department_id}}" readonly >

                                    </div>
                                    @if( $errors->first('department_id') )
                                        <div class="text-danger">
                                            {{ $errors->first('department_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6" id="journalnameinput">
                                    <div class="form-group">
                                        <label id="emp_id">Employee Name :</label>
                                        <input type="hidden"  class="form-control"   value="{{$employees[0]->emp_id}}" readonly  placeholder="Employee Name" required name="emp_id" >
                                        <input type="text"  class="form-control"  value="{{$employees[0]->emp_name}} -- {{$employees[0]->emp_id}}" readonly >

                                    </div>
                                    @if( $errors->first('emp_id') )
                                        <div class="text-danger">
                                            {{ $errors->first('emp_id') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr class="m-t-0 m-b-40">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive form-group">
                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                               style="text-align: center;">
                                            <thead>
                                            <tr align="center">
                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);"><i
                                                            class="fa fa-plus"></i></a></td>
                                                <td style="width: 10px;">Item Code</td>
                                                <td style="width: 300px;">Item Name</td>
                                                <td style="width: 300px;">Category</td>
                                                <td style="width: 30px;">Allowed Quota</td>
                                                <td style="width: 30px;">Availed Quota</td>
                                                <td style="width: 30px;">Quantity</td>
                                                {{--                                                <td style="width: 30px">Issued Quantity</td>--}}
                                                {{--                                                <td style="width: 30px">Stock</td>--}}
                                                <td style="width: 150px;">Unit</td>
                                                <td style="width: 150px;">IMG</td>
                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);"><i
                                                            class="fa fa-plus"></i></a></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr id="grid_row_1" data-row_id="1">
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);"><i
                                                            class="fa fa-times"></i></a>
                                                    <a id="btnAddGrid" title="Add" class="btn btn-xs btn-success"
                                                       href="javascript:void(0);"><i class="fa fa-plus"></i></a>
                                                </td>
                                                <td>
                                                    <input onchange="getProductByCode(this);" type="text"
                                                           style="min-width: 100px;" class="form-control" readonly
                                                           name="indent_req_details[1][product_code]"
                                                           id="indent_req_detail_product_code_1" value="" required/>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        {{--                                                        <input type="radio" class="mr-3" name="product_check" value="product_dropdown" onclick="checkprd(this.value)">--}}
                                                        <select onchange="getProductById(this);"
                                                                class="form-control customselect2"
                                                                id="indent_req_detail_product_id_1"
                                                                name="indent_req_details[1][product_id]" required>
                                                            <option value="0" selected disabled>Select Product</option>
                                                            <?php foreach($products as $product): ?>
                                                            <option value="<?php echo $product->id; ?>"
                                                            ><?php echo $product->product_name; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    {{--                                                    <div>--}}
                                                    {{--                                                        <span>OR</span>--}}
                                                    {{--                                                    </div>--}}
                                                    {{--                                                    <div class="d-flex">--}}
                                                    {{--                                                        <input type="radio" class="mr-3" name="product_check" value="product_input_field" onclick="checkprd(this.value)">--}}
                                                    {{--                                                        <input type="text" id="indent_req_detail_product_id_2" name="indent_req_details[1][product_name]" class="form-control mt-2">--}}
                                                    {{--                                                    </div>--}}
                                                </td>
                                                <td>
                                                    <input style="min-width: 300px;" type="text" class="form-control"
                                                           name="indent_req_details[1][category]"
                                                           id="indent_req_detail_category_1" value="" readonly/>
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="text" class="form-control"
                                                           id="indent_allowed_1" value="" readonly/>
                                                </td> <td>
                                                    <input style="min-width: 100px;" type="text" class="form-control"
                                                           id="indent_availed_1" value="" readonly/>
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="number"
                                                           onchange="checkQty(this)" class="form-control fPDecimal"
                                                           name="indent_req_details[1][qty]"
                                                           id="indent_req_detail_qty_1" min="1" readonly required/>
                                                </td>
                                                {{--                                                <td>--}}
                                                {{--                                                    <input style="min-width: 100px;" type="number"--}}
                                                {{--                                                           onchange="checkIssued(this)" class="form-control fPDecimal"--}}
                                                {{--                                                           name="indent_req_details[1][issued_qty]"--}}
                                                {{--                                                           id="indent_req_detail_issued_qty_1" min="1" readonly--}}
                                                {{--                                                           required/>--}}
                                                {{--                                                </td>--}}
                                                {{--                                                <td>--}}
                                                {{--                                                    <input style="min-width: 100px;" type="number"--}}
                                                {{--                                                           class="form-control fPDecimal"--}}
                                                {{--                                                           name="indent_req_details[1][stock]"--}}
                                                {{--                                                           id="indent_req_detail_stock_1" readonly />--}}
                                                {{--                                                </td>--}}
                                                <td>
                                                    <input type="text" readonly style="min-width: 100px;"
                                                           class="form-control" name="indent_req_details[1][unit]"
                                                           id="indent_req_detail_unit_1" value=""/>
                                                    <input type="hidden" class="form-control"
                                                           name="indent_req_details[1][unit_id]"
                                                           id="indent_req_detail_unit_id_1" value=""/>
                                                </td>
                                                <td>
                                                    <img src="../../public/assets/images/ware_house/items/dummy.png"
                                                         id="indent_req_detail_img_1" width="55" height="55">
                                                </td>
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);"><i
                                                            class="fa fa-times"></i></a>
                                                    <a id="btnAddGrid" title="Add" class="btn btn-xs btn-success"
                                                       href="javascript:void(0);"><i class="fa fa-plus"></i></a>
                                                </td>
                                            </tr>
                                            <tr id="grid_row_detail_1" data-row_id="1">
                                                <td colspan="5">
                                                    <textarea class="form-control" name="indent_req_details[1][specs]" id="specs" rows="3" placeholder="Enter Specification"></textarea>
                                                </td>
                                                <td colspan="5">
                                                    <textarea class="form-control" name="indent_req_details[1][other_details]" id="other_detail" rows="3" placeholder="Enter Other Details"></textarea>

                                                </td>
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success mr-2">Submit</button>
                            <button type="submit" class="btn btn-dark">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade " id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">View Assigned Quota</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="toast-message">

                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4>Request For Month <strong> {{$month->format('M')}} {{$month->year}} </strong></h4>
                            <div class="table-responsive m-t-40">

                                <table id="config-table2" class="table display table-bordered table-striped no-wrap" style="width: 100%;">
                                    <thead>
                                    <tr align="center">
                                        <th>S No</th>
                                        <th>Product Code</th>
                                        <th>Product Name</th>
                                        <th>Allowed Quota</th>
                                        <th>Item Received</th>
                                        <th>Remaining Item</th>
                                        <th>Last Request</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $key=1;
                                         function getAvailedQuota($product_id, $dept_id) {
                                            $d1 = strval(date('Y-M-01'));
                                            $d2= date('Y-M-t');
                                            $issued_qty = \App\Models\WebWarehouseIndentRequestItem::where('ind_date', '>=', $d1)
                                            ->where('ind_date', '<=', $d2)
                                            ->where('dept_id', '=', $dept_id)
                                            ->where('product_id', '=', $product_id)
                                            ->sum('issued_qty');
                                            return $issued_qty;
                                        }

                                        function getPendingRequest($dept_id, $product_id) {
                                              $d1 = strval(date('Y-M-01'));
                                              $d2= date('Y-M-t');
                                               $checklaststatus =  \App\Models\WebWarehouseIndentRequestItem::where('ind_date', '>=', $d1)
                                                ->where('ind_date', '<=', $d2)
                                                ->where('dept_id', '=', $dept_id)
                                                ->where('product_id', '=', $product_id)

                                                ->orderBy('ID', 'asc')
                                                ->first();

                                               $status = '';
                                               if (isset($checklaststatus->status) && $checklaststatus->status) {
                                                   $status = $checklaststatus->status;
                                               }
                                               return $status;
                                        }

                                        // {{ $issued_qty }}
                                    @endphp

                                    @foreach($quota as $item)

                                        <tr align="center">
                                            <td>{{$key++}}</td>
                                            <td>{{$item->product_id}}</td>
                                            <td>{{$item->product_name}}</td>
                                            <td>{{$item->allowed_qty}}</td>
                                            @php
                                                $all_qty = (int)$item->allowed_qty;
                                                $av_qty = (int)getAvailedQuota($item->product_id, $departments[0]->department_id);
                                                $res = $all_qty - $av_qty;

                                            @endphp
                                            <td>{{$res}}</td>
                                            <td>{{ getAvailedQuota($item->product_id, $departments[0]->department_id) }}</td>
                                            <td>{{ getPendingRequest($departments[0]->department_id, $item->product_id) }}</td>

                                        </tr>
                                    @endforeach
                                    {{-- @foreach($obj as $objs)
                                            <tr align="center">
                                                <td>{{$objs}}</td>
                                            </tr>
                                        @endforeach --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tblproduct">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    {{--                    <button type="button" class="btn btn-primary">Save changes</button>--}}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="_modal" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">&nbsp;</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('script')
    <script src="{{asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>

    <script>

        $(function () {
            $('.customselect2').select2(
                {
                    width: 'resolve',
                    tags: true
                }
            );
        });

        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;
        var $products = <?php echo json_encode($products) ?>;
        var $URLQuickSearchAjaxProduct = '{{ route('product.QuickSearchProduct') }}';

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

            $(document).on('click', '#btnAddGrid', function () {

                $html = '';
                $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html += '<td><a id="btnAddGrid" title="Add" class="btn btn-xs btn-success" href="javascript:void(0);"><i class="fa fa-plus"></i></a><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);"><i class="fa fa-times"></i></a></td>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input onchange="getProductByCode(this);" type="text" style="min-width: 100px;" class="form-control" readonly name="indent_req_details[' + $grid_row + '][product_code]" id="indent_req_detail_product_code_' + $grid_row + '" value="" required/>';
                $html += '</td>';
                $html += '<td style="min-width: 100%;">';
                $html += '<div class="input-group" style="flex-wrap: nowrap;">';
                $html += '<select  style="width: 100%" onchange="getProductById(this);" class="form-control customselect2" id="indent_req_detail_product_id_' + $grid_row + '" name="indent_req_details[' + $grid_row + '][product_id]" required>';
                $html += '<option value="">Select Products</option>';
                $products.forEach(function ($product) {
                    $html += '<option value="' + $product.id + '">' + ($product.product_name) + '</option>';
                });
                $html += '</select>';
                $html += '</div>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 300px;"  type="text" class="form-control" name="indent_req_details[' + $grid_row + '][category]" id="indent_req_detail_category_' + $grid_row + '" value="" readonly / >';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 100px;" type="text" class="form-control" id="indent_allowed_' + $grid_row + '" value="" readonly/>';
                $html += '</td>';
                $html += '<td>';
                $html +=  '<input style="min-width: 100px;" type="text" class="form-control" id="indent_availed_' + $grid_row + '" value="" readonly/>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 100px;" type="number" onchange="checkQty(this)" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][qty]" id="indent_req_detail_qty_' + $grid_row + '" value="0" min="1" readonly required/>';
                $html += '</td>';
                // $html += '<td>';
                // $html += '<input style="min-width: 30px;" type="number" onchange="checkIssued(this)" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][issued_qty]" id="indent_req_detail_issued_qty_' + $grid_row + '" value="0" min="1" readonly required/>';
                // $html += '</td>';
                // $html += '<td>';
                // $html += '<input style="min-width: 30px;" type="number" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][stock]" id="indent_req_detail_stock_' + $grid_row + '" readonly  required/>';
                // $html += '</td>';
                $html += '<td>';
                $html += '<input type="text" readonly style="min-width: 100px;" class="form-control" name="indent_req_details[' + $grid_row + '][unit]" id="indent_req_detail_unit_' + $grid_row + '" value="" />';
                $html += '<input type="hidden" class="form-control" name="indent_req_details[' + $grid_row + '][unit_id]" id="indent_req_detail_unit_id_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '</td>';
                $html += '<td><img src="../../public/assets/images/ware_house/items/dummy.png" id="indent_req_detail_img_' + $grid_row + '"  width="55" height="55"></td>';
                $html += '<td><a id="btnAddGrid" title="Add" class="btn btn-xs btn-success" href="javascript:void(0);"><i class="fa fa-plus"></i></a><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);"><i class="fa fa-times"></i></a></td>';
                $html += '</tr>';

                $html += '<tr id="grid_row_detail_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html += '<td colspan="5">';
                $html += '<textarea class="form-control" name="indent_req_details[' + $grid_row + '][specs]" id="specs" rows="3" placeholder="Enter Specification"></textarea>';
                $html += '</td>';
                $html += '<td colspan="5">';
                $html += '<textarea class="form-control" name="indent_req_details[' + $grid_row + '][other_details]" id="other_detail" rows="3" placeholder="Enter Other Details"></textarea>';

                $html += '</td>';
                $html += '</tr>';


                $('#tblSaleInvoice tbody').append($html);

                $(function () {
                    $('.customselect2').select2(
                        {
                            width: 'resolve',
                            tags: true
                        }
                    );
                });

                //setFieldFormat();
                $('#indent_req_detail_product_id_' + $grid_row).select2({width: 'resolve'});
                // $('#indent_req_detail_product_code_'+$grid_row).focus();
                $grid_row++;
            });

        });

        $(document).on('change', '#department_id', function () {

            $department_id = $(this).val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('employee.getEmployeeByDept') }}",
                dataType: 'json',
                type: 'post',
                data: 'department_id=' + $department_id,
                mimeType: "multipart/form-data",
                beforeSend: function () {
                    $('#partner_id').before('<i id="loader" class="fa fa-refresh fa-spin"></i>');
                },
                complete: function () {
                    $('#loader').remove();
                },
                success: function (json) {
                    if (json.success) {
                        // $('#emp_id').select2('destroy');
                        $('#emp_id').html(json.html);
                        // $('#emp_id').select2({width:'100%'});
                    } else {
                        alert(json.error);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        });

        $(document).on('click', '.QSearchProduct', function () {
            $obj = this;
            var $element = $(this).data('element');
            var $field = $(this).data('field');
            if ($(this).data('callback')) {
                var $callback = $(this).data('callback');
            } else {
                var $callback = '';
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('product.QSProduct') }}",
                dataType: 'json',
                data: 'element=' + $element + '&field=' + $field + '&callback=' + $callback,
                beforeSend: function () {
                    $($obj).html('<i class="fa fa-refresh fa-spin"></i>');
                    $('#_modal .modal-body').html('');
                },
                complete: function () {
                    //$('#loader').remove();
                    $($obj).html('<i class="fa fa-search"></i>');
                },
                success: function (json) {
                    if (json.success) {
                        $('#_modal .modal-title').html(json.title);
                        $('#_modal .modal-body').html(json.html);
                        $('#_modal').modal();

                        var table = $('#QSDataTable').DataTable({
                            processing: true,

                            serverSide: true,

                            responsive: true,

                            ajax: {
                                url: $URLQuickSearchAjaxProduct,
                                data: function (d) {
                                    return $.extend({}, d, {
                                        "element": $element,
                                        "field": $field,
                                        "callback": $callback
                                    });
                                }
                            },
                            columns: [
                                {data: 'action', name: 'action'},
                                {data: 'PRODUCT_CODE', name: 'PRODUCT_CODE '},
                                {data: 'PRODUCT_NAME', name: 'PRODUCT_NAME'},
                                {data: 'CATEGORY_NAME', name: 'CATEGORY_NAME'},
                                {data: 'UNIT', name: 'UNIT'},
                                {data: 'IMG', name: 'IMG'},

                            ]
                        });
                    } else {
                        alert(json.error);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        })

        function getProductById($obj) {
            let $product_id = $($obj).val();

            if(isNaN($product_id)) {
                let curr_id = $obj.id;
                let fetch_current_tr = $('#'+curr_id+'').parent().closest('td').parent();
                let main_td = fetch_current_tr.children()[6];
                $(main_td).children().removeAttr('readonly')
            }

            let $row_id = $($obj).parent().parent().parent().data('row_id');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('product.getProductById') }}",
                dataType: 'json',
                type: 'post',
                data: 'product_id=' + $product_id,
                mimeType: "multipart/form-data",
                beforeSend: function () {


                    $('#grid_row_' + $row_id + ' .QSearchProduct i').removeClass('fa-search').addClass('fa-refresh fa-spin');
                },
                complete: function () {
                    $('#grid_row_' + $row_id + ' .QSearchProduct i').removeClass('fa-refresh').removeClass('fa-spin').addClass('fa-search');

                },
                success: function (json) {
                    console.log(json)
                    let availedQtySum = Number(json.availedQtySum)
                    let issuedQtySum = Number(json.issuedQtySum)
                    let remQtySum = Number(json.remQtySum);

                    if (json.success) {

                        // if (json.stock != 0) {
                        $('#grid_row_' + $row_id + ' .QSearchProduct i').removeClass('fa-refresh').removeClass('fa-spin').addClass('fa-search');
                        $('#indent_req_detail_category_' + $row_id).val(json.product['category_name']);
                        $('#indent_req_detail_product_code_' + $row_id).val(json.product['product_code']);
                        $('#indent_req_detail_unit_' + $row_id).val((json.product['unit_name'] != null) ? json.product['unit_name'] : "NA");
                        // $('#indent_req_detail_stock_' + $row_id).val(json.stock);

                        $('#indent_allowed_' + $row_id).val(issuedQtySum);
                        $('#indent_availed_' + $row_id).val(remQtySum);
                        $('#indent_req_detail_qty_' + $row_id).removeAttr('readonly');
                        $('#indent_req_detail_qty_' + $row_id).attr('data-qty', issuedQtySum - remQtySum);

                        // $('#indent_req_detail_qty_' + $row_id).attr({"max" : issuedQtySum - remQtySum});
                        // $('#indent_req_detail_qty_' + $row_id).val(issuedQtySum - remQtySum);
                        $('#indent_req_detail_qty_' + $row_id).val(0);

                        $('#indent_req_detail_issued_qty_' + $row_id).removeAttr('readonly');

                        //    Check Stock js
                        // } else {
                        //     alert("Out Of Stock");
                        //     $('#indent_req_detail_category_' + $row_id).val('');
                        //     $('#indent_req_detail_unit_id_' + $row_id).val('');
                        //     $('#indent_req_detail_unit_' + $row_id).val('');
                        //     // $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                        //     // $('#indent_req_detail_product_id_' + $row_id).val('');
                        //     // $('#indent_req_detail_product_id_' + $row_id).select2({width: 'resolve'});
                        //     $('#indent_req_detail_product_code_' + $row_id).val(0);
                        //     $('#indent_req_detail_product_code_' + $row_id).attr('readonly', 'true');
                        //     $('#indent_req_detail_stock_' + $row_id).val(0);
                        //     $('#indent_req_detail_qty_' + $row_id).val(0);
                        //     $('#indent_req_detail_issued_qty_' + $row_id).val(0);
                        //     $('#indent_req_detail_qty_' + $row_id).attr('readonly', 'true');
                        //     $('#indent_req_detail_issued_qty_' + $row_id).attr('readonly', 'true');
                        // }
                        //    Check Stock js
                    } else {
                        alert(json.error);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        }

        function getProductByCode($obj) {

            $product_code = $($obj).val();

            var $row_id = $($obj).parent().parent().data('row_id');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('product.getProductByCode') }}",
                dataType: 'json',
                type: 'post',
                data: 'product_code=' + $product_code,
                mimeType: "multipart/form-data",
                beforeSend: function () {
                    $('#grid_row_' + $row_id + ' .QSearchProduct i').removeClass('fa-search').addClass('fa-refresh fa-spin');
                },
                complete: function () {
                    $('#grid_row_' + $row_id + ' .QSearchProduct i').removeClass('fa-refresh').removeClass('fa-spin').addClass('fa-search');
                },
                success: function (json) {
                    if (json.success) {
                        if (json.stock != 0) {
                            $('#indent_req_detail_category_' + $row_id).val(json.product['category_name']);
                            $('#indent_req_detail_unit_' + $row_id).val((json.product['unit_name'] != null) ? json.product['unit_name'] : "NA");
                            $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                            $('#indent_req_detail_product_id_' + $row_id).val(json.product['id']);
                            $('#indent_req_detail_product_id_' + $row_id).select2({width: 'resolve'});
                            $('#indent_req_detail_stock_' + $row_id).val(json.stock);
                            $('#indent_req_detail_qty_' + $row_id).removeAttr('readonly');
                            $('#indent_req_detail_issued_qty_' + $row_id).removeAttr('readonly');
                        } else {
                            alert("Out Of Stock");
                            $('#indent_req_detail_category_' + $row_id).val('');
                            $('#indent_req_detail_unit_id_' + $row_id).val('');
                            $('#indent_req_detail_unit_' + $row_id).val('');
                            $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                            $('#indent_req_detail_product_id_' + $row_id).val('');
                            $('#indent_req_detail_product_id_' + $row_id).select2({width: 'resolve'});
                            $('#indent_req_detail_product_code_' + $row_id).val(0);
                            $('#indent_req_detail_stock_' + $row_id).val(0);
                            $('#indent_req_detail_qty_' + $row_id).val(0);
                            $('#indent_req_detail_issued_qty_' + $row_id).val(0);
                            $('#indent_req_detail_qty_' + $row_id).attr('readonly', 'true');
                            $('#indent_req_detail_issued_qty_' + $row_id).attr('readonly', 'true');

                        }


                    } else {
                        alert(json.error);
                        $('#indent_req_detail_category_' + $row_id).val('');
                        $('#indent_req_detail_unit_id_' + $row_id).val('');
                        $('#indent_req_detail_unit_' + $row_id).val('');
                        $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                        $('#indent_req_detail_product_id_' + $row_id).val('');
                        $('#indent_req_detail_product_id_' + $row_id).select2({width: '100% auto'});
                        $('#indent_req_detail_stock_' + $row_id).val(0);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(xhr.responseText);
                }
            })
        }

        function setProductInformation($obj) {
            var $data = $($obj).data();
            var $row_id = $('#' + $data['element']).parent().parent().parent().data('row_id');
            $('#_modal').modal('hide');
            if ($data['stock'] != 0) {
                console.log($data['stock']);
                $('#indent_req_detail_category_' + $row_id).val($data['category_name']);
                $('#indent_req_detail_product_code_' + $row_id).val($data['product_code']);
                $('#indent_req_detail_unit_id_' + $row_id).val($data['unit_id']);
                $('#indent_req_detail_unit_' + $row_id).val($data['unit']);
                $('#indent_req_detail_img_' + $row_id).attr("src", "/public/assets/images/ware_house/items/" + $data['img']);
                $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                $('#indent_req_detail_product_id_' + $row_id).val($data['product_id']);
                $('#indent_req_detail_product_id_' + $row_id).select2({width: '100%'});
                $('#indent_req_detail_stock_' + $row_id).val($data['stock']);
                $('#indent_req_detail_qty_' + $row_id).removeAttr('readonly');
                $('#indent_req_detail_issued_qty_' + $row_id).removeAttr('readonly');
            } else {
                alert("Out Of Stock");
                $('#indent_req_detail_category_' + $row_id).val('');
                $('#indent_req_detail_unit_id_' + $row_id).val('');
                $('#indent_req_detail_unit_' + $row_id).val('');
                $('#indent_req_detail_product_id_' + $row_id).select2('destroy');
                $('#indent_req_detail_product_id_' + $row_id).val('');
                $('#indent_req_detail_product_id_' + $row_id).select2({width: 'resolve'});
                $('#indent_req_detail_product_code_' + $row_id).val(0);
                $('#indent_req_detail_stock_' + $row_id).val(0);
                $('#indent_req_detail_qty_' + $row_id).val(0);
                $('#indent_req_detail_issued_qty_' + $row_id).val(0);
                $('#indent_req_detail_qty_' + $row_id).attr('readonly', 'true');
                $('#indent_req_detail_issued_qty_' + $row_id).attr('readonly', 'true');

            }
        }

        function checkQty($obj) {
            // var $row_id = $($obj).parent().parent().data('row_id');
            // var qty = parseInt($obj.value);
            // var data_value = $($obj).data("qty");
            //
            // var allowed_qty = Number(data_value)
            // var req_qty = Number(qty)
            // // console.log(allowed_qty)
            // // console.log(req_qty)
            // if (req_qty > allowed_qty) {
            //     alert("Requested quantity is greater then allowed quantity!!!")
            //     $('#indent_req_detail_qty_' + $row_id).val(allowed_qty);
            // }
            // $('#indent_req_detail_issued_qty_' + $row_id).val(0)
        }

        function checkIssued($obj) {
            var $row_id = $($obj).parent().parent().data('row_id');
            var issued = parseInt($obj.value);
            var qty = parseInt($('#indent_req_detail_qty_' + $row_id).val());

            if (issued > qty) {
                alert("requested quantity is greater then requested qty")
                $('#indent_req_detail_issued_qty_' + $row_id).val(qty);
            }
        }
        // product_dropdown
        // indent_req_detail_product_id_1
        // product_input_field
        // indent_req_detail_product_id_2
        function checkprd(e) {
            // alert(e)
            if(e === 'product_dropdown') {
                $('#indent_req_detail_product_id_2').attr('disabled','disabled');
                $('#indent_req_detail_product_id_1').removeAttr('disabled');
            }
            else if(e === 'product_input_field') {
                $('#indent_req_detail_product_id_1').attr("disabled", true);
                $('#indent_req_detail_product_id_2').removeAttr('disabled');
                $('#indent_req_detail_qty_1').attr("readonly", false);
            }
        }

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            $('#grid_row_detail_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
