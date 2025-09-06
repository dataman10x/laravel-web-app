<x-filament-widgets::widget>
    <x-filament::section class="text-primary-900 dark:text-secondary-200">
        <div class="flex flex-col lg:flex-row lg:justify-between">
            <div class="flex">
                <svg class="size-8 lg:size-10 place-self-center" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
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
                    <p class="text-sm">
                        {{$info['description']}}
                    </p>
                    <p class="text-xs">
                        {{$info['tagline']}}
                    </p>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
