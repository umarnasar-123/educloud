@forelse ($installment_list as $key => $val)
                                                                        <tr data-installment-id="{{ $val->installment_id }}">
                                                                            <td>
                                                                                <input type="checkbox" name="installment_ids[]" value="{{ $val->installment_id }}">
                                                                            </td>
                                                                            <td>{{ ++$key }}</td>
                                                                            <td>{{ $val->offer_type }}</td>
                                                                            <td>
                                                                                <input type="hidden" name="installment_id[]" value="{{ $val->installment_id }}">
                                                                                <div class="input-group mb-3">
                                                                                <input type="text" name="installment_date[]" class="form-control installment-date"
                                                                                value="{{ $val->installment_date != null ? date('d-M-y', strtotime($val->installment_date)) : date('d-M-y') }}">
                                                                                <div class="input-group-append">
                                                                                    <span class="input-group-text" id="calendar-icon2"><i
                                                                                            class="fas fa-calendar"></i></span>
                                                                                </div>
                                                                                </div>
                                                                            </td>
                                                                            <td>{{ $val->narration }}</td>
                                                                            <td><input type="number" name="amount[]" value="{{ $val->amount }}" class="form-control"></td>
                                                                            <td>{{ date('d-M-y', strtotime($val->transaction_date)) }}</td>
                                                                            <td>
                                                                                @php

                                                                                $emp_name = DB::table('employees')
                                                                                    ->where('emp_id', $val->created_by)
                                                                                    ->first();
                                                                            @endphp
                                                                                {{ $emp_name->emp_name }}</td>
                                                                            <td>
                                                                                <select name="enable_flag[]">
                                                                                    <option value="Y" @if ($val->enable_flag == 'Y') selected @endif>Yes</option>
                                                                                    <option value="N" @if ($val->enable_flag == 'N') selected @endif>No</option>
                                                                                </select>
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="9">No records found.</td>
                                                                        </tr>
                                                                    @endforelse