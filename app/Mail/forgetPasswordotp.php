<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgetPasswordotp extends Mailable
{
    use Queueable, SerializesModels;

    public $useremail;
    public $otp;
    public $id;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($useremail,$otp,$id)
    {
        $this->useremail=$useremail;
        $this->otp=$otp;
        $this->id=$id;
    }

    public function build()
    {
        return $this->view('admin.forgetPasswordotp')
        ->with([
            'useremail',$this->useremail,
            'otp' => $this->otp,
            'id' => $this->id
        ]);
    }
}