<?php

namespace App\View\Components\Partials;

use App\Models\Profiles;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class ProfileView extends Component
{
    protected $data;
    public $type;
    public $id;
    public $gallery;
    public $uniqueViews;

    public function __construct($id, $gallery=null, $type = null)
    {
        $this->id = $id;
        $this->data = null;
        $this->uniqueViews = 0;
        $this->type = !is_null($type)? $type: config('constants.profile_type_keys.type1');
        $this->gallery = $gallery;
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.profile-view', [
            'profile' => $this->data
        ]);
    }

    protected function getData()
    {
        $types = config('constants.profile_type_keys');
        $me = Auth::user();
        $user = User::where('username', $this->id)->first();
        $this->data = $user->profile??null;
        $type = $this->data->type??null;
        if(!is_null($type)) {
            $this->type = $type;
        }

        try {
            $banArr = $this->data->ban_users;
            if(!is_null($banArr)) {
                if(in_array($me->id, $banArr)) {
                    $this->data = null;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        if(!is_null($this->data)) {
            $this->data->addViews($this->data, $this->id);
            $this->uniqueViews = $this->data->getViews($this->data, $this->id);
        }
    }
}
