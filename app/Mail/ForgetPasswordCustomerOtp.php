<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgetPasswordCustomerOtp extends Mailable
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
    public function __construct($useremail, $otp, $id)
    {
        $this->useremail = $useremail;
        $this->otp = $otp;
        $this->id = $id;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Password Reset OTP')
                    ->view('emails.forgetPasswordOtp')
                    ->with([
                        'useremail' => $this->useremail,
                        'otp' => $this->otp,
                        'id' => $this->id
                    ]);
    }
}
