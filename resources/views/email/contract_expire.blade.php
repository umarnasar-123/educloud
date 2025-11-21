<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <td align="center"><strong>SNO</strong></td>
        <td><strong>Campus</strong></td>
        <td align="center"><strong>Employee ID</strong></td>
        <td><strong>Employee Name</strong></td>
        <td align="center"><strong>From Date</strong></td>
        <td align="center"><strong>To Date</strong></td>
        <td align="center"><strong>Employee Status</strong></td>
    </tr>
    @foreach ($empList as $index => $emp)
        <tr>
            <td align="center">{{ $index + 1 }}</td>
            <td>{{ $emp->project }}</td>
            <td align="center">{{ $emp->emp_id }}</td>
            <td>{{ $emp->emp_name }}</td>
            <td align="center">{{ date('d-M-y', strtotime($emp->from_date) ) }}</td>
            <td align="center">{{ date('d-M-y', strtotime($emp->to_date) ) }}</td>
            <td align="center">{{ $emp->emp_status }}</td>
        </tr>
    @endforeach
</table>

