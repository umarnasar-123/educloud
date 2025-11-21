<table class="table table-striped" id="">
    <thead class="bg-blue text-white fw-normal">
        <th class="fw-normal" style="width: 78px;">Title of Group Accounts</th>
        <th class="fw-normal">GL Account Code</th>
        <th class="fw-normal">Title of Gl Accounts</th>
        <th class="fw-normal">Sub GL Account Code</th>
        <th class="fw-normal">Title of Sub Gl Accounts</th>
        @foreach ($years as $year)
        <th class="fw-normal">Year-{{ $year }}</th>
        @endforeach
    </thead>
    <tbody>
   @forelse ($sub_gl_data_paginator as $item)
   <tr>
    <td>{{ $item['group_acc'] }}</td>
    <td>{{ $item['gl_acc_code'] }}</td>
    <td>{{ $item['gl_acc'] }}</td>
    <td>{{ $item['sub_gl_acc_code'] }}</td>
    <td>{{ $item['sub_gl_acc'] }}</td>
    @php
         $cms_old_ids = getValueForKey($item['sub_gl_acc_code'], $sub_gl_old_ids);
         $get_gl_report_class = DB::table('acc_gl_accounts')
        ->join('acc_report_class', 'acc_report_class.define_class_code', '=', 'acc_gl_accounts.report_class')
        ->where('acc_gl_accounts.gl_acc_code', $item['gl_acc_code'])
        ->select('acc_report_class.define_class')
        ->first();
    @endphp
    @foreach ($years as $year)
    @php
        // foreach ($years as $year) {
        if ($cms_old_ids !="Key not found") {
            if ($get_gl_report_class->define_class=="INCOME STATEMENT") {
                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                FROM drcr_transactions
                WHERE detail_account_id IN ($cms_old_ids)
                AND TRUNC(transaction_date) BETWEEN
                    '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
            }else {
                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                FROM drcr_transactions
                WHERE detail_account_id IN ($cms_old_ids)
                AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
            }
                $total_amount=$total_show[0]->balance;
        } else {
            $total_amount=0;
        }
        // }
    @endphp
    <td class="fw-normal">{{ $total_amount }}</td>
    @endforeach
</tr>
   @empty
    

   @endforelse
    
</tbody>

   <tfoot>
    <tr>
        <th>Total</th>
        <th></th> <!-- Placeholder for Voucher Type -->
        <th></th> <!-- Placeholder for Transaction ID -->
        <th></th> <!-- Placeholder for Transaction ID -->
        <th></th> <!-- Placeholder for Transaction ID -->
        @foreach ($years as $year)
        <th></th>
        @endforeach
    </tr>
    </tfoot>
</table>