<section class="relative"
    x-data="{src: ''}"
    wire:poll.5s="getMessage">
    <div class="body-container body-style mt-8 lg:mt-10 mb-5 lg:mb-8">
        @if(!is_null($item) > 0)
        @php
            $thumbDir = config('constants.disks.thumbs');
            $dateFormat = config('dates.full_date_5.value');
            $timeFormat = config('dates.time_only_3.value');
            $dayFormat = config('dates.day_only_1.value');
            $dayLabels = [];
            $rCounter = 0;
            $maxReplies = config('constants.max_replies_preview');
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
            $sender = $item->sender;
            $receiver = $item->receiver;
            $readAt = $item->read_at;
            $avatar = asset("storage/$thumbDir/$sender->avatar");
            $replies = $item->replies;
            $cReplies = count($replies??[]);
            $countReplies = $this->numberForHumans($cReplies);
            $getDate = $item->created_at;
            $diffTime = $getDate->diffForHumans();
        @endphp
        <h3 class="body-header-style uppercase">
            Conversation with {{$isMyMessage?$receiver->fullname: $sender->fullname}}
        </h3>
    
        <p class="flex text-gray-900 dark:text-gray-300 opacity-60">
            <span class="me-1 text-xs">
                Sent on {{$getDate->format($dateFormat)}} ({{$getDate->diffForHumans()}}), 
                and read on @if($readAt) {{$readAt->format($dateFormat)}} @if(!$isMyMessage) by you @endif @endif.
            </span>
        </p>
    
        <div class="flex justify-between items-center mt-2 lg:mt-4">
            <div>
                <a class="link-style flex" href="{{route('messenger', ['view', $id])}}" title="Return to Message: {{$item->subject}}"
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
            <div class="rounded shadow-lg flex flex-col mt-1 lg:mt-2">
                <div class="px-6 py-4 mb-auto text-gray-800 dark:text-gray-100 dark:bg-gray-800">
                    <span class="text-lg font-semibold mb-2">
                        {{$item->subject}}
                    </span>
                    <p class="text-primary-900 dark:text-primary-200 text-sm lg:text-lg">
                        {!! $message !!}
                    </p>
                </div>
                <div class="relative px-6 py-3 flex flex-row items-center justify-between text-gray-900 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">
                    <a href="{{route('profile', [$sender->username])}}" class="text-xs font-regular flex flex-row items-center justify-center opacity-80"
                        wire:navigate>
                        <span class="mr-1">
                            <img class="size-6 rounded-full" src="{{$avatar}}" alt="{{$sender->fullname}}">
                        </span>
                        <span>
                            {{$isMyMessage?'Me': $sender->fullname}}
                        </span>
                    </a>

                    <div class="flex text-xs me-2 lg:me-3">
                        @if($cImages > 0)
                        <span class="flex items-center">
                            <svg class="size-4 lg:size-5 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            {{$countImages}}                   
                        </span>
                        @endif
                        @if($cFiles > 0)
                        <span class="flex items-center ms-2 lg:ms-3">
                            <svg class="size-4 lg:size-5 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                            </svg>
                            {{$countFiles}}
                        </span>
                        @endif
                    </div>

                    @if($isMyMessage)
                    <div class="absolute top-1 end-2 lg:end-3 flex justify-end mt-1.5 lg:mt-2.5 z-50">
                        <div class="group relative">
                            <svg class="size-6 opacity-40 hover:opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                            </svg>
                            <div class="absolute w-full h-full right-3 lg:right-5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="w-10 lg:w-12 flex items-center justify-center rounded-md py-1 text-gray-200 bg-gray-800/95 dark:text-gray-800 dark:bg-gray-200/95">
                                    <a href="{{route('messenger', ['reply', $item->id,  'x', 'editall'])}}">
                                        <svg class="size-4 lg:size-5 hover:text-secondary-300 hover:dark:text-gray-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                        </svg>                                                      
                                    </a>
                                    <a class="ms-0.5 lg:ms-1 hover:text-gray-600 hover:dark:opacity-75" href="{{route('messenger', ['reply', $item->id, 'x', 'deleteall'])}}">
                                        <svg class="size-4 lg:size-5 hover:text-secondary-300 hover:dark:text-gray-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>                                                                                                            
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                @if($countImages > 0)
                <div class="grid gap-1 md:gap-1.5 lg:gap-2 grid-cols-2 md:grid-cols-3 lg:grid-cols-3 my-2.5 px-2">
                @foreach($images as $k => $img)
                    @php
                        $getImagePath = asset("storage/$img");
                        $getThumb = asset("storage/$thumbDir/$img");
                        $getImageName = $rImagesOrig[$k]??"Image $k";
                        $getImageName = str_replace('messenger/', '', $getImageName);
                    @endphp
                    <div class="group relative">
                        <div class="absolute min-w-full min-h-full overflow-hidden bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                            <button class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                title="View {{$getImageName}}"
                                x-on:click="src='{{$getImagePath}}'">
                                <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                </svg>
                            </button>
                            
                            <a href="{{$getImagePath}}" download="{{$getImageName}}">
                                <button class="inline-flex items-center justify-center rounded-full ms-1 lg:ms-2 h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                    title="Download {{$getImageName}}">
                                    <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                    </svg>
                                </button>
                            </a>
                        </div>
                        <img src="{{$getThumb}}" class="rounded-lg inset-0 w-full h-full object-cover" />
                    </div>
                @endforeach
                </div>
                @endif

                @if($countFiles > 0)
                <div class="grid gap-1 md:gap-1.5 lg:gap-2 grid-cols-2 md:grid-cols-3 lg:grid-cols-3 my-2.5 px-2">
                @foreach($files as $k => $file)
                    @php
                        $getFilePath = asset("storage/$file");
                        $getThumb = asset("storage/$thumbDir/$file");
                        $getFileName = $filesOrig[$k]??"File $k";
                        $getFileName = str_replace('messenger/', '', $getFileName);
                        $type = substr(strrchr($getFileName, '.'), 1);
                        $extImage = config('constants.file_extensions.image');
                        $extAudio = config('constants.file_extensions.audio');
                        $extVideo = config('constants.file_extensions.video');
                        $extPdf = config('constants.file_extensions.pdf');
                    @endphp
                    <div class="group relative">
                        @if(in_array($type, $extImage))
                        <div class="absolute min-w-full min-h-full overflow-hidden bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                            <a href="{{$getFilePath}}" download="{{$getFileName}}">
                                <button class="inline-flex items-center justify-center rounded-full ms-1 lg:ms-2 h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                    title="Download {{$getFileName}}">
                                    <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                    </svg>
                                </button>
                            </a>
                            <button class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                title="View {{$getFileName}}"
                                x-on:click="src='{{$getFilePath}}'">
                                <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                </svg>
                            </button>
                        </div>
                        <img src="{{$getThumb}}" class="rounded-lg inset-0 w-full h-full object-cover" />
                        @else
                        <div class="min-w-full min-h-full overflow-hidden flex justify-items-center place-items-center">
                            @if(in_array($type, $extAudio))
                            <audio controls class="z-10 w-full h-8 lg:h-10 px-2">
                                <source src="{{$getFilePath}}" type="audio/mpeg"> 
                            </audio>
                            @elseif(in_array($type, $extVideo))
                            <video controls class="h-full">
                                <source src="{{$getFilePath}}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            @elseif(in_array($type, $extPdf))
                            <span class="flex h-8 lg:h-10 items-center gap-2 text-sm font-medium text-gray-900 dark:text-white pb-2">
                                <svg fill="none" aria-hidden="true" class="w-5 h-5 shrink-0" viewBox="0 0 20 21">
                                <g clip-path="url(#clip0_3173_1381)">
                                    <path fill="#E2E5E7" d="M5.024.5c-.688 0-1.25.563-1.25 1.25v17.5c0 .688.562 1.25 1.25 1.25h12.5c.687 0 1.25-.563 1.25-1.25V5.5l-5-5h-8.75z"/>
                                    <path fill="#B0B7BD" d="M15.024 5.5h3.75l-5-5v3.75c0 .688.562 1.25 1.25 1.25z"/>
                                    <path fill="#CAD1D8" d="M18.774 9.25l-3.75-3.75h3.75v3.75z"/>
                                    <path fill="#F15642" d="M16.274 16.75a.627.627 0 01-.625.625H1.899a.627.627 0 01-.625-.625V10.5c0-.344.281-.625.625-.625h13.75c.344 0 .625.281.625.625v6.25z"/>
                                    <path fill="#fff" d="M3.998 12.342c0-.165.13-.345.34-.345h1.154c.65 0 1.235.435 1.235 1.269 0 .79-.585 1.23-1.235 1.23h-.834v.66c0 .22-.14.344-.32.344a.337.337 0 01-.34-.344v-2.814zm.66.284v1.245h.834c.335 0 .6-.295.6-.605 0-.35-.265-.64-.6-.64h-.834zM7.706 15.5c-.165 0-.345-.09-.345-.31v-2.838c0-.18.18-.31.345-.31H8.85c2.284 0 2.234 3.458.045 3.458h-1.19zm.315-2.848v2.239h.83c1.349 0 1.409-2.24 0-2.24h-.83zM11.894 13.486h1.274c.18 0 .36.18.36.355 0 .165-.18.3-.36.3h-1.274v1.049c0 .175-.124.31-.3.31-.22 0-.354-.135-.354-.31v-2.839c0-.18.135-.31.355-.31h1.754c.22 0 .35.13.35.31 0 .16-.13.34-.35.34h-1.455v.795z"/>
                                    <path fill="#CAD1D8" d="M15.649 17.375H3.774V18h11.875a.627.627 0 00.625-.625v-.625a.627.627 0 01-.625.625z"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_3173_1381">
                                        <path fill="#fff" d="M0 0h20v20H0z" transform="translate(0 .5)"/>
                                    </clipPath>
                                </defs>
                                </svg>
                                {{$getFileName}}
                            </span>
                            @else
                            <span class="flex h-8 lg:h-10 items-center gap-2 text-sm font-medium text-gray-900 dark:text-white pb-2">
                                <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>                                          
                                {{$getFileName}}
                            </span>
                            @endif
                            <div class="w-full absolute -mt-4 ms-1 z-20 rounded-lg flex self-end justify-end">
                                <a class="rounded-full p-0.5 bg-gray-900/50" href="{{$getFilePath}}" download="{{$getFileName}}">
                                    <button class="inline-flex items-center justify-center rounded-full h-4 w-4 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                        title="Download {{$getFileName}}">
                                        <svg class="w-3 h-3 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                        </svg>
                                    </button>
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                @endforeach
                </div>
                @endif
            </div>
        </div>
    
        @if(count($replies??[]) > 0)
        <div class="mt-5 lg:mt-8">
            <h5 class="body-header-style opacity-70">
                {{count($replies??[]) > 1? 'Replies': 'Reply'}}
            </h5>
            <div class="my-2 lg:my-4 w-full grid grid-cols-3 lg:grid-cols-5">
            @foreach($replies as $reply)
            @php
                $owner = $reply->sender;
                $isMyReply = $owner->id == $user->id? true: false;
                $rMessage = $reply->message;
                $avatar = asset("storage/$thumbDir/$owner->avatar");
                $rImages = $reply->images;
                $rImagesOrig = $reply->images_orig;
                $cImages = count($rImages??[]);
                $countImages = $this->numberForHumans($cImages);
                $rFiles = $reply->files;
                $rFilesOrig = $reply->files_orig;
                $cFiles = count($rFiles??[]);
                $countFiles = $this->numberForHumans($cFiles);
                $replyCreatedAt = $reply->created_at;
                $replyReadAt = $reply->read_at;
                $dayLabel = $replyCreatedAt->format($dayFormat);
                $dateLabel = $replyCreatedAt->format($dateFormat);
                if($replyCreatedAt->isToday()) {
                    $dayLabel = 'Today';
                }
                elseif($replyCreatedAt->isYesterday()) {
                    $dayLabel = 'Yesterday';
                }
            @endphp
    
            @if(!in_array($dayLabel, $dayLabels))
                @php
                if(!in_array($dayLabel, $dayLabels)) {
                    array_push($dayLabels, $dayLabel);
                }
                @endphp
                <div class="col-span-3 lg:col-span-5 flex place-content-center">
                    <span class="opacity-70 text-primary-800 dark:text-primary-300 bg-primary-100 dark:bg-gray-800 text-xs font-medium me-2 mx-2.5 my-2 lg:my-3 px-1 py-0.5 rounded-full cursor-help"
                        title="{{$dateLabel}}">
                        {{$dayLabel}}
                    </span>
                </div>
            @endif
            <div class="{{$isMyReply? 'col-start-2 col-end-4 lg:col-start-3 lg:col-end-6': 'col-start-1 col-end-3 lg:col-start-1 lg:col-end-4'}}"
                x-key="{{$reply->id}}">
                <div class="flex items-start gap-2.5 {{$isMyReply?'justify-end': 'justify-start'}}">
                    <div class="grow-0 {{$isMyReply?'order-last': 'order-first'}}">
                        <a href="{{route('profile', [$owner->username])}}">
                            <img class="w-8 h-8 rounded-full" src="{{$avatar}}" alt="{{$owner->firstname}} image">
                        </a>
                    </div>
    
                    <div class="order-1 flex-col my-2 md:my-3 lg:my-4 w-5/6">
                        <div class="rounded-md lg:rounded-lg p-1 lg:p-3 mx-1 lg:mx-2 {{$isMyReply? 'text-gray-900 dark:text-gray-100 bg-primary-100 dark:bg-primary-800': 'text-gray-900 dark:text-gray-100 bg-gray-100 dark:bg-gray-800'}}"
                            @if($isMyReply) 
                                style="clip-path: polygon(100% 68%, 98% 9%, 100% 0%, 0 0, 0 100%, 100% 100%, 100% 89%)"
                            @else
                                style="clip-path: polygon(1% 1%, 2% 10%, 0% 25%, 0 100%, 100% 100%, 100% 0)"
                            @endif
                            >
                            <div class="relative">
                                <div class="{{$isMyReply?'pe-2 lg:pe-3': 'ps-2 lg:ps-3'}}">
                                    {!! $rMessage !!}
                                </div>
                                @if($isMyReply)
                                <div class="absolute top-1 {{$isMyReply?'-end-0.5 lg:-end-1 justify-end': '-end-1.5 lg:-end-3 justify-start'}} flex -mt-2 lg:-mt-4">
                                    <div class="group relative">
                                        <svg class="size-6 opacity-40 hover:opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                                        </svg>
                                        <div class="absolute w-full h-full -mt-1 lg:-mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            <div class="px-1 lg:px-2 flex flex-col items-center justify-center rounded-md py-1 text-gray-200 bg-gray-800/95 dark:text-gray-800 dark:bg-gray-200/95">
                                                <a href="{{route('messenger', ['reply', $item->id, $reply->id, 'edit'])}}">
                                                    <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                                    </svg>                                                      
                                                </a>
                                                <a class="ms-0.5 lg:ms-1" href="{{route('messenger', ['reply', $item->id, $reply->id, 'delete'])}}">
                                                    <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>                                                                                                            
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="flex justify-between text-xs">
                                <div class="flex">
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
                                </div>
                                <div class="flex">
                                    <span class="opacity-55">
                                        {{$replyCreatedAt->format($timeFormat)}}
                                    </span>
                                    @if(!is_null($replyReadAt) && $isMyReply)
                                    <span class="text-green-900 dark:text-green-200">
                                        @if($replyReadAt->gt($readAt))
                                        <svg class="size-4 lg:size-5" id="svg1025" version="1.1" viewBox="0 0 19.05 19.050001" 
                                            xmlns="http://www.w3.org/2000/svg" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" 
                                            xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns:svg="http://www.w3.org/2000/svg">
                                            <defs id="defs1022"/>
                                            <g id="layer1" style="opacity:1">
                                                <g id="g5435" style="stroke-width:0.620153" transform="matrix(1.6029262,0,0,1.6221431,-78.927684,-58.563399)">
                                                    <path d="m 50.403226,41.680534 1.850845,3.205761 6.003528,-5.823884" id="path25354" stroke="currentColor" style="font-variation-settings:normal;opacity:1;fill:none;fill-opacity:1;stroke-width:0.310077;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:markers fill stroke;stop-color:#000000;stop-opacity:1"/>
                                                    <path d="m 201.62234,165.64688 2.31061,4.00211 22.6905,-22.01153" id="path25356" stroke="currentColor" style="font-variation-settings:normal;opacity:1;fill:none;fill-opacity:1;stroke-width:1.17194;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:markers fill stroke;stop-color:#000000;stop-opacity:1" transform="scale(0.26458333)"/>
                                                </g>
                                            </g>
                                        </svg>
                                        @else
                                        <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        @endif
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
    
                        @if($countImages > 0)
                        <div class="grid gap-1 md:gap-1.5 lg:gap-2 grid-cols-2 md:grid-cols-3 lg:grid-cols-3 my-2.5 px-2">
                        @foreach($rImages as $k => $img)
                            @php
                                $getImagePath = asset("storage/$img");
                                $getThumb = asset("storage/$thumbDir/$img");
                                $getImageName = $rImagesOrig[$k]??"Image $k";
                                $getImageName = str_replace('messenger/', '', $getImageName);
                            @endphp
                            <div class="group relative">
                                <div class="absolute min-w-full min-h-full overflow-hidden bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                                    <button class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                        title="View {{$getImageName}}"
                                        x-on:click="src='{{$getImagePath}}'">
                                        <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                        </svg>
                                    </button>
                                    
                                    <a href="{{$getImagePath}}" download="{{$getImageName}}">
                                        <button class="inline-flex items-center justify-center rounded-full ms-1 lg:ms-2 h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                            title="Download {{$getImageName}}">
                                            <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                            </svg>
                                        </button>
                                    </a>
                                </div>
                                <img src="{{$getThumb}}" class="rounded-lg inset-0 w-full h-full object-cover" />
                            </div>
                        @endforeach
                        </div>
                        @endif
    
                        @if($countFiles > 0)
                        <div class="grid gap-1 md:gap-1.5 lg:gap-2 grid-cols-2 md:grid-cols-3 lg:grid-cols-3 my-2.5 px-2">
                        @foreach($rFiles as $k => $file)
                            @php
                                $getFilePath = asset("storage/$file");
                                $getThumb = asset("storage/$thumbDir/$file");
                                $getFileName = $rFilesOrig[$k]??"File $k";
                                $getFileName = str_replace('messenger/', '', $getFileName);
                                $type = substr(strrchr($getFileName, '.'), 1);
                                $extImage = config('constants.file_extensions.image');
                                $extAudio = config('constants.file_extensions.audio');
                                $extVideo = config('constants.file_extensions.video');
                                $extPdf = config('constants.file_extensions.pdf');
                            @endphp
                            <div class="group relative">
                                @if(in_array($type, $extImage))
                                <div class="absolute min-w-full min-h-full overflow-hidden bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                                    <a href="{{$getFilePath}}" download="{{$getFileName}}">
                                        <button class="inline-flex items-center justify-center rounded-full ms-1 lg:ms-2 h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                            title="Download {{$getFileName}}">
                                            <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                            </svg>
                                        </button>
                                    </a>
                                    <button class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                        title="View {{$getFileName}}"
                                        x-on:click="src='{{$getFilePath}}'">
                                        <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                        </svg>
                                    </button>
                                </div>
                                <img src="{{$getThumb}}" class="rounded-lg inset-0 w-full h-full object-cover" />
                                @else
                                    @if(in_array($type, $extAudio))
                                    <audio controls class="z-10 w-full h-8 lg:h-10 px-2">
                                        <source src="{{$getFilePath}}" type="audio/mpeg"> 
                                    </audio>
                                    @elseif(in_array($type, $extVideo))
                                    <video controls class="h-full">
                                        <source src="{{$getFilePath}}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                    @elseif(in_array($type, $extPdf))
                                    <span class="flex h-8 lg:h-10 items-center gap-2 text-sm font-medium text-gray-900 dark:text-white pb-2">
                                        <svg fill="none" aria-hidden="true" class="w-5 h-5 shrink-0" viewBox="0 0 20 21">
                                           <g clip-path="url(#clip0_3173_1381)">
                                              <path fill="#E2E5E7" d="M5.024.5c-.688 0-1.25.563-1.25 1.25v17.5c0 .688.562 1.25 1.25 1.25h12.5c.687 0 1.25-.563 1.25-1.25V5.5l-5-5h-8.75z"/>
                                              <path fill="#B0B7BD" d="M15.024 5.5h3.75l-5-5v3.75c0 .688.562 1.25 1.25 1.25z"/>
                                              <path fill="#CAD1D8" d="M18.774 9.25l-3.75-3.75h3.75v3.75z"/>
                                              <path fill="#F15642" d="M16.274 16.75a.627.627 0 01-.625.625H1.899a.627.627 0 01-.625-.625V10.5c0-.344.281-.625.625-.625h13.75c.344 0 .625.281.625.625v6.25z"/>
                                              <path fill="#fff" d="M3.998 12.342c0-.165.13-.345.34-.345h1.154c.65 0 1.235.435 1.235 1.269 0 .79-.585 1.23-1.235 1.23h-.834v.66c0 .22-.14.344-.32.344a.337.337 0 01-.34-.344v-2.814zm.66.284v1.245h.834c.335 0 .6-.295.6-.605 0-.35-.265-.64-.6-.64h-.834zM7.706 15.5c-.165 0-.345-.09-.345-.31v-2.838c0-.18.18-.31.345-.31H8.85c2.284 0 2.234 3.458.045 3.458h-1.19zm.315-2.848v2.239h.83c1.349 0 1.409-2.24 0-2.24h-.83zM11.894 13.486h1.274c.18 0 .36.18.36.355 0 .165-.18.3-.36.3h-1.274v1.049c0 .175-.124.31-.3.31-.22 0-.354-.135-.354-.31v-2.839c0-.18.135-.31.355-.31h1.754c.22 0 .35.13.35.31 0 .16-.13.34-.35.34h-1.455v.795z"/>
                                              <path fill="#CAD1D8" d="M15.649 17.375H3.774V18h11.875a.627.627 0 00.625-.625v-.625a.627.627 0 01-.625.625z"/>
                                           </g>
                                           <defs>
                                              <clipPath id="clip0_3173_1381">
                                                 <path fill="#fff" d="M0 0h20v20H0z" transform="translate(0 .5)"/>
                                              </clipPath>
                                           </defs>
                                        </svg>
                                        {{$getFileName}}
                                     </span>
                                    @else
                                    <span class="flex h-8 lg:h-10 items-center gap-2 text-sm font-medium text-gray-900 dark:text-white pb-2">
                                        <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>                                          
                                        {{$getFileName}}
                                     </span>
                                    @endif
                                    <div class="w-full absolute -mt-4 ms-1 z-20 rounded-lg flex items-center justify-start">
                                        <a class="rounded-full p-0.5 bg-gray-900/50" href="{{$getFilePath}}" download="{{$getFileName}}">
                                            <button class="inline-flex items-center justify-center rounded-full h-4 w-4 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50"
                                                title="Download {{$getFileName}}">
                                                <svg class="w-3 h-3 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
                                                </svg>
                                            </button>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
        
        <div class="flex place-content-center w-full my-4 lg:my-8">
            <livewire-partials.messenger-form :messageId="$id" />
        </div>
        @else
        <div class="body-center-style text-gray-900 dark:text-white text-xl lg:text-3xl">
            <div>
                <h2 class="text-4xl lg:text-9xl mb-1 font-medium text-center">
                    {{$name}}
                </h2>
                <p class="mt-2 lg:mt-4 text-center opacity-55">
                    The requested Message <span class="uppercase">(ID: {{$id??''}})</span> might have been deleted.
                </p>
                <p class="flex justify-center items-center mt-8 lg:mt-10">
                    <a class="body-button-pill-style flex" href="{{route('messenger', ['view'])}}" title="Return to Messages"
                        wire:navigate>
                        <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                        </svg>
                        <span>
                            Return
                        </span>
                    </a>
                </p>
            </div>
        </div>
        @endif
    </div>

    <template x-if="src !=''">
        <div class="w-full h-full fixed top-0 overflow-scroll z-50 bg-gray-900/95 flex justify-center items-center">
            <div class="relative p-2 lg:p-4">
                <img :src="src" class="max-h-full max-w-full rounded-md lg:rounded-xl" 
                    x-on:click.outside="src = ''" />
                <span class="rounded-full bg-red-900 dark:bg-red-200 absolute cursor-pointer top-2 right-2 lg:top-1 lg:right-1" title="Close me">
                    <svg class="size-6 text-red-200 dark:text-red-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        x-on:click="src=''">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
        </div>
    </template>
</section>
