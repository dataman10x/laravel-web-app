<?php

namespace App\View\Components\Contents;

use App\Models\ContentSmall;
use App\Traits\SmartSql;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class FooterNote extends Component
{
    use SmartSql;

    protected $data;
    protected $type;
    protected $status;

    public function __construct()
    {
        $this->data = null;
        $this->type = config('constants.content_small_keys.footer_note');
        $this->status = config('constants.boolean_enum_type_1');
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.contents.footer-note', ['content' => $this->data]);
    }

    public function getData()
    {
        $this->data = $this->getCache(config('sql_requests.sql_footer_note'), null);
    }
}
