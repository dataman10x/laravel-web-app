<?php

namespace App\Livewire\Partials;

use App\Models\NewsletterSubscribers;
use App\Traits\SmartNotify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class NewsletterForm extends Component
{
    use SmartNotify;

    public $loading;
    public $userId;
    public $email;

    protected $rules = [
        'email' => 'required|email'
    ];

    public $messages = [
        'email.required' => 'You email address is required',
        'email.email' => 'Email entered is not valid',
        'email.max' => 'Email exceeded max chars: 200'
    ];

    public function mount()
    {
        $this->email = null;
        $this->loading = false;
        $this->userId = Auth::id()??null;
    }

    public function render()
    {
        return view('livewire.partials.newsletter-form');
    }

    public function submit()
    {
        $validated = $this->validate();
        $email = $validated['email']??null;


        $errors = [];
        $res = '';
        $type = config('constants.notice_types.danger');


        if(is_null($email)) {
            array_push($errors, 'Enter your email please');
        }
        else {
            $auth = $this->checkEmailExist($email);
            if($auth) {
                $type = config('constants.notice_types.warning');
                array_push($errors, 'You are already subscribed');
            }
        }

        if(count($errors??[]) > 0) {
            $res = implode('; ', $errors);
        }
        else {
            $isSaved = $this->saveEmail($email);
            $res = $isSaved? 'You have been subscribed. Thank you.': 'Something went wrong!';
            $type = $isSaved? config('constants.notice_types.success'): config('constants.notice_types.danger');
        }
        $this->smartNotice($res, 'Response', $type);
        $this->loading = false;
    }

    protected function checkEmailExist($email)
    {
        $getSubscriber = NewsletterSubscribers::where('id', $email)
            ->orWhere('user_id', $this->userId??'guest')->first();

        return is_null($getSubscriber)? false: true;
    }

    protected function saveEmail($email)
    {
        $res = false;

        try {
            $save = new NewsletterSubscribers;
            $save->id = $email;
            $save->user_id = $this->userId;
            if($save->save()) {
                $res = true;
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::info($th);
        }

        return $res;
    }
}
