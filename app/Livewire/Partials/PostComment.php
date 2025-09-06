<?php

namespace App\Livewire\Partials;

use App\Models\Comments;
use App\Models\Posts;
use App\Models\Replies;
use App\Models\SettingsApp;
use App\Traits\NumbersUtility;
use App\Traits\SmartNotify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class PostComment extends Component
{
    use NumbersUtility, SmartNotify;

    public $id;
    public $category;
    public $comment;
    public $reply;
    public $replyArr;
    public $error;
    public $success;
    public $errorR;
    public $successR;
    public $loading;
    public $alart;
    public $alartId;
    public $loadingR;
    public $user;
    public $authComment;
    public $authReact;
    public $authDeniedMessages;
    protected $data;

    public function mount($id = null, $category = null)
    {
        $this->id = $id;
        $this->category = $category;
        $this->user = Auth::user()??null;
        $this->error = null;
        $this->success = null;
        $this->errorR = null;
        $this->successR = null;
        $this->loading = false;
        $this->loadingR = false;
        $this->alart = null;
        $this->alartId = null;
        $this->comment = null;
        $this->replyArr = [];
        $this->data = null;
        $this->authComment = true;
        $this->authReact = true;
        $this->authDeniedMessages = [];

        $this->getComments();
    }

    public function render()
    {
        return view('livewire.partials.post-comment', ['comments' => $this->data]);
    }

    public function addComment()
    {
        $this->loading = true;
        $this->error = null;
        $this->success = null;
        $err = [];

        if(is_null($this->comment)) {
            array_push($err, 'Enter your comment');
        }

        $wrds = str_word_count($this->comment);
        $chars = strlen($this->comment);

        if($wrds < config('constants.min_comment_words')) {
            array_push($err, "Your comment has $wrds word(s) which are too few and may not be saved");
        }
        
        if($chars > config('constants.max_comment_chars')) {
            array_push($err, "Your comment has $chars char(s) which are too many and may not be saved");
        }

        if(count($err) > 0) {
            $this->error = implode('; ', $err);
            $this->loading = false;
        }
        else {
            $post = Posts::where('slug', $this->id)->first();
            $post->comment($this->comment);
            $this->success = "Your comment was saved";
            $this->loading = false;
        }

        $this->getComments();
    }

    public function insertReply($id, $value)
    {
        try {
            $this->replyArr[$id] = $value;
        } catch (\Throwable $th) {
            array_push($this->replyArr, ["$id" => $value]);
        }
    }

    public function insertResponse($id, $value)
    {
        $successType = config('constants.notice_types.success');
        $errorType = config('constants.notice_types.danger');
        $this->alartId = $id;

        // $this->smartNotice($value, 'Response', !is_null($this->successR)? $successType: $errorType);
        $this->alart = $value;
    }

    public function addReply($id = null)
    {
        $this->loadingR = true;
        $this->errorR = null;
        $this->successR = null;
        $err = [];

        $reply = $this->replyArr[$id]??null;

        if(is_null($reply)) {
            array_push($err, 'Enter your reply');
        }
        else {
            $chars = strlen($reply);
    
            if($chars == 1) {
                array_push($err, "Your reply contains only a single letter and may not be saved");
            }
            
            if($chars > config('constants.max_comment_chars')) {
                array_push($err, "Your reply has $chars char(s) which are too many and may not be saved");
            }
        }

        if(count($err) > 0) {
            $this->errorR = implode('; ', $err);
            // $this->loadingR = false;
            $this->insertResponse($id, $this->errorR);
        }
        else {
            $comment = Comments::find($id);
            $comment->reply($reply);
            $this->successR = "Your reply was saved";
            // $this->loadingR = false;
            $this->insertResponse($id, $this->successR);
        }

        $this->getComments();
    }

    public function addCommentReaction($id = null, $type = 'like')
    {
        $svgIcons = config('constants.reactions_icons');
        $this->alartId = $id;

        try {
            $getType = $svgIcons[$type]['icon'];
            $successR = "Your reaction was saved";

            switch ($type) {
                case 'like':
                    $successR = "You liked this";
                    break;
                case 'love':
                    $successR = "You loved this";
                    break;
                case 'dislike':
                    $successR = "You disliked this";
                    break;
                case 'sad':
                    $successR = "You were saddened";
                    break;
                
                default:
                    # code...
                    break;
            }

            if($this->authReact) {
                $comment = Comments::find($id);
                $comment->reactOnce($getType);
                $this->successR = $successR;
                $this->insertResponse($id, $this->successR);
            }
            else {
                $this->errorR = implode('; ', $this->authDeniedMessages);
                $this->insertResponse($id, $this->errorR);
            }

        } catch (\Throwable $th) {
            $this->errorR = "Your reaction was not saved";
            $this->insertResponse($id, $this->errorR);
        }
        
        $this->getComments();
    }

    public function addReplyReaction($id = null, $type = 'like')
    {
        $svgIcons = config('constants.reactions_icons');
        $this->alartId = $id;

        try {
            $getType = $svgIcons[$type]['icon'];
            $successR = "Your reaction was saved";

            switch ($type) {
                case 'like':
                    $successR = "You liked this";
                    break;
                case 'love':
                    $successR = "You loved this";
                    break;
                case 'dislike':
                    $successR = "You disliked this";
                    break;
                case 'sad':
                    $successR = "You were saddened";
                    break;
                
                default:
                    # code...
                    break;
            }

            if($this->authReact) {
                $comment = Replies::find($id);
                $comment->reactOnce($getType);
                $this->successR = $successR;
                $this->insertResponse($id, $this->successR);
            }
            else {
                $this->errorR = implode('; ', $this->authDeniedMessages);
                $this->insertResponse($id, $this->errorR);
            }
            
        } catch (\Throwable $th) {
            $this->errorR = "Your reaction was not saved";
            $this->insertResponse($id, $this->errorR);
        }
        
        $this->getComments();
    }

    protected function getComments()
    {
        $post = Posts::where('slug', $this->id)->first();
        $this->data = $post->comments();

        $this->authDeniedMessages = [];
        $this->checkCommentAuth($post);
        $this->checkReactionAuths();
    }

    protected function checkCommentAuth($data)
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        $appKeys = config('constants.settings_app_keys');
        try {
            $isActive = $booleanEnums[0];

            if($data->allow_comments !== $isActive) {
                $this->authComment = false;
                array_push($this->authDeniedMessages, 'Author disabled comments');
            }

            $dbAuthComment = SettingsApp::find($appKeys['users_can_comment']);
            if($dbAuthComment->status !== $isActive) {
                $this->authComment = false;
                array_push($this->authDeniedMessages, 'Admin disabled comments across app.');
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function checkReactionAuths()
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        $appKeys = config('constants.settings_app_keys');
        try {
            $isActive = $booleanEnums[0];

            $dbAuthReact = SettingsApp::find($appKeys['users_can_react']);
            if($dbAuthReact->status !== $isActive) {
                $this->authReact = false;
                array_push($this->authDeniedMessages, 'Admin disabled reactions across app.');
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
