@extends('layout.main')
@section('title', 'Q-bank Delete Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Delete Action Of Q Bank</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Delete Action Of Q Bank</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="container mt-1">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-black text-center">
                        <h3 class="mb-0">Search Paper By Offer Number</h3>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Enter Offer number</label>
                        <input type="number" step="any" name="offer_number_paper" id="offer_number_paper" required
                            class="form-control question-count input-dynamic" placeholder="Enter Offer Number">
                    </div>
                </div>
                <div class="col-md-4 mt-4">
                    <div class="form-group">

                        <div>
                            <input type="radio" id="paper_final_term" class="paper_final_or_mid_term" name="search_option" value="FINAL TERM">
                            <label for="paper_final_term">FINAL TERM</label>
                        </div>
                        <div>
                            <input type="radio" id="paper_mid_term" class="paper_final_or_mid_term" name="search_option" value="MID TERM">
                            <label for="paper_mid_term">Mid TERM</label>
                        </div>

                        <!-- Search Button -->
                    </div>
                </div>
                <div class="col-md-2 mt-4 "  style="">
                    <a  style="align-items: start; text-align: left;" href="JavaScript:void(0)" id="offer_number_paper_fetch" class="btn btn-primary mt-3">Search</a>

                </div>





            </div>
            <div class="table-responsive">
                <table id="paper_table" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Faculty</th>
                            <th>Offer No</th>
                            <th>Course Title</th>
                            <th>Offer Type</th>
                            <th>No of Q</th>
                            <th>Created On</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="container mt-1">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-success text-black text-dark text-center">
                        <h3 class="mb-0">Search Question By Offer Number</h3>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Enter Offer number</label>
                        <input type="number" step="any" name="offer_number_q_bank_question" id="offer_number_q_bank_question" required
                            class="form-control question-count input-dynamic" placeholder="Enter Offer Number">
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="form-group">


                        <a href="JavaScript:void(0)" id="offer_number_q_bank_question_fetch" class="btn btn-success mt-3">Search</a>
                    </div>
                </div>




            </div>
            <div class="table-responsive">
                <table id="q_bank_question_table" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Faculty</th>
                            <th>Offer No</th>
                            <th>Course Title</th>
                            <th>Offer Type</th>
                            <th>No of Q</th>
                            <th>Created On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <!-- start - This is for export functionality only -->
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script>
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>


    <script>
        $(document).ready(function() {

            $('#paper_table111111').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // offer_number_paper_fetch Fetch Data
            $('#offer_number_paper_fetch').on('click', function() {
                const offer_number_paper = $('#offer_number_paper').val();
                const paper_final_or_mid_term =  $('input[name="search_option"]:checked').val();

                console.log(offer_number_paper, 'offer_number_paper');

                if (!offer_number_paper) {
                    Swal.fire('Error', 'Please enter an Offer Number', 'error');
                    return;
                }
                if (!paper_final_or_mid_term) {
                    Swal.fire('Error', 'Please Select Mid or Final Term', 'error');
                    return;
                }

                $.ajax({
                    url: "{{ route('q_bank_data_fetcht_list_for_delete') }}",
                    method: "GET",
                    data: {
                        offer_number_paper: offer_number_paper,
                        paper_final_or_mid_term : paper_final_or_mid_term

                    },
                    success: function(data) {
                        console.log(data?.QB_FEST_PAPER?.length );

                        if (data?.QB_FEST_PAPER != 0) {

                            const questionsTable = $('#paper_table tbody');
                                console.log(questionsTable);

                                questionsTable.empty();
                                const QB_FEST_PAPER = data.QB_FEST_PAPER;
                                questionsTable.append(`
                                    <tr>
                                        <td>1</td>
                                        <td>${QB_FEST_PAPER?.program_short_name || 'N/A'}</td>
                                        <td>${QB_FEST_PAPER?.faculty_short_name || 'N/A'}</td>
                                        <td>${QB_FEST_PAPER?.offer_no || 'N/A'}</td>
                                        <td>${QB_FEST_PAPER?.course_title || 'N/A'}</td>
                                        <td>${QB_FEST_PAPER?.offer_type || 'N/A'}</td>
                                        <td>${data?.QB_PAPER_QUESTIONS_FEST_COUNT || 0}</td>
                                    <td>${new Date(QB_FEST_PAPER?.created_at).toLocaleString('en-GB', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            second: '2-digit',
                                            hour12: true
                                        })}</td>
                                         <td>
                                             <a href="JavaScript:void(0)" class="btn btn-success mt-3 delete-btn" data-term="${QB_FEST_PAPER?.paper_term}" data-id="${btoa(QB_FEST_PAPER?.id)}"> Delete</a>
                                        </td>
                                    </tr>
                                `);

                                // Populate Answers Tabl

                                // Show Data Display Section
                                $('#data_display').show();
                        }else{
                            const questionsTable = $('#paper_table tbody');
                            questionsTable.empty(); // Clear any existing rows

                            // Show alert
                            Swal.fire('No Data', 'No data found for the given Offer Number', 'info');

                            // Hide Data Display Section
                            $('#data_display').hide();

                        }




                        // Populate Questions Table

                    },
                    error: function() {
                        Swal.fire('Error', 'Error fetching data', 'error');
                    }
                });
            });

            // Delete Data

        });

                $(document).on('click', '.delete-btn', function() {
                        var id = $(this).data('id');  // Get the offer number (ID)
                        var term = $(this).data('term');  // Get the offer number (ID)

                        // SweetAlert confirmation
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // AJAX request to Laravel route for deletion
                                $.ajax({

                                    url: "{{ route('q_bank_data_fetcht_list_for_deletion') }}",
                                    method: "POST",
                                    data: {
                                        _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token for security,
                                        id:id,
                                        term:term
                                    },
                                    success: function(response) {
                                        Swal.fire(
                                            'Deleted!',
                                            'Your record has been deleted.',
                                            'success'
                                        )
                                        // Optionally, remove the row from the table
                                        $(this).closest('tr').remove();
                                    },
                                    error: function(xhr, status, error) {
                                        Swal.fire(
                                            'Error!',
                                            'Something went wrong. Please try again.',
                                            'error'
                                        )
                                    }
                                });
                            }
                        });
                    });
    </script>


@endsection
