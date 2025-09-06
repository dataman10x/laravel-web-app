<?php

namespace App\View\Components\Includes;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NoticeMessage extends Component
{
    public $message;
    public $type;
    public $mode;

    /**
     * Create a new component instance.
     */
    public function __construct($message, $type = 'info', $mode = null)
    {
        $this->message = $message;
        $this->type = $type;
        $this->mode = $mode;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.includes.notice-message');
    }
}
