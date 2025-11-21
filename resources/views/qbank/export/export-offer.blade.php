@extends('layout.main')
@section('title', 'Export Data Management')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Export Data List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Export Data List</li>
                    {{-- {{ dd(count($getOffer_no_with_info) ) }} --}}
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <input style="width: 20%" class="form-control" type="text" id="offer_no"
                    placeholder="Enter Offer Number">
                <button id="exportBtn" class="btn btn-clr">Export</button>
                <p id="message"></p>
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
        $(document).ready(function() {
            $('#exportBtn').click(function() {
                var offerNo = $('#offer_no').val();

                if (offerNo == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Please enter an Offer Number!',
                    });
                    return;
                }

                Swal.fire({
                    title: 'Processing...',
                    text: 'Fetching data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });

                var exportUrl = "{{ route('exportDataQB_bankdata', ':offer_no') }}".replace(':offer_no',
                    offerNo);

                $.ajax({
                    url: exportUrl,
                    type: 'GET',
                    success: function(response) {
                        Swal.close();

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Data Ready',
                                text: 'Your data is ready for download.',
                                showCancelButton: true,
                                confirmButtonText: 'Download',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = response.file;
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'No Records Found',
                                text: response.message,
                            });
                        }
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while processing your request.',
                        });
                    },
                });
            });
        });
    </script>

@endsection
