<x-layouts.feedback>
    <x-slot name="title">Disabled Registration</x-slot>
    <x-slot name="description">Registration form is unavailable for the moment. You may search other available pages instead.</x-slot>
    <x-slot name="image">{{asset('storage/demo/inactive-admin-page.png')}}</x-slot>

    <section class="bg-white dark:bg-gray-900">
        <div class="flex items-center justify-center h-screen">
            <div class="mx-auto max-w-screen-lg text-center">
                <img class="w-10 h-10 lg:w-24 lg:h-24 rounded-full mx-auto mb-8 lg:mb-24" src="{{asset('logo.png')}}" alt="{{env('APP_NAME')}} logo" title="{{env('APP_NAME')}} logo">
                <h1 class="mb-4 lg:mb-8 text-3xl tracking-tight font-extrabold lg:text-5xl text-primary-600 dark:text-primary-500">Unavailable!</h1>

                <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl px-6 lg:px-48 dark:text-gray-400">
                    Registration form is disabled by Admin. If you wish to retrieve an important information from your account, you may send us a message.
                </p>
                <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
                    <span>
                        <a href="{{route('home')}}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            Return Home
                        </a>
                    </span>
                    <a href="{{route('contact')}}" class="py-3 px-5 sm:ms-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 hover:dark:text-white hover:dark:bg-gray-700">
                        Contact Us
                    </a>  
                </div>
            </div>   
        </div>
    </section>
    
</x-layouts.feedback>