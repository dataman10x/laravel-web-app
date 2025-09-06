<?php

namespace App\View\Components\Partials;

use App\Models\Broadcasts;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class BroadcastList extends Component
{
    protected $data;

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
        return view('components.partials.broadcast-list', ['broadcastData' => $this->data]);
    }

    public function getData()
    {
        $me = Auth::id();
        
        $this->data = Broadcasts::where(function ($query) use ($me) {
                $query->orWhereJsonContains('whitelist', "$me")->orWhereNull('whitelist')->orWhereJsonLength('whitelist', 0);
            })
            ->where(function ($query) use ($me) {
                $query->whereJsonDoesntContain('blacklist', "$me")->orWhereNull('blacklist')->orWhereJsonLength('whitelist', 0);
            })
        ->orderBy('updated_at', 'desc')->paginate(config('constants.page_paginator_max'));
    }
}
