<?php

namespace App\Livewire\Partials;

use App\Models\Broadcasts;
use App\Models\DirectMessages;
use App\Models\User;
use App\Traits\NumbersUtility;
use App\Traits\SmartSql;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class BroadcastsNav extends Component
{
    use NumbersUtility, SmartSql;

    protected $broadcasts;
    protected $data;
    public $limit;
    public $total;
    public $loading;
    public $uniqueViews;
    public $newMessages;
    public $pageName;
    protected $me;
    protected $userKey;
    protected $rMinutes;
    protected $rSeconds;

    public function mount()
    {
        $this->loading = false;
        $this->limit = config('constants.max_broadcast_items');
        $this->uniqueViews = 0;
        $this->newMessages = 0;
        $this->userKey = $this->sqlUserKey();
        $this->rMinutes = $this->sqlMinutes();
        $this->rSeconds = $this->sqlSeconds();
        $this->me = $this->getMe();
        $this->pageName = 'home';

        $this->commonSqlRequest();

        $this->getCount();
        $this->getNewMessages();

        $this->getUrl();
        $this->addViews();
        $this->getViews();
    }

    public function render()
    {
        $broadcasts = $this->data;
        return view('livewire.partials.broadcasts-nav', ['broadcastData' => $broadcasts]);
    }

    protected function getCount()
    {
        $dataKey = config('sql_requests.sql_broadcasts_count');
        
        $arr = [];
        try {
            if(!is_null($this->me)) {
                $username = $this->me->username;
                $prefix = config('seo.broadcast.name');
                $key = "$prefix-$username";
                $valueArr = $this->getCookie($key);

                if(!is_null($valueArr)) {
                    $arr = json_decode($valueArr);
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
        $this->total = Cache::flexible(
            key: "$dataKey",
            ttl: [
                now()->addMinutes($this->rMinutes['short'][0]),
                now()->addMinutes($this->rMinutes['short'][1])
            ],
            callback: function () use($arr) {
                $broadcasts = $this->initBroadcasts();
                $total = $broadcasts->whereNotIn('id', $arr)->count();
            },
            lock: ['seconds' => $this->rSeconds['lock']]
        );
        $this->total = $this->getCache(config('sql_requests.sql_broadcasts_count'), 0);
    }

    protected function getNewMessages()
    {
        $this->newMessages = $this->getCache(config('sql_requests.sql_dm_new'), null);
    }

    public function getData()
    {
        $this->loading = true;
        $this->data = $this->getCache(config('sql_requests.sql_broadcasts_data'), null);
    }

    protected function getUrl()
    {
        $this->pageName = $this->pageUrl();
    }

    protected function addViews()
    {
        $page = $this->pageName;

        try {
            $user = User::find(Auth::id()??config('constants.superadmin_id'));
    
            if(!is_null($user)) {
                $cooldownMax = config('constants.views_cooldown_hours_max');
                $expiresAt = now()->addHours($cooldownMax);

                $meId = Auth::id();
                $suffix = $meId??config('constants.superadmin_id');
                $collection = $meId?$page:"$page-$suffix";
        
                views($user)
                    ->cooldown($expiresAt)
                    ->collection($collection)
                    ->record();
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function getViews()
    {
        $page = $this->pageName;

        $user = User::class;
        $suffix = config('constants.superadmin_id');

        $userView = views($user)
            ->unique()
            ->collection($page)
            ->count();

        $guestView = views($user)
            ->unique()
            ->collection("$page-$suffix")
            ->count();

        $uniqueViews = $userView + $guestView;
        $this->uniqueViews = $this->numberForHumans($uniqueViews);
    }

    protected function initBroadcasts()
    {
        $userId = $this->me->id??null;
        return Broadcasts::where(function ($query) {
                $query->whereDate('start_at', '>=', Carbon::today()->toDateString())->orWhereNull('start_at');
            })
            ->where(function ($query) {
                $query->whereDate('end_at', '<=', Carbon::today()->toDateString())->orWhereNull('end_at');
            })
            ->where(function ($query) use ($userId) {
                $query->orWhereJsonContains('whitelist', "$userId")->orWhereNull('whitelist')->orWhereJsonLength('whitelist', 0);
            })
            ->where(function ($query) use ($userId) {
                $query->whereJsonDoesntContain('blacklist', "$userId")->orWhereNull('blacklist')->orWhereJsonLength('whitelist', 0);
        });
    }
}
