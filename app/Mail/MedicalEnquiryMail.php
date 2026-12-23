<?php

namespace App\Mail;

use App\Models\Enquiries;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedicalEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Enquiries  $enquiry
     * @return void
     */
    public function __construct(Enquiries $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $fullName = trim($this->enquiry->fname . ' ' . $this->enquiry->lname);

        $mail = $this->subject('New Medical Enquiry - ' . $fullName)
            ->view('emails.medical_enquiry');

        if (!empty($this->enquiry->email) && filter_var($this->enquiry->email, FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($this->enquiry->email, $fullName);
        }

        return $mail;
    }
}
