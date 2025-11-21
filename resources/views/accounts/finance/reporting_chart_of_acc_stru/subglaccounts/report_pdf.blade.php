<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Chart Of Account</title>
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
        .title_head {
            display: table;
            width: 100%;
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
            margin-top: 20px
        }

        .subtitle {
            font-weight: 300;
            font-size: 12px;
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
        .title-item {
            font-size: 12px !important;
            border-collapse: collapse;

            display: table-cell;
            border: 1px solid #000;
            padding: 10px;
        }

        td .title-item {
            font-size: 10px !important;
            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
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

        .table-container th,
        .table-container td {
            /* border: 1px solid black; */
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
            padding: 20px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = 'http://ums.hamdard.edu.pk/public/assets/images/favicon.png';
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div>
            <strong>ACCOUNTING MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="subtitle">Chart Of Account</span>
        </div>
    </div>

    

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>Print-Date: </strong>{{ date('d-F-Y h:i:s a') }}</span>
           
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>By: </strong> {{ Auth::user()->emp_name }}
                </span>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="margin-right:40%"><strong></strong>  
                </span>
        </div>
    </div>

    <table id="table-container"
    class="display nowrap table table-hover table-striped table-bordered"
    cellspacing="0" width="100%">
 <thead>
 <tr>
     <th >
     <div class="title_head">
        <div class="title-item" style="width: 15%">
            <span >Head of Account</span>
        </div>
        <div class="title-item" style="width: 20%">
            <span >Account Type</span>

        </div>
        <div class="title-item" style="width: 25%">
            <span >Group Account</span>

        </div>
        <div class="title-item" style="width: 35%">
            <span >GL Account</span>

        </div>
        <div class="title-item" style="width: 50%">
            <span >Sub GL Account</span>

        </div>
    </div>
</th>
        </div>
 </tr>
 </thead>
 <tbody>

     @php
$data_list=DB::select("select company,chart_of_acc_id,assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title,
head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title,
gl_acc_code,gl_acc
from acc_gl_accounts a");

$head_acc_list=DB::select("select assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title
from acc_gl_accounts a group by assign_head_acc order by assign_head_acc asc");
     @endphp

 @foreach ( $head_acc_list as $key => $data )


 <tr>

     <td>
        <div class="title_head">
            <div class="title-item" style="width: 15%">
                <b style="font-size: 12px;">{{ $data->assign_head_acc }}-{{ $data->head_acc_title }}</b>
            </div>
            <div class="title-item" style="width: 20%">
                
    
            </div>
            <div class="title-item" style="width: 25%">
    
            </div>
            <div class="title-item" style="width: 35%">
    
            </div>
            <div class="title-item" style="width: 50%">
    
            </div>
        </div>
     </td>
 </tr>

 @php
      $head_acc_type_list=DB::select("select
head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title
from acc_gl_accounts a where a.assign_head_acc='".$data->assign_head_acc."' group by head_acc_type");
 @endphp

 @foreach ($head_acc_type_list as $item)
 <tr>
    <td>
        <div class="title_head">
            <div class="title-item" style="width: 15%">
            </div>
            <div class="title-item" style="width: 20%">
                
                <span >{{ $item->head_acc_type }}-{{ $item->head_acc_type_title }}</span>
    
            </div>
            <div class="title-item" style="width: 25%">
    
            </div>
            <div class="title-item" style="width: 35%">
    
            </div>
            <div class="title-item" style="width: 50%">
    
            </div>
        </div>
     </td>
 </tr>

 @php
 $head_acc_type_list=DB::select("select
 group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title
from acc_gl_accounts a where a.head_acc_type='".$item->head_acc_type."' group by group_acc_is_bs");
@endphp

@foreach ($head_acc_type_list as $item2)
<tr>
    <td>
        <div class="title_head">
            <div class="title-item" style="width: 15%">
            </div>
            <div class="title-item" style="width: 20%">
                
    
            </div>
            <div class="title-item" style="width: 25%">
                <span >{{ $item2->group_acc_is_bs }}-{{ $item2->group_acc_is_bs_title }}</span>
    
            </div>
            <div class="title-item" style="width: 35%">
    
            </div>
            <div class="title-item" style="width: 50%">
    
            </div>
        </div>
     </td>

</tr>

@php
$gl_acc_list=DB::select("select gl_acc_code,gl_acc
from acc_gl_accounts a where a.group_acc_is_bs='".$item2->group_acc_is_bs."' group by gl_acc_code,gl_acc");
@endphp

@foreach ($gl_acc_list as $item3)
<tr>
    <td>
        <div class="title_head">
            <div class="title-item" style="width: 15%">
            </div>
            <div class="title-item" style="width: 20%">
                
    
            </div>
            <div class="title-item" style="width: 25%">
    
            </div>
            <div class="title-item" style="width: 35%">
                <span >{{ $data->assign_head_acc }}-{{ $item->head_acc_type }}-{{ $item2->group_acc_is_bs }}-{{ $item3->gl_acc_code }}-{{ $item3->gl_acc }}</span>
    
            </div>
            <div class="title-item" style="width: 50%">
    
            </div>
        </div>
     </td>

</tr>

{{-- **** --}}
@php
$sub_gl_acc_list=DB::select("select sub_gl_acc_code,sub_gl_acc
from acc_sub_gl_accounts a where a.gl_acc='".$item3->gl_acc_code."' group by sub_gl_acc_code,sub_gl_acc");
@endphp

@foreach ($sub_gl_acc_list as $item4)
<tr>
    <td>
        <div class="title_head">
            <div class="title-item" style="width: 15%">
            </div>
            <div class="title-item" style="width: 20%">
                
    
            </div>
            <div class="title-item" style="width: 25%">
    
            </div>
            <div class="title-item" style="width: 35%">
    
            </div>
            <div class="title-item" style="width: 50%">
                <span >{{ $data->assign_head_acc }}-{{ $item->head_acc_type }}-{{ $item2->group_acc_is_bs }}-{{ $item3->gl_acc_code }}-{{ $item4->sub_gl_acc_code }}-{{ $item4->sub_gl_acc }}</span>
    
            </div>
        </div>
     </td>

</tr>
@endforeach
{{-- **** --}}






@endforeach


@endforeach

 @endforeach

 @endforeach

 </tbody>
</table>

    {{-- <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">
            <span style="margin-left:40px">Prepaid by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>

    </div> --}}

</body>

</html>
