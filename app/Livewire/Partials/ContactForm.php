<?php

namespace App\Livewire\Partials;

use App\Mail\MainMail;
use App\Models\ContactForm as ModelsContactForm;
use App\Models\SettingsApp;
use App\Models\SettingsSocials;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContactForm extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $user;
    public $title;
    public $message;
    public $uploads;
    public $dbMedia;
    public $dbMediaOrig;
    public $error;
    public $success;
    public $loading;
    public $random;

    public function mount()
    {
        $this->user = Auth::user()??null;
        $this->email = $this->user->email??null;
        $this->name = $this->user->fullname??null;
        $this->title = "Enquiry";
        $this->uploads = [];
        $this->dbMedia = [];
        $this->dbMediaOrig = [];
        $this->error = null;
        $this->success = null;
        $this->loading = false;
        $this->random = 0;
    }

    public function render()
    {
        return view('livewire.partials.contact-form');
    }

    protected $rules = [
        'uploads.*' => 'file|mimes: ' . ALLOWED_MIMES['contact_upload'] . '|max:10240'
    ];

    protected $messages = [
        'uploads.required' => 'Please upload a file',
        'uploads.*.mimes' => 'Please upload a valid file (Allowed files:  ' . ALLOWED_MIMES['contact_upload'],
        'uploads.*.max' => 'The uploaded file size is too large. Max allowed size: 5MB'
    ];

    public function updatedFiles()
    {
        $this->validate();
    }

    public function sendMessage()
    {
        $this->loading = true;
        $me = $this->user;
        $this->error = null;
        $this->success = null;
        $err = [];

        if(is_null($this->name)) {
            array_push($err, 'Enter your full name');
        }

        if(is_null($this->email)) {
            array_push($err, 'Enter your email');
        }

        if(is_null($this->title)) {
            array_push($err, 'Enter a caption for your message');
        }

        if(is_null($this->message)) {
            array_push($err, 'Enter your message');
        }
        else {
            $wrds = str_word_count($this->message);
            $chars = strlen($this->message);
    
            if($wrds < config('constants.min_testimonial_words')) {
                array_push($err, "Your message has $wrds word(s) which are too few and may not be saved");
            }
            
            if($chars > config('constants.max_mail_chars')) {
                array_push($err, "Your message has $chars char(s) which are too many and may not be saved.");
            }
        }

        $maxUpload = config('constants.max_mail_upload');

        // sanitize file
        $uploads = $this->uploadFiles();

        // check upload enabled
        $uploadAuth = $this->isUploadEnabled();

        if(!$uploadAuth) {
            array_push($err, "You may not add attachment(s) at this moment.");
        }

        if(count($uploads??[]) > $maxUpload & $uploadAuth) {
            array_push($err, "You exceeded max. upload.");
        }

        if(count($err) > 0) {
            $this->error = implode('; ', $err);
            $this->loading = false;
            $this->uploads = [];
            $this->deleteMedia();
        }
        
        if(count($err) == 0) {
            $subject = "$this->title: $this->name";
            $keys = config('constants.settings_socials_keys');
            $boolKeys = config('constants.boolean_enum_type_1');

            $dbEmail = SettingsSocials::where('id', $keys['contact_form_email'])->where('status', $boolKeys[0])->first();
            $receiverEmail = $dbEmail->url??env('APP_EMAIL');

            // format message
            $message = nl2br($this->message);

            // send mail            
            $mailData = [
                'title' => $this->title,
                'subject' => $subject,
                'senderName' => $this->name,
                'senderEmail' => $this->email,
                'replyToName' => $this->name,
                'replyToEmail' => $this->email,
                'cc' => [],
                'bcc' => [],
                'message' => $message,
                'uploads' => $uploads,
                'template' => config('constants.mail_templates.main')
                // 'uploads' => [
                //     public_path('attachments/test_image.jpeg'),
                // ]
            ];
            
            try {
                Mail::to($receiverEmail)->send(new MainMail($mailData));

                // save to DB
                $save = new ModelsContactForm;
                $save->email = $this->email;
                $save->subject = $subject;
                $save->message = $message;
                $save->files = $this->dbMedia;
                $save->files_orig = $this->dbMediaOrig;
                $save->user_id = $me->id??null;
                $save->save();

                $this->loading = false;
                $num = count($uploads??[]);
                $withAttachments = $num == 1? " with $num attachment": '';
                $withAttachments = $num > 1? " with $num attachments": '';
                $this->success = "$this->name, your message was successfully delivered$withAttachments. We'll get back to your shortly.";
            } catch (\Throwable $th) {
                $this->loading = false;
                $this->error = "Something went wrong. Your message could not be sent.";
                $this->deleteMedia();
            }
        }
    }

    protected function isUploadEnabled()
    {
        $res = true;
        $booleanArr = config('constants.boolean_enum_type_1');
        $auth = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        try {
            if($auth->status !== $booleanArr[0]) {
                $res = false;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }

    protected function uploadFiles()
    {
        $this->validate();

        $response = [];
        $this->dbMedia = [];

        $attachmentDisk = config('constants.disks.attachments');
 
        try {
            foreach ($this->uploads as $file) {
                $name = $file->getFilename();
                $file->storeAs('', $name, ['disk' => $attachmentDisk]);
                // $path = $file->path();
                $origName = $file->getClientOriginalName();

                $dbPath = "$attachmentDisk/$name";
                $dbPathOrig = "$attachmentDisk/$origName";
                $getPath = public_path("storage/$dbPath");
                array_push($response, $getPath);
                array_push($this->dbMedia, $dbPath);
                array_push($this->dbMediaOrig, $dbPathOrig);
            }

            // save to db
            if(count($dbMedia??[]) > 0) {

            }

            $this->random++;
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $response;
    }

    protected function deleteMedia()
    {
        $media = $this->dbMedia;

        try {
            foreach ($media as $key => $file) {
                Storage::disk('public')->delete("$file");
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
