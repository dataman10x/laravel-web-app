<section>
    @if(!is_null($content??null))
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
        @foreach($content as $citem)
        @php
            $thumbDir = config('constants.disks.thumbs');
            $getImg = $citem->image;
            $author = $citem->author;
            $image = asset("storage/$thumbDir/$getImg");
            $avatar = asset("storage/$thumbDir/$author->avatar");
            $getCat = $citem->category;
            $catName = $getCat->name;
            $getDate = $citem->created_at;
            $dateDay = $getDate->format('d');
            $dateMonth = $getDate->format('M');
            $ctCount = count($citem->comments()??[]);
            $commentCount = $citem->numberForHumans($ctCount);
        @endphp
        <div class="rounded overflow-hidden shadow-lg flex flex-col">
            <div class="relative">
                <img class="w-full" src="{{$image}}" alt="{{$citem->title}}" />
                <div class="hover:bg-transparent transition duration-300 absolute bottom-0 top-0 right-0 left-0 bg-gray-900 opacity-25"></div>
                <div class="text-xs absolute top-0 right-0 px-4 py-2 text-white bg-primary-800 hover:bg-white hover:text-primary-900 dark:text-gray-300 dark:bg-gray-800/60 hover:dark:bg-gray-300 hover:dark:text-gray-800 mt-3 mr-3 transition duration-500 ease-in-out">
                    <span class="text-xs font-regular mr-1 flex flex-row items-center">
                        <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="ml-1">
                            {{$getDate->diffForHumans()}}
                        </span>
                    </span>
                </div>
            </div>
            <div class="px-6 py-4 mb-auto dark:bg-gray-800">
                <a href="{{route('blog', [$getCat->slug, $citem->slug])}}" class="link-style font-medium text-lg inline-block transition duration-500 ease-in-out mb-2">
                    {{$citem->title}}
                </a>
                <p class="text-gray-700 dark:text-gray-400 text-sm line-clamp-2">
                    {{$citem->excerpt}}
                </p>
            </div>
            <div class="px-6 py-3 flex flex-row items-center justify-between text-gray-900 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">
                <a href="{{route('profile', [$author->username])}}" class="text-xs font-regular flex flex-row items-center justify-center opacity-80">
                    <span class="mr-1">
                        <img class="size-6 rounded-full" src="{{$avatar}}" alt="{{$author->fullname}}">
                    </span>
                    <span>
                        {{$author->fullname}}
                    </span>
                </a>
    
                <span class="py-1 text-xs font-regular text-gray-900 dark:text-gray-300 mr-1 flex flex-row items-center opacity-60">
                    <svg class="h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z">
                        </path>
                    </svg>
                    <span class="ml-1 text-gray-800 dark:text-gray-300">
                        {{$commentCount}} Comment{{$commentCount > 1?'s':''}}
                    </span>
                </span>
            </div>
        </div>
        @endforeach
    </div>
            
    <div class="mt-4 lg:mt-8 flex justify-between">
        <span></span>
        <span class="text-right">
            <a class="link-style" href="{{route('blog', ['categories'])}}">
                View All Categories
            </a>
        </span>
        {{$content->links()}}
    </div>
    </div>
    @else
        <x-slot name="title">Blog Category not found!</x-slot>
        <x-notfound-content>
            <x-slot name="header">Oops! Not found</x-slot>
            Requested Blog Category: {{$category}} was not found and may not exist. Do check for spelling errors.
        </x-notfound-content>
    @endif
</section>