<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContractExpiry extends Mailable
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
        return $this->from('info@hamdard.edu.pk', 'Contract Expiry Alert')
            ->view('email.contract_expire')->with([
                'empList' => $this->empList,
            ]);
    }
}
