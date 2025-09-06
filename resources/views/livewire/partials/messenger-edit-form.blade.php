<div class="body-container h-screen mt-body-md lg:mt-body-xl relative"
    x-data="{loading: $wire.entangle('loading'), isDeleted: $wire.entangle('isDeleted')}">
    @if($isMine)
    <div class="w-full">
        @if($extras == 'delete' || $extras == 'deleteall')
            <div class="opacity-75 flex justify-between items-center">
                <a class="link-style flex" href="{{route('messenger', [$extras == 'editall'?'view': 'reply', $messageId, $replyId])}}" title="Return to Message {{$extras == 'editall'?'message':'responses'}}"
                    wire:navigate>
                    <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                    <span>
                        Return
                    </span>
                </a>
            </div>
            
            <div class="w-full flex flex-col place-items-center"
                x-cloak x-show="!isDeleted">
                <h4 class="text-gray-900 dark:text-white text-xl lg:text-3xl mt-5 lg:mt-8">
                    You are about deleting your {{$extras == 'deleteall'?'Message': 'Reply'}}
                </h4>
                <p class="mt-5 lg:mt-8">
                    <button class="body-button-pill-style ms-0.5 lg:ms-1 flex items-center"
                        wire:click="deleteMessge"
                        x-on:click="loading=true"
                        x-bind:disabled="loading">
                        <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span
                            x-text="loading?'Deleting...':'Delete'">
                        </span>
                    </button>
                </p>
            </div>
            <div class="w-full flex flex-col place-items-center"
                x-cloak x-show="isDeleted">
                <h4 class="text-gray-900 dark:text-white text-xl lg:text-3xl mt-5 lg:mt-8">
                    Requested {{$extras == 'deleteall'?'Message': 'Reply'}} was deleted
                </h4>
                <p class="mt-5 lg:mt-8">
                    Redirecting back... 
                </p>
                @php
                    if($isDeleted) {
                        redirect()->route('messenger', ['view']);
                    }
                @endphp
            </div>
        @else
            <div class="opacity-75 flex justify-between items-center mb-5 lg:mb-8">
                <a class="link-style flex" href="{{route('messenger', [$extras == 'editall'?'view': 'reply', $messageId, $replyId])}}" title="Return to Message {{$extras == 'editall'?'message':'responses'}}"
                    wire:navigate>
                    <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                    <span>
                        Return
                    </span>
                </a>
                <a class="link-style ms-0.5 lg:ms-1 flex items-center" href="{{route('messenger', ['reply', $messageId, $replyId, $extras == 'editall'?'deleteall': 'delete'])}}">
                    <svg class="size-4 lg:size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span>
                        delete instead
                    </span>
                </a>
            </div>

            <livewire-partials.messenger-form :messageId="$messageId" :reply="$replyId" :extras="$extras" />
        
        @endif
    </div>
    @else
        <div class="text-gray-900 dark:text-white">
            <h2 class=" text-4xl lg:text-9xl mb-1 font-medium text-center">
                {{$user->fullname}}
            </h2>
            <p class="opacity-45 mt-4 lg:mt-6 w-full px-2 lg:px-4 text-center">
                You are not authorized to edit or delete the requested message.
            </p>
        </div>
    @endif
</section>
