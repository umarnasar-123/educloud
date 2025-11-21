<!-- resources/views/ajax_response.blade.php -->





@if ($students->count() > 0)
    <ul class="students-list">
        @foreach ($students as $student)

            <div class="row">
                <!-- Column -->
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
{{--                            <div class="product-img">--}}
{{--                                <img src="{{assets('/public/assets/images/gallery/chair.jpg')}}">--}}
{{--                                <div class="pro-img-overlay"><a href="javascript:void(0)" class="bg-info"><i class="ti-marker-alt"></i></a> </div>--}}
{{--                            </div>--}}

                            <div class="product-text">

                                <h5 class="card-title m-b-0">{{ $student->card_title }}</h5>
                                <h5 class="card-title m-b-0">{{ $student->card_text }}</h5>
                                <h5 class="card-title m-b-0">{{ $student->student_id }}</h5>
                                <small class="text-muted db">{{ $student->card_subtext }}</small>
                                <div style="color: {{ $student->the_color }};">Status: {{ $student->status }}</div>
                                <form action="{{ url($pageroute) }}" method="GET" id="std_main_search">
                                    <input type="hidden" value="submitbtn" name="submitbtn">
                                    <input type="hidden" value="{{$student->student_id }}" name="search_student">
                                    <button type="submit"  class="btn btn-primary"
                                            style="margin-top: 22px;">Search It</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>



{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <h4 class="card-title">Table Responsive </h4>--}}
{{--                    <h6 class="card-subtitle">Data table example</h6>--}}
{{--                    <div class="table-responsive m-t-40">--}}
{{--                        <table id="config-table" class="table display table-bordered table-striped no-wrap">--}}
{{--                            <thead>--}}
{{--                            <tr>--}}
{{--                                <th>Name</th>--}}
{{--                                <th>Student ID</th>--}}
{{--                                <th>Position</th>--}}
{{--                                <th>Office</th>--}}
{{--                                <th>Age</th>--}}

{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody>--}}

{{--                            @if ($students->count() > 0)--}}
{{--                                <ul class="students-list">--}}
{{--                                    @foreach ($students as $student)--}}

{{--                            <tr>--}}
{{--                                <td>{{ $student->card_text }}</td>--}}
{{--                                <td>{{ $student->student_id }}</td>--}}
{{--                                <td>{{ $student->card_subtext }}</td>--}}
{{--                                <td>{{ $student->status }}</td>--}}
{{--                                <td><form action="{{ url($pageroute) }}" method="GET" id="std_main_search">--}}
{{--                                                                        <input type="hidden" value="submitbtn" name="submitbtn">--}}
{{--                                                                        <input type="hidden" value="{{$student->student_id }}" name="search_student">--}}
{{--                                                                        <button type="submit"  class="btn btn-primary"--}}
{{--                                                                                style="margin-top: 22px;">Search It</button>--}}
{{--                                                                    </form></td>--}}

{{--                            </tr>--}}
{{--                                        --}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}

{{--                                <!-- Pagination links -->--}}
{{--                                {{ $students->links() }}--}}
{{--                            @else--}}
{{--                                <p>No students found.</p>--}}
{{--                            @endif--}}




{{--                            </tbody>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}


{{--            <li>--}}
{{--                <h3>{{ $student->card_title }}</h3>--}}
{{--                <p>{{ $student->card_text }}</p>--}}
{{--                <p>{{ $student->card_subtext }}</p>--}}
{{--                <p>{{ $student->student_id }}</p>--}}
{{--                <p><a href="{{route('/studentcenter/profile/view')}}?id={{$student->student_id }}">{{ $student->student_id }}</a></p>--}}
{{--                <div style="color: {{ $student->the_color }};">Status: {{ $student->status }}</div>--}}
{{--            <form action="{{ url($pageroute) }}" method="GET" id="std_main_search">--}}
{{--                <input type="hidden" value="submitbtn" name="submitbtn">--}}
{{--                <input type="hidden" value="{{$student->student_id }}" name="search_student">--}}
{{--                <button type="submit"  class="btn btn-primary"--}}
{{--                        style="margin-top: 22px;">Search It</button>--}}
{{--            </form>--}}
{{--            </li>--}}





        @endforeach
    </ul>

    <!-- Pagination links -->
    {{ $students->links() }}
@else
    <p>No students found.</p>
@endif






@section('script')
{{--    <script src="{{asset('/public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
{{--    <script src="{{asset('/public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
<script>

    $('#config-table').DataTable({
        responsive: true
    });
</script>

@endsection



{{--@if ($students->count() > 0)--}}
{{--    <ul class="students-list">--}}
{{--        @foreach ($students as $student)--}}

{{--            <li>--}}
{{--                <h3>{{ $student->card_title }}</h3>--}}
{{--                <p>{{ $student->card_text }}</p>--}}
{{--                <p>{{ $student->card_subtext }}</p>--}}
{{--                <p>{{ $student->student_id }}</p>--}}
{{--                <div style="color: {{ $student->the_color }};">Status: {{ $student->status }}</div>--}}
{{--            </li>--}}
{{--        @endforeach--}}
{{--    </ul>--}}

{{--    <!-- Pagination links -->--}}
{{--    {{ $students->links() }}--}}
{{--@else--}}
{{--    <p>No students found.</p>--}}
{{--@endif--}}
