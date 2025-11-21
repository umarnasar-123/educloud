@extends('layout.main')
@section('title','Review Questions')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Questions List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Questions List</li>
{{--                                        <a href="{{route('questions-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Create New Question</a>--}}
{{--                                        <a href="{{route('import-questions')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Import Questions</a>--}}
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="text-right">
                <a href="{{route('review-questions')}}?status=New" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;New Questions</a>
                <a href="{{route('review-questions')}}?status=Rejected" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Rejected Questions</a>
                <a href="{{route('review-questions')}}?status=Approved" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Approved Questions</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
{{--            <ol style="text-justify: auto;font-weight: 600;color: #800000">--}}
{{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li>--}}
{{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li>--}}
{{--            </ol>--}}
{{--            <h4 class="card-title">Courses List</h4>--}}
            <div class="table-responsive">
                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Program</th>
                        <th>Module</th>
                        <th>Subject</th>
                        <th>Question</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>

{{--                    @php--}}
{{--                        function checkDuplicateQuestion($code1, $code2) {--}}
{{--                                //$code1 = 'My Name is Rajesh Kumar';--}}
{{--                                //$code2 = 'My Rajesh Kumar';--}}

{{--                                // Tokenize the strings into words--}}
{{--                                $words1 = str_word_count($code1, 1);--}}
{{--                                $words2 = str_word_count($code2, 1);--}}

{{--                                // Create arrays of unique words--}}
{{--                                $uniqueWords = array_unique(array_merge($words1, $words2));--}}

{{--                                // Create vectors of word frequencies for both strings--}}
{{--                                $vector1 = array_count_values($words1);--}}
{{--                                $vector2 = array_count_values($words2);--}}

{{--                                // Calculate the dot product and magnitude of vectors--}}
{{--                                $dotProduct = 0;--}}
{{--                                $magnitude1 = 0;--}}
{{--                                $magnitude2 = 0;--}}

{{--                                foreach ($uniqueWords as $word) {--}}
{{--                                    $dotProduct += ($vector1[$word] ?? 0) * ($vector2[$word] ?? 0);--}}
{{--                                    $magnitude1 += ($vector1[$word] ?? 0) ** 2;--}}
{{--                                    $magnitude2 += ($vector2[$word] ?? 0) ** 2;--}}
{{--                                }--}}

{{--                                // Calculate the Cosine Similarity--}}
{{--                                $cosineSimilarity = $dotProduct / (sqrt($magnitude1) * sqrt($magnitude2));--}}

{{--                                //echo "Cosine Similarity: " . . "%";--}}
{{--                                return round($cosineSimilarity, 2) *100;--}}
{{--                            }--}}

{{--                    @endphp--}}
                    @foreach($data as $key => $item)
{{--                        @php--}}
{{--                            $all_questions =  \Illuminate\Support\Facades\DB::table('qb_questions')--}}
{{--                              ->where('status', '=', 'Approved')--}}
{{--                              ->select('qb_questions.id','qb_questions.question')--}}
{{--                              ->get();--}}
{{--                            // dd($questions);--}}
{{--                                   $color = '';--}}
{{--                                   $value = 0;--}}
{{--                               foreach ($all_questions as $question) {--}}
{{--                                   $checker =  checkDuplicateQuestion($item->question, $question->question);--}}
{{--                                   $value = $checker;--}}
{{--                               }--}}
{{--                        @endphp--}}
                        <tr
{{--                            data-id = "{{$value}}" style = "{{$value >= 95 ? 'background-color:blue' : ''}}"--}}
                        >
                            <td>{{++$key}}</td>
                            <td>{{$item->program_short_name}}</td>
                            <td>{{$item->module_name}}</td>
                            <td>{{$item->course_title}}</td>
                            <td>  <?php
                                $words = str_word_count($item->question, 1); // Split text into words
                                $limitedWords = array_slice($words, 0, 6); // Take the first 30 words
                                $limitedText = implode(' ', $limitedWords); // Combine back into a string

                                if (count($words) > 30) {
                                    echo $limitedText . " ..."; // Add ... if the original text had more than 30 words
                                } else {
                                    echo $limitedText;
                                }
                                ?></td>
                            <td>{{$item->status}}</td>
                            <td>
                                <a class="btn btn-primary btn-sm" href="{{route('review-questions-edit', $item->id)}}">Edit</a>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>


    <!-- start - This is for export functionality only -->
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>--}}
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
