<?php

namespace App\View\Components\Partials;

use App\Models\SettingsSocials;
use App\Traits\SmartSql;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContactPhoneEmail extends Component
{
    use SmartSql;

    public $phone;
    public $phoneCompact;
    public $email;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->phone = env('APP_PHONE');
        $this->phoneCompact = preg_replace('/\s+/', '', $this->phone);
        $this->email = env('APP_EMAIL');

        $this->updateContact();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.contact-phone-email');
    }

    protected function updateContact()
    {
        $email = $this->getCache(config('sql_requests.sql_social_email'), null);
        $phone = $this->getCache(config('sql_requests.sql_social_phone'), null);

        
        $this->email = $email??$this->email;
        $this->phone = $phone??$this->phone;
    }
}
