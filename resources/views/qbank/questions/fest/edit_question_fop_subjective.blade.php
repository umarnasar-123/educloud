@extends('layout.main')
@section('title', 'Edit Question Subjective')

@section('style')
    <style>
        .info {
            color: blue !important;
            /* Text color */
            font-size: 12px !important;
            /* Font size */
            font-weight: bold !important;
            /* Bold text */
            margin-top: 10px !important;
            /* Space above the text */

        }

        .image-container img {
            width: 600px !important;
            height: 400px !important;
        }

        #drop-area {
            border: 2px dashed #6c757d;
            padding: 20px;
            border-radius: 10px;
            background-color: #f8f9fa;
        }

        .instructions {
            font-size: 14px;
        }

        .preview-container {
            margin-top: 10px;
        }

        #file-input {
            margin-bottom: 10px;
        }
    </style>

@endsection

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @php
    $paper_type_array = [
        'Paper A',
        'Paper B',
        'Paper C',

    ];

    $difficulty_index = ['Hard', 'Moderate', 'Easy'];
@endphp
    <!-- Error Message -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Question Subjective</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Edit Question Subjective</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Question Subjective</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5> --}}
                    {{-- <form class="form pt-3" method="POST" action="{{route('questions-create-post')}}"> --}}
                    <form class="form pt-3" method="POST" action="{{ route('f-questions-update-subjective-fop-post') }}"
                        onsubmit="disableButton(this)" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">
                            <input type="hidden" name="by_info" value="{{ $offer_no_by_info }}">
                            <input type="hidden" name="qId" value="{{ base64_encode($data->id) }}">
                            <input type="hidden" name="q_image_data" value="{{ base64_encode($data->image_id) }}">

                              @php
                                 $secret = DB::table('safaculty_eds')->where('faculty_id', $data->faculty_id)->first();
                            @endphp
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Question</label>
                                    <textarea class="form-control" id="content" name="question" rows="5" style="height: 500px;" placeholder="Enter Question"> {{ old('question') }} {{ \App\Helpers\NotificationHelper::customEcrypto($data->question, $secret->faculty_no) ?? '' }} </textarea>


                                </div>
                                @if ($errors->first('question'))
                                    <div class="text-danger">
                                        {{ $errors->first('question') }}
                                    </div>
                                @endif
                                @foreach (range(1, 5) as $key => $i)
                                    @if ($errors->has('opt' . $i))
                                        <div class="text-danger">
                                            {{ $errors->first('opt' . $i) }}
                                        </div>
                                    @endif
                                @endforeach

                                @if ($errors->has('opt_status'))
                                    <div class="text-danger">
                                        {{ 'Please select any one correct option' }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div id="drop-area" class="border p-4 rounded text-center" style=" align-items: center">
                                        <p class="instructions font-weight-bold">Drag & Drop one or click to select</p>
                                        <p class="instructions text-muted">Only .jpeg, .png, .jpeg images allowed</p>
                                        <input onchange="previewFiles(this.files)" type="file" name="file"
                                            id="file-input" accept=".png, .jpg, .jpeg" class="form-control-file mb-3">
                                        <input type="text" id="paste-input" placeholder="Paste image here (Ctrl+V)"
                                            class="form-control mb-3" />
                                        <p class="error text-danger"></p>
                                    </div>
                                    <div class="preview-container" style="display: none; align-items: center"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="text-align: center">Existing Question image</label>
                                    <div>

                                        @if (isset($data->imagename))


                                            <img src="{{ url('public/qbank/fest_image_upload_subjective/' . $data->imagename) }}"
                                                alt="Image" class="img-fluid img-thumbnail"
                                                style="max-width: 100%; height: auto;">
                                        @else
                                            <!-- Display a default image preview icon -->
                                            <img src="https://via.placeholder.com/150?text=No+Image" alt="No Image"
                                                class="img-fluid img-thumbnail" style="max-width: 100%; height: auto;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>




                            <input type="hidden" name="obe_implementation"
                                value="{{ $program_by_ob_implement_n_or_y->obe_implementation }}">
                        <div class="row">
                        </div>



                        <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Difficulty Index</label>
                                        <div class="input-group mb-3">
                                            <select class="form-control custom-select select2" name="difficulty_index"
                                                required>
                                                <option selected disabled value="">Select Difficulty Index</option>
                                                <option value="Easy"
                                                    {{ old('difficulty_index', $data->difficulty_index ?? '') == 'Easy' ? 'selected' : '' }}>
                                                    Easy</option>
                                                <option value="Hard"
                                                    {{ old('difficulty_index', $data->difficulty_index ?? '') == 'Hard' ? 'selected' : '' }}>
                                                    Hard</option>
                                                <option value="Moderate"
                                                    {{ old('difficulty_index', $data->difficulty_index ?? '') == 'Moderate' ? 'selected' : '' }}>
                                                    Moderate</option>
                                            </select>
                                        </div>
                                    </div>
                                    @if ($errors->first('difficulty_index'))
                                        <div class="text-danger">
                                            {{ $errors->first('difficulty_index') }}
                                        </div>
                                    @endif
                                </div>

                                @if ($program_by_ob_implement_n_or_y->obe_implementation == 'Y')
                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label>CLO</label>
                                            @if (count($get_clo_plo_by_offer) > 0)
                                                <div class="input-group mb-3">

                                                    <select class="form-control custom-select select2" name="Q_CLO_COLUMN"
                                                        required>
                                                        <option selected disabled value="">Select CLO</option>
                                                        @foreach ($get_clo_plo_by_offer as $item)
                                                            @php
                                                                // Array to store all non-null po domain IDs
                                                                $poFields = [];

                                                                // Loop through po1domainid to po15domainid
                                                                for ($i = 1; $i <= 15; $i++) {
                                                                    $poField = 'po' . $i . 'domainid';

                                                                    // If not null, add to array
                                                                    if ($item->$poField !== null) {
                                                                        $poFields[] = $item->$poField;
                                                                    }
                                                                }

                                                                // Convert the array to a comma-separated string
                                                                $poFieldString = implode(', ', $poFields);

                                                                // Check if co_id matches the value in Q_CLO_COLUMN
                                                                $isSelected =
                                                                    $item->co_id === $data->q_clo_column
                                                                        ? 'selected'
                                                                        : '';
                                                            @endphp

                                                            @if (!empty($poFieldString))
                                                                <option value="{{ $item->co_id }}|{{ $poFieldString }}"
                                                                    {{ $isSelected }}>
                                                                    {{ $item->co_id }} - {{ $poFieldString }}
                                                                </option>
                                                            @endif
                                                        @endforeach

                                                    </select>


                                                </div>
                                            @else
                                                <div style="font-size: 14; font-weight: 600" class="text-danger">

                                                    {{ 'CLO is not mapping' }}

                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                @endif
                                @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N' && count($get_topics_with_offer_no_course) > 0)
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>Topic</label>
                                        @if (count($get_topics_with_offer_no_course) > 0)
                                            <div class="input-group mb-3">

                                                <select class="form-control custom-select select2" name="topic_name"
                                                    required>
                                                    <option selected disabled value="">Select Topic </option>
                                                    @foreach ($get_topics_with_offer_no_course as $item)
                                                    <option value="{{ $item->topic_id }}"
                                                        {{ $item->topic_id == $data->topic_name ? 'selected' : '' }}>
                                                        Course Code: {{ $item->topic_course_code }} --
                                                        Course Title: {{ $item->course_title }} --
                                                        Topic: {{ $item->topic_name }}
                                                    </option>
                                                @endforeach

                                                </select>


                                            </div>
                                        @endif

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Mid/FInal Term</label>
                                        <div class="input-group mb-3">
                                            <select class="form-control custom-select select2" name="term_type"
                                                required>
                                                <option selected disabled value="">Select Mid Or FInal</option>
                                                <option value="mid_Term"
                                                    {{ old('term_type', $data->q_type_term ?? '') == 'MID TERM' ? 'selected' : '' }}>
                                                    MID TERM</option>
                                                <option value="final_term"
                                                    {{ old('term_type', $data->q_type_term ?? '') == 'FINAL TERM' ? 'selected' : '' }}>
                                                    FINAL TERM</option>

                                            </select>
                                        </div>
                                    </div>
                                    @if ($errors->first('difficulty_index'))
                                        <div class="text-danger">
                                            {{ $errors->first('difficulty_index') }}
                                        </div>
                                    @endif
                                </div>
                                @if ($errors->first('topic_name'))
                                    <div class="text-danger">
                                        @if ($errors->first('topic_name'))
                                            {{ 'Please Select Topic' }}
                                        @endif
                                    </div>
                                @endif
                            @endif
                            @if (true)
                            <div class="col-md-4"
                            >
                                <label for="answer" class="form-control-label">Question Marks</label>
                                <div class="d-flex">
                                    <input required class="form-control mr-2" type="number" step="any"
                                        name="q_marks" value="{{ old('q_marks', $data->q_marks ?? '') }}" />
                                </div>

                            </div>
                            @endif


                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <button id="addQuestionButton" type="submit"
                                    class="btn btn-success btn-xl mr-2 float-left">Submit</button>
                            </div>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

{{-- CKEditor CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/23.0.0/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#content'), {

            removePlugins: ['Image', 'ImageToolbar', 'ImageCaption', 'ImageStyle', 'ImageResize', 'ImageUpload', 'MediaEmbed']
        })

        .catch(error => {
            console.error(error);
        });
</script>

    <script>
        let dropArea = document.querySelector("#drop-area");
        let previewContainer = document.querySelector(".preview-container");
        let error = document.querySelector(".error");
        let pasteInput = document.querySelector("#paste-input");
        let fileInput = document.querySelector("#file-input");

        let allowedImageTypes = ["image/jpeg", "image/jpeg", "image/png"];
        let selectedImage = null; // Variable to store the selected image

        function previewFiles(files) {
            error.style.display = "none";

            // Check if files array is not empty and only take the first file
            if (files.length > 0) {
                let file = files[0]; // Get the first file

                // Validate the file type
                if (!allowedImageTypes.includes(file.type)) {
                    error.style.display = "block";
                    error.innerHTML = "Only .jpg, .png, .jpeg files are allowed";
                    error.style.color = "red";
                    setTimeout(() => {
                        error.style.display = "none";
                    }, 5000);
                    return false;
                }

                // Create a FileReader to read the file
                let reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function() {
                    // Set the selected image
                    selectedImage = this.result;

                    // Clear the previous preview
                    previewContainer.innerHTML = '';
                    // Show the preview container
                    previewContainer.style.display = 'block';
                    previewContainer.style.width = '600px';
                    previewContainer.style.height = '400px';
                    // Create an image element
                    let image = new Image();
                    image.src = this.result;

                    // Create a container for the image
                    let imageContainer = document.createElement("div");
                    imageContainer.setAttribute('class', 'image-container');
                    imageContainer.style.width = '600px';
                    imageContainer.style.height = '400px';
                    imageContainer.style.marginBottom = '100px';


                    imageContainer.appendChild(image);
                    previewContainer.appendChild(imageContainer);
                    previewContainer.style = 'display-block'

                    // Create a paragraph element to display the file name
                    let imageName = document.createElement("p");
                    imageName.setAttribute('class', 'info');
                    imageName.innerHTML = file.name; // Set the file name
                    imageContainer.appendChild(imageName);

                    // Store the file in the input field
                    fileInput.files = files; // Update file input with the selected file(s)

                    // Create a remove button
                    let removeButton = document.createElement("button");
                    removeButton.setAttribute('class', 'remove-button btn btn-primary');
                    removeButton.setAttribute('onclick', 'removeImage()');;
                    removeButton.innerText = "Remove image";
                    imageContainer.appendChild(removeButton);
                }
            }
        }

        dropArea.addEventListener('dragenter', ev => {
            dropArea.classList.add("highlight");
            ev.preventDefault();
        });

        dropArea.addEventListener('dragover', ev => {
            dropArea.classList.add("highlight");
            ev.preventDefault();
        });

        dropArea.addEventListener('dragleave', ev => {
            dropArea.classList.remove("highlight");
            ev.preventDefault();
        });

        dropArea.addEventListener('drop', ev => {
            dropArea.classList.remove("highlight");
            ev.preventDefault();
            if (ev.dataTransfer.files) {
                let transferredFiles = ev.dataTransfer.files;
                previewFiles(transferredFiles);
            }
        });

        // Paste event listener
        pasteInput.addEventListener('paste', (ev) => {
            let pastedFiles = ev.clipboardData.files;

            // Check if pasted files are present
            if (pastedFiles.length > 0) {
                previewFiles(pastedFiles);
            } else {
                // Check for images in clipboard data
                let items = ev.clipboardData.items;
                for (let item of items) {
                    if (item.kind === 'file' && allowedImageTypes.includes(item.getAsFile().type)) {
                        let file = item.getAsFile();
                        previewFiles([file]);
                        break; // Stop after processing the first image found
                    }
                }
            }
        });

        // Function to remove the selected image
        function removeImage() {
            previewContainer.innerHTML = '';
            selectedImage = null; // Clear the selected image
            fileInput.value = ''; // Clear the file input value
            fileInput.files = null; // Reset the file input files
        }

        // Function to get the selected image for further processing
        function getSelectedImage() {
            return selectedImage; // Return the selected image data URL
        }
    </script>


    <script>
        // document.getElementById('subjective_question_image_upload').addEventListener('change', function(event) {
        //     const file = event.target.files[0];
        //     const errorMessage = document.getElementById('error-message');

        //     // Allowed file types
        //     const allowedExtensions = /(\.png|\.jpg|\.jpeg)$/i;

        //     // Check if the file type is valid
        //     if (file && !allowedExtensions.exec(file.name)) {
        //         errorMessage.textContent = 'Only accept .png, .jpg, or .jpeg  formate file';
        //         event.target.value = ''; // Clear the input
        //     } else {
        //         errorMessage.textContent = ''; // Clear the error message
        //     }
        // });
    </script>
    <script>
        function disableButton(form) {
            var submitButton = document.getElementById('addQuestionButton');
            submitButton.disabled = true;
            setTimeout(() => {
                submitButton.disabled = false;
            }, 5000); // Re-enable after 5 seconds in case of client-side validation errors
        }


        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
        let modules = document.getElementById('module_id');
        let subjects = document.getElementById('subject_id');



        function checkWordlength(el) {

            let str = $(el).val()
            let w_count = str.match(/(\w+)/g).length
            // alert(w_count)
            $('#wordcount').html('Word Count ' + w_count);
            if (w_count >= 100) {
                alert('Words count can not be greater than 100');
                // return false;

            }
            // asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa ds asdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa dsasdas asd as asd as asd das das as das as dasd sa ds adasd asd a sad a
            // var value = $.trim($(this).text()); // Trim spaces
            //
            // if (value.length === 0) {
            //     $('#question').text(0);
            //     return;
            // }
            //
            // var wordCount = value.replace(/\s+/g, ' ').split(' ').length;
            // // $('#wordCount').text(wordCount);
            // alert(wordCount);
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let sub_subject_div = $('#sub_subject_div');
        sub_subject_div.css({
            'display': 'none'
        })


        getModules(document.getElementById('program_id').value);
    </script>
@endsection
