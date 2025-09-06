<?php

namespace App\View\Components\Partials;

use App\Models\ContentSmall;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class HomeTypingText extends Component
{
    public $typingText;

    public function __construct($text = null)
    {
        $this->typingText = $text;

        $this->loadData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.home-typing-text');
    }

    protected function loadData()
    {
        $key = config('constants.content_small_keys.home_typing_text');
        $text = ContentSmall::find($key);
        
        try {
            if(!is_null($text->data)) {
                $this->typingText = $text->data;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
