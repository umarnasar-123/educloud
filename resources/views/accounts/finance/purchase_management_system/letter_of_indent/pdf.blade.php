<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Letter Of Indent</title>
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

        .title-signature {
            display: table;
            width: 100%;
            justify-content: center;
            align-content: center;
            text-align: center
        }

        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .footer {
            margin-top: 20px;
            position: relative;
            bottom: 0;
            left: 0;
        }
        .stamp {
  transform: rotate(70deg);
	color: #555;
	font-size: 3rem;
	font-weight: 700;
	border: 0.25rem solid #555;
	display: inline-block;
	padding: 0.25rem 1rem;
    margin-left: 180px;
	text-transform: uppercase;
	border-radius: 1rem;
	font-family: 'Courier';
	/* -webkit-mask-image: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/8399/grunge.png'); */
  /* -webkit-mask-size: 944px 604px; */
  /* mix-blend-mode: multiply; */
}

.is-nope {
  color: #D23;
  border: 0.5rem double #D23;
  transform: rotate(305deg);
	-webkit-mask-position: 2rem 3rem;
  font-size: 2rem;  
  opacity: 0.7;
}

.is-nope1 {
  color: rgb(0, 190, 54);
  border: 0.5rem double rgb(0, 118, 20);
  transform: rotate(305deg);
	-webkit-mask-position: 2rem 3rem;
  font-size: 2rem;  
  opacity: 0.5;
}

.is-nope2 {
  color: rgb(203, 214, 0);
  border: 0.5rem double rgb(135, 135, 0);
  transform: rotate(305deg);
	-webkit-mask-position: 2rem 3rem;
  font-size: 2rem;  
  opacity: 0.7;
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
            <span class="subtitle">{{ $loi->company_name }}</span>
            <br>
            <span class="sub-subtitle">Letter Of Indent</span>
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
                $dateTime = new DateTime($loi->created_at);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>LOI No:</strong> {{ $loi->loi_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Creation Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Year:</strong> {{ $loi->year_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>

        </div>
    </div>
    {{-- <div class="title1">
        <div>
            @if (!empty($loi->budget_status_by_total_cost))
                <span><strong>Budget Status:
                    </strong>{{ $loi->budget_status_by_total_cost }}</span>
            @endif
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $loi->emp_name }} -
                {{ $loi->emp_id }}</span>
        </div>
    </div> --}}
    {{-- @if (!empty($loi->budget_short_by_rs))
        <div class="title1">
            <span><strong>Budget Short By Rs:
                </strong>{{ $loi->budget_short_by_rs }}</span>
        </div>
    @endif --}}

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $loi->company_name }} - {{ $loi->company_code }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $loi->institute_id }} - {{ $loi->institute_name }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Project:</strong> {{ $loi->project_id }} - {{ $loi->project_name }}</span>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Faculty:</strong> {{ $loi->faculty_id }} - {{ $loi->faculty_name }}</span>
        </div>
    </div>

    @if (!empty($loi->gl_acc_id))
        <div class="title1">
            <div>
                <span><strong>Expense Account:</strong> {{ $loi->gl_acc_id }} - {{ $loi->gl_name }}</span>
            </div>
        </div>
    @endif

    @if (!empty($loi->description))
        <div class="title1">
            <div>
                <span><strong>Description / Reasoning:</strong> {{ $loi->description }}</span>
            </div>
        </div>
    @endif
    {{-- {{ dd($loi->items[0]->required_qty) }} --}}
    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>Department</th>
                <th>Item</th>
                {{-- @if (!empty($loi->items->fixed_assets_tag_no))
                    <th>Fixed Assets Tag No</th>
                @endif --}}
                <th>Measurement Of Unit</th>

                {{-- <th>Qty Available in Store</th> --}}
                @if (!empty($loi->items[0]->required_qty))
                    <th>Required Qty</th>
                    @if (!empty($loi->items[0]->total_qty))
                        <th>Total Qty</th>
                    @endif
                @endif
                <th>Brand</th>
                <th>Item Specification</th>
                {{-- <th>Price of Last Item Purchased</th>
                <th>Total Cost by Last Item Purchased</th>
                <th>Budget Available</th>
                <th>Budget Status by Item</th>
                <th>Verification by Store</th> --}}
                <th>Admin Approval Status</th>
                @if (!empty($loi->items->reject_reason))
                    <th>Reason</th>
                @endif
            </tr>
        </thead>
        <tbody>

            @php
                $total_of_required_qty = 0;
                $total_of_total_qty = 0;
                // $ttl_price_of_lst_itm_pur = 0;
                // $ttl_ttl_cost_by_last_itm_pur = 0;
                // $total_of_budget_available = 0;
            @endphp

            @foreach ($loi->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_id }}</td>
                    <td>{{ $item->item_name }} - {{ $item->item_code }}</td>
                    {{-- @if (!empty($item->fixed_assets_tag_no))
                        <td>{{ $item->fixed_assets_tag_no }}</td>
                    @endif --}}
                    @php
                        $total_of_required_qty += $item->required_qty;
                        $total_of_total_qty += $item->total_qty;
                        // $ttl_price_of_lst_itm_pur += $item->price_of_last_item_purchased;
                        // $ttl_ttl_cost_by_last_itm_pur += $item->ttl_cost_by_lst_item_purchased;
                        // $total_of_budget_available += $item->budget_available;
                    @endphp
                    <td>{{ $item->measurement_of_unit_code }}</td>
                    @if (!empty($item->required_qty))
                        <td>{{ $item->required_qty }}</td>
                        @if (!empty($item->total_qty))
                            <td>{{ $item->total_qty }}</td>
                        @endif
                    @endif
                    {{-- <td>{{ $item->qty_available_in_store }}</td> --}}
                    <td>{{ $item->brand }}</td>
                    <td>{{ $item->item_specification }}</td>
                    {{-- <td>{{ $item->price_of_last_item_purchased }}</td>
                    <td>{{ $item->ttl_cost_by_lst_item_purchased }}</td>
                    <td>{{ $item->budget_available }}</td>
                    <td>{{ $item->budget_status_by_item }}</td>
                    <td> {{ $item->verification_by_store == 1 ? 'Verified' : 'Not Verified' }}</td> --}}
                    <td>
                        {{ $item->admin_approval_status_code == 'APPD' ? 'Approved' : ($item->admin_approval_status_code == 'REJT' ? 'Rejected' : ($item->admin_approval_status_code == 'HLD' ? 'Hold' : 'Pending')) }}
                    </td>
                    @if (!empty($items->reject_reason))
                        <td>{{ $item->reject_reason }}</td>
                    @endif

                </tr>
            @endforeach
        </tbody>
        {{-- {{dd($total_of_total_qty, $ttl_qty_available_in_store, $ttl_price_of_lst_itm_pur, $ttl_ttl_cost_by_last_itm_pur, $total_of_budget_available)}} --}}
        <tfoot>
            <tr>
                <th colspan="4">Total</th>
                @if (!empty($loi->items[0]->required_qty))
                    <th>{{ $total_of_required_qty }}</th>
                    @if (!empty($loi->items[0]->total_qty))
                        <th>{{ $total_of_total_qty }}</th>
                    @endif
                @endif
                <th></th>
                <th></th>
                <th></th>
                {{-- <th>{{ $ttl_price_of_lst_itm_pur }}</th>
                <th>{{ $ttl_ttl_cost_by_last_itm_pur }}</th>
                <th>{{ $total_of_budget_available }}</th> --}}
                @if (!empty($loi->items->reject_reason))
                    <th></th>
                @endif
                {{-- <th></th>
                <th></th>
                <th></th> --}}
            </tr>
        </tfoot>
    </table>

    @if (!empty($loi->remarks_of_store))
        <div class="remarks">
            <strong>
                Remarks of Stores in case when Qty available in store but can not be issued::
            </strong>

            <div class="remarks-p">
                {{ $loi->remarks_of_store }}
            </div>
        </div>
    @endif

    @if (!empty($loi->remarks) && !empty($loi->remarks_by))
        <div class="remarks">
            <strong>
                Remarks of {{ $loi->remarks_by_emp }} ({{ $loi->remarks_by }}) :
            </strong>

            <div class="remarks-p">
                {{ $loi->remarks }}
            </div>
        </div>
    @endif
    @if (!empty($loi->verified_by_purchase) && !empty($loi->verified_by_purchase))
    <div class="remarks">
        <strong>
            Verification of Puchase Department by {{DB::table('employees')->where('emp_id',$loi->verified_id)->pluck('emp_name')->first()  }} ({{ $loi->verified_id}}) :
        </strong>

        <div class="remarks-p">
            {{ $loi->remarks_by_purchase }}
        </div>
    </div>
@endif
    @if (!empty($loi->remarks_of_admin))
        <div class="remarks">
            <strong>
                Remarks of admin for approval additional / transfer budget in case when budget not available of any item
                after assessment of needs:
            </strong>

            <div class="remarks-p">
                {{ $loi->remarks_of_admin }}
            </div>
        </div>
    @endif

@if(isset($loi->indent_close_remarks))
<span class="stamp is-nope">CLOSED</span>
@endif
@if(isset($loi->indent_status))
<span class="stamp is-nope1">{{ $loi->indent_status }}</span>
@endif
@if(isset($loi->grn_status))
<span class="stamp is-nope2">{{ $loi->grn_status }}</span>
@endif


    <div class="footer">
        <div class="title-signature">

            <div class="title-item" style="width: 20%; text-align:center;">
                <span class="subtitle">{{ $loi->prepared_name }} </span>


                <br>
                <span class="subtitle">_______________</span>
                <br>
                <span class="subtitle">Prepared by <br>{{ $loi->designation }}</span>

            </div>
            @php
                $signing = DB::table('signing_form')
                    ->join('signing', 'signing.step', '=', 'signing_form.step')
                    ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                    ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
                    ->where('signing_form.form_no', $loi->loi_no)
                    ->where('signing_form.form_type', 'loi')
                    ->where('signing.form_type', 'loi')
                    ->get();
                // dd($signing);
            @endphp
            @foreach ($signing as $sign)
                <div class="title-item" style="width: 15%; text-align:center;">
                    @if ($sign->status == 'approved')
                        <span class="subtitle"> {{ $sign->emp_name }}  </span>
                    @else
                    @endif
                    <br>
                    <span class="subtitle">_______________</span>
                    <br>
                    <span class="subtitle">{{ $sign->sign_name }} <br>{{ $sign->designation }} </span>

                </div>
            @endforeach

        </div>


    </div>

    @if(isset($loi->indent_close_remarks))
    <br>
    <h4><strong>Reason of closing indent:</strong></h4>
   
    <p style="color: red">{{$loi->indent_close_remarks}}</p>
    @endif
</body>

</html>
