<?php

namespace App\View\Components\Partials;

use App\Models\Broadcasts;
use App\Traits\StorageManager;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class BroadcastView extends Component
{
    use StorageManager;

    protected $data;
    public $uniqueViews;

    public function __construct($id)
    {
        $this->data = null;
        $this->uniqueViews = 0;

        $this->getData($id);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.broadcast-view', ['broadcastData' => $this->data]);
    }

    public function getData($id)
    {
        $this->data = Broadcasts::find($id);

        $this->data->addViews($this->data, $id);
        $this->uniqueViews = $this->data->getViews($this->data, $id);

        $this->saveId($this->data);
    }

    protected function saveId($data)
    {
        try {
            $user = Auth::user();
            if(!is_null($user && $data)) {
                $username = $user->username;
                $prefix = config('seo.broadcast.name');
                $key = "$prefix-$username";
                $id = $data->id;
                $valueArr = $this->getCookie($key);
                $res = [];

                if(!is_null($valueArr)) {
                    $res = json_decode($valueArr);
                    if(!in_array($id, $res)) {
                        array_push($res, $id);
                    }
                }
                else {
                    array_push($res, $id);
                }

                $encoded = json_encode($res);
                $this->setcookie($key, $encoded);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
