<x-layouts.feedback>
    <x-slot name="title">Superadmin Activation form</x-slot>
    <x-slot name="description">Registration as an Superadmin requires activation before access is granted</x-slot>
    <x-slot name="image">{{asset('storage/demo/admin.png')}}</x-slot>

    <section class="bg-white dark:bg-gray-900">
        <div class="flex items-center justify-center h-screen">
            <div class="mx-auto max-w-screen-sm text-center">
                <a href="{{route('home')}}" title="Return to Home">
                    <img class="w-10 h-10 lg:w-24 lg:h-24 rounded-full mx-auto mb-8 lg:mb-24" src="{{asset('logo.png')}}" alt="{{env('APP_NAME')}} logo" title="{{env('APP_NAME')}} logo" />
                </a>
                <h1 class="mb-4 text-3xl tracking-tight font-extrabold lg:text-5xl text-primary-600 dark:text-primary-500">
                    Superadmin activation form
                </h1>
                <x-includes.notice-message :message=$noticeMessage :type=$noticeType :mode='$noticeMode' />

                <form class="max-w-sm mx-auto my-24">
                    <label for="website-admin" class="flex mb-10 lg:mb-18 text-sm font-medium text-gray-900 dark:text-white">
                        <span>Activation Key</span>
                        <span class="ms-2 cursor-help" wire:click="notice('You need an Activation key to register as an Admin')">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                            </svg>                              
                        </span>
                    </label>
                    <div class="flex">
                      <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-e-0 border-gray-300 rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                        </svg>                          
                      </span>
                      <input type="text" id="website-admin" wire:model.lazy="activationKey"
                        class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Enter Activation key">
                    </div>
                  </form>
                <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
                    <a href="{{route('home')}}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>                          
                        Return Home
                    </a>
                    <a href="{{route('filament.user.auth.login')}}" class="py-3 px-5 sm:ms-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                        Login
                    </a>  
                </div>
            </div>   
        </div>
    </section>
</x-layouts.feedback>