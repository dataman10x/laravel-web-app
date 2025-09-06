<x-layouts.app>
    <x-slot name="title">Inactive Service</x-slot>
    <x-slot name="description">Requested service page was not found!</x-slot>
    <x-slot name="image">{{asset('storage/demo/404.png')}}</x-slot>

    <section class="bg-white dark:bg-gray-900 px-4">
        <div class="grid h-screen place-items-center">
            <div class="mx-auto max-w-screen-sm text-center">
                <h1 class="mb-4 text-7xl tracking-tight font-extrabold lg:text-9xl text-primary-600 dark:text-primary-500">404</h1>
                <p class="mb-4 text-3xl tracking-tight font-bold text-gray-900 md:text-4xl dark:text-white">Inactive Service</p>
                <p class="mb-4 text-lg font-light text-gray-500 dark:text-gray-400">Sorry, the requested page "{{$serviceName}}" is not activated on this site. You'll find lots to explore on the home page. </p>
                <a href="{{route('home')}}" class="inline-flex text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-primary-900 my-4">Back to Homepage</a>
            </div>
            
            <x-includes.footer-fallback />
        </div>
    </section>
</x-layouts.app>