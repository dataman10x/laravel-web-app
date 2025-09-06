<x-layouts.app>
    @php
        $title = config('seo.home.title');
        $description = config('seo.home.description');
        $image = 'storage/' . config('seo.home.image');
        $image = asset( $image);
        $keywords = config('seo.home.keywords');
    @endphp
    <x-slot name="title">{{$title}}</x-slot>
    <x-slot name="description">{{$description}}</x-slot>
    <x-slot name="image">{{$image}}</x-slot>
    <x-slot name="keywords">{{$keywords}}</x-slot>

    <div class="body-style">
        <x-includes.topbar-main />

        <livewire:includes.nav-main />

        <div class="clippath-div-style">
            <div class="hero-style"
                style="background-image: url('{{$image??null}}'); clip-path:polygon({{CLIPPATH_MAIN_CAROUSEL}})">
                <div class="div-center-style"></div>
                <!-- <div class="backdrop-style div-center-style">
                    <h1 class="hero-header-style">
                        {{$title??'Oops!'}}
                    </h1>
                </div> -->
            </div>
        </div>

        <div class="flex flex-col justify-between body-style">

            <section class="body-container section-style div-style div-center-style pt-10 lg:pt-10 text-primary-900 dark:text-primary-200">
                <div class="font font-Poppins">
                    <div class="flex flex-col items-center relative">
                      <!-- Background Text  -->
                      <h1 class="absolute w-[90vw] lg:w-[70vw] flex justify-center mx-auto text-7xl md:text-9xl font-semibold text-primary-800 dark:text-primary-200 opacity-5">
                        <span class="font-dropcap-line-text">WELCOME</span>
                      </h1>
                      <div class="relative flex flex-col items-center mt-5 md:mt-10">
                        <!-- Foreground Text  -->
                        <h1 class="text-2xl md:text-4xl lg:text-6xl font-semibold">
                            <x-partials.home-typing-text :text="config('constants.default_typing_text')" />
                        </h1>
                        <!-- Custom Border  -->
                        <div class="md:w-28 w-14 md:h-[4px] h-[2px] bg-secondary-900 dark:bg-secondary-200 mt-2"></div>
                      </div>
                    </div>
                </div>
            </section>

            <section class="items-center max-w-screen-xl px-4 py-8 mx-auto lg:grid lg:grid-cols-4 lg:gap-16 xl:gap-24 lg:py-24 lg:px-6">
                <div class="col-span-2 mb-8">
                    <p class="text-lg font-medium text-secondary-900 dark:text-secondary-400">Trusted Worldwide</p>
                    <h2 class="mt-3 mb-4 text-3xl font-extrabold tracking-tight text-gray-900 md:text-3xl dark:text-white">
                        Trusted
                        by Nigerians, Africans and many others</h2>
                    <p class="font-light text-gray-500 sm:text-xl dark:text-gray-400">
                        Our rigorous security and compliance standards
                        are at the heart of all we do. We work tirelessly to protect you and your customers.</p>
                    <div class="pt-6 mt-6 space-y-4 border-t border-gray-200 dark:border-gray-700">
                        <div>
                            <a href="{{route('profile')}}"
                                class="inline-flex items-center text-base font-medium text-secondary-900 hover:text-secondary-800 dark:text-secondary-400 hover:dark:text-secondary-700">
                                Explore Profiles
                                <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        </div>
                        <div>
                            <a href="{{route('help')}}"
                                class="inline-flex items-center text-base font-medium text-secondary-900 hover:text-secondary-800 dark:text-secondary-400 hover:dark:text-secondary-700">
                                Visit Our Help Center
                                <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-span-2 space-y-8 md:grid md:grid-cols-2 md:gap-12 md:space-y-0">
                    <div>
                        <svg class="size-6 mb-2 text-secondary-900 md:w-12 md:h-12 dark:text-secondary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-2 text-2xl font-bold dark:text-white">99.99% uptime</h3>
                        <p class="font-light text-gray-500 dark:text-gray-400">Be available to your customers, with zero maintenance downtime</p>
                    </div>
                    <div>
                        <svg class="size-6 mb-2 text-secondary-900 md:w-12 md:h-12 dark:text-secondary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <h3 class="mb-2 text-2xl font-bold dark:text-white">Unlimited Profiles</h3>
                        <p class="font-light text-gray-500 dark:text-gray-400">
                            Users have access to custom settings to their profiles
                        </p>
                    </div>
                    <div>
                        <svg class="size-6 mb-2 text-secondary-900 md:w-12 md:h-12 dark:text-secondary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                        </svg>
                        <h3 class="mb-2 text-2xl font-bold dark:text-white">95% Dynamic</h3>
                        <p class="font-light text-gray-500 dark:text-gray-400">
                            Have super control over the content to provide current information
                        </p>
                    </div>
                    <div>
                        <svg class="size-6 mb-2 text-secondary-900 md:w-12 md:h-12 dark:text-secondary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                        <h3 class="mb-2 text-2xl font-bold dark:text-white">SEO + Speed</h3>
                        <p class="font-light text-gray-500 dark:text-gray-400">Fast page load time and responsive layouts on all devices</p>
                    </div>
                </div>
            </section>

            <section class="body-container section-style div-style">
                <x-contents.home-intro />
            </section>

            <section class="section-style div-style bg-primary-900/15 dark:bg-gray-200/15">
                <livewire-partials.testimonial-slider />
            </section>

            <section class="section-style div-style pb-0">
                <livewire-partials.newsletter-form />
            </section>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>