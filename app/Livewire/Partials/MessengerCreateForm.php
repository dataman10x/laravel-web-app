<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\SettingsApp;
use App\Models\SettingsSocials;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class MessengerCreateForm extends Component
{
    use WithFileUploads;

    public $id;
    public $user;
    public $name;
    public $targetUser;
    public $title;
    public $message;
    public $uploads;
    public $files;
    public $dbMedia;
    public $dbMediaOrig;
    public $dbFile;
    public $dbFileOrig;
    public $error;
    public $success;
    public $loading;
    public $random;

    public function mount($id = null)
    {
        $this->id = $id;
        $this->user = Auth::user()??null;
        $this->name = $this->user->fullname??null;
        $this->title = "Message";
        $this->uploads = [];
        $this->files = [];
        $this->dbMedia = [];
        $this->dbMediaOrig = [];
        $this->dbFile = [];
        $this->dbFileOrig = [];
        $this->error = null;
        $this->success = null;
        $this->loading = false;
        $this->random = 0;

        $this->getTargetUser();
    }

    public function render()
    {
        return view('livewire.partials.messenger-create-form');
    }

    protected $rules = [
        'uploads.*' => 'image|mimes:' . ALLOWED_MIMES['dm_image'] . '|max:5120',
        'files.*' => 'file|mimes:' . ALLOWED_MIMES['dm_file'] . '|max:10240',
    ];

    protected $messages = [
        'uploads.required' => 'Please upload an image',
        'uploads.*.mimes' => 'Please upload a valid image (Allowed images: ' . ALLOWED_MIMES['dm_image'] . ')',
        'uploads.*.max' => 'The uploaded image size is too large. Max allowed size: 5MB',
        'files.required' => 'Please upload a file',
        'files.*.mimes' => 'Please upload a valid file (Allowed files: ' . ALLOWED_MIMES['dm_file'] . ')',
        'files.*.max' => 'The uploaded file size is too large. Max allowed size: 10MB'
    ];

    public function updatedFiles()
    {
        $this->validate();
    }

    public function sendMessage()
    {
        $this->loading = true;
        $me = $this->user;
        $targetUser = $this->targetUser;
        $this->error = null;
        $this->success = null;
        $err = [];

        if(is_null($this->title)) {
            array_push($err, 'Enter a caption for your message');
        }

        if(is_null($this->message)) {
            array_push($err, 'Enter your message');
        }
        else {
            $maxChars = config('constants.max_mail_chars');
            $wrds = str_word_count($this->message);
            $chars = strlen($this->message);
    
            if($wrds < config('constants.min_testimonial_words')) {
                array_push($err, "Your message has $wrds word(s) which are too few and may not be saved");
            }
            
            if($chars > $maxChars * 100) {
                array_push($err, "Your message has $chars char(s) which are too many and may not be saved.");
            }
        }

        $maxUpload = config('constants.max_mail_upload');
        $maxFile = config('constants.max_dm_file_upload');

        // sanitize file
        $imagesCount = $this->uploadImages();
        $uploadsCount = $this->uploadFiles();

        // check upload enabled
        $uploadAuth = $this->isUploadEnabled();

        if(!$uploadAuth) {
            array_push($err, "You may not add attachment(s) at this moment.");
        }

        if($imagesCount > $maxUpload & $uploadAuth) {
            array_push($err, "You exceeded max. images upload.");
        }

        if($uploadsCount > $maxFile & $uploadAuth) {
            array_push($err, "You exceeded max. file upload");
        }

        if(count($err) > 0) {
            $this->error = implode('; ', $err);
            $this->loading = false;
            $this->uploads = [];
            $this->files = [];
            $this->deleteMedia();
        }
        
        if(count($err) == 0) {
            $subject = $this->title;

            // format message
            $message = nl2br($this->message);
            
            try {
                // save to DB
                $save = new DirectMessages;
                $save->subject = $subject;
                $save->message = $message;
                $save->images = $this->dbMedia;
                $save->images_orig = $this->dbMediaOrig;
                $save->files = $this->dbFile;
                $save->files_orig = $this->dbFileOrig;
                $save->owner_id = $me->id??null;
                $save->target_id = $targetUser->id??null;
                $save->save();

                $this->loading = false;
                $withImages = $imagesCount > 1? "$imagesCount images": "$imagesCount image";
                $withFiles = $uploadsCount > 1? "$uploadsCount files": "$uploadsCount file";
                $str = $uploadsCount > 0 || $imagesCount > 0? " with attachments: $withImages, $withFiles.": '';
                $this->success = "$this->name, your message was successfully sent.$str";
                $this->uploads = [];
                $this->files = [];
                $this->dbMedia = [];
                $this->dbMediaOrig = [];
                $this->dbFile = [];
                $this->dbFileOrig = [];
                $this->message = null;
            } catch (\Throwable $th) {
                Log::info($th);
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

    protected function uploadImages()
    {
        $this->validate();

        $response = 0;
        $this->dbMedia = [];

        $attachmentDisk = config('constants.disks.messenger');
 
        try {
            foreach ($this->uploads as $file) {
                $name = $file->getFilename();
                $file->storeAs('', $name, ['disk' => $attachmentDisk]);
                // $path = $file->path();
                $origName = $file->getClientOriginalName();

                $dbPath = "$attachmentDisk/$name";
                $dbPathOrig = "$attachmentDisk/$origName";
                array_push($this->dbMedia, $dbPath);
                array_push($this->dbMediaOrig, $dbPathOrig);
            }

            $response = count($this->dbMedia??[]);
            $this->random++;
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $response;
    }

    protected function uploadFiles()
    {
        $this->validate();

        $response = 0;
        $this->dbFile = [];

        $attachmentDisk = config('constants.disks.messenger');
 
        try {
            foreach ($this->files as $file) {
                $name = $file->getFilename();
                $file->storeAs('', $name, ['disk' => $attachmentDisk]);
                // $path = $file->path();
                $origName = $file->getClientOriginalName();

                $dbPath = "$attachmentDisk/$name";
                $dbPathOrig = "$attachmentDisk/$origName";
                array_push($this->dbFile, $dbPath);
                array_push($this->dbFileOrig, $dbPathOrig);
            }

            $response = count($this->dbFile??[]);
            $this->random++;
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $response;
    }

    protected function deleteMedia()
    {
        $thumbDisk = config('constants.disks.thumbs');
        $extImage = config('constants.file_extensions.image');
        $images = $this->dbMedia;
        $files = $this->dbFile;

        try {
            foreach ($images as $key => $image) {
                Storage::disk('public')->delete("$image");
                Storage::disk('public')->delete("$thumbDisk/$image");
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            foreach ($files as $key => $file) {
                Storage::disk('public')->delete("$file");
                if(in_array($file, $extImage)) {
                    Storage::disk('public')->delete("$thumbDisk/$file");
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function getTargetUser()
    {
        $user = User::where('username', $this->id)->first();
        if(!is_null($user)) {
            $this->targetUser = $user;
        }
    }
}
