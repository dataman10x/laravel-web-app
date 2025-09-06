<div>

    @if(!is_null($post??null))
    @php
        $thumbDir = config('constants.disks.thumbs');
        $getImg = $post->image;
        $author = $post->author;
        $image = asset("storage/$getImg");
        $avatar = asset("storage/$thumbDir/$author->avatar");
        $getCat = $post->category;
        $catName = $getCat->name;
        $getDate = $post->created_at;
        $dateString = $getDate->format('M d, Y');

        $rgCount = count($post->ratings()??[]);
        $commentRxnCount = count($post->parentCommentReactions()??[]);
        $replyRxnCount = count($post->parentReplyReactions()??[]);
        $ctCount = count($post->comments()??[]);
        $rpCount = count($post->parentReplies()??[]);
        
        $sumRxnCount = $commentRxnCount + $replyRxnCount;
        $sumCmmCount = $ctCount + $rpCount;

        $ratingCount = $post->numberForHumans($rgCount);
        $reactionCount = $post->numberForHumans($sumRxnCount);
        $commentCount = $post->numberForHumans($sumCmmCount);
        $viewsCount = $post->numberForHumans($uniqueViews);
    @endphp
    <section>
        <x-slot name="title">{{$post->title??'Blog Page'}}</x-slot>
        <x-slot name="description">{{$post->excerpt??'Blog Post for specific info'}}</x-slot>
        <x-slot name="image">{{$image}}</x-slot>

        
        @if(is_null($extras))
            @if(!is_null($getImg))
            <img src="{{$image}}" alt="{{$post->title}}" class="w-full mx-auto lg:max-h-[560px] md:max-h-[480px] rounded-t-lg lg:rounded-t-2xl" />
            @endif

            <div class="px-6 py-4 flex flex-row items-center justify-between bg-gray-100 dark:bg-gray-700 rounded-b-lg lg:rounded-b-2xl">
                <span class="py-1 text-sm font-regular mr-1 flex flex-row items-center opacity-70">
                    <svg class="size-6 text-gray-900/55 dark:text-gray-400/55" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span class="ml-1 link-style">
                        <a href="{{route('blog', [$getCat->slug])}}">
                            {{$catName}}
                        </a>
                    </span>
                </span>

                <p>
                    <button title="Number of comments" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center  items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                                {{$commentCount}}
                            </div>
                        </span>
                    </button>
                    <button title="Number of ratings" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center  items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                            {{$ratingCount}}
                            </div>
                        </span>
                    </button>
                    <button title="Number of likes" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center  items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                                {{$reactionCount}}
                            </div>
                        </span>
                    </button>
                    <button title="Number of views" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                                {{$viewsCount}}
                            </div>
                        </span>
                    </button>
                    
                </p>
            </div>
        @endif

        <h1 class="body-header-style">
            {{$post->title}}
        </h1>

        <div class="mx-auto flex gap-2 md:gap-4 justify-center items-center pt-4">
            <div class="flex gap-2 items-center">
                <img src="{{$avatar}}" alt="{{$author->fullname}}" class="h-10 w-10 rounded-full" />
                <h2 class="text-sm font-semibold dark:text-white">
                    <a href="{{route('profile', [$author->username])}}">{{$author->fullname}}</a>
                </h2>
            </div>
            <div class="dark:text-gray-500">|</div>

            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400">{{$dateString}}</h3>

            <div class="dark:text-gray-500">|</div>
            <h4 class="text-sm font-semibold text-gray-600 dark:text-gray-400">{{$getDate->diffForHumans()}}</h4>
        </div>

        <div class="py-6 lg:py-10">
            @if($extras == config('constants.post_extras.reacters') || 
                $extras == config('constants.post_extras.raters') || 
                $extras == config('constants.post_extras.commenters'))
                @if($extras == config('constants.post_extras.reacters'))
                    <x-partials.comment-reaction-list :post="$post" :category="$getCat->slug" :id="$post->slug" :extras="$extras" :cid="$cid" />
                @elseif($extras == config('constants.post_extras.commenters'))
                    <x-partials.post-commenters-list :post="$post"  :category="$getCat->slug" />
                @elseif($extras == config('constants.post_extras.raters'))
                    <x-partials.post-rating-list :post="$post" />
                @endif
            @else
            <div class="mx-auto">
                {!! $post->body !!}
            </div>

            <div class="mx-auto">
                <livewire:partials.post-rate-form :category="$getCat->slug" :id="$post->slug" />
            </div>

            <div class="mx-auto">
                <livewire:partials.post-comment :category="$getCat->slug" :id="$post->slug" />
            </div>
            @endif
        </div>
    </section>
@else
    <x-slot name="title">Blog Post not found!</x-slot>
    <x-notfound-content>
        <x-slot name="header">Oops! Not found</x-slot>
        Requested Blog Post: {{$id}} was not found and may not exist. Do check for spelling errors.
    </x-notfound-content>
@endif
</div>