<?php

namespace App\Livewire\Admin;

use App\Livewire\CookieManager;
use App\Livewire\Toast;
use App\Traits\SmartNotify;
use App\Traits\StorageManager;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Session;
use Livewire\Component;

class AdminActivationForm extends Component
{
     use StorageManager, SmartNotify;

    public $activationKey;
    #[Locked]
    public $adminActivationKey;
    public $cookieKey;
    #[Session]
    public $checkCookie = false;

    public function mount()
    {
        $this->adminActivationKey = ADMIN_ACTIVATION_KEY;
        $this->cookieKey = config('constants.cookies.admin_activation_key');
        $this->checkCookie = $this->validateCookie();
        $this->noticeType = config('constants.notice_types.info');
        $this->noticeMode = config('constants.inline_notice_mode');
        $this->notifyDuration = config('constants.notify_duration');

        if($this->checkCookie) {
            $noticeMessage = "Key is already set.";
            $this->smartNotice(message:$noticeMessage, title:'Redirecting...', type:'info',
                redirect:route('filament.user.auth.register'), duration:$this->notifyDuration, sound: true, eventName:'notify');
        }
    }

    public function render()
    {
        return view('livewire.admin.admin-activation-form');
    }

    public function updatedActivationKey()
    {
        $input = $this->activationKey;

        if($this->adminActivationKey == $input) {
            $text = "Your key is: $this->activationKey";
            $isSet = $this->setCookie($this->cookieKey,
                    $this->adminActivationKey,
                    60 * 60 * 24 * 7
                );

                $this->noticeMessage = null;
                $text = "Congratulations! Your Key matched.";
                $this->smartNotice(message:$text, title:'Redirecting...', type:'info',
                    redirect:route('filament.admin.auth.register'), duration:$this->notifyDuration, sound: true, eventName:'notify');
        }
        else {
            $text = "'$this->activationKey' is not correct!";
            $noticeType = config('constants.notice_types.danger');

            if($input == '') {
                $text = "Key cannot be empty!";
            }

            $this->notice($text, $noticeType, $this->noticeMode);
        }
    }

    public function validateCookie()
    {
        $res = false;
        // $cookie->deleteCache($this->cookieKey);
        $this->cookie = $this->getCookie($this->cookieKey);
        if(!is_null($this->cookie) && $this->adminActivationKey == $this->cookie) {
            $res = true;
        }
        return $res;
    }

}
