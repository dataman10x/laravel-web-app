<?php

namespace App\View\Components\Contents;

use App\Models\ContentLarge;
use App\Models\TeamMembers;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TeamIntro extends Component
{
    protected $data;
    protected $team;
    protected $type;
    protected $status;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->data = null;
        $this->type = config('constants.content_large_keys.team_intro');
        $this->status = config('constants.boolean_enum_type_1');
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.contents.team-intro', ['content' => $this->data, 'members' => $this->team]);
    }

    public function getData()
    {
        $data = ContentLarge::whereId($this->type)->where('status', $this->status[0])->first();
        $this->team = TeamMembers::get();
        $this->data = $data->body??null;
    }
}
