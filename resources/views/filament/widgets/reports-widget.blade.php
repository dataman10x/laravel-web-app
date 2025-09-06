<x-filament-widgets::widget class="col-span-2 {{$info['count'] == 0? 'hidden':'block'}}">
    <x-filament::section class="text-red-900 dark:text-red-300">
        <div class="flex flex-col lg:flex-row lg:justify-between">
            <div class="flex">
                <svg class="size-8 lg:size-10 place-self-center" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M10.5 8.25h3l-3 4.5h3" />
                </svg>
                <div>
                    <h1 class="font-extrabold">
                        {{$info['name']}}
                    </h1>
                    <p class="text-sm">
                        {{$info['version']}}
                    </p>
                </div>
            </div>
            <div class="flex place-items-center grow mt-2 lg:mt-0">
                <div class="px-3">
                    <p class="text-sm font-semibold">
                        {{$info['description']}}
                    </p>
                    <p class="text-xs italic flex flex-col">
                        @foreach($info['feedback'] as $item)
                        <span>
                            {{$item}}
                        </span>
                        @endforeach
                    </p>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>