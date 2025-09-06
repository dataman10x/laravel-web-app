<div x-data="{broadcasts: false, views: false, loading:false}">
    @if($newMessages > 0)
    <button type="button" class="relative inline-flex items-center p-1">
        <a href="{{route('messenger', ['view', 'unread'])}}" wire:navigate>
            <svg class="size-6 text-primary-900 dark:text-primary-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            </svg>          
        </a>
        <div class="absolute inline-flex items-center justify-center {{$newMessages > 0?'animate-pulse':''}} w-5 h-5 text-xs text-white bg-red-500 dark:text-red-50 dark:bg-red-800 border-1 border-white rounded-full -top-2 -end-2 dark:border-gray-900">
            {{$newMessages}}
        </div>
    </button>
    @endif
    @if($total > 0)
    <button type="button" class="relative inline-flex items-center p-1 animate-bounce"
        x-on:click="broadcasts = !broadcasts; loading = !loading" wire:click="getData">
        <svg class="size-6 text-primary-900 dark:text-primary-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" />
        </svg>
        <span class="sr-only">Notifications</span>
        <div class="absolute inline-flex items-center justify-center w-5 h-5 text-xs text-white bg-red-500 dark:text-red-50 dark:bg-red-800 border-1 border-white rounded-full -top-2 -end-2 dark:border-gray-900">
            {{$total??0}}
        </div>
    </button>
    @else
    <button type="button" class="relative inline-flex items-center p-1">
        <a href="{{route('broadcasts')}}" wire:navigate>
            <svg class="size-6 text-primary-900 dark:text-primary-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" />
            </svg>
        </a>
    </button>
    @endif
    <button type="button" class="relative inline-flex items-center p-1"
        x-on:click="views = !views; loading = !loading">
        <svg class="size-6 text-primary-900 dark:text-primary-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        <span class="sr-only">Views</span>
        <div class="absolute inline-flex items-center justify-center w-5 h-5 text-xs text-white bg-red-500 dark:text-red-50 dark:bg-red-800 border-1 border-white rounded-full -top-2 -end-2 dark:border-gray-900">
            {{$uniqueViews}}
        </div>
    </button>

    <div class="absolute top-20 left-0 lg:top-17 z-10 w-full rounded mt-1 bg-primary-100/90 border-primary-200/90 shadow-sm border-y dark:bg-primary-800/90 dark:border-primary-600/90"
        x-cloak x-show="broadcasts" x-transition.opacity x-on:click.outside="broadcasts = false; loading = false" >
        <svg class="absolute bottom-full right-4 text-primary-100/80 dark:text-primary-800/80" width="30" height="20" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
            <polygon points="15, 0 30, 20 0, 20" fill="rgb(219 234 254 / 0.8)"/>
        </svg>
        <div class="w-full px-4 py-5 mx-auto text-sm text-primary-900 dark:text-primary-100 md:px-6">
            <div class="py-5 px-4 mx-auto max-w-screen-xl text-gray-900 dark:text-white md:px-6">
                <ul class="grid md:grid-cols-2 lg:grid-cols-3 gap-1 md:gap-2 lg:gap-3" aria-labelledby="mega-menu-full-cta-button"
                    live:model="$broadcastData">
                    @if(count($broadcastData??[]) > 0)
                        @foreach($broadcastData as $item)
                        <li id="{{$item->id}}" class="rounded bg-primary-50 dark:bg-primary-900">                
                            <a href="{{route('broadcasts', [$item->id])}}" class="flex h-full p-3 rounded-lg hover:bg-primary-100 hover:dark:bg-primary-950"
                                wire:navigate>
                                <span class="size-6 md:size-8 lg:size-10 me-0 md:me-1 lg:me-2 text-gray-900/35 dark:text-white/35">
                                    {!! svg($item->icon)->toHtml() !!}
                                </span>
                                <div class="grow">
                                    <div class="font-semibold">{{$item->title}}</div>
                                    <span class="text-sm font-light text-gray-500 dark:text-gray-400">
                                        {{$item->broadcast}}
                                    </span>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    @else
                    <li>
                        <div class="text-gray-500 dark:text-gray-400">
                            <x-partials.loading-dots h="4" w="4" x-cloak x-show="loading" />
                            <span x-cloak x-show="!loading">
                                --- No Broadcast was found ---
                            </span>
                        </div>
                    </li>
                    @endif
                </ul>
                <div class="mt-4 md:mt-6">
                    <h2 class="mb-1 font-semibold text-black dark:!text-gray-200">Our Broadcasts</h2>
                    <div class="lg:flex">
                        <p class="mb-2 text-black dark:!text-gray-300">
                            {{$total??0}} dynamically generated broadcasts
                        </p>
                        <a href="{{route('broadcasts')}}" class="ms-4 inline-flex items-center text-sm font-medium text-primary-800 hover:underline hover:text-primary-500 dark:text-primary-200 hover:dark:text-primary-50"
                            wire:navigate>
                            Explore All Broadcasts 
                            <span class="sr-only">Explore All Broadcasts  </span>
                            <svg class="w-3 h-3 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute top-20 left-0 lg:top-17 z-10 w-full rounded mt-1 bg-primary-100/90 border-primary-200/90 shadow-sm border-y dark:bg-primary-800/90 dark:border-primary-600/90"
    x-cloak x-show="views" x-transition.opacity x-on:click.outside="views = false; loading = false" >
        <svg class="absolute bottom-full right-4 text-primary-100/80 dark:text-primary-800/80" width="30" height="20" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
            <polygon points="15, 0 30, 20 0, 20" fill="rgb(219 234 254 / 0.8)"/>
        </svg>
        <div class="w-full px-4 py-5 mx-auto text-sm text-primary-900 dark:text-primary-100 md:px-6">
            <div class="py-5 px-4 mx-auto max-w-screen-xl text-gray-900 dark:text-white md:px-6">
                <h2 class="mb-1 text-center font-semibold text-black dark:!text-gray-200">{{$pageName??'Site'}} Unique Views</h2>
                <p class="mt-3 lg:mt-4 mb-2 text-center text-4xl text-black dark:!text-gray-300">
                    {{$uniqueViews}}
                </p>
            </div>
        </div>
    </div>
</div>
