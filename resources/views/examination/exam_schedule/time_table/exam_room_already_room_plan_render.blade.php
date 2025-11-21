<h4 class="card-h5">Already Room Plan Offer No.</h4>

@php
    $groupedRooms = $already_room_plans->groupBy('student_exam_room');
@endphp

@foreach ($groupedRooms as $room => $courses)
    <h4 class="mt-4"><span class="badge badge-danger">{{ $room }}</span></h4>
    <table class="table mt-3" id="AlreadyRoomPlan">
        <thead class="bg-success text-white">
            <tr>
                <th class="text-nowrap">Session</th>
                <th class="text-nowrap">Offer</th>
                <th class="text-nowrap">Course Title</th>
                <th class="text-nowrap">Total Stds</th>
                <th class="text-nowrap">Reset Room</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->session_no }}</td>
                    <td><span class="offerBadge">{{ $course->offer_no }}</span></td>
                    <td>{{ $course->course_title }}</td>
                    <td>{{ $course->total_stds }}</td>
                    <td class="text-nowrap">
                        <a href="#" class="btn btn-clr reset-btn" data-id="{{ $course->offer_no }}"
                            id="reset-room-btn">{{ $course->reset_room }}
                        </a>
                    </td>
                </tr>
            @endforeach

            <tr class="fw-bold bg-success text-white">
                <td colspan="3" class="text-end">Total</td>
                <td>{{ $courses->sum('total_stds') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
@endforeach
