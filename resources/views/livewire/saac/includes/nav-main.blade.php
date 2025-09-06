<nav class="sticky top-0 left-0 w-full z-50 section-shadow bg-primary-50/95 dark:bg-primary-900/95"
    x-data="{open: false}">
    <div class="w-full" wire:offline>
        <div class="w-full flex justify-center">
            <div class="w-2/3 lg:w-1/2 flex items-center rounded-b-md justify-center px-2 lg:px-4 text-xs text-gray-900 bg-red-100 dark:text-gray-50 dark:bg-gray-800">
                <svg class="size-6 text-red-800 dark:text-red-100" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>          
                <span>
                    You're offline. Connect to view updated content.
                </span>
            </div>
        </div>
   </div>
    <div class="flex flex-wrap justify-between max-w-screen py-2 lg:py-3 body-container"
        x-data="{menu: false, search: true}" x-init="menu=window.innerWidth > 1023" @resize.window="menu=window.innerWidth & search > 1023">
        <a href="{{route('saac.home')}}" class="flex items-center space-x-3 rtl:space-x-reverse"
            wire:navigate>
            <img src="{{asset('saac-files/logo.png')}}" class="h-8 rounded-full" alt="{{config('saac.app_name')}} Logo" />
            <h1 class="font-header-text self-center hidden md:block text-2xl font-semibold whitespace-nowrap text-primary-800 dark:text-white">
                {{config('saac.app_name')}}
            </h1>
        </a>
        <div class="flex items-center lg:order-2 space-x-1 lg:space-x-2 rtl:space-x-reverse"
         x-data="{account: false}" @resize.window="account=window.innerWidth > 1023">
            <div class="cursor-pointer" x-cloak x-show="search" x-on:click="search = !search">
                <svg class="ml-auto h-5 px-2 text-primary-900 dark:text-primary-100" aria-hidden="true" focusable="false" data-prefix="far" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-search fa-w-16 fa-9x"><path fill="currentColor" d="M508.5 468.9L387.1 347.5c-2.3-2.3-5.3-3.5-8.5-3.5h-13.2c31.5-36.5 50.6-84 50.6-136C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c52 0 99.5-19.1 136-50.6v13.2c0 3.2 1.3 6.2 3.5 8.5l121.4 121.4c4.7 4.7 12.3 4.7 17 0l22.6-22.6c4.7-4.7 4.7-12.3 0-17zM208 368c-88.4 0-160-71.6-160-160S119.6 48 208 48s160 71.6 160 160-71.6 160-160 160z"></path></svg>
            </div>
            <div x-cloak x-show="search">
                <livewire:partials.broadcasts-nav />
            </div>

            
            @auth
            @php
                $user = auth()->user();
                $avatar = $user->avatar;
                $avatarPath = asset("storage/$avatar");
            @endphp
            <div class="relative" x-cloak x-show="search">
                <div x-on:click="account = !account" class="cursor-pointer">
                    @if(!is_null($avatar??null))
                    <img class="w-10 h-10 rounded-full" src="{{asset($avatarPath)}}" alt="Rounded avatar" />
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-8 text-primary-800 dark:text-primary-300">
                        <path fillRule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clipRule="evenodd" />
                    </svg>
                    @endif
                </div>
                
                <div class="items-center min-w-36 absolute right-0 md:-right-10 rounded py-4 bg-primary-950 dark:bg-primary-200"
                x-cloak x-show="account" x-transition.opacity x-on:click.outside="account = false" >
                    <ul class="flex flex-col mt-4 font-medium md:mt-0">
                        <li class="flex items-center ms-2 ps-2 hover:bg-primary-900 hover:dark:bg-primary-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-primary-100 dark:text-primary-900">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>                              
                            <a href="{{route('profile', $user->username)}}" class="text-primary-100 dark:text-primary-900 py-2 px-3" aria-current="page"
                                wire:navigate>
                                My Profile
                            </a>
                        </li>
                        <li class="flex items-center ms-2 ps-2 hover:bg-primary-900 hover:dark:bg-primary-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-primary-100 dark:text-primary-900">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                            </svg>                              
                            <a href="{{route('messenger')}}" class="text-primary-100 dark:text-primary-900 py-2 px-3" aria-current="page"
                                wire:navigate>
                                Messenger
                            </a>
                        </li>
                        <li class="flex items-center ms-2 ps-2 hover:bg-primary-900 hover:dark:bg-primary-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-primary-100 dark:text-primary-900">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                            </svg>                              
                            <a href="{{route('filament.user.pages.dashboard')}}" class="text-primary-100 dark:text-primary-900 py-2 px-3"
                                wire:navigate>Dashboard</a>
                        </li>
                        <li class="flex items-center ms-2 ps-2 hover:bg-primary-900 hover:dark:bg-primary-300">
                            <form action="{{route('logout')}}" method="post">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 text-primary-100 dark:text-primary-900 py-2">
                                    <svg class="fi-dropdown-list-item-icon h-5 w-5 text-primary-100 dark:text-primary-900" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd"></path>
                                        <path fill-rule="evenodd" d="M19 10a.75.75 0 0 0-.75-.75H8.704l1.048-.943a.75.75 0 1 0-1.004-1.114l-2.5 2.25a.75.75 0 0 0 0 1.114l2.5 2.25a.75.75 0 1 0 1.004-1.114l-1.048-.943h9.546A.75.75 0 0 0 19 10Z" clip-rule="evenodd"></path>
                                    </svg>                                    
                                    <span class="fi-dropdown-list-item-label flex-1 truncate text-start text-primary-100 dark:text-primary-900">
                                        Sign out
                                    </span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            @else
                <span class="lg:hidden flex">
                    <a href="{{route('app.login')}}" class="text-primary-800 dark:text-white mx-1"
                        wire:navigate
                        x-cloak x-show="search">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 1 1 9 0v3.75M3.75 21.75h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H3.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>                          
                    </a>
                    <a href="{{route('app.register')}}" class="text-primary-800 dark:text-white mx-1"
                        wire:navigate
                        x-cloak x-show="search">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                        </svg>                          
                    </a>
                </span>
                <span class="hidden lg:block">
                    <a href="{{route('app.login')}}" class="text-primary-800 dark:text-white hover:bg-primary-50 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 md:px-5 md:py-2.5 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                        wire:navigate
                        x-cloak x-show="search">
                        Login
                    </a>
                    <a href="{{route('app.register')}}" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 md:px-5 md:py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                        wire:navigate
                        x-cloak x-show="search">
                        Sign up
                    </a>
                </span>
            @endif
            <button type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-primary-500 rounded-lg lg:hidden hover:bg-primary-100 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:text-primary-400 dark:hover:bg-primary-700 dark:focus:ring-primary-600" aria-controls="mega-menu-icons"
                x-on:click="menu = !menu" x-cloak x-show="search">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                </svg>
            </button>
            
            <!-- search -->
             <div class="flex relative" x-cloak x-show="!search">
                <livewire:partials.smart-search />

                <span class="bg-red-800 dark:bg-red-50 rounded-full absolute -right-2 cursor-pointer" x-on:click="search = !search, menu = true" title="Click to close search">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 lg:size-5 text-white dark:text-red-800 font-bold">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </span>
             </div>
        </div>
        <div class="items-center justify-between w-full lg:flex lg:w-auto md:order-1"
            x-cloak x-show="menu" x-transition.opacity x-on:click.outside="menu = window.innerWidth > 1023 & search?true:false" >
            <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:mt-0 lg:space-x-8 rtl:space-x-reverse">
                <li>
                    <a href="{{route('saac.home')}}" class="block py-2 px-3 text-primary-900 border-b border-primary-100 hover:bg-primary-50 md:hover:bg-transparent md:border-0 md:hover:text-primary-600 md:p-0 dark:text-primary-500 md:dark:hover:text-primary-500 dark:hover:bg-primary-700 dark:hover:text-primary-500 md:dark:hover:bg-transparent dark:border-primary-700
                        {{ request()->routeIs('home') ? 'font-bold' : 'font-normal' }}"
                        wire:navigate>
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{route('blog')}}" class="block py-2 px-3 text-primary-900 border-b border-primary-100 hover:bg-primary-50 md:hover:bg-transparent md:border-0 md:hover:text-primary-600 md:p-0 dark:text-white md:dark:hover:text-primary-500 dark:hover:bg-primary-700 dark:hover:text-primary-500 md:dark:hover:bg-transparent dark:border-primary-700
                        {{ request()->routeIs('blog') ? 'font-bold' : 'font-normal' }}"
                        wire:navigate>
                        Blog
                    </a>
                </li>
                <li>
                    <button id="mega-menu-icons-dropdown-button" class="flex items-center justify-between w-full py-2 px-3 font-medium text-primary-900 border-b border-primary-100 md:w-auto hover:bg-primary-50 md:hover:bg-transparent md:border-0 md:hover:text-primary-600 md:p-0 dark:text-white md:dark:hover:text-primary-500 dark:hover:bg-primary-700 dark:hover:text-primary-500 md:dark:hover:bg-transparent dark:border-primary-700"
                        x-on:click="open = !open">
                        <span class="{{ request()->routeIs('saac.pages') ? 'font-bold' : 'font-normal' }}"
                            wire:navigate>
                            Pages
                        </span>
                        <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                </li>
                <li>
                    <a href="{{route('saac.gallery')}}" class="block py-2 px-3 text-primary-900 border-b border-primary-100 hover:bg-primary-50 md:hover:bg-transparent md:border-0 md:hover:text-primary-600 md:p-0 dark:text-white md:dark:hover:text-primary-500 dark:hover:bg-primary-700 dark:hover:text-primary-500 md:dark:hover:bg-transparent dark:border-primary-700
                        {{ request()->routeIs('saac.gallery') ? 'font-bold' : 'font-normal' }}"
                        wire:navigate>
                        Gallery
                    </a>
                </li>
                <li>
                    <a href="{{route('saac.contact')}}" class="block py-2 px-3 text-primary-900 border-b border-primary-100 hover:bg-primary-50 md:hover:bg-transparent md:border-0 md:hover:text-primary-600 md:p-0 dark:text-white md:dark:hover:text-primary-500 dark:hover:bg-primary-700 dark:hover:text-primary-500 md:dark:hover:bg-transparent dark:border-primary-700
                        {{ request()->routeIs('contact') ? 'font-bold' : 'font-normal' }}"
                        wire:navigate>
                        Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <div id="mega-menu-full-cta-dropdown" class="absolute top-20 lg:top-17 z-10 w-full rounded mt-1 bg-primary-100/80 border-primary-200/80 shadow-sm border-y dark:bg-primary-800/80 dark:border-primary-600"
        x-cloak x-show="open" x-transition.opacity x-on:click.outside="open = false">
        <svg class="absolute bottom-full right-4 text-primary-100/80 dark:text-primary-800/80" width="30" height="20" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
            <polygon points="15, 0 30, 20 0, 20" fill="rgb(219 234 254 / 0.8)"/>
        </svg>
        <div class="w-full px-4 py-5 mx-auto text-sm text-primary-900 dark:text-primary-100 md:px-6">
            @if(count($defaultPages??[]) > 0)
                <div class="body-container flex flex-wrap gap-2 lg:gap-3">
                    @foreach($defaultPages as $key => $dpage)
                        @if($key > 0)
                        <span class="mx-1 lg:mx-2">|</span>
                        @endif
                        <span>
                            <a href="{{route('saac.pages', [$dpage->slug])}}" class="link-style  
                                {{ request()->routeIs('saac.pages') ? 'font-bold' : 'font-normal' }}"
                                wire:navigate>
                                {{$dpage->title}}
                            </a>
                        </span>
                    @endforeach
                </div>
            @endif
            <x-saac.partials.navigation-items />
        </div>
    </div>
</nav>
