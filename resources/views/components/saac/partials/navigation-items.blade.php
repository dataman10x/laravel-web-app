<div class="py-5 px-4 mx-auto max-w-screen-xl text-gray-900 dark:text-white md:px-6">
    <ul class="grid sm:grid-cols-2 md:grid-cols-3 gap-3" aria-labelledby="mega-menu-full-cta-button">
        @if(count($pages??[]) > 0)
            @foreach($pages as $page)
            <li id="{{$page->id}}" class="rounded bg-primary-50 dark:bg-primary-900">                
                <a href="{{route('saac.pages', $page->slug)}}" class="block h-full p-3 rounded-lg hover:bg-primary-100 hover:dark:bg-primary-950">
                    <div class="font-semibold">{{$page->title}}</div>
                    <span class="text-sm font-light text-gray-500 dark:text-gray-400">
                        {{$page->excerpt}}
                    </span>
                </a>
            </li>
            @endforeach
        @else
        <li>
            <span class="hover:underline hover:text-primary-900 hover:dark:text-primary-50">
                --- No Page was found ---
            </span>
        </li>
        @endif
    </ul>
    <div class="mt-4 md:mt-6">
        <h2 class="mb-1 font-semibold text-black dark:text-white">Our brands</h2>
        <div class="lg:flex">
            <p class="mb-2 text-black dark:text-white">
                {{$total??0}} dynamically generated pages
            </p>
            <a href="{{route('saac.pages')}}" class="ms-4 inline-flex items-center text-sm font-medium text-primary-800 hover:underline hover:text-primary-500 dark:text-primary-200 hover:dark:text-primary-50">
                Explore All Pages 
                <span class="sr-only">Explore All Pages  </span>
                <svg class="w-3 h-3 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a>
        </div>
    </div>
</div>