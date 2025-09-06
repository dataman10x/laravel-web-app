<section class="body-container">
    <div class="section-style flex py-2 ps-2 lg:py-4 lg:ps-20 text-white bg-gray-800 dark:text-gray-800 dark:bg-white">
        <a href="{{route('home')}}" title="Go to Site Home" class="w-14">
            <img class="w-8 h-8 lg:w-14 lg:h-14 rounded-full" src="{{asset('logo.png')}}" alt="{{env('APP_NAME')}} logo" />
        </a>
        <span class="font-extrabold text-md lg:text-3xl ms-2">
            {{env('APP_NAME')}}
        </span>
    </div>
</section>