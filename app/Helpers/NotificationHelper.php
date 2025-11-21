<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Events\UserNotificationEvent;
use Illuminate\Support\Facades\Log;

class NotificationHelper
{
    public static function notification($id, $notification_id, $emp_id, $priority, $title, $msg, $auth_id)
    {
        try {
            $max = DB::table('ums_event_notification')->max('id');
            $max1 = DB::table('ums_event_notification')->max('notification_id');

            DB::table('ums_event_notification')->insert([
                'id' => $max + 1,
                'title' => $title,
                'notification_id' => $max1 + 1,
                'emp_id' => $emp_id,
                'priority' => $priority,
                'created_by' => $auth_id,
                'notification_message' => $msg,
                'created_at' => now()
            ]);

            // Trigger the event for real-time notification
            event(new UserNotificationEvent($emp_id, $msg));
        } catch (\Exception $e) {
            Log::error("Error sending notification: " . $e->getMessage());
        }
    }

    // index wise replace
    public static function cleanOption($str, $index)
    {
        // Only process the string if the index is 4 or less
        if ($index <= 4) {
            // Regular expression to remove options like "A)", "B)", etc. from the start of the string
            $str = preg_replace('/^[A-E]\)\s*/', '', $str); // This will remove "A)", "B)", "C)", "D)", or "E)" with optional spaces after them
        }
        $str = str_replace("&", "and", $str);
        $str = str_replace("%", "Percentage", $str);
        $str = trim(str_replace(["&", "%"], ["and", "Percentage"], $str));
        return trim($str); // Trim any extra spaces
    }

    // sa QB


    public static function customNcrypto($data, $secret)
    {

        $decoded = base64_decode($data, true); // true to avoid warning
        if ($decoded && strpos($decoded, '||::--IV--::||') !== false) {
            return $data;
        }



        $method = 'AES-256-CBC';
        $key = hash('sha256', $secret);
        $iv = substr(hash('sha256', 'iv_value'), 0, 16);
        $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
        return base64_encode($encrypted . '||::--IV--::||' . $iv);
    }

    
    public static function customEcrypto($encryptedData, $secret)
    {
        $method = 'AES-256-CBC';
        $key = hash('sha256', $secret);
        $parts = explode('||::--IV--::||', base64_decode($encryptedData), 2);
        if (count($parts) !== 2) return false;
        [$encrypted, $iv] = $parts;
        return openssl_decrypt($encrypted, $method, $key, 0, $iv);
    }
}
