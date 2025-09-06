<?php

namespace App\Livewire\Partials;

use App\Mail\MainMail;
use App\Models\NewsletterLogs;
use App\Models\NewsletterMessages;
use App\Models\NewsletterSubscribers;
use App\Models\SettingsSocials;
use App\Models\User;
use App\Traits\SmartNotify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class SendScheduleNewsletters extends Component
{
    use SmartNotify;

    public function render()
    {
        return <<<'HTML'
        <div>
            {{-- The whole world belongs to you. --}}
        </div>
        HTML;
    }
    
    public function sendMessage()
    {
        $reports = [];
        $types = config('constants.notice_types');
        $keys = config('constants.settings_socials_keys');
        $boolKeys = config('constants.boolean_enum_type_1');

        try {
            $newsletters = NewsletterMessages::where('schedule_at', '<=', now())->get();
            $emails = NewsletterSubscribers::pluck('id');

            $dbEmail = SettingsSocials::where('id', $keys['contact_form_email'])->where('status', $boolKeys[0])->first();
            $senderEmail = $dbEmail->url??env('APP_EMAIL');
            $senderName = env('APP_NAME');

            $emailCount = count($emails??[]);
            if(count($newsletters??[]) > 0 && $emailCount > 0) {
                $newsletterCount = 0;
                $attachmentCount = 0;
                $receiverEmail = $emails;
                $bccEmails = [];

                if($emailCount > 1) {
                    $receiverEmail = env('NO_REPLY_EMAIL');
                    $bccEmails = $emails;
                }


                foreach ($newsletters as $item) {
                    $message = nl2br($item->message);
                    $subject = $item->subject;
                    $getUploads = $this->getUploads($item->files);
                    $uploads = [];
                    if(count($getUploads??[]) > 0) {
                        foreach ($getUploads as $upload) {
                            $getPath = public_path("storage/$upload");
                            array_push($uploads, $getPath);
                        }
                    }

                    $mailData = [
                        'title' => 'Newsletter',
                        'subject' => $subject,
                        'senderName' => $senderName,
                        'senderEmail' => $senderEmail,
                        'replyToName' => $senderName,
                        'replyToEmail' => $senderEmail,
                        'cc' => [],
                        'bcc' => $bccEmails,
                        'message' => $message,
                        'uploads' => $uploads,
                        'template' => config('constants.mail_templates.newsletter')
                    ];
                    
                    try {
                        Mail::to($receiverEmail)->send(new MainMail($mailData));
                        $this->saveLog($item->id, $emails);

                        $newsletterCount++;
                        $attachmentCount = $attachmentCount + count($uploads);
                    } catch (\Throwable $th) {
                        //throw $th;
                    }
                }

                if($newsletterCount > 0) {
                    $newsletterStr = $newsletterCount > 1?'Newsletters were':'Newsletter was';
                    $emailStr = $emailCount > 1?'emails':'email';
                    $attachmentStr = $attachmentCount > 1?'attachments':'attachment';
                    $res = "Scheduled $newsletterCount $newsletterStr successfully sent to $emailCount $emailStr, with $attachmentCount $attachmentStr.";
                    array_push($reports, $res);
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
            $res = "Something went wrong. Your Newsletter could not be sent.";
            array_push($reports, $res);
        }

        return $reports;
    }

    protected function getUploads($files = [])
    {
        $res = [];
        foreach ($files as $file) {
            $path = public_path($file);
            array_push($res, $file);
        }

        return $res;
    }

    protected function saveLog($id, $emails)
    {
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor']
        ];

        $me = Auth::user();

        try {
            $newsletter = NewsletterMessages::find($id);
            if($me->hasAnyRole($adminRoles)) {
                $save = new NewsletterLogs;
                $save->message_id = $id;
                $save->emails = $emails;
                $save->user_id = $me->id;
                if($save->save()) {
                    $newsletter = NewsletterMessages::find($id);
                    $data = [
                        'schedule_at' => null
                    ];
                    $newsletter->update($data);
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
