@extends('layout.main')
@section('title','Indent List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Indent List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>


                    <li class="breadcrumb-item active">Indent List</li>
                </ol>
{{--                <a type="button" href="{{route('indent-form-view')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Indent</a>--}}
                <a type="button" href="{{route('indent-form-view')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Indent</a>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">

           <div class="row align-items-center">
               <div class="col-md-12 mb-3">
                   <!-- Button trigger modal -->
                   <a class="btn btn-primary" href="{{route('indent-list')}}" style="pointer-events: none;cursor: default;">
                       Indent List
                   </a>
                   <a class="btn btn-primary ml-2" href="{{route('pur_req_list')}}">
                       Purchase Request List
                   </a>
               </div>
               <div class="col-md-12">
                   <h4 >Search for request</h4>
                   <form action="{{route('indent-list')}}" method="GET" class="w-100">
                       <div class="row justify-content-center">
                           <div class="col-md-4">
{{--                               <label for="" class="form-control-label">Select Department</label>--}}
                               <div class="input-group" style="flex-wrap: nowrap;">
                                   <select
                                           class="form-control select2"
                                           name="dept_id"
                                            id="dept_id"
                                   >
                                       <option value="0" selected disabled>Select Department</option>
                                       @foreach($departments as $item)
                                           <option value="{{$item->department_id}}" @php if(isset($_GET['dept_id']) && $_GET['dept_id'] == $item->department_id){ echo 'selected';} else {echo '';} @endphp>{{$item->department_name}}</option>
                                       @endforeach
                                   </select>
                               </div>
                           </div>
                           <div class="col-md-4">
{{--                               <label for=""class="form-control-label">Select Status</label>--}}
                               <div class="input-group" style="flex-wrap: nowrap;">
                                   <select
                                           class="form-control select2"
                                           name="status"
                                            id="status"
                                   >
                                       <option value="" selected disabled>Select Status</option>

                                           <option value="Partially Completed" @php if(isset($_GET['status']) && $_GET['status'] == 'Partially Completed'){ echo 'selected';} else {echo '';} @endphp>Partially Completed</option>
                                           <option value="Pending" @php if(isset($_GET['status']) && $_GET['status'] == 'Pending'){ echo 'selected';} else {echo '';} @endphp>Pending</option>
                                           <option value="Completed" @php if(isset($_GET['status']) && $_GET['status'] == 'Completed'){ echo 'selected';} else {echo '';} @endphp>Completed</option>
                                           <option value="Cancelled" @php if(isset($_GET['status']) && $_GET['status'] == 'Cancelled'){ echo 'selected';} else {echo '';} @endphp>Cancelled</option>
                                   </select>

                               </div>
                           </div>
                           <div class="col-md-4">
                               <button type="submit" class="btn btn-success">
                                  <span style="color: white">Submit</span>
                               </button>
                           </div>
                       </div>

                   </form>
               </div>
               <div class="col-md-12 text-right">
                   <!-- Button trigger modal -->
                   <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#productQuotaModal">
                       Check Product Stock
                   </button>
               </div>

           </div>
{{--            <select name="dept_id" class="form-control" >--}}
{{--                @foreach($departments as $item)--}}
{{--                    <option value="{{$item->department_id}}">{{$item->department_name}}</option>--}}
{{--                @endforeach--}}
{{--            </select>--}}
            <div class="table-responsive mt-2">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
{{--                        <th>S No</th>--}}
                        <th>Request Number</th>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Depatment</th>
{{--                        <th>Stage</th>--}}
                        <th>Status</th>
                        <th>Approved By</th>
                        <th>Action</th>
                        <th  class="none">Items</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                    $key = 1;
                    @endphp
                    @foreach($indent_requests as $indent)
                       <tr>
{{--                           <td>{{$key++}}</td>--}}
                           <td>{{$indent->id}}</td>
                           <td>{{date('d-M-Y', strtotime($indent->ind_date))}}</td>
                           <td>{{$indent->employee->emp_name}} -- {{$indent->emp_id}}</td>
                           <td>{{$indent->department->department_name}}</td>
{{--                           <td>{{$indent->stage}}</td>--}}
                           <td>
                               @if( $indent->status == "Partially Completed" )
                                    <span class="btn btn-xs btn-outline-info">{{$indent->status}}</span>
                               @elseif($indent->status == "Pending")
                                   <span class="btn btn-xs btn-outline-warning">{{$indent->status}}</span>
                               @elseif($indent->status == "Completed")
                                   <span class="btn btn-xs btn-outline-success">{{$indent->status}}</span>
                               @elseif($indent->status == "Cancelled")
                                   <span class="btn btn-xs btn-outline-danger">{{$indent->status}}</span>
                               @endif
                           </td>

                           <td>
                               {{$indent->ap_emp_name}}
                           </td>
                           <td>
                               <!-- Button trigger modal -->
                               <a  class="btn btn-sm  btn-success edit-modal" target="_blank" href="{{route('indent-list-edit',$indent->id)}}">
                                   <i class="icon-pencil"></i>
                               </a>
{{--                               <button type="button" class="btn btn-sm  btn-success edit-modal" data-id="{{$indent->id}}" data-toggle="modal" data-target="#exampleModalCenter">--}}
{{--                                   <i class="icon-pencil"></i>--}}
{{--                               </button>--}}
                               <a target="_blank" class="btn btn-sm btn-info" href="{{ route('indent.print',$indent->id) }}"><i class="icon-printer"></i></a>
                           </td>
                           <td  class="none">
                               <table id="config-table" class="table display table-bordered table-striped no-wrap">
                                   <thead>
                                   <tr>
                                       <th>Code</th>
                                       <th>Item</th>
                                       <th>Qty</th>
                                       <th>Issued</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   @foreach($indent->items as $item)
                                       <tr>
                                           <td>{{$item->product->product_code}}</td>
                                           <td>{{ucfirst($item->product->product_name)}}</td>
                                           <td>{{$item->qty}}</td>
                                           <td>{{$item->issued_qty}}</td>
                                       </tr>
                                   @endforeach
                                   </tbody>
                               </table>
                           </td>
                       </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade " id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Update Indent</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="toast-message">

                    </div>
                    <div class="tblprocurements">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
{{--                    <button type="button" class="btn btn-primary">Save changes</button>--}}
                </div>
            </div>
        </div>
    </div>

{{--    Stock check modal--}}

    <!-- Modal -->
    <div class="modal fade" id="productQuotaModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Product Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table id="config-table_stock" class="table display table-bordered table-striped no-wrap" style="width: 100%">
                        <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Qty</th>
                            <th>Stock</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($stocks as $item)
                            <tr>
                                <td>{{$item->product_id}}</td>
                                <td>{{$item->product_code}}</td>
                                <td>{{$item->product_name}}</td>
                                <td>{{$item->qty}}</td>
                                <td>{{$item->stock}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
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

    <script>

        function searchByDept(el) {

           let dept_id =  $('#dept_id').val();
            window.location.href = window.location.href.split('?')[0] + "?dept_id=" + dept_id;
        }

        function searchByStatus(el) {

            let status =  $('#status').val();
            window.location.href = window.location.href.split('?')[0] + "?status=" + status;
        }

        // $(function () {
            $(".edit-modal").click(function () {
                // alert("cliecked")
                var my_id_value = $(this).data('id');
                $('.tblprocurements').html('');
                $('.toast-message').html('');
                // console.log(my_id_value)
                let obj;
                $.ajax({
                    type: "GET",
                    url: "{{ route('indent.edit') }}",
                    data: {id : my_id_value},
                    cache: false,
                    success: function(data){

                        let res = JSON.parse(data)
                        console.log(data)
                         $table = '';
                        $table += '<h3>Employee Details</h3>';

                            $table += '<strong>Employee ID:  </strong><span>'+res[0].emp_id+'</span>';
                            $table += '<br>';
                            $table += '<strong>Employee Name:  </strong><span>'+res[0].emp_name+'</span>';
                            $table += '<br>';
                            $table += '<strong>Department Name:  </strong><span>'+res[0].department_short_name+'</span>';
                            $table += '<br>';
                            $table += '<br>';

                            $table += '<h3>Request Details</h3>';
                            $table += '<br>';

                            $table +=  '<table class="table">';
                            $table +=  '<thead>';
                            $table += '<tr>';
                            $table +=     '<th scope="col">ID</th>';
                            $table +=     '<th scope="col">Item Name</th>';
                            $table +=     '<th scope="col">Assigned Item</th>';
                            $table +=     '<th scope="col">Availed Item</th>';
                            $table +=     '<th scope="col">Requested Item</th>';
                            $table +=     '<th scope="col">Remaining Item</th>';
                            $table +=     '<th scope="col">Assign</th>';

                            $table += '</tr>';

                            $table += '</thead>';
                            $table += '<tbody>';

                             // = 0;
                            res.forEach((item) => {

                                $.ajax({
                                    type: "GET",
                                    url: "{{ route('indent.getAssignQuota') }}",
                                    data: {product_id : item.product_id, department_id: item.department_id},
                                    cache: false,
                                    success: function(response) {

                                          $('#avail_'+item.id).append(response)
                                    }
                                });

                                // console.log(myVariable);

                                $table += '<tr>';
                                $table += '<td>';
                                $table += item.id;
                                $table += '</td>';

                                $table += '<td>';
                                $table += item.product_name;
                                $table += '</td>';

                                $table += '<td>';
                                $table += item.allowed_qty;
                                $table += '</td>';
                                //
                                $table += '<td id="avail_'+item.id+'">';

                                $table += '</td>';

                                $table += '<td>';
                                $table += item.qty;
                                $table += '</td>';

                                $table += '<td>';
                                $table += item.remaining_qty;
                                $table += '</td>';

                                if(item.status === 'working' || item.status === 'pending') {

                                $table += '<td>';
                                $table += '<form id="form_'+item.id+'">';
                                $table += '<input type="number" class="form-control w-25 h-25" name="ISSUED_QTY" max="'+item.remaining_qty+'" value="'+item.issued_qty+'">';
                                $table += '<input type="hidden" class="form-control w-25 h-25"  name="qty" value="'+item.qty+'" >';
                                $table += '<input type="hidden" class="form-control w-25 h-25" name="ID" value="'+item.id+'" >';
                                $table += '<input type="hidden" class="form-control w-25 h-25" name="INDENT_ID" value="'+item.indent_id+'" >';
                                $table += '<button type="submit" class="btn btn-primary updateIndentBtn ml-2">Submit</button>';
                                $table += '<button type="button" onclick="generatePurchaseReq('+item.id+')" class="btn btn-primary updateIndentBtn ml-3">Purchase Request</button>';
                                $table += '</form>';
                                $table += '</td>';

                                }
                                else {
                                    $table += '<td>';
                                    $table += '<form id="form_'+item.id+'">';
                                    $table += '<input type="number" disabled class="form-control w-25 h-25"  name="ISSUED_QTY" value="'+item.issued_qty+'">';
                                    $table += '<input type="hidden" disabled class="form-control w-25 h-25" name="ID" value="'+item.id+'" >';
                                    $table += '<button type="submit" disabled class="btn btn-primary updateIndentBtn ml-2">Submit</button>';
                                    $table += '<button type="button" disabled onclick="generatePurchaseReq('+item.id+')" class="btn btn-primary updateIndentBtn ml-3">Purchase Request</button>';
                                    $table += '</form>';
                                    $table += '</td>';
                                }
                                $table += '</tr>';
                            });
                            $table += '</tbody>';
                            $table += '</table>';

                        $(function () {

                            res.forEach((item) => {
                            $('#form_'+item.id).on('submit', function (e) {

                                $.ajax({
                                    type: 'post',
                                    headers: {
                                        'X-CSRF-TOKEN': "{{csrf_token()}}",
                                    },
                                    url: '{{route('indent.update')}}',
                                    data: $('#form_'+item.id).serialize(),
                                    success: function (res) {
                                        // alert(res);
                                        if(res == 1) {
                                            $alert = '';
                                            $alert += '<p style="text-align: center;background: #48ae48;padding: 10px;color: white;font-weight: 600;font-size: 16px;">';
                                            $alert += 'Required quantity has been updated';
                                            $alert += '</p>';
                                            $('.toast-message').append($alert);
                                            // setTimeout(function () { location.reload(true); }, 10000);

                                        }
                                    }
                                });
                                return false;
                            });
                            });

                        });


                        // console.log(obj)

                        // $("#resultarea").text(data);
                        $('.tblprocurements').append($table);

                    }
                });



            })
        // });


        function generatePurchaseReq(e) {
            console.log(e);
            $.ajax({
                type: "GET",
                url: "{{ route('pur_req_store') }}",
                data: {indent_req_id : e},
                cache: false,
                success: function(response) {
                    window.location.reload();
                    // $('#avail_'+item.id).append(response)
                }
            });
        }

    </script>

    <script>
        $('#config-table').DataTable({
            responsive: true,
            "order": [[ 0, "desc" ]]
        });

        $('#config-table_stock').DataTable({
            responsive: true,
            "order": [[ 0, "desc" ]]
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

    </script>
@endsection
