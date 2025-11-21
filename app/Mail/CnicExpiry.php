<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CnicExpiry extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $empList;

    public function __construct($empList)
    {
        $this->empList = $empList;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //return $this->view('email.cnic_expire');
        return $this->from('info@hamdard.edu.pk', 'CNIC Expiry Alert')
            ->view('email.cnic_expire')->with([
                'empList' => $this->empList,
            ]);
    }
}
