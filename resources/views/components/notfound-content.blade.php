<section class="bg-white dark:bg-gray-900">
    <div class="grid min-h-[85vh] place-items-center">
        <div class="mx-auto max-w-screen-sm text-center">
            <h1 class="mb-4 text-7xl tracking-tight font-extrabold lg:text-9xl text-primary-600 dark:text-primary-500">🤕404</h1>
            <p class="mb-4 text-3xl tracking-tight font-bold text-gray-900 md:text-4xl dark:text-white">{{$header}}</p>
            <p class="mb-4 text-lg font-light text-gray-500 dark:text-gray-400">
                {{$slot}}
            </p>
            <a href="{{url()->previous()}}" class="inline-flex text-white bg-primary-600 dark:text-gray-900 dark:bg-primary-200 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-primary-900 my-4">
                Return
            </a>
        </div>
    </div>
</section>