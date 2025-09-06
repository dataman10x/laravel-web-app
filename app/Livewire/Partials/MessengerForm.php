<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\DirectReplies;
use App\Models\SettingsApp;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class MessengerForm extends Component
{
    use WithFileUploads;

    public $messageId;
    public $user;
    public $name;
    public $targetUser;
    public $senderUser;
    public $title;
    public $message;
    public $defaultMessage;
    public $uploads;
    public $files;
    public $dbMedia;
    public $dbMediaOld;
    public $dbMediaOrig;
    public $dbFile;
    public $dbFileOld;
    public $dbFileOrig;
    public $replyId;
    public $type;
    public $error;
    public $success;
    public $loading;
    public $random;

    public function mount($messageId = null, $reply = null, $extras = null)
    {
        $this->messageId = $messageId;
        $this->user = Auth::user()??null;
        $this->name = $this->user->fullname??null;
        $this->uploads = [];
        $this->files = [];
        $this->dbMedia = [];
        $this->dbMediaOld = [];
        $this->dbMediaOrig = [];
        $this->dbFile = [];
        $this->dbFileOld = [];
        $this->dbFileOrig = [];
        $this->replyId = $reply;
        $this->type = $extras;
        $this->error = null;
        $this->success = null;
        $this->loading = false;
        $this->random = 0;

        $this->getTargetUser();
        $this->getMessage();
    }

    public function render()
    {
        return view('livewire.partials.messenger-form');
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

    protected function getMessage()
    {
        $defaultMessage = null;

        if($this->type == 'edit') {
            $defaultMessage = DirectReplies::find($this->replyId);
        }
        else if($this->type == 'editall') {
            $defaultMessage = DirectMessages::find($this->messageId);
        }
        
        if(!is_null($defaultMessage)) {
            $this->message = preg_replace('/<br\s?\/?>/i', "\r", $defaultMessage->message);
        }
    }

    public function sendMessage()
    {
        $this->loading = true;
        $me = $this->user;
        $targetUser = $this->targetUser;
        $this->error = null;
        $this->success = null;
        $err = [];

        if(is_null($this->title) && $this->type == 'editall') {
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
            // format message
            $message = $this->message;
            if(substr_count($this->message, '<br') == 0) {
                $message = nl2br($this->message);
            }
            // $message = is_null($this->type) ?nl2br($this->message): $this->message;
            
            try {
                // save to DB
                $save = new DirectReplies;
                if(!is_null($this->type)) {
                    if($this->type == 'edit') {
                        $save = DirectReplies::find($this->replyId);
                    }
                    else{
                        $save = DirectMessages::find($this->messageId);
                        $save->subject = $this->title;
                    }

                    if(count($this->dbMedia??[]) > 0) {
                        $this->dbMediaOld = $save->images;
                    }

                    if(count($this->dbFile??[]) > 0) {
                        $this->dbFileOld = $save->files;
                    }

                    $save->message = $message;
                    $save->images = count($this->dbMedia??[]) > 0? $this->dbMedia: $save->images;
                    $save->images_orig = count($this->dbMediaOrig??[]) > 0? $this->dbMediaOrig: $save->images_orig;
                    $save->files = count($this->dbFile??[]) > 0? $this->dbFile: $save->files;
                    $save->files_orig = count($this->dbFileOrig??[]) > 0? $this->dbFileOrig: $save->files_orig;
                }
                else {
                    $save->message_id = $this->messageId;
                    $save->message = $message;
                    $save->images = $this->dbMedia;
                    $save->images_orig = $this->dbMediaOrig;
                    $save->files = $this->dbFile;
                    $save->files_orig = $this->dbFileOrig;
                    $save->owner_id = $me->id??null;
                }

                if($save->save()) {
                    $this->deleteOldMedia();
                }

                $this->loading = false;
                $withImages = $imagesCount > 1? "$imagesCount images": "$imagesCount image";
                $withFiles = $uploadsCount > 1? "$uploadsCount files": "$uploadsCount file";
                $str = $uploadsCount > 0 || $imagesCount > 0? " with attachments: $withImages, $withFiles.": '';
                $this->success = "$this->name, your message was successfully sent.$str";
                
                if(is_null($this->type)) {
                    $this->message = null;
                    $this->uploads = [];
                    $this->files = [];
                    $this->dbMedia = [];
                    $this->dbMediaOrig = [];
                    $this->dbFile = [];
                    $this->dbFileOrig = [];
                }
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
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
                Storage::disk('public')->delete("$thumbDisk/$image");
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            foreach ($files as $file) {
                Storage::disk('public')->delete($file);
                if(in_array($file, $extImage)) {
                    Storage::disk('public')->delete("$thumbDisk/$file");
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function deleteOldMedia()
    {
        $thumbDisk = config('constants.disks.thumbs');
        $extImage = config('constants.file_extensions.image');
        $images = $this->dbMediaOld;
        $files = $this->dbFileOld;

        try {
            if(count($images??[]) > 0) {
                foreach ($images as $image) {
                    Storage::disk('public')->delete($image);
                    Storage::disk('public')->delete("$thumbDisk/$image");
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            if(count($files??[]) > 0) {
                foreach ($files as $file) {
                    Storage::disk('public')->delete($file);
                    if(in_array($file, $extImage)) {
                        Storage::disk('public')->delete("$thumbDisk/$file");
                    }
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        $this->uploads = [];
        $this->files = [];
        $this->dbMedia = [];
        $this->dbMediaOrig = [];
        $this->dbFile = [];
        $this->dbFileOrig = [];
    }

    protected function getTargetUser()
    {
        $message = DirectMessages::find($this->messageId);
        if(!is_null($message)) {
            $this->targetUser = $message->receiver;
            $this->senderUser = $message->sender;
            if($this->type == 'editall') {
                $this->title = $message->subject;
            }
        }
    }
}
