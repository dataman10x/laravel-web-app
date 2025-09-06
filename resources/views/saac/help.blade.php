<x-layouts.app>
    <x-slot name="title">{{config('seo.help.title')}}</x-slot>
    <x-slot name="description">{{config('seo.help.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.help.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.help.keywords')}}</x-slot>

    <div>
        <x-includes.topbar-main />
        
        <livewire:saac.includes.nav-main />

        <div class="flex flex-col justify-between min-h-screen">
            <div>       
                <section class="body-container">
                    <h1 class="body-header-style">
                        Help Page
                    </h1>
                </section>

                <section class="section-style body-container mb-5 lg:mb-8">
                    @php
                        $faq = config('saac.faq');
                    @endphp
                    <h3 class="mt-3 text-xl font-bold text-gray-800 md:text-2xl dark:text-gray-100">
                        Frequently Asked Questions
                    </h3>
                    <div class="divide-y divide-slate-200 mt-4 lg:mt-6 text-primary-900 dark:text-primary-300">
                        @if(count($faq??[]) > 0)
                            @foreach($faq as $key => $item)
                            <!-- Accordion item -->
                            <div x-data="{ expanded: false }" class="py-2">
                                <h2>
                                    <button
                                        id="faqs-title-{{$key}}"
                                        type="button"
                                        class="flex items-center justify-between w-full text-left font-semibold py-2"
                                        @click="expanded = !expanded"
                                        :aria-expanded="expanded"
                                        aria-controls="faqs-text-01"
                                    >
                                        <span>
                                            {{$item['question']}}
                                        </span>
                                        <svg class="fill-indigo-500 shrink-0 ml-8" width="16" height="16" xmlns="http://www.w3.org/2000/svg">
                                            <rect y="7" width="16" height="2" rx="1" class="transform origin-center transition duration-200 ease-out" :class="{'!rotate-180': expanded}" />
                                            <rect y="7" width="16" height="2" rx="1" class="transform origin-center rotate-90 transition duration-200 ease-out" :class="{'!rotate-180': expanded}" />
                                        </svg>
                                    </button>
                                </h2>
                                <div
                                    id="faqs-text-01"
                                    role="region"
                                    aria-labelledby="faqs-title-01"
                                    class="grid text-sm text-slate-600 overflow-hidden transition-all duration-300 ease-in-out"
                                    :class="expanded ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                                    >
                                    <div class="overflow-hidden">
                                        <p class="pb-3 text-gray-700 dark:text-gray-200">
                                            {!! nl2br($item['answer']) !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-center">
                                No FAQ was found!
                            </p>
                        @endif
                    </div>
                </section>
            </div>
        
            <livewire:saac.includes.footer-main />
        </div>
    </div>
</x-layouts.app>