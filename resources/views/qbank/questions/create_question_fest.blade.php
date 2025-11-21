@extends('layout.main')
@section('title', 'Create Questions')
@section('style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --gray: #6c757d;
            --shadow-md: 0 4px 6px rgba(67,97,238,0.08), 0 1px 3px rgba(67,97,238,0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        body {
            background: #f5f7ff;
        }
        .modern-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 32px;
            transition: var(--transition);
            border: 1px solid rgba(67,97,238,0.08);
            animation: fadeIn 0.7s ease;
        }
        .modern-card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
            padding: 28px 32px 18px 32px;
            border-radius: 18px 18px 0 0;
            box-shadow: 0 2px 8px rgba(67,97,238,0.08);
        }
        .modern-card-title {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }
        .modern-card-body {
            padding: 32px;
        }
        .modern-input-group {
            margin-bottom: 28px;
            position: relative;
        }
        .modern-input-group label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.5px;
        }
        .modern-input, .modern-select, .modern-textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1.5px solid #e0e7ff;
            background: #f8faff;
            font-size: 1rem;
            color: var(--dark);
            box-shadow: 0 2px 8px rgba(67,97,238,0.03);
            transition: border 0.3s, box-shadow 0.3s;
        }
        .modern-input:focus, .modern-select:focus, .modern-textarea:focus {
            border: 1.5px solid var(--primary);
            box-shadow: 0 0 0 2px var(--primary-light);
            outline: none;
        }
        .modern-textarea {
            min-height: 120px;
            resize: vertical;
        }
        .modern-upload-area {
            border: 2px dashed var(--primary);
            border-radius: 12px;
            background: #f8faff;
            padding: 32px 20px;
            text-align: center;
            margin-bottom: 24px;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .modern-upload-area.highlight {
            border-color: var(--accent);
            box-shadow: 0 0 12px var(--accent);
        }
        .modern-upload-area input[type="file"] {
            display: none;
        }
        .modern-upload-label {
            display: inline-block;
            padding: 10px 24px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--success) 100%);
            color: #fff;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 10px;
            transition: background 0.3s;
        }
        .modern-upload-label:hover {
            background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
        }
        .modern-preview-container {
            margin-top: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .modern-preview-container img {
            max-width: 320px;
            max-height: 180px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(67,97,238,0.12);
            margin-bottom: 10px;
            transition: transform 0.4s;
        }
        .modern-preview-container img:hover {
            transform: scale(1.08) rotate(-2deg);
        }
        .modern-remove-btn {
            background: var(--danger);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.3s;
        }
        .modern-remove-btn:hover {
            background: #b71c1c;
        }
        .modern-answer-card {
            background: #f8faff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(67,97,238,0.06);
            padding: 18px 20px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: box-shadow 0.3s, transform 0.3s;
            border: 1.5px solid #e0e7ff;
        }
        .modern-answer-card:hover {
            box-shadow: 0 6px 24px rgba(67,97,238,0.13);
            transform: translateY(-2px) scale(1.01);
        }
        .modern-answer-label {
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
            border-radius: 8px;
            padding: 8px 18px;
            margin-right: 10px;
            min-width: 90px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(67,97,238,0.08);
        }
        .modern-answer-input {
            flex: 1;
            border-radius: 8px;
            border: 1.5px solid #e0e7ff;
            padding: 10px 14px;
            font-size: 1rem;
            background: #fff;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .modern-answer-input:focus {
            border: 1.5px solid var(--primary);
            box-shadow: 0 0 0 2px var(--primary-light);
            outline: none;
        }
        .modern-radio {
            margin-left: 18px;
            accent-color: var(--primary);
            width: 22px;
            height: 22px;
            transition: box-shadow 0.3s;
        }
        .modern-btn {
            background: linear-gradient(90deg, var(--primary) 0%, var(--success) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px 38px;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(67,97,238,0.13);
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }
        .modern-btn:hover {
            background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .select2-container--default .select2-selection--single {
            background: #f8faff;
            border: 1.5px solid #e0e7ff;
            border-radius: 10px;
            height: 48px;
            display: flex;
            align-items: center;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .select2-container--default .select2-selection--single:focus,
        .select2-container--default .select2-selection--single.select2-selection--focus {
            border: 1.5px solid var(--primary);
            box-shadow: 0 0 0 2px var(--primary-light);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--dark);
            line-height: 48px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px;
        }
        .modern-info {
            color: var(--primary);
            font-size: 1rem;
            font-weight: 600;
            margin-top: 10px;
            margin-bottom: 35px;
        }
        .modern-error {
            color: var(--danger);
            font-size: 1rem;
            font-weight: 600;
            margin-top: 10px;
        }
        @media (max-width: 768px) {
            .modern-card-body {
                padding: 18px;
            }
            .modern-card-header {
                padding: 18px 18px 10px 18px;
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
@endsection
@section('main')
<div class="container-fluid py-4">
    <div class="modern-card" data-aos="fade-up">
        <div class="modern-card-header">
            <h2 class="modern-card-title">@yield('title')</h2>
        </div>
        <div class="modern-card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form class="form" method="POST" action="{{ route('fest-questions-create-post') }}" onsubmit="disableButton(this)" enctype="multipart/form-data">
                @CSRF
                <input type="hidden" name="by_info" value="{{ $offer_no_by_info }}">
                <div class="modern-input-group" data-aos="fade-right">
                    <label for="questionInsert">Question</label>
                    <textarea class="modern-textarea" id="questionInsert" name="question" rows="5" placeholder="Enter Question" onkeydown="disableEnter(event);" onpaste="removeLineBreaksOnPaste(event);" onkeyup="checkWordlength(this);">{{ old('question') }}</textarea>
                    @if ($errors->first('question'))
                        <div class="modern-error">{{ $errors->first('question') }}</div>
                    @endif
                </div>
                <div class="modern-upload-area" id="drop-area" data-aos="fade-left">
                    <label class="modern-upload-label" for="file-input">Drag & Drop or Click to Select Image</label>
                    <input onchange="previewFiles(this.files)" type="file" name="file" id="file-input" accept=".png, .jpg, .jpeg">
                    <input type="text" id="paste-input" placeholder="Paste image here (Ctrl+V)" class="modern-input mt-2" />
                    <p class="error modern-error"></p>
                    <div class="modern-preview-container preview-container" style="display: none;"></div>
                </div>
                <div class="modern-info" >
                    <b>Answer Format:</b> Write your answer in the following format: <br>
                    <span style="font-size: 0.95rem;">A) your option B) your option C) your option D) your option E) your option</span><br>
                    <b>Selecting the Correct Option:</b> Click the radio button next to the correct answer.
                </div>
                <div class="modern-input-group" >
                    <a href="JavaScript:void(0)" id="show-fields-btn" class="modern-btn" style="padding: 8px 22px; font-size: 1rem; margin-bottom: 10px;">Insert Default Options</a>
                </div>
                <div class="row ans-sec" >
                    <div class="col-md-6">
                        <div class="modern-answer-card">
                            <span class="modern-answer-label" style="background: linear-gradient(90deg,#9400ff,#4361ee);">Answer 1</span>
                            <input class="modern-answer-input" id="answer1" type="text" name="opt1" value="{{ old('opt1') }}" onclick="displayOptionLabel(1)" />
                            <input type="radio" value="1" id="1" name="opt_status" class="modern-radio" />
                        </div>
                        @if ($errors->has('opt1'))<div class="modern-error">{{ $errors->first('opt1') }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="modern-answer-card">
                            <span class="modern-answer-label" style="background: linear-gradient(90deg,#1e78f5,#4361ee);">Answer 2</span>
                            <input class="modern-answer-input" id="answer2" type="text" name="opt2" value="{{ old('opt2') }}" onclick="displayOptionLabel(2)" />
                            <input type="radio" value="2" id="2" name="opt_status" class="modern-radio" />
                        </div>
                        @if ($errors->has('opt2'))<div class="modern-error">{{ $errors->first('opt2') }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="modern-answer-card">
                            <span class="modern-answer-label" style="background: linear-gradient(90deg,#00c282,#4361ee);">Answer 3</span>
                            <input class="modern-answer-input" id="answer3" type="text" name="opt3" value="{{ old('opt3') }}" onclick="displayOptionLabel(3)" />
                            <input type="radio" value="3" id="3" name="opt_status" class="modern-radio" />
                        </div>
                        @if ($errors->has('opt3'))<div class="modern-error">{{ $errors->first('opt3') }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="modern-answer-card">
                            <span class="modern-answer-label" style="background: linear-gradient(90deg,#ff0000,#4361ee);">Answer 4</span>
                            <input class="modern-answer-input" id="answer4" type="text" name="opt4" value="{{ old('opt4') }}" onclick="displayOptionLabel(4)" />
                            <input type="radio" value="4" id="4" name="opt_status" class="modern-radio" />
                        </div>
                        @if ($errors->has('opt4'))<div class="modern-error">{{ $errors->first('opt4') }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="modern-answer-card">
                            <span class="modern-answer-label" style="background: linear-gradient(90deg,#678a02,#4361ee);">Answer 5</span>
                            <input class="modern-answer-input" id="answer5" type="text" name="opt5" value="{{ old('opt5') }}" onclick="displayOptionLabel(5)" />
                            <input type="radio" value="5" id="5" name="opt_status" class="modern-radio" />
                        </div>
                        @if ($errors->has('opt5'))<div class="modern-error">{{ $errors->first('opt5') }}</div>@endif
                    </div>
                    @if ($errors->has('opt_status'))<div class="modern-error col-12">Please select any one correct option</div>@endif
                </div>
                <div class="row" >
                    @php $offer_no_info = json_decode(base64_decode($offer_no_by_info)); @endphp
                    @if ($offer_no_info->program_id == '15')
                    @else
                        <div class="col-md-4 modern-input-group">
                            <label>Mid/Final Term</label>
                            <select class="modern-select select2" name="term_type" required>
                                <option selected disabled value="">Select Mid Or Final</option>
                                <option value="mid_Term">MID TERM</option>
                                <option value="final_term">FINAL TERM</option>
                            </select>
                            @if ($errors->first('term_type'))<div class="modern-error">{{ $errors->first('term_type') }}</div>@endif
                        </div>
                    @endif
                    <div class="col-md-4 modern-input-group">
                        <label>Difficulty Index</label>
                        <select class="modern-select select2" name="difficulty_index" required>
                            <option selected disabled value="">Select Difficulty Index</option>
                            <option value="Easy">Easy</option>
                            <option value="Hard">Hard</option>
                            <option value="Moderate">Moderate</option>
                        </select>
                        @if ($errors->first('difficulty_index'))<div class="modern-error">{{ $errors->first('difficulty_index') }}</div>@endif
                    </div>
                    @if ($offer_no_info->program_id == '15')
                        <div class="col-md-4 modern-input-group">
                            <label>Cognitive Level</label>
                            <select class="modern-select select2" name="coginitive_level" required>
                                <option selected disabled value="">Select Cognitive Level</option>
                                @foreach ($coginitive_level as $level)
                                    <option value="{{ $level }}">{{ $level }}</option>
                                @endforeach
                            </select>
                            @if ($errors->first('coginitive_level'))<div class="modern-error">{{ $errors->first('coginitive_level') }}</div>@endif
                        </div>
                        <div class="col-md-4 modern-input-group">
                            <label>Importance</label>
                            <select class="modern-select select2" name="importance" required>
                                <option selected disabled value="">Select Importance</option>
                                @foreach ($importance as $level)
                                    <option value="{{ $level }}">{{ $level }}</option>
                                @endforeach
                            </select>
                            @if ($errors->first('importance'))<div class="modern-error">{{ $errors->first('importance') }}</div>@endif
                        </div>
                        <div class="col-md-4 modern-input-group">
                            <label for="answer">Book Reference</label>
                            <input required class="modern-input" type="text" step="any" name="book_reference" value="{{ old('book_reference') }}" placeholder="Enter Book Reference" />
                        </div>
                    @endif
                    @if ($program_by_ob_implement_n_or_y->obe_implementation == 'Y')
                        <div class="col-md-4 modern-input-group">
                            <label>CLO</label>
                            @if (count($get_clo_plo_by_offer) > 0)
                                <select class="modern-select select2" name="Q_CLO_COLUMN" required>
                                    <option selected disabled value="">Select CLO</option>
                                    @foreach ($get_clo_plo_by_offer as $item)
                                        @php
                                            $poFields = [];
                                            for ($i = 1; $i <= 15; $i++) {
                                                $poField = 'po' . $i . 'domainid';
                                                if ($item->$poField !== null) {
                                                    $poFields[] = $item->$poField;
                                                }
                                            }
                                            $poFieldString = implode(', ', $poFields);
                                        @endphp
                                        @if (!empty($poFieldString))
                                            <option value="{{ $item->co_id }}|{{ $poFieldString }}">{{ $item->co_id }} - {{ $poFieldString }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @if ($errors->first('Q_CLO_COLUMN'))<div class="modern-error">Please Select CLO</div>@endif
                            @else
                                <div class="modern-error">CLO is not mapping</div>
                            @endif
                        </div>
                    @endif
                    @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N' && count($get_topics_with_offer_no_course) > 0)
                        <div class="col-md-4 modern-input-group">
                            <label>Topic</label>
                            <select class="modern-select select2" name="topic_name" required>
                                <option selected disabled value="">Select Topic</option>
                                @foreach ($get_topics_with_offer_no_course as $item)
                                    <option value="{{ $item->topic_id }}">Course Code: {{ $item->topic_course_code }} -- Course Title: {{ $item->course_title }} -- Topic: {{ $item->topic_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->first('topic_name'))<div class="modern-error">Please Select Topic</div>@endif
                        </div>
                    @endif
                    @if ($offer_no_info->faculty_id == '4' || $offer_no_info->program_id == '15')
                    @else
                        <div class="col-md-4 modern-input-group">
                            <label for="answer">Question Marks</label>
                            <input required class="modern-input" type="number" step="any" name="q_marks" value="{{ old('q_marks') }}" placeholder="Enter Question Marks" />
                        </div>
                    @endif
                </div>
                <div class="modern-input-group">
                    @if ($program_by_ob_implement_n_or_y->obe_implementation == 'N')
                        <button id="addQuestionButton" type="submit" class="modern-btn">Submit</button>
                    @elseif ($program_by_ob_implement_n_or_y->obe_implementation == 'Y' && count($get_clo_plo_by_offer) > 0)
                        <button id="addQuestionButton" type="submit" class="modern-btn">Submit</button>
                    @else
                        <div class="modern-error">CLO is not mapped. Please map it first, then the save button will appear.</div>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
        });
    </script>
    <script>
        function disableEnter(e) {
            if (e.key === "Enter") {
                e.preventDefault();
            }
        }
        function removeLineBreaksOnPaste(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text').replace(/[\r\n]+/g, ' ');
            const textarea = e.target;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const original = textarea.value;
            textarea.value = original.substring(0, start) + text + original.substring(end);
            const cursor = start + text.length;
            textarea.setSelectionRange(cursor, cursor);
        }
        tinymce.init({
            plugins: 'mathjax code image link lists',
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | numlist bullist | mathjax | code',
            mathjax: { lib: 'https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js' },
            height: 500
        });
        const facultyId = "{!! $offer_no_info->faculty_id !!}";
        function displayOptionLabel(optionNumber) {
            const labels = ['A) ', 'B) ', 'C) ', 'D) ', 'E) '];
            if (facultyId == '1' && optionNumber === 5) { return; }
            const inputElement = document.getElementById(`answer${optionNumber}`);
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
        let selectedImage = null;
        function previewFiles(files) {
            error.style.display = "none";
            if (files.length > 0) {
                let file = files[0];
                if (!allowedImageTypes.includes(file.type)) {
                    error.style.display = "block";
                    error.innerHTML = "Only .jpg, .png, .jpeg files are allowed";
                    error.style.color = "red";
                    setTimeout(() => { error.style.display = "none"; }, 5000);
                    return false;
                }
                let reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function() {
                    selectedImage = this.result;
                    previewContainer.innerHTML = '';
                    previewContainer.style.display = 'flex';
                    let image = new Image();
                    image.src = this.result;
                    image.style.maxWidth = '320px';
                    image.style.maxHeight = '180px';
                    let imageContainer = document.createElement("div");
                    imageContainer.setAttribute('class', 'image-container');
                    imageContainer.appendChild(image);
                    previewContainer.appendChild(imageContainer);
                    let imageName = document.createElement("p");
                    imageName.setAttribute('class', 'modern-info');
                    imageName.innerHTML = file.name;
                    imageContainer.appendChild(imageName);
                    fileInput.files = files;
                    let removeButton = document.createElement("button");
                    removeButton.setAttribute('class', 'modern-remove-btn');
                    removeButton.setAttribute('type', 'button');
                    removeButton.onclick = removeImage;
                    removeButton.innerText = "Remove image";
                    imageContainer.appendChild(removeButton);
                }
            }
        }
        dropArea.addEventListener('dragenter', ev => { dropArea.classList.add("highlight"); ev.preventDefault(); });
        dropArea.addEventListener('dragover', ev => { dropArea.classList.add("highlight"); ev.preventDefault(); });
        dropArea.addEventListener('dragleave', ev => { dropArea.classList.remove("highlight"); ev.preventDefault(); });
        dropArea.addEventListener('drop', ev => {
            dropArea.classList.remove("highlight");
            ev.preventDefault();
            if (ev.dataTransfer.files) {
                let transferredFiles = ev.dataTransfer.files;
                previewFiles(transferredFiles);
            }
        });
        pasteInput.addEventListener('paste', (ev) => {
            let pastedFiles = ev.clipboardData.files;
            if (pastedFiles.length > 0) {
                previewFiles(pastedFiles);
            } else {
                let items = ev.clipboardData.items;
                for (let item of items) {
                    if (item.kind === 'file' && allowedImageTypes.includes(item.getAsFile().type)) {
                        let file = item.getAsFile();
                        previewFiles([file]);
                        break;
                    }
                }
            }
        });
        function removeImage() {
            previewContainer.innerHTML = '';
            selectedImage = null;
            fileInput.value = '';
            fileInput.files = null;
        }
        function getSelectedImage() { return selectedImage; }
    </script>
    <script>
        document.getElementById("show-fields-btn").addEventListener("click", function() {
            document.getElementById("answer1").value = "A) Option (A) in the given image";
            document.getElementById("answer2").value = "B) Option (B) in the given image";
            document.getElementById("answer3").value = "C) Option (C) in the given image";
            document.getElementById("answer4").value = "D) Option (D) in the given image";
            if (facultyId !== '1') {
                document.getElementById("answer5").value = "E) Option (E) in the given image";
            }
            document.getElementById("questionInsert").value = "Please See Your Question on this url: ";
        });
    </script>
    <script>
        function disableButton(form) {
            var submitButton = document.getElementById('addQuestionButton');
            submitButton.disabled = true;
            setTimeout(() => { submitButton.disabled = false; }, 5000);
        }
        function checkWordlength(el) {
            let str = $(el).val();
            let w_count = str.match(/(\w+)/g).length;
            $('#wordcount').html('Word Count ' + w_count);
            if (w_count >= 100) {
                alert('Words count can not be greater than 100');
            }
        }
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        let sub_subject_div = $('#sub_subject_div');
        sub_subject_div.css({ 'display': 'none' });
        getModules(document.getElementById('program_id').value);
    </script>
@endsection
