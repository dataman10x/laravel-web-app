<?php

namespace App\Livewire\Partials;

use App\Models\Guests;
use App\Models\Testimonials;
use App\Traits\SmartNotify;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class TestimonialForm extends Component
{
    use SmartNotify;

    public $name;
    public $email;
    public $message;
    public $error;
    public $success;
    public $user;
    public $loading;

    public function mount()
    {
        $this->user = Auth::user()??null;
        $this->email = $this->user->email??null;
        $this->name = $this->user->fullname??null;
        $this->message = null;
        $this->error = null;
        $this->success = null;
        $this->loading = false;

        $this->checkGuest();
    }

    public function render()
    {
        return view('livewire.partials.testimonial-form');
    }

    public function saveData()
    {
        $avatarPath = config('constants.default_images_paths.avatar');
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

        if(is_null($this->message)) {
            array_push($err, 'Enter your review');
        }
        else {
            $wrds = str_word_count($this->message);
            $chars = strlen($this->message);
    
            if($wrds < config('constants.min_testimonial_words')) {
                array_push($err, "Your review has $wrds word(s) which are too few and may not be saved");
            }
            
            if($chars > config('constants.max_testimonial_chars')) {
                array_push($err, "Your review has $chars char(s) which are too many and may not be saved");
            }
        }

        if(count($err) > 0) {
            $this->error = implode('; ', $err);
            $this->loading = false;
        }
        else {
            try {
                $testimonials = Testimonials::where('email', $this->email)->first();

                if(is_null($testimonials)) {
                    $save = new Testimonials;
                    $save->name = $this->name;
                    $save->email = $this->email;
                    $save->message = $this->message;
                    $save->user_id = $me->id??null;
                    $save->avatar = $me->avatar??$avatarPath;
                    $save->save();
                    $this->success = "We appreciate your review. Thank you.";
                }
                else {
                    $prevDate = $testimonials->updated_at;
                    $diff = $prevDate->diffForHumans();
                    if(!is_null($testimonials->approved_by)) {
                        $this->error = "Your review was not saved because your previous review you made $diff, was seen by an Admin.";
                    }
                    else {
                        $data = [
                            'message' => $this->message,
                            'avatar' => $me->avatar??$avatarPath
                        ];
                        $testimonials->update($data);
                        $this->success = "You modified your review which was previously updated $diff.";
                    }
                }
                $this->loading = false;
            } catch (\Throwable $th) {
                throw $th;
                $this->error = "Something went wrong! Your review could not be saved.";
            }
        }
        $this->loading = false;
    }

    public function checkGuest()
    {
        try {
            $userId = $this->user->id??null;
            $guest = Guests::find($userId);

            if(!is_null($guest)) {
                $user = $guest->user;
                Filament::auth()->logout();
                session()->invalidate();
                session()->regenerateToken();

                $type = config('constants.notice_types.danger');
                $noticeMessage = "You were logged out of User account: $user->fullname. designated for testing purposes. You may now add your review as a Guest.";
                $this->redirectNotify(message: $noticeMessage, type: $type);
            }
        } catch (\Throwable $th) {
            // throw $th;
        }
    }
}
