<?php

namespace App\View\Components\Partials;

use App\Models\Page;
use App\Traits\SmartSql;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

class NavigationItems extends Component
{
    use SmartSql;

    public $pages;
    public $limit;
    public $total;
    protected $me;
    protected $userKey;
    protected $rMinutes;
    protected $rSeconds;

    public function __construct()
    {
        $this->limit = config('constants.max_navigation_items');
        $this->total = 0;
        $this->userKey = $this->sqlUserKey();
        $this->rMinutes = $this->sqlMinutes();
        $this->rSeconds = $this->sqlSeconds();
        // $this->me = $this->getMe();
        $this->getPages();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.navigation-items');
    }

    public function getPages()
    {
        $dataKey = config('sql_requests.sql_nav_default_page_items');
        return Cache::flexible(
            key: "$dataKey",
            ttl: [
                now()->addMinutes($this->rMinutes['long'][0]),
                now()->addMinutes($this->rMinutes['long'][1])
            ],
            callback: function () {
                $enumTypes = config('constants.boolean_enum_type_1');
                $this->total = Page::count();
                $this->pages = Page::where('status', $enumTypes[0])->where('is_default', false)->orderBy('created_at', 'desc')->limit($this->limit)->select('id', 'slug', 'title', 'excerpt')->get();
            },
            lock: ['seconds' => $this->rSeconds['lock']]
        );
    }
}
