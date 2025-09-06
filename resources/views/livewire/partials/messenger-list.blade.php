<section class="body-container body-style mb-8 lg:mb-10">
    <h1 class="body-header-style uppercase">
        {{$type??''}} Messages found: {{count($messages??[])}}
    </h1>

    <div class="flex justify-between">
        <p class="flex">
            <span class="font-extrabold me-1 text-gray-900 dark:text-white">
                Sort:
            </span>
            <span class="ms-1 lg:ms-2">
                <a class="link-style" href="{{route('messenger')}}" title="View All Messages"
                    wire:navigate>
                    All
                </a>
            </span>
            @if($type !== 'read')
            <span class="ms-1 lg:ms-2">
                <a class="link-style" href="{{route('messenger', ['view', 'read'])}}" title="View Read Messages"
                    wire:navigate>
                    Read
                </a>
            </span>
            @endif
            @if($type !== 'unread')
            <span class="ms-1 lg:ms-2">
                <a class="link-style" href="{{route('messenger', ['view', 'unread'])}}" title="View Unread Messages"
                    wire:navigate>
                    Unread
                </a>
            </span>
            @endif
            @if($type !== 'sent')
            <span class="ms-1 lg:ms-2">
                <a class="link-style" href="{{route('messenger', ['view', 'sent'])}}" title="View Unread Messages"
                    wire:navigate>
                    Sent
                </a>
            </span>
            @endif
        </p>
        
        @if($countNew > 0)
        @php
            $allNewReplies = $this->numberForHumans($countNew);
        @endphp
        <div class="me-2 lg:me-4 text-gray-800 dark:text-gray-300">
            <a class="link-style flex" href="{{route('messenger', ['view', 'new'])}}" title="View Messages with new replies"
                wire:navigate>
                <svg class="h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z">
                    </path>
                </svg>
                <span class="ms-1">
                    {{$allNewReplies}} new
                </span>
            </a>
        </div>
        @endif
    </div>
    @if(count($messages??[]) > 0)
    <div class="mt-2 lg:mt-4">
        @foreach($messages as $item)
        @php
            $thumbDir = config('constants.disks.thumbs');
            $dateFormat = config('dates.full_date_5.value');
            $isMyMessage = $item->owner_id == $user->id? true: false;
            $subject = $item->subject;
            $message = $item->message;
            $images = $item->images;
            $imagesOrig = $item->images_orig;
            $files = $item->files;
            $filesOrig = $item->files_orig;
            $cAttachments = count($images??[]) + count($files??[]);
            $countAttachments = $this->numberForHumans($cAttachments);
            $sender = $type == 'sent'?$item->receiver: $item->sender;
            $getReadAt = $item->read_at;
            $getCreatedAt = $item->created_at;
            $isRead = !is_null($getReadAt)?true: false;
            $avatar = asset("storage/$thumbDir/$sender->avatar");
            $replies = $item->replies;
            $cReplies = count($replies??[]);
            $countReplies = $this->numberForHumans($cReplies);
            $diffTime = $getCreatedAt->diffForHumans();
            $linkTitle = $isRead?"Read on $getReadAt": 'New message';
            $nReplies = $item->getNew($user->id, $item->id, $getReadAt);
            $newReplies = $this->numberForHumans($nReplies);
        @endphp
        <div class="rounded-md lg:rounded-lg overflow-hidden shadow-lg flex flex-col mt-2 md:mt-4 lg:mt-5"
            x-key="{{$item->id}}">
            <div class="px-6 py-4 mb-auto dark:bg-gray-800">
                <a href="{{route('messenger', ['view', $item->id])}}" title="{{$linkTitle}}" class="link-style flex text-lg font-semibold transition duration-500 ease-in-out mb-2 w-auto"
                    wire:navigate>
                    @if($isRead && $isMyMessage)
                        @if($newReplies == 0)
                        <svg class="size-4 lg:size-5 text-green-900 dark:text-green-200" id="svg1025" version="1.1" viewBox="0 0 19.05 19.050001" 
                            xmlns="http://www.w3.org/2000/svg" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" 
                            xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns:svg="http://www.w3.org/2000/svg">
                            <defs id="defs1022"/>
                            <g id="layer1" style="opacity:1">
                                <g id="g5435" style="stroke-width:0.620153" transform="matrix(1.6029262,0,0,1.6221431,-78.927684,-58.563399)">
                                    <path d="m 50.403226,41.680534 1.850845,3.205761 6.003528,-5.823884" id="path25354" style="font-variation-settings:normal;opacity:1;fill:none;fill-opacity:1;stroke:#808080;stroke-width:0.310077;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:markers fill stroke;stop-color:#000000;stop-opacity:1"/>
                                    <path d="m 201.62234,165.64688 2.31061,4.00211 22.6905,-22.01153" id="path25356" style="font-variation-settings:normal;opacity:1;fill:none;fill-opacity:1;stroke:#808080;stroke-width:1.17194;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:markers fill stroke;stop-color:#000000;stop-opacity:1" transform="scale(0.26458333)"/>
                                </g>
                            </g>
                        </svg>
                        @elseif($newReplies > 0)
                        <svg class="size-4 lg:size-5 text-green-900 dark:text-green-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        @endif
                    @endif
                    <span>
                        {{$item->subject}}
                    </span>
                </a>
                <p class="text-primary-900 dark:text-primary-200 text-sm lg:text-lg line-clamp-2">
                    {!! $message !!}
                </p>
                <p class="text-gray-700 dark:text-gray-400 text-xs mt-1 lg:mt-2">
                    {{$getCreatedAt->format($dateFormat)}} ({{$getCreatedAt->diffForHumans()}})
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

                <div class="py-1 text-xs font-regular text-gray-900 dark:text-gray-300 mr-1 flex flex-row items-center opacity-60">
                    <div class="flex">
                        @if($nReplies > 0)
                        <div class="flex items-center me-2 lg:me-4">
                            <svg class="size-4 lg:size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z">
                                </path>
                            </svg>
                            <span class="ml-1 text-gray-800 dark:text-gray-300">
                                {{$newReplies}} new
                            </span>
                        </div>
                        @endif

                        @if($cReplies > 0)
                        <div class="flex items-center me-2 lg:me-4">
                            <svg class="size-4 lg:size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155">
                                </path>
                            </svg>
                            <span class="ml-1 text-gray-800 dark:text-gray-300">
                                {{$countReplies}} repl{{$cReplies > 1?'ies':'y'}}
                            </span>
                        </div>
                        @endif

                        @if($cAttachments > 0)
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
        @endforeach

        <div class="my-2 lg:my-3">
            {{$messages->links()}}
        </div>
    </div>
    @else
    <div class="body-center-style text-xl lg:text-3xl">
        <div>
            <h2 class="text-gray-900 dark:text-white text-4xl lg:text-9xl mb-1 font-medium text-center">
                {{is_null($type??null)?'Hi,':''}} {{$name}}
            </h2>
            <p class="mt-2 lg:mt-4 text-center text-gray-800 dark:text-gray-400">
                You don't have any <span class="uppercase">{{$type??''}}</span> message for now.
            </p>
        </div>
    </div>
    @endif
</section>
