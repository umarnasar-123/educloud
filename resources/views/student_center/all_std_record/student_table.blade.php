<tbody>
    @foreach ($paginatedData as $val)
        <tr @if ($val->the_color == 'red') style="color: #800000; font-weight: 700;" @endif>
            <td>Picture</td>
            <td>{{ $val->student_id }}</td>
            <td>{{ $val->student_name }}</td>
            <td>{{ $val->father_name }}</td>
            <td>{{ $val->class_code }}</td>
            <td>{{ $val->project }}</td>
            <td>{{ $val->faculty }}</td>
            <td>{{ $val->program }}</td>
            <td>{{ $val->status }}</td>
            <td>{{ $val->student_email }}</td>
            <td>{{ $val->student_cell_no }}</td>
            <td>{{ $val->current_address }}</td>
            <td>{{ $val->permanent_address }}</td>
            <td>{{ $val->reg_no }}</td>
            <td>{{ $val->section }}</td>
            <td>{{ isset($val->dob) ? date('d-M-Y', strtotime($val->dob)) : '-' }}</td>
            <td>{{ isset($val->admission_date) ? date('d-M-Y', strtotime($val->admission_date)) : '-' }}</td>
            <td>{{ $val->gender }}</td>
            <td>{{ $val->nationality }}</td>
            <td>{{ $val->student_nic }}</td>
            <td>{{ $val->father_nic }}</td>
            <td>{{ $val->guardian_nic }}</td>
            <td>{{ $val->father_cell_no }}</td>
        </tr>
    @endforeach
</tbody>
