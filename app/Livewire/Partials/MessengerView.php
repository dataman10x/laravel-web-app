<?php

namespace App\Livewire\Partials;

use App\Models\DirectMessages;
use App\Models\DirectReplies;
use App\Traits\NumbersUtility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class MessengerView extends Component
{
    use NumbersUtility;

    public $user;
    public $name;
    public $id;
    public $messageReadAt;
    public $status;
    protected $myMessage;

    public function mount($message = null, $reply = null)
    {
        $this->user = Auth::user()??null;
        $this->name = $this->user->fullname??null;
        $this->id = $message;
        $this->messageReadAt = null;
        $this->status = $reply;

        $this->checkRead();
        $this->getMessage();
        $this->markRead();
    }

    public function render()
    {
        return view('livewire.partials.messenger-view', ['item' => $this->myMessage]);
    }

    protected function checkRead()
    {
        $message = DirectMessages::whereId($this->id)->where('target_id', $this->user->id)->first();
        try {
            if(is_null($message->read_at)) {
                $message->read_at = now();
                $message->timestamps = false;
                $message->save();
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function markRead()
    {
        try {
            $replies = DirectReplies::where('message_id', $this->id)->where('owner_id', '<>', $this->user->id)->get();

            foreach ($replies as $reply) {
                if(is_null($reply->read_at)) {
                    $reply->read_at = $this->messageReadAt;
                    $reply->timestamps = false;
                    $reply->save();
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function getMessage()
    {
        $this->myMessage = DirectMessages::whereId($this->id)->where(function ($q) {
            $q->where('target_id', $this->user->id)
            ->orWhere('owner_id', $this->user->id);
        })->first();
        $this->messageReadAt = $this->myMessage->read_at??null;
    }

}
