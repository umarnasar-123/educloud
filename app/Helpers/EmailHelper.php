<?php

namespace App\Helpers;

use App\Models\Employee;
use DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EmailHelper
{
    public static function sendCsEmail( $preparerEmpId, $csNo,$step)
    {
        try {
            $signingAssignments = DB::table('signing_assign')
            ->join('signing','signing.id','=','signing_assign.signing_id')
            ->where('signing.step',$step)
            ->where('signing.form_type','cs')
            ->pluck('signing_assign.emp_id')
            ->first();
            $employee = Employee::find($signingAssignments);
            $preparedEmployee = Employee::find($preparerEmpId);


            if ($employee && $preparedEmployee) {
                $recipientEmail = $employee->official_email ?? $employee->personal_email;

                if ($recipientEmail) {
                    $emailData = [
                        'cs_no' => $csNo,
                        'recipient_name' => $employee->emp_name,
                        'preparer_name' => $preparedEmployee->emp_name,
                        'preparer_id' => $preparedEmployee->emp_id
                    ];

                    Mail::send('accounts.finance.purchase_management_system.emails.cs_email', $emailData, function ($message) use ($recipientEmail, $csNo) {
                        $message->to($recipientEmail)
                                ->subject("Action Required: Comparative Statement No: {$csNo}")
                                ->from('ums@hamdard.edu.pk', 'Purchase Management System');
                    });

                    Log::info("Email sent to {$recipientEmail} for CS No: {$csNo}");
                } else {
                    Log::warning("No valid email found for Employee ID: {$signingAssignments}");
                }
            } else {
                Log::warning("Employee with ID {$signingAssignments} or preparer not found.");
            }
        } catch (\Exception $e) {
            Log::error("Error sending CS email: " . $e->getMessage());
        }
    }


        /**
         * Check karega ki current time exam start time se ek ghante pehle ho.
         *
         * @param string $examTime
         * @return bool
         */
        public static function shouldShowButton($examTime)
        {
            // Time range ko split karo
            if (strpos($examTime, '-') !== false) {
                list($startTime, $endTime) = explode('-', $examTime);
            } else {
                list($startTime, $endTime) = explode(' ', $examTime);
            }

            // Parsing start time with AM/PM
            try {
                $startTime = trim($startTime);
                $startTime = Carbon::parse($startTime); // This automatically detects AM/PM and converts to 24-hour format
            } catch (\Exception $e) {
                return false; // If parsing fails, return false
            }

            // Define the range from 6 AM to 11 PM
            $startOfDay = Carbon::createFromFormat('H:i', '06:00'); // 6:00 AM
            $endOfDay = Carbon::createFromFormat('H:i', '23:00'); // 11:00 PM

            // Check if start time is between 6 AM and 11 PM
            if ($startTime->between($startOfDay, $endOfDay)) {
                // If time is within range, keep it as is
                $startTimeFormatted = $startTime->format('H:i'); // 24-hour format
            } else {
                // If time is before 6 AM, set it to 6 AM
                if ($startTime->lt($startOfDay)) {
                    $startTime = $startOfDay;
                }
                // If time is after 11 PM, set it to 11 PM
                if ($startTime->gt($endOfDay)) {
                    $startTime = $endOfDay;
                }
                // Now convert the adjusted start time to 24-hour format
                $startTimeFormatted = $startTime->format('H:i');
            }

            // Current time ko fetch karo aur 24-hour format mein convert karo
            $currentTime = Carbon::now()->format('H:i'); // 24-hour format

            // Debug: Output current time and start time
            // dd($currentTime, $startTimeFormatted);

            // Start time se ek ghanta pehle ka time calculate karo
            $oneHourBefore = $startTime->copy()->subHour(); // 24-hour format as Carbon instance

            // Now add one hour to $oneHourBefore
            $oneHourAfter = $oneHourBefore->copy()->addHour(); // This will add 1 hour to the $oneHourBefore value

            // Format them into 'H:i' for easy comparison
            $oneHourBeforeFormatted = $oneHourBefore->format('H:i');
            $oneHourAfterFormatted = $oneHourAfter->format('H:i');

            // Debug: Output one hour before and after times
            // dd($currentTime >= $oneHourBeforeFormatted , $currentTime <= $oneHourAfterFormatted);

            // Agar current time one hour before ya usse pehle ho, to button show karna hai
            // Aur agar current time ek ghanta baad ke andar ho, to button show karna hai
            if ($currentTime >= $oneHourBeforeFormatted && $currentTime <= $oneHourAfterFormatted) {
                return true;  // Button dikhao
            }

            return false;  // Button na dikhao
        }















//    // app/helpers.php
//    function getRandomEmailAccount()
//    {
//        $emailAccounts = [
//            [
//                'username' => 'ums_otp1@hamdard.edu.pk',
//
//            ],
//            [
//                'username' => 'ums_otp2@hamdard.edu.pk',
//
//            ],
//            [
//                'username' => 'ums_otp3@hamdard.edu.pk',
//
//            ],
//        ];
//
//        return $emailAccounts[array_rand($emailAccounts)];
//    }

}
