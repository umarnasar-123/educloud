@extends('layout.finance_main')

@section('main')
<style>
    table{
        font-size: 9px;
        font-weight: 600;
        /* table-layout: fixed; */
        /* word-wrap: break-word; */
    }
   
</style>
<div class="container">


    <div class="card">
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><b>Transaction ID:</b> <span>{{$transaction->transaction_id}}</span></h6>
                    
                </div>
                <div class="col-md-6">
                    <h6><b>Voucher_Type:</b>  <span>{{$transaction->voucher_type}}</span></h6>  
                </div>
                <div class="col-md-6">
                    <h6><b>created from:</b> <span>{{isset($transaction->ums_transaction_id) ? 'UMS' :'CMS'}}</span></h6>
                    
                </div>
                <div class="col-md-6">
                    <h6><b>UMS ID:</b>  <span>{{$transaction->ums_transaction_id}}</span></h6>  
                </div>
                <div class="col-md-6">
                    <h6><b>Project:</b>  <span>{{DB::table('projects')->where('project_id',$transaction->project_id)->pluck('project')->first()}}</span></h6>  
                </div>
            </div>
            <br>
            <h6 class="mb-3">Transaction Details</h6>
            <div class="table-responsive"> <!-- Added for responsiveness -->
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>sno</th>
                            <th style="min-width: 200px;">detail account</th>
                            <th style="min-width: 250px;" >narration</th>
                            <th>cheque no</th>
                            <th>faculty</th>
                            <th>department</th>
                            <th>student</th>
                            <th>semester</th>
                            <th>debit (dr)</th>
                            <th>credit (cr)</th>
                            {{-- <th>wht debit (wht_dr)</th>
                            <th>wht credit (wht_cr)</th> --}}
                            <th style="min-width: 150px;">wht tax head</th>
                            <th style="min-width: 150px;">pay to</th>
                            <th>cheque date</th>
                            <th>bank clearance date</th>
                            <th>tax status</th>
                            <th>quantity</th>
                            <th>item id</th>
                            <th>period name</th>
                            <th>status</th>
                            <th>invoice date</th>
                            <th>invoice no</th>
                            <th>reconciliation status</th>
                            <th>reconciliation date</th>
                            <th>party id</th>
                            <th>creation date</th>
                            <th>last updated</th>
                            <th>transaction type</th>
                            <th>SALETAX PSID</th>
                            <th>SALETAX CPR</th>
                            <th>SALETAX BANK</th>
                            <th>SALETAX CITY</th>
                            <th>SALETAX CHEQUE NO</th>
                            <th>SALETAX PAYMENT DATE</th>
                            <th>Withholding PSID</th>
                            <th>Withholding CPR</th>
                            <th>Withholding BANK</th>
                            <th>Withholding CITY</th>
                            <th>Withholding CHEQUE NO</th>
                            <th>Withholding PAYMENT DATE</th>
                           




                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_debit = 0;
                            $total_credit = 0;
                            $total_wht_dr = 0;
                            $total_wht_cr = 0;
                        @endphp
                        @foreach($transactionDetails as $transaction)
                            @php
                                $total_debit += $transaction->dr;
                                $total_credit += $transaction->cr;
                                $total_wht_dr += $transaction->withholding_tax_id;
                                $total_wht_cr += $transaction->withholding_psid;
                                $is_valid = ($transaction->dr == $transaction->cr) ? 'valid' : 'invalid';
                            @endphp
                            <tr class="{{ $is_valid == 'invalid' ? 'table-primary' : 'table-danger' }}">
                                <td>{{ $transaction->sno }}</td>
                                <td>{{ $transaction->detail_account_title }}</td>
                                <td style="word-wrap: break-word; max-width: 200px; white-space: pre-line;">
                                    {{ wordwrap($transaction->detail_narration, 30, "\n", true) }}
                                </td>
                                <td>{{ $transaction->cheque_no }}</td>
                                <td>{{ $transaction->faculty_short_name }}</td>
                                <td>{{ $transaction->department_name }}</td>
                                <td>{{ $transaction->student_name }}</td>
                                <td>{{ $transaction->semester_id }}</td>
                                <td>{{ number_format($transaction->dr, 0) }}</td>
                                <td>{{ number_format($transaction->cr, 0) }}</td>
                                {{-- <td>{{ number_format($transaction->withholding_tax_id, 0) }}</td>
                                <td>{{ number_format($transaction->withholding_psid, 0) }}</td> --}}
                                <td>{{$transaction->tax_payment_category}}</td>
                                <td>{{ $transaction->pay_to }}</td>
                                <td>{{ isset($transaction->cheque_date) ? \Carbon\Carbon::parse($transaction->cheque_date)->format('j-M-Y'):null }}</td>
                                <td>{{ isset($transaction->bank_clr_date) ? \Carbon\Carbon::parse($transaction->bank_clr_date)->format('j-M-Y'):null }}</td>
                                <td>{{ $transaction->tax_status }}</td>
                                <td>{{ $transaction->quantity }}</td>
                                <td>{{ $transaction->item_detail_name }}</td>
                                <td>{{ $transaction->period_name }}</td>
                                <td>{{ $transaction->status }}</td>
                                <td>{{ isset($transaction->invoice_date) ? \Carbon\Carbon::parse($transaction->invoice_date)->format('j-M-Y') : null}}</td>
                                <td>{{ $transaction->invoice_no }}</td>
                                <td>{{ $transaction->recon_status }}</td>
                                <td>{{  isset($transaction->recon_date) ?  \Carbon\Carbon::parse($transaction->recon_date)->format('j-M-Y'):null }}</td>
                                <td>{{ $transaction->party_id }}</td>
                                <td>{{  isset($transaction->creation_date) ? \Carbon\Carbon::parse($transaction->creation_date)->format('j-M-Y') : null}}</td>
                                <td>{{ isset($transaction->last_update_date) ?  \Carbon\Carbon::parse($transaction->last_update_date)->format('j-M-Y'): null }}</td>
                                <td>{{ $transaction->transaction_type }}</td>
                                <td>{{ $transaction->saletax_psid }}</td>
                                <td>{{ $transaction->saletax_cpr }}</td>
                                <td>{{ $transaction->saletax_bank }}</td>
                                <td>{{ $transaction->saletax_city }}</td>
                                <td>{{ $transaction->saletax_cheque_no }}</td>
                                <td>{{isset($transaction->saletax_payment_date) ? \Carbon\Carbon::parse($transaction->saletax_payment_date)->format('j-M-Y') : null }}</td>
                                <td>{{ $transaction->withholding_psid }}</td>
                                <td>{{ $transaction->withholding_cpr }}</td>
                                <td>{{ $transaction->withholding_bank }}</td>
                                <td>{{ $transaction->withholding_city }}</td>
                                <td>{{ $transaction->withholding_cheque_no }}</td>
                                <td>{{isset($transaction->withholding_payment_date) ? \Carbon\Carbon::parse($transaction->withholding_payment_date)->format('j-M-Y') : null }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="8" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold" style="border: 2px solid rgb(142, 135, 135)">{{ number_format($total_debit, 0) }}</td>
                            <td class="fw-bold" style="border: 2px solid rgb(142, 135, 135)">{{ number_format($total_credit, 0) }}</td>
                            {{-- <td class="fw-bold" style="border: 2px solid rgb(142, 135, 135)">{{ number_format($total_wht_dr, 0) }}</td>
                            <td class="fw-bold" style="border: 2px solid rgb(142, 135, 135)">{{ number_format($total_wht_cr, 0) }}</td> --}}
                            <td colspan="32"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
     <!-- End of responsive table -->
</div>
@endsection
