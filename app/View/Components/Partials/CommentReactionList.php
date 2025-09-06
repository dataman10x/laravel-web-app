<?php

namespace App\View\Components\Partials;

use App\Models\Comments;
use App\Models\Replies;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class CommentReactionList extends Component
{
    public $data;
    public $post;
    public $category;
    public $slug;
    public $extras;
    public $cid;
    public $type;

    /**
     * Create a new component instance.
     */
    public function __construct($post, $category, $id, $extras, $cid)
    {
        $this->data = null;
        $this->post = $post;
        $this->category = $category;
        $this->slug = $id;
        $this->extras = $extras;
        $this->cid = $cid;
        $this->type = true;

        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.comment-reaction-list', ['reactions' => $this->data]);
    }

    protected function getData()
    {
        // $statusKey = config('constants.boolean_enum_type_1');
        $statusKey = config('constants.post_enum_type_1');

        $this->sanitizeStr();
        $comments = $this->type? Comments::find($this->cid): Replies::find($this->cid);
        
        try {
            $this->data = $comments->reactersAll();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function sanitizeStr()
    {
        if(str_starts_with($this->cid, 'r-')) {
            $this->cid = str_replace('r-', '', $this->cid);
            $this->type = false;
        }
    }
}
