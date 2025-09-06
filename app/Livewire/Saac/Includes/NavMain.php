<?php

namespace App\Livewire\Saac\Includes;

use App\Models\Page;
use App\Traits\SmartSql;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class NavMain extends Component
{
    use SmartSql;

    public $defaultPages;
    protected $me;
    protected $userKey;
    protected $rMinutes;
    protected $rSeconds;

    public function mount()
    {
        $this->defaultPages = null;
        $this->userKey = $this->sqlUserKey();
        $this->rMinutes = $this->sqlMinutes();
        $this->rSeconds = $this->sqlSeconds();
        $this->me = $this->getMe();

        $this->getDefaultPages();
    }

    public function render()
    {
        return view('livewire.saac.includes.nav-main');
    }

    protected function getDefaultPages()
    {
        $dataKey = config('sql_requests.sql_nav_default_page_items');
        return Cache::flexible(
            key: "$dataKey",
            ttl: [
                now()->addMinutes($this->rMinutes['short'][0]),
                now()->addMinutes($this->rMinutes['short'][1])
            ],
            callback: function () {
                $status = config('constants.boolean_enum_type_1');
                $this->navPageItems = Page::where('status', $status[0])->where('is_default', true)->get();
            },
            lock: ['seconds' => $this->rSeconds['lock']]
        );
    }
}
