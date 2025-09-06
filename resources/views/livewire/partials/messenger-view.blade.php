<section class="body-container body-style mt-3 lg:mt-5 mb-5 lg:mb-8">
    @if(!is_null($item) > 0)
    @php
        $rCounter = 0;
        $maxReplies = config('constants.max_replies_preview');
        $rOpacity = $maxReplies / 10;
        $thumbDir = config('constants.disks.thumbs');
        $dateFormat = config('dates.full_date_5.value');
        $isMyMessage = $item->owner_id == $user->id? true: false;
        $subject = $item->subject;
        $message = $item->message;
        $images = $item->images;
        $imagesOrig = $item->images_orig;
        $files = $item->files;
        $filesOrig = $item->files_orig;
        $cImages = count($images??[]);
        $countImages = $this->numberForHumans($cImages);
        $cFiles = count($files??[]);
        $countFiles = $this->numberForHumans($cFiles);
        $cAttachments = $cImages + $cFiles;
        $countAttachments = $this->numberForHumans($cAttachments);
        $sender = $item->sender;
        $receiver = $item->receiver;
        $readAt = $item->read_at;
        $isRead = !is_null($readAt)?true: false;
        $avatar = asset("storage/$thumbDir/$sender->avatar");
        $replies = $item->replies;
        $cReplies = count($replies??[]);
        $countReplies = $this->numberForHumans($cReplies);
        $getDate = $item->created_at;
        $diffTime = $getDate->diffForHumans();
        $linkTitle = $isRead?"Read on $readAt": 'New message';
    @endphp
    <h3 class="body-header-style">
        Conversation with {{$isMyMessage?$receiver->fullname: $sender->fullname}}
    </h3>

    <p class="flex text-gray-900 dark:text-gray-300 opacity-60">
        <span class="me-1 text-xs">
            Sent on {{$getDate->format($dateFormat)}} ({{$getDate->diffForHumans()}}), 
            and read on @if($readAt) {{$readAt->format($dateFormat)}} @if(!$isMyMessage) by you @endif @endif.
        </span>
    </p>

    <div class="flex justify-between mt-2 lg:mt-4">
        <div>
            <a class="link-style flex" href="{{route('messenger')}}" title="Return to Messages"
                wire:navigate>
                <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
                <span>
                    Return
                </span>
            </a>
        </div>
        <div class="flex place-items-center text-gray-900 dark:text-gray-300">
            <span class="me-2 hidden lg:block text-xs">
                with
            </span>
            <div class="py-1 text-xs font-regular mr-1 flex flex-row items-center">
                <svg class="size-4 lg:size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155">
                    </path>
                </svg>
                <span class="ms-1 text-gray-800 dark:text-gray-300">
                    {{$countReplies}}
                </span>
                <span class="ms-1 hidden lg:block text-gray-800 dark:text-gray-300">
                    Repl{{$cReplies > 1?'ies':'y'}}
                </span>
            </div>
        </div>
    </div>
    <div class="mt-2 lg:mt-4">
        <div class="rounded overflow-hidden shadow-lg flex flex-col mt-1 lg:mt-2">
            <div class="px-6 py-4 mb-auto text-gray-800 dark:text-gray-100 dark:bg-gray-800">
                <span class="text-lg font-semibold mb-2">
                    {{$item->subject}}
                </span>
                <p class="text-primary-900 dark:text-primary-200 text-sm lg:text-lg">
                    {!! $message !!}
                </p>
            </div>
            <div class="px-6 py-3 flex flex-row items-center justify-between text-gray-900 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">
                <a href="{{route('profile', [$sender->username])}}" class="text-xs font-regular flex flex-row items-center justify-center opacity-80"
                    wire:navigate>
                    <span class="mr-1">
                        <img class="size-6 rounded-full" src="{{$avatar}}" alt="{{$sender->fullname}}">
                    </span>
                    <span>
                        {{$sender->fullname}}
                    </span>
                </a>
                <div class="flex text-xs">
                    @if($cImages > 0)
                    <span class="flex items-center">
                        <svg class="size-2 lg:size-3 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        {{$countImages}}                   
                    </span>
                    @endif

                    @if($cFiles > 0)
                    <span class="flex items-center ms-2 lg:ms-3">
                        <svg class="size-2 lg:size-3 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                        </svg>
                        {{$countFiles}}                 
                    </span>
                    @endif

                    @if($cAttachments == 0)
                    <div class="flex items-center">
                        <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                        </svg>
                        <span class="ml-1 text-gray-800 dark:text-gray-300">
                            {{$countAttachments}} file{{$cAttachments > 1?'s':''}}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(count($replies??[]) > 0)
    <div class="mt-5 lg:mt-8">
        <h5 class="body-header-style opacity-70">
            Latest {{count($replies??[]) > 1? 'Replies': 'Reply'}}
        </h5>
        <div class="my-2 lg:my-4 w-full grid grid-cols-3 lg:grid-cols-5">
        @foreach($replies->reverse()->values() as $reply)
        @php
            $owner = $reply->sender;
            $isMyReply = $owner->id == $user->id? true: false;
            $rMessage = $reply->message;
            $rImages = count($reply->images??[]);
            $countImages = $this->numberForHumans($rImages);
            $rFiles = count($reply->files??[]);
            $countFiles = $this->numberForHumans($rFiles);
            $rCreatedAt = $reply->created_at;
            $getOpacity = 'opacity-60';

            if($rOpacity >= 0.1) {
                $rCounter++;
                $rOpacity -= 0.1;
                $getOpacity = "style=opacity:" . $rOpacity;
            }
            else {
                break;
            }
        @endphp
        <div class="rounded-md lg:rounded-lg p-1 lg:p-3 mx-1 lg:mx-2 my-2 md:my-3 lg:my-4 {{$isMyReply? 'col-start-2 col-end-4 lg:col-start-3 lg:col-end-6': 'col-start-1 col-end-3 lg:col-start-1 lg:col-end-4'}} {{$isMyReply? 'text-gray-900 dark:text-gray-100 bg-primary-100 dark:bg-primary-800': 'text-gray-900 dark:text-gray-100 bg-gray-100 dark:bg-gray-800'}}"
            {{$getOpacity}} x-key="{{$reply->id}}">
            <div>
                {!! $rMessage !!}
            </div>
            <div class="flex justify-between text-xs">
                <div class="flex">
                    @if($rImages == 0)
                    <span class="flex">
                        <svg class="size-2 lg:size-3 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        {{$countImages}}                   
                    </span>
                    @endif
                    @if($rFiles == 0)
                    <span class="flex ms-2 lg:ms-3">
                        <svg class="size-2 lg:size-3 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                        </svg>
                        {{$countFiles}}                 
                    </span>
                    @endif
                </div>
                <span>
                    {{$rCreatedAt->diffForHumans()}}
                </span>
            </div>
        </div>
        @endforeach
        </div>
    </div>
    @endif
    
    <div class="flex place-content-center w-full my-4 lg:my-8">
        <a class="link-style w-1/2 md:w-1/3 lg:w-1/4" href="{{route('messenger', ['reply', $item->id])}}" title="Return Message"
            wire:navigate>
            <button type="button" class="body-button-outline-style w-full">
                {{count($replies??[]) > 0?'Add Reply': 'New Reply'}}
            </button>
        </a>
    </div>
    @else
    <div class="body-center-style text-xl lg:text-3xl">
        <div>
            <h2 class="text-gray-900 dark:text-white text-4xl lg:text-9xl mb-1 font-medium text-center">
                {{$name}}
            </h2>
            <p class="mt-2 lg:mt-4 text-center">
                The requested Message <span class="uppercase">(ID: {{$id??''}})</span> might have been deleted.
            </p>
        </div>
    </div>
    @endif
</section>
