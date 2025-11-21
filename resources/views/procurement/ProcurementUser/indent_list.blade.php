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
                <a type="button" href="{{route('indent-user-form-view')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Indent</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>S No</th>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Depatment</th>
{{--                        <th>Stage</th>--}}
                        <th>Status</th>
                        <th>Approved By</th>
{{--                        <th>Action</th>--}}
                        <th  class="none">Items</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($indent_requests as $indent)
                       <tr>
                           <td>{{$indent->id}}</td>
                           <td>{{$indent->ind_date}}</td>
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
{{--                           <td>--}}
{{--                               <a target="_blank" class="btn btn-sm btn-info" href="{{ route('indent.print',$indent->id) }}"><i class="icon-printer"></i></a>--}}
{{--                           </td>--}}
                           <td  class="none">
                               <table id="config-table" class="table display table-bordered table-striped no-wrap">
                                   <thead>
                                   <tr>
                                       <th>Code</th>
                                       <th>Item</th>
                                       <th>Qty</th>
                                       <th>Issued</th>
                                       <th>Status</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   @foreach($indent->items as $item)
                                       <tr>
                                           <td>{{$item->product->product_code}}</td>
                                           <td>{{ucfirst($item->product->product_name)}}</td>
                                           <td>{{$item->qty}}</td>
                                           <td>{{$item->issued_qty}}</td>
                                           @php
                                               //dd($item);
                                                $statuses = \Illuminate\Support\Facades\DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS_STATUSES')->where('INDENT_ITEM_ID', '=',$item->id)->get();

                                           @endphp
                                           <td>
                                               @foreach($statuses as $status)
                                                   @php
                                                       //dd($item);
                                                        $emp = \Illuminate\Support\Facades\DB::table('employees')->where('emp_id', '=',1005211)->first();
                                                        $dept = \Illuminate\Support\Facades\DB::table('departments')->where('department_id', '=',$emp->department_id)->first();
                                                        //dd($dept);
                                                   @endphp
                                                   <span class="btn btn-xs btn-outline-success mb-2">{{$status->status}} || {{$emp->emp_name}} || {{$dept->department_short_name}} || {{date('d-M-y',strtotime($status->created_at))}}</span>
                                                   <br>
                                               @endforeach
{{--                                               <span class="btn btn-xs btn-outline-warning">Purchase Approved</span>--}}
                                           </td>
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

@endsection
@section('script')


    <script>
        $('#config-table').DataTable({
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
