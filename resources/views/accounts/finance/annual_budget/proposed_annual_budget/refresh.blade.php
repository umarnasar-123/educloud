@foreach ($proposed_annual_budget_list as $key => $item)
    <tr>
        <td>
            <a href="{{ url('/acc') }}/proposedannualbudget/pdf/{{ $item->id }}" target="_blank">
                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
            </a>{{ ++$key }}
        </td>
        <td>{{ $item->pab_no }}</td>
        @php
            $get_date = DB::table('proposed_annual_budget')->where('id', $item->id)->first();
            $formattedDate = date('d-F-Y', strtotime($get_date->date));
        @endphp
        <td>{{ $formattedDate }}</td>
        <td>{{ $item->budget_year }}</td>
        <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
        <td>{{ $item->project }} - {{ $item->project_code }}</td>
        <td>{{ $item->faculty }} - {{ $item->faculty_code }}</td>
        <td>{{ $item->department }} - {{ $item->department_code }}</td>
        <td>{{ $item->institute }} - {{ $item->institute_code }}</td>
        <td>{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
        <td>{{ $item->budget_group_acc }} - {{ $item->budget_group_acc_code }}</td>
        <td>
            <a href="{{ route('proposedannualbudget-inner', ['id' => $item->id]) }}" class="btn btn-sm btn-cyan"
                target="_blank">
                Detail
            </a>
        </td>

        @if ($item->approval != '1')
            <td>
                @if ($item->edit_status == 'true')
                    <a href="{{ route('proposedannualbudget-edit', ['id' => $item->id]) }}" style="font-size: 10px"
                        class="btn btn-sm btn-success" target="_blank">
                        Edit
                    </a>
                @endif
            </td>
            <td>
                @if ($item->edit_status == 'true')
                    <a href="{{ route('proposedannualbudget-submit', ['id' => $item->id]) }}" style="font-size: 10px"
                        class="btn btn-sm btn-success">
                        Submit
                    </a>
                @endif
            </td>
        @else
            <td></td>
            <td></td>
        @endif

        @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151']))
            <td>
                <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval" class="approval-checkbox"
                    data-approval-id="{{ $item->id }}">
            </td>
        @endif
    </tr>
@endforeach
