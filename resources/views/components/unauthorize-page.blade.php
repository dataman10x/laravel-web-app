<x-layouts.app>
    <x-slot name="title">Unauthorized Access</x-slot>
    <x-slot name="description">You are accessing a restricted page. Kindly contact the Admin for possible upgrade of your account</x-slot>
    <x-slot name="image">{{asset('storage/demo/404.png')}}</x-slot>

    <section class="bg-white dark:bg-gray-900 px-4">
        <div class="grid h-screen place-items-center">
            <div class="mx-auto max-w-screen-sm text-center">
                <h1 class="mb-4 text-7xl tracking-tight font-extrabold lg:text-9xl text-primary-600 dark:text-primary-500">Oops!</h1>
                <p class="mb-4 text-3xl tracking-tight font-bold text-gray-900 md:text-4xl dark:text-white">Access Denied!</p>
                <p class="mb-4 text-lg font-light text-gray-500 dark:text-gray-400">
                    The requested resource needs permission to access, which you seem don't have at the moment. Kindly contact the Admin for possible account upgrade.
                </p>
                <a href="{{route('home')}}" class="inline-flex text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-primary-900 my-4">Back to Homepage</a>
            </div>
            
            <x-includes.footer-fallback />
        </div>
    </section>

</x-layouts.app>