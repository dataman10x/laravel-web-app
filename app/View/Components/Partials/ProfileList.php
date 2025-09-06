<?php

namespace App\View\Components\Partials;

use App\Models\Profiles;
use App\Models\SettingsUser;
use App\Models\User;
use App\Traits\NumbersUtility;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class ProfileList extends Component
{
    use NumbersUtility;

    protected $data;
    public $usersCount;

    public function __construct()
    {
        $this->data = null;
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.profile-list', [
            'profiles' => $this->data
        ]);
    }
 
    protected function getData()
    {
        $ids = User::all()->pluck('id')->toArray();
        $this->usersCount = count($ids);
        $this->data = Profiles::whereIn('id', $ids)->orderBy('created_at', 'DESC')->paginate(config('constants.page_paginator_max'));
    }
}
