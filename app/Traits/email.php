<?php
namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

trait EmailTrait
{
    /**
     * Send an email.
     *
     * @param string $to
     * @param string $title
     * @param string $content
     * @param int $emp_id
     * @return void
     */
    public function sendEmail($to, $title, $content, $emp_id)
    {
        $data = [
            'title' => $title,
            'content' => $content,
            'emp_id' => $emp_id
        ];



        Mail::send('emails.template', $data, function ($message) use ($to, $title) {
            $message->to($to)
                ->subject($title);
        });
    }


    public function sendNotification($emp_id, $body)
    {
        $employee = DB::table('employees')->where('emp_id', $emp_id)->first();

        if ($employee && $employee->official_email) {
            Mail::send('emails.notification', [
                'employeeName' => $employee->emp_name,
                'body' => $body
            ], function ($message) use ($employee) {
                $message->to($employee->official_email)
                    ->subject('UMS ACTION NOTIFICATION');
            });
        }
    }
}

