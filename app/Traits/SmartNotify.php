<?php

namespace App\Traits;

trait SmartNotify
{
    public $noticeMessage;
    public $noticeType;
    public $noticeMode;
    public $notifyDuration;
    
    public function smartNotice($message = '', $title = null, $type = null, $name = null, $avatar = null, $redirect = null, $duration = 4000, $sound = false, $eventName = 'notify')
    {
        $getType = !is_null($type)? $type: config('constants.notice_types.info');

        $this->dispatch($eventName, 
            variant: $getType,
            title: $title,
            message: $message,
            sender: ['name' => $name, 'avatar' => $avatar],
            redirect: $redirect,
            duration: $duration,
            sound: $sound
        );
    }

    public function notice($message = '', $type = null, $mode = null)
    {
        $getType = !is_null($type)? $type: config('constants.notice_types.info');
        $getMode = !is_null($mode)? $mode: config('constants.inline_notice_mode');
        
        $this->noticeType = $getType;
        $this->noticeMessage = $message;
        $this->noticeMode = $getMode;
    }

    public function redirectNotify($message, $type = null)
    {        
        $getType = !is_null($type)? $type: config('constants.notice_types.info');
        return redirect()->route('testimonials')->with($getType, $message);
    }
}
