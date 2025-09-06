<?php

namespace App\View\Components\Contents;

use App\Models\ContentSmall;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContactIntro extends Component
{
    protected $data;
    protected $type;
    protected $status;

    public function __construct()
    {
        $this->data = null;
        $this->type = config('constants.content_small_keys.contact_intro');
        $this->status = config('constants.boolean_enum_type_1');
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.contents.contact-intro', ['content' => $this->data]);
    }

    public function getData()
    {
        $content = ContentSmall::whereId($this->type)->where('status', $this->status[0])->first();
        $this->data = $content->data??null;
    }
}
