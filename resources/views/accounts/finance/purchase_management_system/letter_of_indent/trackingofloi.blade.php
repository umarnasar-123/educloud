@extends('layout.finance_main')
@section('title', 'LETTER OF INDENT TRACKING')

@section('main')

    <style>
        .tracking-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px 0;
        }

        .tracking-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .tracking-header h4 {
            font-weight: 600;
            color: #333f4f;
        }

        .tracking-timeline {
            position: relative;
            padding-left: 30px;
        }

        .tracking-step {
            position: relative;
            margin-bottom: 20px;
            padding-left: 20px;
        }

        .tracking-step:not(:last-child)::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            height: calc(100% + 20px);
            width: 2px;
            background: #333f4f;
            z-index: 1;
        }

        .tracking-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #333f4f;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            left: -15px;
            top: 0;
            z-index: 2;
        }

        .tracking-icon.approved {
            background: #4CAF50;
        }

        .tracking-icon.reject {
            background: #9f9696;
        }

        .tracking-icon.pending {
            background: #a27b06;
        }

        .tracking-label {
            font-size: 14px;
            color: #333f4f;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .tracking-date {
            font-size: 12px;
            color: #777;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
        }
    </style>

    <div class="card show_table">
        <div class="card-body">
            <div class="tracking-card">
                <div class="tracking-header">
                    <h4>LOI TRACKING SYSTEM</h4>
                    <h4>HAMDARD UNIVERSITY</h4>
                </div>

                <h4 class="card-title">Track LOI</h4>

                <form action="{{ route('tracking-live') }}" method="POST">
                    @csrf
                    @php
                        use App\Models\User;
                        $userRights_edit_enrolment_no = User::userhaspermission(10553);
                    @endphp
                    <div class="form-group">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-4">
                                <input style="background-color: #4caf50e6; color: white;" value="{{ $loiNo ?? '' }}"
                                    type="text" id="loi_no" name="loi_no" class="form-control"
                                    placeholder="Enter LOI Number" required
                                    @if (!$userRights_edit_enrolment_no) readonly @endif>
                            </div>
                        </div>
                    </div>
                </form>

                @if (isset($list) && count($list) > 0)
                    @foreach ($list as $key => $val)
                        <div class="tracking-timeline">
                            <!-- HOD Approval -->
                            <div class="tracking-step">
                                <div
                                    class="tracking-icon {{ $val->hod_approval_status === 'approved' ? 'approved' : ($val->hod_approval_status === 'reject' ? 'reject' : 'pending') }}">
                                    @if ($val->hod_approval_status === 'approved')
                                        ✔️
                                    @elseif ($val->hod_approval_status === 'reject')
                                        ❌
                                    @else
                                        ⏳
                                    @endif
                                </div>
                                <div class="tracking-label">HOD Approval @if (isset($val->hod_approval_remarks))
                                        ({{ $val->hod_approval_remarks }})
                                    @endif
                                </div>
                                <div class="tracking-date">
                                    {{ isset($val->hod_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->hod_approval_date)->format('j-M-Y') : 'Pending' }}
                                </div>
                            </div>

                            <!-- Admin Approval -->
                            <div class="tracking-step">
                                <div
                                    class="tracking-icon {{ $val->admin_approval_status === 'Approved' ? 'approved' : ($val->admin_approval_status === 'reject' ? 'reject' : 'pending') }}">
                                    @if ($val->admin_approval_status === 'Approved')
                                        ✔️
                                    @elseif ($val->admin_approval_status === 'reject')
                                        ❌
                                    @else
                                        ⏳
                                    @endif
                                </div>
                                <div class="tracking-label">Admin Approval</div>
                                <div class="tracking-date">
                                    {{ isset($val->admin_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->admin_approval_date)->format('j-M-Y') : 'Pending' }}
                                </div>
                            </div>

                            <!-- Store Forward to Purchase -->
                            <div class="tracking-step">
                                <div class="tracking-icon {{ $val->rfp_posting_date ? 'approved' : 'pending' }}">
                                    @if ($val->rfp_posting_date)
                                        ✔️
                                    @else
                                        ⏳
                                    @endif
                                </div>
                                <div class="tracking-label">Store Forward</div>
                                <div class="tracking-date">
                                    {{ isset($val->rfp_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->rfp_posting_date)->format('j-M-Y') : 'Pending' }}
                                </div>
                            </div>

                            <!-- Request for Quotation -->
                            <div class="tracking-step">
                                <div class="tracking-icon {{ $val->rfq_posting_date ? 'approved' : 'pending' }}">
                                    @if ($val->rfq_posting_date)
                                        ✔️
                                    @else
                                        ⏳
                                    @endif
                                </div>
                                <div class="tracking-label">RFQ</div>
                                <div class="tracking-date">
                                    {{ isset($val->rfq_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->rfq_posting_date)->format('j-M-Y') : 'Pending' }}
                                </div>
                            </div>

                            <!-- CS Created -->
                            <div class="tracking-step">
                                <div class="tracking-icon {{ $val->cs_posting_date ? 'approved' : 'pending' }}">
                                    @if ($val->cs_posting_date)
                                        ✔️
                                    @else
                                        ⏳
                                    @endif
                                </div>
                                <div class="tracking-label">CS Created @if ($userRights_edit_enrolment_no)- 
                                        (<a href="/comparative/statement/print/{{ $val->cs_no }}" target="_blank">
                                            {{ $val->cs_no }}
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>)
                                    @endif
                                </div>
                                <div class="tracking-date">
                                    {{ isset($val->cs_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->cs_posting_date)->format('j-M-Y') : 'Pending' }}
                                </div>
                            </div>

                            <!-- Approval Steps -->
                            @php
                                $levels = [];
                                if (isset($val->approval_steps)) {
                                    $levels = array_map('trim', explode(',', $val->approval_steps));
                                    $levels_name = [
                                        'Sarfaraz Ahmed',
                                        'Director Purchase',
                                        'Director Audit',
                                        'Director Finance',
                                        'Registrar',
                                        'Vice Chancellor',
                                    ];
                                    $levels_date = array_map('trim', explode(',', $val->approval_step_dates));
                                    $levels_remarks = array_map('trim', explode('|', $val->approval_remarks));
                                }
                            @endphp

                            @if (count($levels) > 0)
                                @foreach ($levels as $key => $val1)
                                    <div class="tracking-step">
                                        <div
                                            class="tracking-icon {{ $val1 === 'approved' ? 'approved' : ($val1 === 'reject' ? 'reject' : 'pending') }}">
                                            @if ($val1 === 'approved')
                                                ✔️
                                            @elseif ($val1 === 'reject')
                                                ❌
                                            @else
                                                ⏳
                                            @endif
                                        </div>
                                        <div class="tracking-label">{{ $levels_name[$key] }} @if (isset($levels_remarks[$key]))
                                                <br>Remarks: <span style="color: green"> {{ $levels_remarks[$key] }}</span>
                                            @else
                                            @endif
                                        </div>
                                        <div class="tracking-date">
                                            {{ isset($levels_date[$key]) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $levels_date[$key])->format('j-M-Y') : 'Pending' }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="text-center">
                        <p>No tracking data available.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
