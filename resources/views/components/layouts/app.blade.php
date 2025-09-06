@props([
    'title' => env('APP_NAME'),
    'description' => env('APP_DESCRIPTION'),
    'keywords' => env('APP_KEYWORDS'),
    'image' => env('APP_IMAGE'),
    'url' => env('APP_URL'),
    'author' => AUTHOR_NAME,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="application-name" content="{{ env('APP_NAME') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="refresh" content="{{ config('session.lifetime') * 60 }}">

        <title>{{ $title ?? 'Page Title' }}</title>
         
        <meta property="og:locale" content="en" />
        
        <meta name="title" content="{{ $title }}" />
        <meta name="description" content="{{ $description }}" />
        <meta name="keywords" content="{{ $keywords }}">
        
        @isset($author)
            <meta name="author" content="{{ $author }}">
        @endisset
        
        <meta property="og:type" content="website" />
        <meta property="og:url" content="{{ $url }}" />
        <meta property="og:title" content="{{ $title }}" />
        <meta property="og:description" content="{{ $description }}" />
        <meta property="og:image" content="{{ $image }}" />
        
        <meta property="twitter:card" content="summary_large_image" />
        <meta property="twitter:url" content="{{ $url }}" />
        <meta property="twitter:title" content="{{ $title }}" />
        <meta property="twitter:description" content="{{ $description }}" />
        <meta property="twitter:image" content="{{ $image }}" />

        @livewireStyles
        <!-- Scripts -->
        @vite(["resources/css/app.css", "resources/js/app.js"])
        <!-- <link rel="stylesheet" href="{{ asset('public/build/assets/app-RUQsS_gU.css') }}" /> 
        <script src="{{ asset('public/build/assets/app-BOy22JhK.js') }}"></script> -->
    </head>
    <body>
        <div class="body-style">
            {{$slot}}

            <x-includes.smart-notify />
            <x-includes.notify />
        </div>

        <script src="{{url('js/scrollToTop.js')}}"></script>

        <script>
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
        
        
                var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
                var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        
                var themeToggleDarkIcon_2 = document.getElementById('theme-toggle-dark-icon-2');
                var themeToggleLightIcon_2 = document.getElementById('theme-toggle-light-icon-2');
        
                // Change the icons inside the button based on previous settings
                if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
                    '(prefers-color-scheme: dark)').matches)) {
                    themeToggleLightIcon.classList.remove('hidden');
                    if (themeToggleDarkIcon_2) {
                        themeToggleLightIcon_2.classList.remove('hidden');
                    }
                } else {
                    themeToggleDarkIcon.classList.remove('hidden');
                    if (themeToggleDarkIcon_2) {
                        themeToggleDarkIcon_2.classList.remove('hidden');
                    }
                }
        
        
                var themeToggleBtn_2 = document.getElementById('theme-toggle-2');
                if (themeToggleBtn_2) {
        
                    themeToggleBtn_2.addEventListener('click', function () {
        
                        // toggle icons inside button
                        themeToggleDarkIcon_2.classList.toggle('hidden');
                        themeToggleLightIcon_2.classList.toggle('hidden');
        
                        sync_theme()
        
                    });
                }
        
        
                var themeToggleBtn = document.getElementById('theme-toggle');
        
                themeToggleBtn.addEventListener('click', function () {
        
                    // toggle icons inside button
                    themeToggleDarkIcon.classList.toggle('hidden');
                    themeToggleLightIcon.classList.toggle('hidden');
        
                    sync_theme()
        
        
                });
        
        
                function sync_theme() {
                    // if set via local storage previously
                    if (localStorage.getItem('color-theme')) {
                        if (localStorage.getItem('color-theme') === 'light') {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        }
                        // if NOT set via local storage previously
                    } else {
                        if (document.documentElement.classList.contains('dark')) {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        } else {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        }
                    }
        
                }
        
        
        
                document.addEventListener('DOMContentLoaded', function () {
                    // open
                    const burger = document.querySelectorAll('.navbar-burger');
                    const menu = document.querySelectorAll('.navbar-menu');
        
                    if (burger.length && menu.length) {
                        for (var i = 0; i < burger.length; i++) {
                            burger[i].addEventListener('click', function () {
                                for (var j = 0; j < menu.length; j++) {
                                    menu[j].classList.toggle('hidden');
                                }
                            });
                        }
                    }
        
                    // close
                    const close = document.querySelectorAll('.navbar-close');
                    const backdrop = document.querySelectorAll('.navbar-backdrop');
        
                    if (close.length) {
                        for (var i = 0; i < close.length; i++) {
                            close[i].addEventListener('click', function () {
                                for (var j = 0; j < menu.length; j++) {
                                    menu[j].classList.toggle('hidden');
                                }
                            });
                        }
                    }
                
        
                    if (backdrop.length) {
                        for (var i = 0; i < backdrop.length; i++) {
                            backdrop[i].addEventListener('click', function () {
                                for (var j = 0; j < menu.length; j++) {
                                    menu[j].classList.toggle('hidden');
                                }
                            });
                        }
                    }
                });
        </script>
        
        @livewireScripts
    </body>
</html>
