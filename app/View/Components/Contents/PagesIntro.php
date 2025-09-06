<?php

namespace App\View\Components\Contents;

use App\Models\ContentLarge;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PagesIntro extends Component
{
    protected $data;
    protected $type;
    protected $status;

    public function __construct()
    {
        $this->data = null;
        $this->type = config('constants.content_large_keys.pages_intro');
        $this->status = config('constants.boolean_enum_type_1');
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.contents.pages-intro', ['content' => $this->data]);
    }

    public function getData()
    {
        $data = ContentLarge::whereId($this->type)->where('status', $this->status[0])->first();
        $this->data = $data->body??null;
    }
}
