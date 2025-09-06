<?php

namespace App\View\Components\Partials;

use App\Models\SettingsSocials;
use App\Traits\SmartSql;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SocialIcons extends Component
{
    use SmartSql;

    protected $data;
    public $keys;

    public function __construct()
    {
        $this->data = null;
        $this->keys = config('constants.settings_socials_keys');

        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.social-icons', ['socials' => $this->data]);
    }

    protected function getData()
    {
        $this->data = $this->getCache(config('sql_requests.sql_social_icons'), null);
    }
}
