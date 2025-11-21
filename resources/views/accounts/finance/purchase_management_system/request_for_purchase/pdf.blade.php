<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Request for Purchase</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;

        }

        .logo {
            position: absolute;
            margin-left: 10px;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
            /* font-size: 12px; */
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 12px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 12px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 12px;
        }

        .table-container {
            /* border-collapse: collapse; */
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            /* justify-content: space-between;
        align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            /* font-size: 10px; */
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 10px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 10px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
         $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
$headers = @get_headers($userutl);
if (!$headers || strpos($headers[0], '404') !== false) {
    $userutl = 'http://localhost/public/assets/images/favicon.png';
}
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>PURCHASE MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">{{ $rfp->company_name }}</span>
            <br>
            <span class="sub-subtitle">Request for Purchase</span>
        </div>

        <div class="border">

        </div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                $dateTime = new DateTime($rfp->posting_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>Rfp No:</strong> {{ $rfp->rfp_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Year:</strong> {{ $rfp->year_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>
    {{-- <div class="title1">
        <div>
            @if (!empty($rfp->budget_short_by_rs))
                <span><strong>Budget Short By Rs:
                    </strong>{{ $rfp->budget_short_by_rs }}</span>
            @endif
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $rfp->emp_name }} -
                {{ $rfp->emp_id }}</span>
        </div>
    </div> --}}

    {{-- @if (!empty($rfp->budget_status_by_total_cost))
        <div class="title1">

            <span><strong>Budget Status:</strong>{{ $rfp->budget_status_by_total_cost }}</span>
        </div>
    @endif --}}

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $rfp->company_name }} - {{ $rfp->company_code }}</span>
        </div>
    </div>

    @if (!empty($rfp->gl_acc_id))
        <div class="title1">
            <div>
                <span><strong>Expense Account:</strong> {{ $rfp->gl_acc_id }} - {{ $rfp->gl_name }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>LOI No.</th>
                {{-- <th>Project</th> --}}
                {{-- <th>Faculty</th> --}}
                <th>Institute</th>
                <th>Department</th>
                {{-- <th>Description</th> --}}
                <th>Item</th>
                <th>Measurement Of Unit</th>
                @if (!empty($rfp->items->fixed_assets_tag_no))
                    <th>Fixed Assets Tag No</th>
                @endif
                <th>Brand</th>
                <th>Item Specification</th> 
                <th>item issued by store</th>

                 <th>Total Qty</th>
                {{--<th>Qty Available in Store</th> 
                <th>Required Qty</th>--}}
                {{-- <th>Price of Last Item Purchased</th>
                <th>Total Cost by Last Item Purchased</th>
                <th>Budget Available</th>
                <th>Budget Status</th> --}}
                {{-- <th>Verification by Store</th> --}}
                <th>Admin Approval Status</th>
                {{-- <th>Reject Reason</th> --}}
            </tr>
        </thead>
        <tbody>

            @php
                $total_of_total_qty = 0;
                // $total_of_qty_available_in_store = 0;
                // $total_of_price_of_last_item_purchased = 0;
                // $total_of_total_cost_by_last_item_purchased = 0;
                // $total_of_budget_available = 0;
            @endphp

            @foreach ($rfp->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->loi_no }}</td>
                    {{-- <td>{{ $item->project_id }} - {{ $item->project_name }}</td> --}}
                    {{-- <td>{{ $item->faculty_id }} - {{ $item->faculty_name }}</td> --}}
                    <td>{{ $item->institute_id }} - {{ $item->institute_name }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_id }}</td>
                    {{-- <td>{{ $item->description }}</td> --}}
                    <td>{{ $item->item_name }} - {{ $item->item_code }}</td>
                    <td>{{ $item->measurement_of_unit_code }}</td>

                    @if (!empty($item->fixed_assets_tag_no))
                        <td>{{ $item->fixed_assets_tag_no }}</td>
                    @endif

                    @php
                        $total_of_total_qty += $item->total_qty;
                        // $total_of_qty_available_in_store += $item->qty_available_in_store;
                        // $total_of_price_of_last_item_purchased += $item->price_of_last_item_purchased;
                        // $total_of_total_cost_by_last_item_purchased += $item->ttl_cost_by_lst_item_purchased;
                        // $total_of_budget_available += $item->budget_available;
                    @endphp
                    <td>{{ $item->brand }}</td>
                    <td>{{ $item->item_specification }}</td>
                    <td>{{ $item->issue_qty }}</td>

                    <td>{{ $item->total_qty }}</td>
                    {{-- <td>{{ $item->qty_available_in_store }}</td>
                    <td>{{ $item->required_qty }}</td> --}}

                    {{-- <td>{{ $item->price_of_last_item_purchased }}</td>
                    <td>{{ $item->ttl_cost_by_lst_item_purchased }}</td>
                    <td>{{ $item->budget_available }}</td>
                    <td>{{ $item->budget_status_by_item }}</td> --}}

                    {{-- <td>
                        @if ($item->verification_by_store == 1)
                            {{ $item->verification_by_store == 1 ? 'Verified' : 'Not Verified' }}
                        @endif
                    </td> --}}
                    <td>
                        @if ($item->admin_approval_status_code == 'APPD')
                            {{ $item->admin_approval_status_code == 'APPD' ? 'Approved' : 'Unknown Status' }}
                        @endif
                    </td>

                    {{-- <td>{{ $item->reject_reason }}</td> --}}
                </tr>
            @endforeach
        </tbody>
       <tfoot>
            <tr> 
         <th colspan="8">Total</th>
                <th>{{ $total_of_total_qty }}</th>
                {{-- <th>{{ $total_of_qty_available_in_store }}</th>
                <th></th>
                <th></th>
                <th></th>
                <th>{{ $total_of_price_of_last_item_purchased }}</th>
                <th>{{ $total_of_total_cost_by_last_item_purchased }}</th>
                <th>{{ $total_of_budget_available }}</th> --}}
                {{-- <th></th>
                <th></th>
                <th></th> --}}
                <th></th>

       </tr>
        </tfoot> 
    </table>

    @if (!empty($rfp->remarks_of_store))
        <div class="remarks">
            <strong>
                Remarks of Stores in case when Qty available in store but can not be issued::
            </strong>

            <div class="remarks-p">
                {{ $rfp->remarks_of_store }}
            </div>
        </div>
    @endif

    @if (!empty($rfp->remarks_of_tech_dept))
        <div class="remarks">
            <strong>
                Remarks of inspection team to purchase / perform work:
            </strong>

            <div class="remarks-p">
                {{ $rfp->remarks_of_tech_dept }}
            </div>
        </div>
    @endif

    @if (!empty($rfp->remarks_of_admin))
        <div class="remarks">
            <strong>
                Remarks of admin for approval additional / transfer budget in case when budget not available of any item
                after assessment of needs:
            </strong>

            <div class="remarks-p">
                {{ $rfp->remarks_of_admin }}
            </div>
        </div>
    @endif

</body>

</html>
