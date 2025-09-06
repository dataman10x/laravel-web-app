<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\DirectReplies;
use App\Traits\NumbersUtility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class MessengerList extends Component
{
    use NumbersUtility;

    public $user;
    public $name;
    public $type;
    public $countNew;
    protected $newList;
    protected $myMessages;

    public function mount($message = null)
    {        
        $this->user = Auth::user()??null;
        $this->name = $this->user->fullname??null;
        $this->type = $message;
        $this->countNew = 0;
        $this->newList = [];

        $this->getAllNew();

        $this->getMessages();
    }

    public function render()
    {
        return view('livewire.partials.messenger-list', ['messages' => $this->myMessages]);
    }

    protected function getMessages()
    {
        $paginator = config('constants.messenger_paginator_max');
        
        if($this->type == 'read'){
            $this->myMessages = DirectMessages::where('target_id', $this->user->id)->whereNotNull('read_at')
                ->orderBy('updated_at', 'DESC')->paginate($paginator);
        }
        elseif($this->type == 'unread'){
            $this->myMessages = DirectMessages::where('target_id', $this->user->id)->whereNull('read_at')
                ->orderBy('updated_at', 'DESC')->paginate($paginator);
        }
        elseif($this->type == 'sent'){
            $this->myMessages = DirectMessages::where('owner_id', $this->user->id)
                ->orderBy('updated_at', 'DESC')->paginate($paginator);
        }
        elseif($this->type == 'new'){
            $this->myMessages = DirectMessages::whereIn('id', $this->newList)
                ->orderBy('updated_at', 'DESC')->paginate($paginator);
        }
        else {
            $this->myMessages = DirectMessages::where('target_id', $this->user->id)
                ->orderBy('updated_at', 'DESC')->paginate($paginator);
        }
    }

    protected function getAllNew()
    {
        $dmUpdatedAt = DirectMessages::where('target_id', $this->user->id)->whereNotNull('read_at')->select('id', 'read_at')->get();

        if(count($dmUpdatedAt??[]) > 0) {
            foreach ($dmUpdatedAt as $val) {
                $msgId = $val->id;
                $readAt = $val->read_at;
                $newCount = DirectReplies::where('message_id', $msgId)->where('updated_at', '>', $readAt)->where('owner_id', '<>', $this->user->id)->count();
                $this->countNew += $newCount;

                if($newCount > 0) {
                    array_push($this->newList, $msgId);
                }
            }
        }
        
        return $this->countNew;
    }
}
