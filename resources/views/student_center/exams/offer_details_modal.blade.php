@if ($offerDetails)
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Offer No</th>
                <th>Course Title</th>
                <th>Exam Title</th>
                <th>Total Marks</th>
                <th>Obtained Marks</th>
                <th>Sub Activity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($offerDetails as $detail)
                <tr>
                    <td>{{ $detail->offer_no }}</td>
                    <td>{{ $detail->course_title }}</td>
                    <td>{{ $detail->exam_title }}</td>
                    <td>{{ $detail->total_marks }}</td>
                    <td>{{ $detail->obtained_marks }}</td>
                    <td>{{ $detail->sub_activity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No data available for this offer.</p>
@endif
