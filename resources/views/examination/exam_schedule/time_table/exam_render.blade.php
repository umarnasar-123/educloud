<div class="col-md-12">
    <div class="card1">
        <div class="already-table">

            <div class="card">

                <div class="card-body">

                    <h4>Remaing Offer No.</h4>

                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Session No.</th>
                                <th>Offer No.</th>
                                <th>Course Title</th>
                                <th>Reg Stds</th>
                                <th>Rem Stds</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reaming_offer_no as $offer)
                                <tr>
                                    <td>{{ $offer->session_no }}</td>
                                    <td><span class="offerBadge">{{ $offer->offer_no }}</span></td>
                                    <td>{{ $offer->course_title }}</td>
                                    <td>{{ $offer->reg_stds }}</td>
                                    <td>{{ $offer->rem_stds }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="card">

                <div class="card-body">

                    <h4 class="card-h5 mt-5">Already Room Plan Offer No.</h4>

                    {{-- <a href="#" class="btn btn-clrs mb-3" id="reset-selected-btn">Reset Selected Rooms</a> --}}

                    @php
                        $groupedRooms = $already_room_plans->groupBy('student_exam_room');
                    @endphp

                    @foreach ($groupedRooms as $room => $courses)
                        <h4 class="mt-4"><span class="badge badge-danger">{{ $room }}</span></h4>
                        <table class="table mt-3" id="AlreadyRoomPlan">
                            <thead class="bg-success text-white">
                                <tr>
                                    {{-- <th><input type="checkbox" id="select-all"></th> <!-- Master select --> --}}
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
                                        {{-- <td>
                                            <input type="checkbox" class="select-reset"
                                                data-id="{{ $course->offer_no }}"
                                                data-room="{{ $room }}"
                                                data-session="{{ $course->session_no }}"
                                                data-exam="{{ $exam_id }}">
                                        </td> --}}
                                        <td>{{ $course->session_no }}</td>
                                        <td><span class="offerBadge">{{ $course->offer_no }}</span></td>
                                        <td>{{ $course->course_title }}</td>
                                        <td>{{ $course->total_stds }}</td>
                                        <td class="text-nowrap">
                                            <a href="#" class="btn btn-clr reset-btn"
                                                data-id="{{ $course->offer_no }}" data-room="{{ $room }}"
                                                id="reset-room-btn">{{ $course->reset_room }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr class="fw-bold bg-success text-white">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td>{{ $courses->sum('total_stds') }}</td>
                                    <td></td>
                                    {{-- <td></td> --}}
                                </tr>
                            </tbody>
                        </table>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>
