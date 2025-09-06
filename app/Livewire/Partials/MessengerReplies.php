<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\DirectReplies;
use App\Traits\NumbersUtility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MessengerReplies extends Component
{
    use NumbersUtility;
    
    public $user;
    public $name;
    public $id;
    public $messageReadAt;
    public $status;
    public $type;
    protected $myMessage;

    public function mount($message = null, $reply = null, $extras = null)
    {
        $this->user = Auth::user()??null;
        $this->name = $this->user->fullname??null;
        $this->id = $message;
        $this->type = $extras;
        $this->messageReadAt = null;
        $this->status = $reply;

        $this->getMessage();
        $this->markRead();
    }

    public function render()
    {
        return view('livewire.partials.messenger-replies', ['item' => $this->myMessage]);
    }

    protected function markRead()
    {
        try {
            $replies = DirectReplies::where('message_id', $this->id)->where('owner_id', '<>', $this->user->id)->get();

            foreach ($replies as $reply) {
                if(is_null($reply->read_at) || $reply->read_at == $this->messageReadAt) {
                    $reply->read_at = now();
                    $reply->timestamps = false;
                    $reply->save();
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function getMessage()
    {
        $this->myMessage = DirectMessages::whereId($this->id)->where(function ($q) {
            $q->where('target_id', $this->user->id)
            ->orWhere('owner_id', $this->user->id);
        })->first();
        $this->messageReadAt = $this->myMessage->read_at??null;
    }
}
