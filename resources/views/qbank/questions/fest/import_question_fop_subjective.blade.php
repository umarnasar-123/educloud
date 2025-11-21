@extends('layout.main')
@section('title', 'Import Subjective Questions')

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
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>

    @if (session('errors'))
        <div class="alert alert-danger">
            <ul>
                @foreach (session('errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error(s) occurred:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Import Questions</h4>
                    {{-- <h5 class="card-subtitle">made with bootstrap elements</h5> --}}

                    <form class="form pt-3" method="POST" action="{{ route('f-questions-import-upload-f-subjective') }}"
                        enctype="multipart/form-data">
                        @CSRF

                        <div class="row">
                            <input type="hidden" name="by_info" value="{{ base64_encode($offer_no) }}">
                            <div class="col-md-12 mt-2">
                                <div class="form-group text-end">
                                    <a class="btn btn-clr"
                                        href="{{ asset('public/assets/sample_qb_subjective_question_file.xlsx') }}"
                                        download>Download Sample File For Question Import
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label for="subject_id" class="form-control-label">Import File</label>
                                    <input type="file" class="form-control mb-3" id="question_excel_upload"
                                        name="file" required style="padding: 5px;" accept=".xlsx" />
                                </div>
                                <div class="text-danger" id="error-message" style="color: red;"></div>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        document.getElementById('question_excel_upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const errorMessage = document.getElementById('error-message');

            // Allowed file types
            const allowedExtensions = /(\.xlsx)$/i;

            // Check if the file type is valid
            if (file && !allowedExtensions.exec(file.name)) {
                errorMessage.textContent = 'Only accept .xlsx  formate file';
                event.target.value = ''; // Clear the input
            } else {
                errorMessage.textContent = ''; // Clear the error message
            }
        });
    </script>

@endsection
