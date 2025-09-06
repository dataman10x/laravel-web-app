<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MainMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $title;
    public $uploads;

    /**
     * Create a new message instance.
     */
    public function __construct($mailData)
    {
        $this->mailData = $mailData;
        $appName = env('APP_NAME');
        $this->title = "New Mail: $appName";
        $this->uploads = $mailData['uploads']??[];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->mailData['subject']??"Mail from User";
        
        return new Envelope(
            subject: $subject,
            // from: new Address($this->mailData['senderEmail'], $this->mailData['senderName']),
            // replyTo: [
            //           new Address($this->mailData['replyToEmail'], $this->mailData['replyToName']),
            //       ],
            cc: $this->mailData['cc'],
            bcc: $this->mailData['bcc']
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $templates = config('constants.mail_templates');
        $name = $this->mailData['template']??$templates['main'];

        return new Content(
            view: "components.mails.$name",
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return $this->uploads;
    }
}
