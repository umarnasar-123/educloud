@extends('layout.main')
@section('title', 'Quiz Reports')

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
                    {{-- <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li> --}}
                    <li class="breadcrumb-item active">Questions List</li>
                    {{-- <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a> --}}
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">

            <div class="container">
                <h2>Quiz Report</h2>

                <h5>Total Questions: {{ $quiz->total_questions }}</h5>
                <h5>Total Correct Answers: {{ $totalCorrect }}</h5>
                <h5>Total Incorrect Answers: {{ $totalIncorrect }}</h5>

                @foreach($questions as $question)
                    <div class="mb-4">
                        <h5>{{ $question->question }}</h5>

                        @php
                            $options = json_decode($question->option_order, true);
                        @endphp

                        @foreach($options as $key => $option)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" disabled
                                    @if(isset($attemptsByQuestion[$question->question_id]) && $attemptsByQuestion[$question->question_id][0]->selected_option == $key + 1)
                                        checked
                                    @endif>
                                <label class="form-check-label">
                                    {{ $option['text'] }}
                                </label>
                            </div>
                        @endforeach

                        @if(isset($attemptsByQuestion[$question->question_id]))
                            @if($attemptsByQuestion[$question->question_id][0]->is_correct)
                                <p class="text-success">Your answer is correct.</p>
                            @else
                                <p class="text-danger">Your answer is incorrect.</p>
                            @endif
                        @else
                            <p class="text-warning">No attempt recorded for this question.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'csv', 'excel'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('.buttons-csv,.buttons-excel').addClass('btn btn-primary mr-1');

            $('#submitQuizBtn').click(function() {
                var formData = $('#quizForm').serialize();

                $.ajax({
                    url: '{{ route('qbank_exam_attempt_save_answer') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        alert(response.message);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });



        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
