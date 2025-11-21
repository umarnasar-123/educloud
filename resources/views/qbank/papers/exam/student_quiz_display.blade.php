@extends('layout.main')
@section('title', 'Student Quiz')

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
                <h2>Quiz: {{ $quiz->id }}</h2>
                <form id="quizForm">
                    @csrf
                    <input type="hidden" name="student_id" value="692-2023">
                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

                    @foreach ($questions as $index => $question)
                        <div class="mb-4">
                            <h5>{{ $index + 1 }}. {{ $question->question }}</h5>

                            @php
                                $options = json_decode($question->option_order, true);
                            @endphp

                            @foreach ($options as $key => $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]"
                                        value="{{ $key + 1 }}">
                                    <label class="form-check-label">
                                        {{ $option['text'] }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    <button type="button" class="btn btn-primary" id="submitQuizBtn">Submit</button>
                </form>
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
