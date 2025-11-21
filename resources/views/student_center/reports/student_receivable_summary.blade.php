<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Receivable Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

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
            font-size: 18px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 14px;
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

        .table-container {
            width: 100%;
        }

        .table-container th {
            border: 2px solid black;
            background-color: #00c285;
            color: #fff;
            padding: 1px;
            font-size: 14px;
            font-weight: 700;
            text-align: center
        }

        .table-container td {
            border: 1px solid black;
            padding: 1px;
            font-size: 12px;
            text-align: center;
            white-space: nowrap;
        }

        .table-container tfoot th {
            border: 2px solid black;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            margin-left: 20px;
            margin-right: 20px;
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
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/logo-top.png';
            }
        @endphp
        <img src="{{ $userutl }}" height="85px" width="85px" />
    </div>

    <div class="title">
        <div class="title-item" style="width: 14%">
        </div>

        <div class="title-item" style="width: 50%">
            @php
                $faculties = DB::table('faculties')->where('faculty_id', $v_faculty_id)->first();
                $projects = DB::table('projects')->where('project_id', $v_project_id)->first();
            @endphp
            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>
                <p class="subtitle">{{ $projects->project ?? '' }}</p>
                <p class="subtitle">{{ $faculties->faculty ?? '' }}</p>
            </div>
        </div>

        {{-- <div class="title-item" style="width: 40% ; text-align:center">
            <div>
                <strong class="headtitle">12312312</strong>
                <br>
                <span class="subtitle">By</span>
                <br>
                <span class="headtitle">{{ auth()->user()->emp_name }}</span>
            </div>
        </div> --}}

        <div class="title-item" style="width: 48%;text-align:right">
            <div>
                <span class="subtitle">
                    {{-- @php
                        echo $currentDateTime = date('D d M Y (h:i A)');
                    @endphp --}}
                </span>
                <br>
                <span class="subtitle">From Date: {{ date('d-M-y', strtotime($v_from_date)) }}</span>
                <br>
                <span class="subtitle">To Date: {{ date('d-M-y', strtotime($v_to_date)) }}</span>
                <br>
                <span class="subtitle">From The Desk Of: {{ auth()->user()->emp_name }}</span>
            </div>
        </div>
    </div>
    <br>

    @php
        $count = 1;
    @endphp

    {{-- <span style="margin-top:10px;margin-bottom:30px; text-align:center !important" class="headtitle">
        @if ($hostel_id == 1)
            Boys Hostel
        @else
            Girls Hostel
        @endif
    </span> --}}

    {{-- <span style="margin-top:10px; ttext-align:center !important" class="headtitle">
        Student Attendance Percentage ( 1122 )
    </span> --}}

    <table class="table-container">
        <tbody>
            <?php
            $previousClassCode = null;
            $sno = 0;
            $classPreviousTotal = 0;
            $classAppliedTotal = 0;
            $classReceivedTotal = 0;
            $classBalanceTotal = 0;
            
            // Grand total variables
            $grandPreviousTotal = 0;
            $grandAppliedTotal = 0;
            $grandReceivedTotal = 0;
            $grandBalanceTotal = 0;
            $overAllStudents = 0;
            
            foreach ($results as $key => $row) {
                $overAllStudents = ++$key;
                $grandPreviousTotal += $row->previous;
                $grandAppliedTotal += $row->applied;
                $grandReceivedTotal += $row->received;
                $grandBalanceTotal += $row->balance;
                // If class_code changes, print the total row for the previous class
                if ($previousClassCode !== null && $previousClassCode != $row->class_code) {
                    echo "<tr style='font-weight: bold; background-color: #d9edf7;'>
                                                                                                                                                            <td colspan='5' align='right'>Total for Class Code: " .
                        htmlspecialchars($previousClassCode) .
                        "</td>
                                                                                                                                                            <td>" .
                        number_format($classPreviousTotal) .
                        "</td>
                                                                                                                                                            <td>" .
                        number_format($classAppliedTotal) .
                        "</td>
                                                                                                                                                            <td>" .
                        number_format($classReceivedTotal) .
                        "</td>
                                                                                                                                                            <td>" .
                        number_format($classBalanceTotal) .
                        "</td>
                                                                                                                                                          </tr>";
            
                    // Reset totals for new class
                    $classPreviousTotal = 0;
                    $classAppliedTotal = 0;
                    $classReceivedTotal = 0;
                    $classBalanceTotal = 0;
                    $sno = 0;
                }
            
                // Check if CLASS_CODE is unique to create a header for each class
                if ($previousClassCode != $row->class_code) {
                    echo "<tr>
                                                                                                                                                    <td colspan='9' style='color:#fff;background-color:#03a9f3;font-weight:600;font-size:16px !important;padding:5px;margin-top:5px; text-align:center;'>
                                                                                                                                                        Class Code: " .
                        htmlspecialchars($row->class_code) .
                        "
                                                                                                                                                    </td>
                                                                                                                                                  </tr>";
            
                    // Print table header for this class
                    echo "<tr style='background-color: #f5f5f5; font-weight: bold;'>
                                                                                                                                                    <th>#</th>
                                                                                                                                                    <th>STUDENT ID</th>
                                                                                                                                                    <th>STUDENT NAME</th>
                                                                                                                                                    <th>PROJECT</th>
                                                                                                                                                    <th>FACULTY</th>
                                                                                                                                                    <th>PREVIOUS</th>
                                                                                                                                                    <th>APPLIED</th>
                                                                                                                                                    <th>RECEIVED</th>
                                                                                                                                                    <th>BALANCE</th>
                                                                                                                                                  </tr>";
            
                    $previousClassCode = $row->class_code;
                }
            
                // Increment serial number
                $sno++;
            
                // Add row values to class totals
                $classPreviousTotal += $row->previous;
                $classAppliedTotal += $row->applied;
                $classReceivedTotal += $row->received;
                $classBalanceTotal += $row->balance;
            
                echo '<tr>';
                echo '<td>' . htmlspecialchars($sno) . '</td>';
                echo '<td>' . htmlspecialchars($row->student_id) . '</td>';
                echo '<td>' . htmlspecialchars($row->student_name) . '</td>';
                echo '<td>' . htmlspecialchars($row->project) . '</td>';
                echo '<td>' . htmlspecialchars($row->faculty) . '</td>';
                echo '<td>' . number_format($row->previous) . '</td>';
                echo '<td>' . number_format($row->applied) . '</td>';
                echo '<td>' . number_format($row->received) . '</td>';
                echo '<td>' . number_format($row->balance) . '</td>';
                echo '</tr>';
            }
            
            // Print total for the last class
            if ($previousClassCode !== null) {
                echo "<tr style='font-weight: bold; background-color: #d9edf7;'>
                                                                                                                                                        <td colspan='5' align='right'>Total For Class Code: " .
                    htmlspecialchars($previousClassCode) .
                    "</td>
                                                                                                                                                        <td>" .
                    number_format($classPreviousTotal) .
                    "</td>
                                                                                                                                                        <td>" .
                    number_format($classAppliedTotal) .
                    "</td>
                                                                                                                                                        <td>" .
                    number_format($classReceivedTotal) .
                    "</td>
                                                                                                                                                        <td>" .
                    number_format($classBalanceTotal) .
                    "</td>
                                                                                                                                                      </tr>";
            }
            
            // // Print grand total for all class codes
            
            echo "<tr style='font-weight: bold; background-color: #ffeb3b;'>
                                                                                    <td>" .
                'Total Students' .
                "</td>.
                                                                                    <td>" .
                $overAllStudents .
                "</td>.
                                                                                    <td colspan='3' align='right'>Grand Total For All Total Class Code</td>
                                                                                    
                                                                                    <td>" .
                number_format($grandPreviousTotal) .
                "</td>
                                                                                    <td>" .
                number_format($grandAppliedTotal) .
                "</td>
                                                                                    <td>" .
                number_format($grandReceivedTotal) .
                "</td>
                                                                                    <td>" .
                number_format($grandBalanceTotal) .
                "</td>
                                                                                </tr>";
            ?>
        </tbody>
    </table>

</body>

</html>
