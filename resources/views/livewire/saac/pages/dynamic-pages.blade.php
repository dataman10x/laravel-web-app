<x-layouts.saac.main>
    <x-slot name="title">Dynamic Pages</x-slot>
    <x-slot name="description">Pages created by the Admin with different purposes</x-slot>
    <x-slot name="image">{{asset('storage/demo/inactive-admin-page.png')}}</x-slot>

    <section class="body-container section-style">
        <div class="div-style">
            <h1 class="body-header-style text-start">
                Pages ({{count($pages??[])}} found)
            </h1>

            <x-contents.pages-intro />

            @if (count($pages??[]) > 0)
                <ul class="max-w divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($pages as $page)
                @php
                    $icon = 'storage/' . $page->image;
                    if(is_null($page->image)) {
                        $icon = 'storage/' . config('constants.default_images_paths.no_image');
                    }
                @endphp
                <li class="py-3 sm:py-4">
                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <div class="flex-shrink-0">
                        <img class="w-8 h-8 rounded-full" src="{{asset($icon)}}" alt="cover image">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate link-style">
                            <a href="{{route('pages', [$page->slug])}}">
                                {{$page->title}}
                            </a>
                        </p>
                        <p class="text-sm truncate text-style">
                            {{$page->excerpt}}
                        </p>
                    </div>
                    <div class="inline-flex items-center text-xs text-style">
                        by {{$page->user}} <br />
                        {{$page->created_at->diffForHumans()}}
                    </div>
                    </div>
                </li>           
                @endforeach
                </ul>
                <div>
                    {{$pages->links()}}
                </div>
            @else
            <div class="flex items-center justify-center">
                <div class="mx-auto max-w-screen-sm text-center md:text-2xl lg:text-3xl font-bold mt-8 lg:mt-14">
                    We couldn't find any active dynamic page at the moment.
                </div>
            </div>
            @endif            
        </div>
    </section>
</x-layouts.saac.main>