@extends('layout.main')
@section('title', 'Create Subjective Question')
@section('style')
    <style>
        .info {
            color: blue !important;
            font-size: 12px !important;
            font-weight: bold !important;
            margin-top: 10px !important;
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
            /* margin-top: 10px; */
        }

        .image-container img {
            width: 600px !important;
            height: 300px !important;
        }

        #file-input {
            margin-bottom: 10px;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .card h4 {
            color: #00c282;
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
    @php
        $paper_type_array = ['Paper A', 'Paper B', 'Paper C'];

        $difficulty_index = ['Hard', 'Moderate', 'Easy'];
    @endphp
    <div class="row">
        <div class="col-lg-12 ">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">@yield('title')</h4>

                    <form class="form pt-3" method="POST" action="{{ route('fop-questions-subjective-create-post') }}"
                        onsubmit="disableButton(this)" enctype="multipart/form-data">
                        @CSRF
                        <div class="row">
                            <input type="hidden" name="by_info" value="{{ $offer_no_by_info }}">

                            <div class="col-md-12">

                                <div class="form-group">
                                    <label>Question</label>
                                    <textarea class="form-control" id="content" name="question" rows="5" style="height: 500px;"
                                        placeholder="Enter Question">{{ old('question') }}</textarea>
                                </div>
                                @if ($errors->first('question'))
                                    <div class="text-danger">
                                        {{ $errors->first('question') }}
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
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="preview-container" style="display: none; align-items: center"></div>
                            </div>
                        </div>

                        <input type="hidden" name="obe_implementation"
                            value="{{ $program_by_ob_implement_n_or_y->obe_implementation }}">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label>Difficulty Index</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="difficulty_index" required>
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

                            @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N' && count($get_topics_with_offer_no_course) > 0)
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>Topic</label>
                                        <div class="input-group mb-3">
                                            <select class="form-control custom-select select2" name="topic_name" required>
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

                                @if ($errors->first('topic_name'))
                                    <div class="text-danger">
                                        @if ($errors->first('topic_name'))
                                            {{ 'Please Select Topic' }}
                                        @endif
                                    </div>
                                @endif

                            @endif

                            @if (true)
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

    @endsection

    @section('script')

        {{-- CKEditor CDN --}}
        <script src="https://cdn.ckeditor.com/ckeditor5/23.0.0/classic/ckeditor.js"></script>

        <script>
            ClassicEditor
                .create(document.querySelector('#content'), {

                    removePlugins: ['Image', 'ImageToolbar', 'ImageCaption', 'ImageStyle', 'ImageResize', 'ImageUpload',
                        'MediaEmbed'
                    ]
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

            function getModules(e) {
                modules.innerHTML = '';
                subjects.innerHTML = '';
                let module;
                fetch('{{ route('getModules') }}', {
                        method: 'post',
                        body: JSON.stringify({
                            program_id: e
                        }),
                        headers: {
                            'Content-Type': 'application/json',
                            "X-CSRF-Token": csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        module = data
                        if (data.length === 0) {
                            let defaultOptionModule = document.createElement('option');
                            defaultOptionModule.value = '';
                            defaultOptionModule.textContent = '--Select Module--';
                            modules.appendChild(defaultOptionModule);

                            let defaultOptionSubject = document.createElement('option');
                            defaultOptionSubject.value = '';
                            defaultOptionSubject.textContent = '--Select Subject--';
                            subjects.appendChild(defaultOptionSubject);
                        } else {
                            // modules.innerHTML = '';
                            // subjects.innerHTML = '';
                            let defaultOptionModule = document.createElement('option');
                            defaultOptionModule.value = '';
                            defaultOptionModule.textContent = '--Select Module--';
                            modules.appendChild(defaultOptionModule);

                            let defaultOptionSubject = document.createElement('option');
                            defaultOptionSubject.value = '';
                            defaultOptionSubject.textContent = '--Select Subject--';
                            subjects.appendChild(defaultOptionSubject);
                            module.forEach((item) => {
                                let option = document.createElement('option');

                                option.value = item.id;
                                option.textContent = item.module_name;
                                modules.appendChild(option)
                            })
                        }

                    }).then(() => {})
                    .catch(err => console.error(err));
            }

            function getSubjects(e) {
                $('#subject_id').html('');

                let subject;
                fetch('{{ route('getSubjects') }}', {
                        method: 'post',
                        body: JSON.stringify({
                            module_id: e
                        }),
                        headers: {
                            'Content-Type': 'application/json',
                            "X-CSRF-Token": csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        subject = data
                        if (data.length === 0) {
                            let defaultOption = document.createElement('option');
                            defaultOption.value = '';
                            defaultOption.textContent = '--Select Subject--';
                            modules.appendChild(defaultOption);
                        }

                    }).then(() => {

                        // function getUniqueListBy(subject, key) {
                        //     return [...new Map(subject.map(item => [item[key], item])).values()]
                        // }
                        // const unique_subjects = getUniqueListBy(subject, 'course_id')
                        // console.log(arr1);

                        subject.forEach((item) => {
                            console.log(item)

                            let option = document.createElement('option');
                            option.value = item.course_id;
                            let sub_sub_name = item.sub_subject_name != null ? item.sub_subject_name : '';
                            option.textContent = item.course_title + '--' + sub_sub_name;
                            subjects.appendChild(option)
                        })
                    })
                    .catch(err => console.error(err));
            }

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

            function subSubjects(e) {

                let sub_course_id = $('#sub_course_id');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('fetch-sub-subjects') }}",
                    data: {
                        subject_id: e
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.length > 0) {
                            sub_course_id.html('')
                            sub_course_id.attr('required', 'required')
                            sub_subject_div.css({
                                'display': 'block'
                            })
                            sub_course_id.append('<option value="" disabled selected>Select Sub Course</option>');
                            data.forEach((item, index) => {
                                sub_course_id.append('<option value="' + item.id + '">' + item
                                    .sub_subject_name + '</option>');
                            })

                        } else if (data.length <= 0) {
                            sub_course_id.html('')
                            sub_subject_div.css({
                                'display': 'none'
                            })
                            sub_course_id.removeAttr('required');
                        }
                    }
                });
            }
            getModules(document.getElementById('program_id').value);
        </script>
    @endsection
