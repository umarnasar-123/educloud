@extends('layout.main')
@section('title', 'Create Question')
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

    <!-- Error Message -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create Question</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Create Question</li>
                </ol>
            </div>
        </div>
    </div>
    @php
    $paper_type_array = [
        'Paper A',
        'Paper B',
        'Paper C',
    ];

    $difficulty_index = ['Hard', 'Moderate', 'Easy'];
@endphp
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create Question</h4>

                    <form class="form pt-3" method="POST" action="{{ route('fest-questions-create-post') }}"
                        onsubmit="disableButton(this)" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">

                            <input type="hidden" name="by_info" value="{{ $offer_no_by_info }}">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Question</label>
                                    <textarea class="form-control" id="questionInsert" name="question" rows="5" placeholder="Enter Question"
                                        onkeyup="checkWordlength(this);"> {{ old('question') }}</textarea>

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
                        </div>

                        <div class="row">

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
                        </div>


                        <br>
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <p style="font-size: 15; font-weight: 500"><b>Answer Format: </b></p>
                                    <p style="font-size: 13; font-weight: 500"><b> 1- Write your answer in the following
                                            format:</b> </p>
                                    <p style="font-size: 13; font-weight: 500">A) your option B) your option C) your option
                                        D) your option E) your option </p>

                                    <p style="font-size: 15; font-weight: 500"> <b> 2- Selecting the Correct Option:</b></p>
                                    <p style="font-size: 13; font-weight: 500">To choose the correct option, click on the
                                        dot (radio button) next to the correct answer.</p>


                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="JavaScript:void(0)" id="show-fields-btn"
                                        class="btn btn-info mb-2 float-left">Insert Default Options</a>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label for="answer1" class="form-control-label">Answer 1</label>
                                <div class="d-flex" style="border: 1px solid #acabab; padding: 10px; border-radius: 10px;">
                                    <input class="form-control mr-2" id="answer1" type="text" name="opt1"
                                        value="{{ old('opt1') }}" onclick="displayOptionLabel(1)" />
                                    <input type="radio" value="1" id="1" name="opt_status" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="answer2" class="form-control-label">Answer 2</label>
                                <div class="d-flex" style="border: 1px solid #acabab; padding: 10px; border-radius: 10px;">
                                    <input class="form-control mr-2" id="answer2" type="text" name="opt2"
                                        value="{{ old('opt2') }}" onclick="displayOptionLabel(2)" />
                                    <input type="radio" value="2" id="2" name="opt_status" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="answer3" class="form-control-label">Answer 3</label>
                                <div class="d-flex"
                                    style="border: 1px solid #acabab; padding: 10px; border-radius: 10px;">
                                    <input class="form-control mr-2" id="answer3" type="text" name="opt3"
                                        value="{{ old('opt3') }}" onclick="displayOptionLabel(3)" />
                                    <input type="radio" value="3" id="3" name="opt_status" />
                                </div>
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="answer4" class="form-control-label">Answer 4</label>
                                <div class="d-flex"
                                    style="border: 1px solid #acabab; padding: 10px; border-radius: 10px;">
                                    <input class="form-control mr-2" id="answer4" type="text" name="opt4"
                                        value="{{ old('opt4') }}" onclick="displayOptionLabel(4)" />
                                    <input type="radio" value="4" id="4" name="opt_status" />
                                </div>
                            </div>

                            <div class="col-md-4 mb-4 mt-3">
                                <label for="answer5" class="form-control-label">Answer 5</label>
                                <div class="d-flex"
                                    style="border: 1px solid #acabab; padding: 10px; border-radius: 10px;">
                                    <input class="form-control mr-2" id="answer5" type="text" name="opt5"
                                        value="{{ old('opt5') }}" onclick="displayOptionLabel(5)" />
                                    <input type="radio" value="5" id="5" name="opt_status" />
                                </div>
                            </div>
                        </div>





                        <input type="hidden" name="obe_implementation"
                            value="{{ $program_by_ob_implement_n_or_y->obe_implementation }}">
                        <div class="row">

                            @php
                                 $offer_no_info = json_decode(base64_decode($offer_no_by_info));

                            @endphp
                            @if ($offer_no_info->faculty_id !='1')
                            <div class="col-md-3">
                                <div class="form-group">

                                    <label>Mid/FInal Term</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="term_type" required>
                                            <option selected disabled value="">Select Mid Or FInal</option>
                                            <option value="mid_Term">MID TERM</option>
                                            <option value="final_term">FINAL TERM</option>

                                        </select>
                                    </div>
                                </div>
                                @if ($errors->first('term_type'))
                                    <div class="text-danger">
                                        {{ $errors->first('term_type') }}
                                    </div>
                                @endif
                            </div>

                            @endif

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label>Difficulty Index</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="difficulty_index"
                                            required>
                                            <option selected disabled value="">Select Difficulty Index</option>
                                            <option value="Easy">Easy</option>
                                            <option value="Hard">Hard</option>
                                            <option value="Moderate">Moderate</option>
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
                                                        @endphp

                                                        @if (!empty($poFieldString))
                                                            <option value="{{ $item->co_id }}|{{ $poFieldString }}">
                                                                {{ $item->co_id }} - {{ $poFieldString }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>


                                            </div>
                                            @if ($errors->first('Q_CLO_COLUMN'))
                                                <div class="text-danger">
                                                    @if ($errors->first('Q_CLO_COLUMN'))
                                                        {{ 'Please Select CLO' }}
                                                    @endif
                                                </div>
                                            @endif
                                        @else
                                            <div style="font-size: 14; font-weight: 600" class="text-danger">

                                                {{ 'CLO is not mapping' }}

                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endif
                            @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N' && count($get_topics_with_offer_no_course) > 0 )
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>Topic</label>

                                            <div class="input-group mb-3">

                                                <select class="form-control custom-select select2" name="topic_name"
                                                    required>
                                                    <option selected disabled value="">Select Topic </option>
                                                    @foreach ($get_topics_with_offer_no_course as $item)
                                                        <option value="{{ $item->topic_id }}">
                                                            Course Code: {{ $item->topic_course_code }} --
                                                            Course Title: {{ $item->course_title }} --
                                                            Topic: {{ $item->topic_name }}
                                                        </option>
                                                    @endforeach

                                                </select>


                                            </div>


                                    </div>
                                </div>
{{--
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>Paper Type</label>

                                            <div class="input-group mb-3">

                                                <select class="form-control custom-select select2" name="paper_type"
                                                    required>
                                                    <option selected disabled value="">Select Paper Type </option>
                                                    @foreach ($paper_type_array as $paper_type)
                                                        <option value="{{ $paper_type }}">{{ $paper_type }}</option>
                                                    @endforeach

                                                </select>


                                            </div>


                                    </div>
                                </div> --}}
                                @if ($errors->first('topic_name'))
                                    <div class="text-danger">
                                        @if ($errors->first('topic_name'))
                                            {{ 'Please Select Topic' }}
                                        @endif
                                    </div>
                                @endif
                            @endif
                                    @if (Auth::user()->faculty_id != '4')
                                    <div class="col-md-4">
                                        <label for="answer" class="form-control-label">Question Marks</label>
                                        <div class="d-flex">
                                            <input required class="form-control mr-2" type="number" step="any"
                                                name="q_marks" value="{{ old('q_marks') }}" />

                                        </div>
                                    </div>
                                    @endif

                        </div>

                        @if ($errors->first('question'))
                            <div class="text-danger">
                                {{ $errors->first('question') }}
                            </div>
                        @endif


                </div>


                <div class="row">
                    <div class="col-md-4">
                        @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N')
                            <button id="addQuestionButton" type="submit"
                                class="btn btn-success btn-xl ml-3 mb-4 float-left">Submit</button>
                        @elseif ($program_by_ob_implement_n_or_y->obe_implementation == 'Y' && count($get_clo_plo_by_offer) > 0)
                            <button id="addQuestionButton" type="submit"
                                class="btn btn-success btn-xl ml-3 mb-4 float-left">Submit</button>
                        @else
                            <div style="font-size: 14px; font-weight: 600" class="text-danger">
                                {{ 'CLO is not mapped. Please map it first, then the save button will appear.' }}
                            </div>
                        @endif
                    </div>
                </div>

                </form>
            </div>
        </div>
    </div>
    </div>

@endsection

@section('script')

<script src="https://cdn.jsdelivr.net/npm/tinymce@5/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
    // selector: '#questionInsert', // ID of your textarea
    plugins: 'mathjax code image link lists',
    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | numlist bullist | mathjax | code',
    mathjax: {
        lib: 'https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js'
    },
    height: 500
});



const facultyId = "{!! $offer_no_info->faculty_id !!}";


console.log(facultyId, 'plz chek');

function displayOptionLabel(optionNumber) {
    const labels = ['A) ', 'B) ', 'C) ', 'D) ', 'E) '];

    // Get the facultyId dynamically if required
     // Replace this with actual value if dynamic

    if (facultyId == '1' && optionNumber === 5) {
        return; // Do nothing for option 5 if facultyId is not '1'
    }

    // Get the input element based on optionNumber
    const inputElement = document.getElementById(`answer${optionNumber}`);

    // Check if the input element exists and add label if not already present
    if (inputElement && !inputElement.value.startsWith(labels[optionNumber - 1])) {
        inputElement.value = labels[optionNumber - 1] + inputElement.value;
    }
}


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
        document.getElementById("show-fields-btn").addEventListener("click", function() {
            document.getElementById("answer1").value = "A) Option (A) in the given image";
            document.getElementById("answer2").value = "B) Option (B) in the given image";
            document.getElementById("answer3").value = "C) Option (C) in the given image";
            document.getElementById("answer4").value = "D) Option (D) in the given image";
            if (facultyId !=='1') {

                document.getElementById("answer5").value = "E) Option (E) in the given image";
            }
            document.getElementById("questionInsert").value = "Please See Your Question on this url: ";

        });

        // document.getElementById('question_image_upload').addEventListener('change', function(event) {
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

        document.getElementById('question_image_upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const errorMessage = document.getElementById('error-message');
            const imagePreview = document.getElementById('image-preview');

            // Allowed file types
            const allowedExtensions = /(\.png|\.jpg|\.jpeg)$/i;

            // Check if the file type is valid
            if (file && !allowedExtensions.exec(file.name)) {
                errorMessage.textContent = 'Only accept .png, .jpg, or .jpeg format file';
                event.target.value = ''; // Clear the input
                imagePreview.style.display = 'none'; // Hide image preview
            } else {
                errorMessage.textContent = ''; // Clear the error message

                // If file is valid, show the image preview
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result; // Set the src of the image
                        imagePreview.style.display = 'block'; // Show the image preview
                    };
                    reader.readAsDataURL(file); // Read the file as a data URL
                } else {
                    imagePreview.style.display = 'none'; // Hide image preview if no file is selected
                }
            }
        });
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
