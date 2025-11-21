<!DOCTYPE html>
<html lang="ur">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>
    <style>
        /* Add your styles here */
        /* body {
            font-family: Arial, sans-serif;

        } */

        .logo {
            position: absolute;
            margin-left: 10px;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px
        }

        .headtitle {
            font-size: 14px;

            font-weight: 700;
        }

        .subtitle {
            font-size: 11px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .question-number {
            width: 5%;
            text-align: center;
        }

        .question-text {
            width: 60%;
        }

        .marks {
            width: 10%;
            text-align: center;
        }

        .image {
            width: 25%;
            text-align: center;
        }

        img {
            max-width: 100px;
            max-height: 100px;
            display: block;
            margin: auto;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            /* justify-content: space-between;
        align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            font-size: 12px;
            margin-top: 5px;
        }

        .title-item {
            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .question-container {
            margin-bottom: 15px;
            font-size: 12px;
            line-height: 1.6;
        }

        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .question-text {
            flex: 1;
            /* Allow question text to take available space */
            word-break: break-word;
        }

        .question-marks {
            font-style: italic;
            font-weight: bold;
            text-align: right;
            min-width: 80px;
        }

        .question-image {
            display: block;
            margin-top: 5px;
            max-width: 50%;
            /* Adjust size as needed */
            max-height: 150px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            // $imageUrl = 'http://ums.hamdard.edu.pk/public/assets/images/favicon.png';
            // $imageData = file_get_contents($imageUrl);

            // $base64Image =
            //     'data:image/' . pathinfo($imageUrl, PATHINFO_EXTENSION) . ';base64,' . base64_encode($imageData);
        @endphp
        {{-- <img src="{{   $favicon }}" height="80px" width="80px" /> --}}
        @php
    $favicon = base64_encode(file_get_contents(public_path('assets/images/favicon.png')));
@endphp
<img src="data:image/png;base64,{{ $favicon }}" height="80px" width="80px">


    </div>
    <div class="title">


        <div class="title-item" style="width: 11%">
        </div>

        <div class="title-item" style="width: 27%">
            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>

                <p class="subtitle">Examination </p>
                </p>

                <p class="subtitle">{{ $offer_no_info->program_short_name ?? '' }}</p>

                <p class="subtitle">{{ $offer_no_info->faculty ?? '' }}</p>
                <p class="subtitle">{{ $offer_no_info->offer_type ?? '' }}</p>
                <div class="question-text">
                    {{-- <span class="question-number">Q {{ ++$key }}:</span> --}}
                    <p style="font-family: 'JameelNooriNastaleeq';">یہ ایک ٹیسٹ ہے</p>

                </div>

            </div>
        </div>

        <div class="title-item" style="width: 40% ; text-align:center">
            <div>
                <strong
                    class="headtitle">{{ $offer_no_info->course_code ?? '' }}{{ $offer_no_info->course_title ?? '' }}</strong>

                <br>
                <span class="subtitle">By</span>
                <br>
                <span class="headtitle">{{ $offer_no_info->teacher }} </span>
            </div>
        </div>

        <div class="title-item" style="width: 20%;text-align:right">
            <div>
                <span class="subtitle">@php
                    echo $currentDateTime = date('D d M Y (h:i A)');
                @endphp</span>
            </div>
        </div>
    </div>
    <br>

    @php
          $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_info->faculty_id)->where('status', '1')->first();
          $facultySecret = isset($secret) ? $secret->faculty_no : 100000;
    @endphp

    <div class="questions">
        @if (count($paper_questions) > 0)
            @foreach ($paper_questions as $key => $item)
                <div class="question-container">
                    <!-- Question Header -->
                    <div class="question-header">
                        <div class="question-text">
                            <span class="question-number">Q {{ ++$key }}:</span>
                            {{-- {!! $item->question_text !!} --}}
                            {!! \App\Helpers\NotificationHelper::customEcrypto($item->question_text, $secret->faculty_no) ?? '' !!}

                            {{-- {{ $item->question_text}} --}}

                        </div>
                        <div class="question-marks">
                            [Marks: {{ $item->question_marks }}]
                        </div>
                    </div>

                    <!-- Image Section -->
                    @if (!empty($item->image_name))
                        @php
                            $imagePath = public_path('qbank/fest_image_upload_subjective/' . $item->image_name);
                            if (file_exists($imagePath)) {
                                $imageData = base64_encode(file_get_contents($imagePath));
                                $src ='data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
                            } else {
                                $src = null; // Handle missing file
                            }
                        @endphp
                        @if ($src)
                            <img src="{{ $src }}" alt="Image" class="question-image">
                        @endif
                    @endif
                </div>
            @endforeach
        @else
            <p>No questions available.</p>
        @endif
    </div>

    <script type="text/php">
        if ( isset($pdf) ) {
            // OLD
            // $font = Font_Metrics::get_font("helvetica", "bold");
            // $pdf->page_text(10, 10, "{PAGE_NUM} of {PAGE_COUNT}", $font, 6, array(255,0,0));
            // v.0.7.0 and greater
            $x = 10;
            $y = 810;
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $font = $fontMetrics->get_font("helvetica");
            $size = 8;
            $color = array(0,0,0);
            $word_space = 0.0;  //  default
            $char_space = 0.0;  //  default
            $angle = 0.0;   //  default
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>

</body>

</html>
