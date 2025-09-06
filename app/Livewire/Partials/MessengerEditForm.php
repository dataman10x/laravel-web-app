<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\DirectReplies;
use App\Traits\SmartNotify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class MessengerEditForm extends Component
{
    use SmartNotify;

    public $messageId;
    public $replyId;
    public $extras;
    public $isMine;
    public $user;
    public $targetUser;
    public $senderUser;
    public $loading;
    public $isDeleted;
    protected $messageData;
    protected $replyData;

    public function mount($message = null, $reply = null, $extras = null)
    {
        $this->messageId = $message;
        $this->replyId = $reply;
        $this->extras = $extras;
        $this->isMine = false;
        $this->loading = false;
        $this->isDeleted = false;
        $this->user = Auth::user()??null;

        $this->getTargetUsers();
    }

    public function render()
    {
        return view('livewire.partials.messenger-edit-form');
    }

    protected function getTargetUsers()
    {
        try {
            if($this->extras == 'editall' || $this->extras == 'deleteall') {
                $this->messageData = DirectMessages::find($this->messageId);
                if(!is_null($this->messageData)) {
                    $this->targetUser = $this->messageData->receiver;
                    $this->senderUser = $this->messageData->sender;

                    $this->isMine = $this->user->id == $this->senderUser->id? true: false;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            if($this->extras == 'edit' || $this->extras == 'delete') {
                $this->replyData = DirectReplies::find($this->replyId);
                if(!is_null($this->replyData)) {
                    $this->messageData = $this->replyData->parentMessage;
                    $this->targetUser = $this->messageData->receiver;

                    $this->senderUser = $this->replyData->sender;

                    $this->isMine = $this->user->id == $this->senderUser->id? true: false;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function deleteMessge()
    {
        $res = [];
        $noticeTypes = config('constants.notice_types');
        $successType = $noticeTypes['danger'];
        $this->loading = true;

        if($this->extras == 'deleteall') {
            $labelType = 'message';
            $message = DirectMessages::find($this->messageId);

            if(!is_null($message)) {
                $images = $message->images;
                $files = $message->files;
                $total = count($images??[]) + count($files??[]);

                try {
                    if($message->delete()) {
                        array_push($res, "Your $labelType (ID: $message->id) was deleted");
                        $this->deleteMedia($images, $files);
                        if($total > 0) {
                            $label = $total>1?'files':'file';
                            array_push($res, "with associated $total $label");
                        }
                        $successType = $noticeTypes['success'];
                        $this->isDeleted = true;
                    }
                    else {
                        array_push($res, "Something went wrong! The requested message still exists.");
                    }
                } catch (\Throwable $th) {
                    //throw $th;
                    array_push($res, "Something went wrong in data relational connection! Message wasn't deleted.");
                }
            }
            else {
                array_push($res, "The requested $labelType was not found!");
            }
        }
        else {
            $labelType = 'reply';
            $reply = DirectReplies::find($this->replyId);

            if(!is_null($reply)) {
                $images = $reply->images;
                $files = $reply->files;
                $total = count($images??[]) + count($files??[]);

                try {
                    if($reply->delete()) {
                        array_push($res, "Your $labelType (ID: $reply->id) was deleted");
                        $this->deleteMedia($images, $files);
                        if($total > 0) {
                            $label = $total>1?'files':'file';
                            array_push($res, "with associated $total $label");
                        }
                        $successType = $noticeTypes['success'];
                        $this->isDeleted = true;
                    }
                    else {
                        array_push($res, "Something went wrong! The requested message still exists.");
                    }
                } catch (\Throwable $th) {
                    //throw $th;
                    array_push($res, "Something went wrong in data relational connection! Message wasn't deleted.");
                }
            }
            else {
                array_push($res, "The requested $labelType was not found!");
            }
        }


        if(count($res??[]) > 0) {
            $getRes = implode('; ', $res);
            $this->smartNotice($getRes, 'Response', $successType);
        }
        else {
            $this->smartNotice('No message was deleted', 'Not completed', $successType);
        }
        $this->loading = false;
    }

    protected function deleteMedia($images, $files)
    {
        $thumbDisk = config('constants.disks.thumbs');
        $extImage = config('constants.file_extensions.image');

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
                $ext = substr(strrchr($file, '.'), 1);
                if(in_array($ext, $extImage)) {
                    Storage::disk('public')->delete("$thumbDisk/$file");
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
