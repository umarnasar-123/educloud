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


                    <li class="breadcrumb-item "><a href="{{route('indent-list')}}">Indent List</a></li>
                    <li class="breadcrumb-item active">Indent Form</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form class="form pt-3" method="POST" action="{{route('indent-quota-update')}}">
                        @CSRF
                        <div class="form-body">
                            <h4><strong>Edit Product Quota</strong></h4>
                            <hr class="m-t-0 m-b-40">
                            {{--                            <hr class="m-t-0 m-b-40">--}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive form-group">
                                        <table id="edit_prod" class="table table-bordered table-sm "
                                               style="text-align: center;">
                                            <thead>
                                            <tr align="center">

                                                <td>Product Code</td>
                                                <td>Product Name</td>
                                                <td style="width: 100px">Assign Quota</td>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            @php
                                            $key = 0;
                                            @endphp
                                            @foreach($insertedProduct as $item)
                                                <tr>
                                                    <td>{{$item->product_code}}</td>
                                                    <td>{{$item->product_name}}</td>
                                                    <td>
                                                        <input type="text" class="form-control" name="prod[{{$key}}][allowed_qty]" value="{{$item->allowed_qty}}">
                                                        <input type="hidden" class="form-control" name="prod[{{$key}}][dept_id]" value="{{$departments[0]->department_id}}">
                                                        <input type="hidden" class="form-control" name="prod[{{$key}}][product_id]" value="{{$item->id}}">
                                                    </td>

                                                </tr>
                                                @php
                                                    $key++;
                                                @endphp
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success mr-2">Submit</button>
{{--                            <button type="submit" class="btn btn-dark">Cancel</button>--}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form class="form pt-3" method="POST" action="{{route('indent-quota-store')}}" onsubmit="return validateForm()">
                        @CSRF
                        <div class="form-body">
                            <h4><strong>Edit Product Quota</strong></h4>
                            <hr class="m-t-0 m-b-40">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <label class="control-label text-end col-md-3">Department</label>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="department_name" value="{{$departments[0]->department_name}}" readonly />
                                            <input type="hidden" class="form-control" name="department_id" value="{{$departments[0]->department_id}}" readonly />
                                            @if ($errors->has('department_id'))
                                                <div class="alert alert-danger" role="department_id">
                                                    <h4 class="alert-heading"> {{ $errors->first('department_id') }}</h4>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!--/span-->
                                <!--/span-->
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <div class="col-md-9">

                                            <a type="button"  class="btn btn-info m-l-15 " data-toggle="modal" data-target="#exampleModalCenter"><i class="fa fa-plus-circle"></i> Add Products</a>
                                        </div>
                                    </div>
                                </div>
                                <!--/span-->
                            </div>
                            <hr class="m-t-0 m-b-40">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive form-group">
                                        <table id="tbl_prod" class="table table-bordered table-sm "
                                               style="text-align: center;">
                                            <thead>
                                            <tr align="center">

                                                <td>Product Code</td>
                                                <td>Product Name</td>
                                                <td>Product Category</td>
{{--                                                <td>Stock</td>--}}
                                                <td style="width: 100px">Assign Quota</td>
{{--                                                <td style="width: 30px">Stock</td>--}}
{{--                                                <td style="width: 150px;">Unit</td>--}}
{{--                                                <td style="width: 150px;">IMG</td>--}}

                                            </tr>
                                            </thead>
                                            <tbody class="add-product">

                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success mr-2">Submit</button>
{{--                            <button type="submit" class="btn btn-dark">Cancel</button>--}}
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
                    <h5 class="modal-title" id="exampleModalLongTitle">Add Products</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="toast-message">

                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive m-t-40">
                                <table id="config-table2" class="table display table-bordered table-striped no-wrap" style="width: 100%;">
                                    <thead>
                                    <tr align="center">
                                        <td>Action</td>
                                        <td>Product Code</td>
                                        <td>Product Name</td>
                                        <td>Product Category</td>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach ($products as $key=>$item)
                                        <tr class="tbl-tr">

                                            <td class="p-0 pt-2 text-center">
                                                    <button type="button" class="btn btn-sm  btn-success" onclick="addProduct( `{{$item->id}}`, `{{$item->product_name}}`, `{{$item->category_name}}` )">
                                                    <i class="icon-plus"></i>
                                                </button>
                                            </td>
                                            <td class="p-0 pt-2 text-center">
                                                {{$item->product_code}}
                                            </td>
                                            <td class="p-0 pt-2 text-center">
                                                {{$item->product_name}}
                                            </td>
                                            <td class="p-0 pt-2 text-center">
                                                {{$item->category_name}}
                                            </td>

                                        </tr>
                                    @endforeach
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


@endsection


@section('script')
    <script src="{{asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>
    <script>

        function validateForm() {
            var rowCount = Number($('#tbl_prod tr').length);
            console.log(rowCount)

            if(rowCount <= 1) {
                alert("Please select alteast one item");
                return false;
            }

            // return false;
        }

        function addProduct(id, name, category) {
            // $('.odd').remove('');
            let count = 1;
            // var val = $(this).parent().closest('tr').attr('tbl-tr').split(' ');
            // var $row =  $(this).closest("tr");

            var rowCount = $('#tbl_prod tr').length;
            console.log(rowCount)
            // console.log(id);
            // console.log(name);
            // console.log(category);
            $tabletr = '';
            $tabletr += '<tr>';
            $tabletr += '<td>';
            $tabletr += id;
            $tabletr += '</td>';
            $tabletr += '<td>';
            $tabletr += name;
            $tabletr += '</td>';
            $tabletr += '<td>';
            $tabletr += category;
            $tabletr += '</td>';
            $tabletr += '<td>';
            $tabletr += '<input type="number" class="form-control" name="indent_req_details['+rowCount+'][allowed_qty]" required>';
            $tabletr += '<input type="hidden" class="form-control" name="indent_req_details['+rowCount+'][product_id]" value="'+id+'" required>';
            $tabletr += '</td>';
            $tabletr += '</tr>';

            $('.add-product').append($tabletr);

        }

    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;
        {{--var $products = <?php echo json_encode($products) ?>;--}}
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

            $(document).on('click', '#btnAddProduct', function () {
                $html = '';
                $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html += '<td><a id="btnAddGrid" title="Add" class="btn btn-xs btn-success" href="javascript:void(0);"><i class="fa fa-plus"></i></a><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);"><i class="fa fa-times"></i></a></td>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input onchange="getProductByCode(this);" type="text" style="min-width: 100px;" class="form-control" name="indent_req_details[' + $grid_row + '][product_code]" id="indent_req_detail_product_code_' + $grid_row + '" value="" required/>';
                $html += '</td>';
                $html += '<td style="min-width: 100%;">';
                $html += '<div class="input-group" style="flex-wrap: nowrap;">';
                $html += '<select  style="width: 100%" onchange="getProductById(this);" class="form-control select2" id="indent_req_detail_product_id_' + $grid_row + '" name="indent_req_details[' + $grid_row + '][product_id]" required>';
                $html += '<option value="">&nbsp;</option>';
                $products.forEach(function ($product) {
                    $html += '<option value="' + $product.id + '">' + ($product.product_name) + '</option>';
                });
                $html += '</select>';
                $html += '<span class="input-group-btn ">';
                $html += '<button class="btn btn-default btn-flat QSearchProduct" id="QSearchProduct" type="button" data-element="indent_req_detail_product_id_' + $grid_row + '" data-field="product_id">';
                $html += '<i class="fa fa-search"></i>';
                $html += '</button>';
                $html += '</span>';
                $html += '</div>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 300px;"  type="text" class="form-control" name="indent_req_details[' + $grid_row + '][category]" id="indent_req_detail_category_' + $grid_row + '" value="" readonly / >';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 100px;" type="number" onchange="checkQty(this)" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][qty]" id="indent_req_detail_qty_' + $grid_row + '" value="0" min="1" readonly required/>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 30px;" type="number" onchange="checkIssued(this)" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][issued_qty]" id="indent_req_detail_issued_qty_' + $grid_row + '" value="0" min="1" readonly required/>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input style="min-width: 30px;" type="number" class="form-control fPDecimal" name="indent_req_details[' + $grid_row + '][stock]" id="indent_req_detail_stock_' + $grid_row + '" readonly  required/>';
                $html += '</td>';
                $html += '<td>';
                $html += '<input type="text" readonly style="min-width: 100px;" class="form-control" name="indent_req_details[' + $grid_row + '][unit]" id="indent_req_detail_unit_' + $grid_row + '" value="" />';
                $html += '<input type="hidden" class="form-control" name="indent_req_details[' + $grid_row + '][unit_id]" id="indent_req_detail_unit_id_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '</td>';
                $html += '<td><img src="../public/assets/images/ware_house/items/dummy.png" id="indent_req_detail_img_' + $grid_row + '"  width="55" height="55"></td>';
                $html += '<td><a id="btnAddGrid" title="Add" class="btn btn-xs btn-success" href="javascript:void(0);"><i class="fa fa-plus"></i></a><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);"><i class="fa fa-times"></i></a></td>';
                $html += '</tr>';


                $('#tblSaleInvoice tbody').append($html);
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

    </script>
    <script>
        $('#config-table').DataTable({
            responsive: true
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });

        $('#config-table2').DataTable({
            responsive: true
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children2').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children2').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });

    </script>
@endsection
