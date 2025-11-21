<!-- resources/views/ajax_response.blade.php -->
@if ($students->count() > 0)
    <ul class="students-list p-3">
        <div class="students-list-box">
            @foreach ($students as $student)
                <div class="students-list-box-con">
                    <div class="card card-box">
                        <a href="{{ url($pageroute) }}?search_student={{ $student->student_id }}&submitbtn=submitbtn">
                            <div class="card-body">
                                <div class="product-text">
                                    @php
                                        if (isset($student)) {
                                            $student_picture = DB::table('students_pictures')
                                                ->where('student_id', $student->student_id)
                                                ->first();
                                        }
                                    @endphp
                                    @if (isset($student_picture))
                                        <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                            height="50" width="50" class="mb-2"
                                            style="border: 2px solid #00c292;-webkit-border-radius: 10px;">
                                    @else
                                        <img style="border: 2px solid #00c292;-webkit-border-radius: 10px;"
                                            src="/public/profile_images/dummy.jpg" height="50" width="50"
                                            class="mb-2" alt="Student Picture Is Missing" title="Pic">
                                    @endif
                                    <h5 style="color: #00c292;font-size: 14px;" class="card-title m-b-0">
                                        {{ $student->card_title }}</h5>
                                    <h5 class="card-title m-b-0" style="font-size: 12px;">{{ $student->card_text }}</h5>
                                    <h5 class="card-title m-b-0" style="font-size: 12px;">{{ $student->student_id }}
                                    </h5>
                                    <small class="text-muted db">{{ $student->card_subtext }}</small>

                                    <div style="color: red;font-weight:500;">Status:
                                        @if ($student->status == 'Active')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-success">{{ $student->status }}</span>
                                        @elseif ($student->status == 'Left')
                                            <span style="font-size: 11px; font-weight: 600;color:#fff;"
                                                class="badge badge-warning">{{ $student->status }}</span>
                                        @elseif ($student->status == 'Alumni')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-info">{{ $student->status }}</span>
                                        @elseif ($student->status == 'Inactive')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-cyan">{{ $student->status }}</span>
                                        @elseif ($student->status == 'Cancelled')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-danger">{{ $student->status }}</span>
                                        @elseif ($student->status == 'Passout')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-purple">{{ $student->status }}</span>
                                        @else
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-secondary">Not Available</span>
                                        @endif
                                    </div>

                                    {{-- <form action="{{ url($pageroute) }}" method="GET" id="std_main_search"> --}}
                                    <input type="hidden" value="submitbtn" name="submitbtn">
                                    <input type="hidden" value="{{ $student->student_id }}" name="search_student">
                                    {{-- <button type="submit" class="btn btn-clr" style="margin-top: 22px;">Search
                                        It</button> --}}
                                    {{-- </form> --}}
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </ul>

    <!-- Pagination links -->
    {{ $students->links() }}
@else
    <p>No Students Found.</p>
@endif


@section('script')
    {{--    <script src="{{asset('/public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script> --}}
    {{--    <script src="{{asset('/public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script> --}}
    <script>
        $('#config-table').DataTable({
            responsive: true
        });
    </script>
@endsection


{{-- @if ($students->count() > 0) --}}
{{--    <ul class="students-list"> --}}
{{--        @foreach ($students as $student) --}}

{{--            <li> --}}
{{--                <h3>{{ $student->card_title }}</h3> --}}
{{--                <p>{{ $student->card_text }}</p> --}}
{{--                <p>{{ $student->card_subtext }}</p> --}}
{{--                <p>{{ $student->student_id }}</p> --}}
{{--                <div style="color: {{ $student->the_color }};">Status: {{ $student->status }}</div> --}}
{{--            </li> --}}
{{--        @endforeach --}}
{{--    </ul> --}}

{{--    <!-- Pagination links --> --}}
{{--    {{ $students->links() }} --}}
{{-- @else --}}
{{--    <p>No students found.</p> --}}
{{-- @endif --}}
