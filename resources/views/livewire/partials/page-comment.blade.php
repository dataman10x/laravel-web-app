<div class="div-center-style mt-body-md lg:mt-body-lg">
    @if(!is_null($user??null) && $authComment)
    <div class="mx-auto flex w-full flex-col border rounded-lg text-gray-800 dark:text-gray-300 bg-white dark:bg-gray-900 p-3 lg:p-5"
        x-data="{spinner: $wire.entangle('loading')}">
        <h2 class="title-font mb-1 text-lg font-medium">Add Comment</h2>
        <p class="mb-5 leading-relaxed">
            {{$user->fullname}}, your comment will be listed immediately you click comment button
        </p>
        <div class="mb-4">
            <label for="comment" class="text-sm leading-7">Your Comment</label>
            <textarea id="comment" name="comment" class="h-32 w-full resize-none rounded border text-gray-700 dark:text-gray-300 border-gray-300 bg-white dark:bg-gray-800 py-1 px-3 text-base leading-6 outline-none transition-colors duration-200 ease-in-out focus:border-primary-500 focus:ring-2 focus:ring-primary-200"
                wire:model="comment"></textarea>
            <p class="text-right text-xs italic opacity-45">
                words: {{str_word_count($comment)}}
            </p>
        </div>
        
        @if($success || $error)
        <div class="flex justify-end">
            @if($error)
            <span class="text-xs mb-1 text-red-800 dark:text-red-300">
                {{$error}}
            </span>
            @endif
            @if($success)
            <span class="text-xs mb-1 text-green-800 dark:text-green-300">
                {{$success}}
            </span>
            @endif
        </div>
        @endif

        <div class="flex justify-end">
            <button class="rounded border-0 w-1/2 md:w-1/3 lg:w-1/5 text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300 py-2 px-6 text-lg focus:outline-none"
                wire:click="addComment"
                x-on:click="spinner=true"
                x-text="spinner? 'Saving...': 'Save'">
            </button>
        </div>
        <p class="mt-3 text-xs text-center">
            Feel free to <a class="link-style" href="{{route('pages', [$id, 'commenters'])}}">view users</a> who had commented.
        </p>
    </div>
    @elseif(is_null($user??null) && $authComment)
    <p class="text-gray-800 dark:text-gray-400">
        Login to Comment
    </p>
    @endif

    @if(!$authComment)
    <section class="w-full text-gray-800 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 my-body-md lg:my-body-lg py-4 lg:py-8 rounded-md lg:rounded-lg">
        <h3 class="text-center font-extrabold text-lg lg:text-3xl">
            Comment is unavailable
        </h3>
        
        <ul class="justify-items-center mt-4 lg:mt-6" x-data="{messages: $wire.entangle('authDeniedMessages')}">
            <template x-for="(item, index) in Object.values(messages)" :key="index">
                <li class="my-1 lg:my-2" x-text="item"></li>
            </template>
        </ul>
    </section>
    @endif

    @if(count($comments??[]) > 0 && $authComment)
    <section class="w-full text-gray-900 dark:text-gray-50 bg-gray-100 dark:bg-gray-800 my-body-md lg:my-body-lg py-4 lg:py-8 rounded-md lg:rounded-lg">
        <div class="mx-auto px-4"
            x-data="{citems:[], crxns:[], loadingR: $wire.entangle('loadingR'), alart: $wire.entangle('alart'),  alartId: $wire.entangle('alartId')}">
            <h2 class="text-2xl font-bold mb-4">Users Comments</h2>
            <div class="space-y-4">
            @foreach($comments as $userComment)
            @php
            $svgIcons = config('constants.reactions_icons');
            $thumbDir = config('constants.disks.thumbs');
            $alartId = $userComment->id;
            $author = $userComment->commenter;
            $replies = $userComment->replies();
            $reactions = $userComment->reactions();
            $reacters = $userComment->reacters();
            $avatar = asset("storage/$thumbDir/$author->avatar");
            $getDate = $userComment->created_at->format('M d, Y');
            $getDiffHuman = $userComment->created_at->diffForHumans();
            $likeSvg = svg($svgIcons['like']['icon'])->toHtml();
            $loveSvg = svg($svgIcons['love']['icon'])->toHtml();
            $dislikeSvg = svg($svgIcons['dislike']['icon'])->toHtml();
            $sadSvg = svg($svgIcons['sad']['icon'])->toHtml();
            @endphp
                <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow"
                    wire:key="reply{{$userComment->id}}">
                    <div class="flex items-center mb-2">
                        <a href="{{route('profile', [$author->username])}}">
                            <img src="{{$avatar}}" alt="{{$author->fullname}}" title="view {{$author->fullname}} profile" class="w-10 h-10 rounded-full mr-3">
                        </a>
                    <div>
                        <h3 class="font-semibold">{{$author->fullname}}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">since {{$getDate}} ({{$getDiffHuman}})</p>
                    </div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-200">
                        {{$userComment->comment}}
                    </p>
                    <div class="flex justify-between">
                        <div class="flex items-center mt-2">
                            <button class="flex text-primary-800 hover:text-primary-900 dark:text-gray-400 hover:dark:text-gray-500 mr-2"
                                x-on:mouseover="crxns.push({{$userComment->id}})" x-cloak x-show="!crxns.includes({{$userComment->id??null}})" x-transition.opacity>
                                {!! $likeSvg !!}
                                <span>{{$svgIcons['like']['name']}}</span>
                            </button>
                            <div class="flex me-2 mb-3 lg:me-3 lg:mb-4" x-cloak x-show="crxns.includes({{$userComment->id??null}})"
                                x-on:click="loadingR=true; alartId='{{$alartId}}'; alart='processing...'"
                                x-transition.opacity x-on:click.outside="crxns.splice(crxns.indexOf({{$userComment->id}}, 1));">
                                <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                    wire:key="like-{{$userComment->id}}"
                                    wire:click="addCommentReaction({{$userComment->id}}, 'like');">
                                    {!! $likeSvg !!}
                                    <span class="text-xs lg:text-sm self-center">{{$svgIcons['like']['name']}}</span>
                                </button>
                                <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                    wire:key="love-{{$userComment->id}}"
                                    wire:click="addCommentReaction({{$userComment->id}}, 'love');  loadingR=true">
                                    {!! $loveSvg !!}
                                    <span class="text-xs lg:text-sm">{{$svgIcons['love']['name']}}</span>
                                </button>
                                <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                    wire:key="dislike-{{$userComment->id}}"
                                    wire:click="addCommentReaction({{$userComment->id}}, 'dislike');  loadingR=true">
                                    {!! $dislikeSvg !!}
                                    <span class="text-xs lg:text-sm">{{$svgIcons['dislike']['name']}}</span>
                                </button>
                                <button class="size-6 lg:size-8 ms-4 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                    wire:key="sad-{{$userComment->id}}"
                                    wire:click="addCommentReaction({{$userComment->id}}, 'sad');  loadingR=true">
                                    {!! $sadSvg !!}
                                    <span class="text-xs lg:text-sm">{{$svgIcons['sad']['name']}}</span>
                                </span>
                            </div>

                            <button class="text-gray-500 hover:text-gray-600 dark:text-gray-400 hover:dark:text-gray-500"
                                x-on:click="citems.push({{$userComment->id}}); loadingR=false" x-cloak x-show="!citems.includes({{$userComment->id??null}})" x-transition.opacity>
                                Reply
                            </button>
    
                            <div class="flex" x-cloak x-show="citems.includes({{$userComment->id??null}})"
                                x-transition.opacity x-on:click.outside="citems.splice(citems.indexOf({{$userComment->id}}, 1))">
                                <input name="reply" class="h-8 w-2/3 resize-none rounded border text-gray-700 dark:text-gray-300 border-gray-300 bg-white dark:bg-gray-800 py-1 px-3 text-base leading-6 outline-none transition-colors duration-200 ease-in-out focus:border-primary-500 focus:ring-2 focus:ring-primary-200"
                                    wire:change="insertReply({{$userComment->id}}, event.target.value)" placeholder="Add your reply" />
                                <button class="ms-1 text-gray-500 hover:text-gray-600 dark:text-gray-400 hover:dark:text-gray-500"
                                    wire:click="addReply({{$userComment->id}})"
                                    x-on:click="loadingR=true"
                                    x-text="loadingR? 'Saving...': 'Save'">
                                </button>
                            </div>
                        </div>

                        @if(count($reacters??[]) > 0)
                        @php
                            $counter = 0;
                            $limit = config('constants.max_comment_avatars_display');
                            $extras = config('constants.post_extras.reacters');
                        @endphp
                        <div class="flex justify-center items-center">
                            @if($counter <= $limit)
                            <span class="link-style opacity-40 me-1 lg:me-2">
                                <a href="{{route('pages', [$id, $extras, $userComment->id])}}">
                                    {{$this->numberForHumans(count($reacters??[]))}}
                                </a>
                            </span>
                            @endif

                            <div class="flex items-center -space-x-4 lg:-space-x-3">
                            @foreach($reacters as $reacter)
                                @php
                                    $cavatar = asset("storage/$thumbDir/$reacter->avatar");
                                    $counter++;
                                @endphp
                                @if($counter <= $limit)
                                <a href="{{route('profile', [$reacter->username])}}">
                                    <img src="{{$cavatar}}" alt="{{$reacter->fullname}}" title="view {{$reacter->fullname}} profile" class="w-6 h-6 rounded-full border mr-1">
                                </a>
                                @endif
                            @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="text-xs mb-1 text-orange-800 dark:text-orange-300"
                        x-cloak x-show="alartId=='{{$alartId}}'" x-transition.opacity
                        x-text="alart">
                    </div>
                </div>

                @if(count($replies??[]) > 0)
                    @foreach($replies as $userReply)
                    @php
                    $thumbDir = config('constants.disks.thumbs');
                    $alartId = $userReply->id;
                    $rauthor = $userReply->replyer;
                    $ravatar = asset("storage/$thumbDir/$rauthor->avatar");
                    $rgetDate = $userReply->created_at->format('M d, Y');
                    $rgetDiffHuman = $userReply->created_at->diffForHumans();
                    $rpreactions = $userReply->reactions();
                    $rpreacters = $userReply->reacters();
                    $rpsvg = svg($svgIcons['like']['icon'])->toHtml();
                    @endphp
                    <div class="bg-white dark:bg-gray-700 p-4 ms-8 lg:ms-16 rounded-lg shadow"
                        wire:key="reply{{$userReply->id}}">
                        <div class="flex items-center mb-2">
                            <a href="{{route('profile', [$rauthor->username])}}">
                                <img src="{{$ravatar}}" alt="{{$rauthor->fullname}}" title="view {{$rauthor->fullname}} profile" class="w-10 h-10 rounded-full mr-3">
                            </a>
                        <div>
                            <h3 class="font-semibold">{{$rauthor->fullname}}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">since {{$rgetDate}} ({{$rgetDiffHuman}})</p>
                        </div>
                        </div>
                        <p class="text-gray-700 dark:text-gray-200">
                            {{$userReply->reply}}
                        </p>
                        <div class="flex justify-between">
                            <div class="flex items-center mt-2">
                                <button class="size-6 flex text-primary-800 hover:text-primary-900 dark:text-gray-400 hover:dark:text-gray-500 mr-2"
                                    x-on:mouseover="crxns.push({{$userReply->id}})" x-cloak x-show="!crxns.includes({{$userReply->id??null}})" x-transition.opacity>
                                    {!! $rpsvg !!}
                                    <span>{{$svgIcons['like']['name']}}</span>
                                </button>
                                <div class="flex me-2 mb-3 lg:me-3 lg:mb-4" x-cloak x-show="crxns.includes({{$userReply->id??null}})"
                                    x-on:click="loadingR=true; alartId='{{$alartId}}'; alart='processing...'"
                                    x-transition.opacity x-on:click.outside="crxns.splice(crxns.indexOf({{$userReply->id}}, 1));">
                                    <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                        wire:key="like-{{$userReply->id}}"
                                        wire:click="addReplyReaction({{$userReply->id}}, 'like'); loadingR=true">
                                        {!! $likeSvg !!}
                                        <span class="text-xs lg:text-sm self-center">{{$svgIcons['like']['name']}}</span>
                                    </button>
                                    <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                        wire:key="love-{{$userReply->id}}"
                                        wire:click="addReplyReaction({{$userReply->id}}, 'love'); loadingR=true">
                                        {!! $loveSvg !!}
                                        <span class="text-xs lg:text-sm">{{$svgIcons['love']['name']}}</span>
                                    </button>
                                    <button class="size-6 lg:size-8 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                        wire:key="dislike-{{$userReply->id}}"
                                        wire:click="addReplyReaction({{$userReply->id}}, 'dislike'); loadingR=true">
                                        {!! $dislikeSvg !!}
                                        <span class="text-xs lg:text-sm">{{$svgIcons['dislike']['name']}}</span>
                                    </button>
                                    <button class="size-6 lg:size-8 ms-4 mx-2 opacity-45 hover:opacity-90 text-gray-800 hover:text-primary-800 dark:text-gray-300 hover:dark:text-primary-100"
                                        wire:key="sad-{{$userReply->id}}"
                                        wire:click="addReplyReaction({{$userReply->id}}, 'sad'); loadingR=true">
                                        {!! $sadSvg !!}
                                        <span class="text-xs lg:text-sm">{{$svgIcons['sad']['name']}}</span>
                                    </span>
                                </div>
                            </div>
    
                            @if(count($rpreacters??[]) > 0)
                            @php
                                $rpcounter = 0;
                                $limit = config('constants.max_comment_avatars_display');
                            @endphp
                            <div class="flex justify-center items-center">
                                @if($rpcounter <= $limit)
                                <span class="link-style opacity-40 me-1 lg:me-2">
                                    <a href="{{route('pages', [$id, $extras, 'r-' . $userReply->id])}}">
                                        {{$this->numberForHumans(count($rpreacters??[]))}}
                                    </a>
                                </span>
                                @endif
    
                                <div class="flex items-center -space-x-4 lg:-space-x-3">
                                @foreach($rpreacters as $rpreacter)
                                    @php
                                        $rpcavatar = asset("storage/$thumbDir/$rpreacter->avatar");
                                        $rpcounter++;
                                    @endphp
                                    @if($rpcounter <= $limit)
                                    <a href="{{route('profile', [$rpreacter->username])}}">
                                        <img src="{{$rpcavatar}}" alt="{{$rpreacter->fullname}}" title="view {{$rpreacter->fullname}} profile" class="w-6 h-6 rounded-full border mr-1">
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="text-xs mb-1 text-orange-800 dark:text-orange-300"
                            x-cloak x-show="alartId=='{{$alartId}}'" x-transition.opacity
                            x-text="alart">
                        </div>
                    </div>
                    @endforeach
                @endif
            @endforeach
            </div>

            <div class="mt-3 lg:mt-4">
                {{$comments->links()}}
            </div>
        </div>
    </section>
    @endif
</div>