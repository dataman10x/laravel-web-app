<x-layouts.app>
    <x-slot name="title">{{config('seo.home.title')}}</x-slot>
    <x-slot name="description">{{config('seo.home.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.home.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.home.keywords')}}</x-slot>

    <div class="body-style">
        <x-includes.topbar-main />

        <livewire:saac.includes.nav-main />

        <div class="flex flex-col justify-between body-style">
            @php
                $appUrl = str_replace('/saac', '', env('APP_URL'));
                $cbtUrl = $appUrl . '/cbt';
                $assessmentUrl = $appUrl . '/cbt/assessments';
            @endphp
   
            <livewire:partials.main-carousel :sliderActive="true" 
                :sliderIntervalTime="config('constants.carousel_interval_speeds.normal')" :sliderDisableAutoplay="false" />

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

            <section class="text-gray-600 body-container section-style div-style">
                <div class="px-5 py-24 mx-auto">
                  <div class="flex flex-col text-center w-full mb-20">
                    <h2 class="body-header-style text-xs tracking-widest font-medium mb-1">Available Resources</h2>
                    <h1 class="body-header-style sm:text-3xl text-2xl font-medium mb-4">Tools you should know and use promptly</h1>
                    <p class="lg:w-2/3 mx-auto leading-relaxed text-base">
                        Find the tool of interest as summarized below. Both students and teachers use our educational platform to enhance and share knowledge.
                    </p>
                  </div>
                  <div class="flex flex-wrap">
                    <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-200 border-opacity-60">
                      <h2 class=" text-lg sm:text-xl text-gray-900 dark:text-gray-100 font-medium title-font mb-2">CBT</h2>
                      <p class="leading-relaxed text-base mb-4">
                        Our Computer Based Test (CBT) helps teachers to serve tests in 3 assessment types: multiple choice, text and file upload.
                      </p>
                      <a href="{{$cbtUrl}}" class="link-style inline-flex items-center">Open CBT
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                      </a>
                    </div>
                    <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-200 border-opacity-60">
                      <h2 class="text-lg sm:text-xl text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Resource Pages</h2>
                      <p class="leading-relaxed text-base mb-4">
                        Class Resource pages for JSS 2 & SS1 Students, contain lesson notes and referenced links to helpful blog posts and external resources. Each class page may include related pages too.
                      </p>
                      <a href="{{route('pages')}}" class="link-style inline-flex items-center">Read Lesson Notes
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                      </a>
                    </div>
                    <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-200 border-opacity-60">
                      <h2 class="text-lg sm:text-xl text-gray-900 dark:text-gray-100 font-medium title-font mb-2">User Accounts</h2>
                      <p class="leading-relaxed text-base mb-4">
                        You may need access to some features such as commenting on pages and posts, as well as reacting to same. Sign up for an account and do update your profile to become visible to others.
                      </p>
                    </div>
                    <div class="xl:w-1/4 lg:w-1/2 md:w-full px-8 py-6 border-l-2 border-gray-200 border-opacity-60">
                      <h2 class="text-lg sm:text-xl text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Prizes</h2>
                      <p class="leading-relaxed text-base mb-4">We reward deligence & hardwork every term. Stay on top of your game to be listed among the Stars.</p>
                      <a href="#categories" class="link-style inline-flex items-center">See Details
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    </div>
                  </div>
                  <a href="#latest">
                    <button class="flex mx-auto mt-16 text-white bg-red-500 hover:bg-red-600 dark:text-gray-700 dark:bg-red-400 hover:dark:bg-red-500 border-0 py-2 px-8 focus:outline-none  rounded">
                        <div class="flex place-items-center px-2 lg:px-3 text-lg lg:text-3xl">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25 12 21m0 0-3.75-3.75M12 21V3" />
                            </svg>  
                            <span>
                                Read Latest Update
                            </span>
                        </div>
                    </button>
                  </a>
                </div>
              </section>
                
              <livewire:partials.infinite-scroll-images />

              <a name="categories"></a>
              <section class="text-gray-600 body-container section-style div-style">
                <div class="px-5 py-24 mx-auto">
                  <div class="flex flex-wrap w-full mb-20 flex-col items-center text-center">
                    <h1 class="body-header-style sm:text-3xl text-2xl font-medium title-font mb-2">Prize Categories</h1>
                    <p class="lg:w-1/2 w-full leading-relaxed text-gray-500">
                        There are 6 major Prizes available to students per term. The rest are either seasonal or awarded as the need arises. These prizes are available to both JSS 2 & SS1 students.
                    </p>
                  </div>
                  <div class="flex flex-wrap -m-4">
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Session Best</h2>
                        <p class="leading-relaxed text-base">Students with the highest score for the session.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Term Best</h2>
                        <p class="leading-relaxed text-base">Students with the highest score for the term.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">95 GTE</h2>
                        <p class="leading-relaxed text-base">Students with greater than or equal to 95% score for the term.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Perfect 60</h2>
                        <p class="leading-relaxed text-base">Previously 60/60, students with perfect exam score of 60 over 60 for the term. This rarely occurs. When it does, attracts more recognition.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Perfect 100</h2>
                        <p class="leading-relaxed text-base">Students with perfect total score of 100 for the term. This is the latest added category, and is very rare. When it does, attracts more recognition.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Best Class</h2>
                        <p class="leading-relaxed text-base">The class with highest calculated score for the term based on total number of As, Bs and Cs, using the actual number who sat the exam as base factor.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.05 4.575a1.575 1.575 0 1 0-3.15 0v3m3.15-3v-1.5a1.575 1.575 0 0 1 3.15 0v1.5m-3.15 0 .075 5.925m3.075.75V4.575m0 0a1.575 1.575 0 0 1 3.15 0V15M6.9 7.575a1.575 1.575 0 1 0-3.15 0v8.175a6.75 6.75 0 0 0 6.75 6.75h2.018a5.25 5.25 0 0 0 3.712-1.538l1.732-1.732a5.25 5.25 0 0 0 1.538-3.712l.003-2.024a.668.668 0 0 1 .198-.471 1.575 1.575 0 1 0-2.228-2.228 3.818 3.818 0 0 0-1.12 2.687M6.9 7.575V12m6.27 4.318A4.49 4.49 0 0 1 16.35 15m.002 0h-.002" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Impressive Performance</h2>
                        <p class="leading-relaxed text-base">Students with huge improvement that broke a record or nearly did. This category is awarded with descretion.</p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v16.5M2.25 12h19.5M6.375 17.25a4.875 4.875 0 0 0 4.875-4.875V12m6.375 5.25a4.875 4.875 0 0 1-4.875-4.875V12m-9 8.25h16.5a1.5 1.5 0 0 0 1.5-1.5V5.25a1.5 1.5 0 0 0-1.5-1.5H3.75a1.5 1.5 0 0 0-1.5 1.5v13.5a1.5 1.5 0 0 0 1.5 1.5Zm12.621-9.44c-1.409 1.41-4.242 1.061-4.242 1.061s-.349-2.833 1.06-4.242a2.25 2.25 0 0 1 3.182 3.182ZM10.773 7.63c1.409 1.409 1.06 4.242 1.06 4.242S9 12.22 7.592 10.811a2.25 2.25 0 1 1 3.182-3.182Z" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Easter Winners</h2>
                        <p class="leading-relaxed text-base">
                            Easter Contest attracts entries from students (Junior & Senior) on a given task (e.g. card design), which are fed into our voting system. Students with highest weighted scores are crowned.
                        </p>
                      </div>
                    </div>
                    <div class="xl:w-1/3 md:w-1/2 p-4">
                      <div class="border border-gray-200 p-6 rounded-lg">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>                              
                        </div>
                        <h2 class="text-lg text-gray-900 dark:text-gray-100 font-medium title-font mb-2">Christmas Winners</h2>
                        <p class="leading-relaxed text-base">
                            Christmas Contest is scheduled before Christmas, where students submit entries on a given task (card design, doc or media creation). Our voting sytem helps the students decide who wins the contest.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <a name="latest"></a>
            <section class="body-container section-style div-style py-body-lg">
                <div>
                    <h2 class="body-header-style">Assessments are Active!</h2>
                    <p class="mt-body-sm">
                        You may now access the <a class="link-style" href="{{$assessmentUrl}}">assessments page</a> for your class. You are expected to carefully read the instruction there and complete the given task within the given time.
                    </p>
                    <p class="mt-body-sm">
                        User registrations and logins on SAAC site & CBT site are different for now. To become eligible to complete tasks on CBT site, you need to login or register on <a class="link-style" href="{{$cbtUrl}}">CBT site</a>. Your lesson notes can also be accessed on SAAC site  via Pages menu item.
                    </p>
                    <p class="mt-body-sm">
                        The CBT site will gradually move to this SAAC. You will be updated on every site upgrade. Thank you for waiting till now. We hope that the overall site outlay is satisfying.
                    </p>
                    <p class="mt-body-sm">
                        Use the following links to reach out to us at any time: 
                        <a class="link-style" href="{{route('testimonials')}}">write us a Review</a> | <a class="link-style" href="{{route('contact')}}">send a feedback</a>.
                    </p>
                </div>
                <x-contents.home-intro />
            </section>

            <section class="text-gray-600 body-container section-style div-style pb-body-lg">
                <div class="container px-5 py-24 mx-auto">
                  <div class="flex items-center lg:w-3/5 mx-auto border-b pb-10 mb-10 border-gray-200 sm:flex-row flex-col">
                    <div class="sm:w-32 sm:h-32 h-20 w-20 sm:mr-10 inline-flex items-center justify-center rounded-full bg-indigo-100 text-indigo-500 flex-shrink-0">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="sm:w-16 sm:h-16 w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                      </svg>                      
                    </div>
                    <div class="flex-grow sm:text-left text-center mt-6 sm:mt-0">
                      <h2 class="text-gray-900 text-lg title-font font-medium mb-2">Easy Finder</h2>
                      <p class="leading-relaxed text-base">Find a User, Post or Page by clicking the search icon in the top menu. Users with active profiles may be found on the profile page.</p>
                      <a href="{{route('profile')}}" class="mt-3 link-style inline-flex items-center">View Profiles
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <div class="flex items-center lg:w-3/5 mx-auto border-b pb-10 mb-10 border-gray-200 sm:flex-row flex-col">
                    <div class="flex-grow sm:text-left text-center mt-6 sm:mt-0">
                      <h2 class="text-gray-900 text-lg title-font font-medium mb-2">Help Center</h2>
                      <p class="leading-relaxed text-base">Our Frequently Asked Questions will get you started on finding right answers. You may reach us through calls and mails too.</p>
                      <a href="{{route('help')}}" class="mt-3 link-style inline-flex items-center">Read FAQ
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                      </a>
                    </div>
                    <div class="sm:w-32 sm:order-none order-first sm:h-32 h-20 w-20 sm:ml-10 inline-flex items-center justify-center rounded-full bg-indigo-100 text-indigo-500 flex-shrink-0">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="sm:w-16 sm:h-16 w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                      </svg>                      
                    </div>
                  </div>
                  <div class="flex items-center lg:w-3/5 mx-auto sm:flex-row flex-col">
                    <div class="sm:w-32 sm:h-32 h-20 w-20 sm:mr-10 inline-flex items-center justify-center rounded-full bg-indigo-100 text-indigo-500 flex-shrink-0">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="sm:w-16 sm:h-16 w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" />
                      </svg>                      
                    </div>
                    <div class="flex-grow sm:text-left text-center mt-6 sm:mt-0">
                      <h2 class="text-gray-900 text-lg title-font font-medium mb-2">Notifications</h2>
                      <p class="leading-relaxed text-base">Stay up to date on the latest information on this platform. Don't miss out from the next news update.</p>
                      <a href="{{route('broadcasts')}}" class="mt-3 link-style inline-flex items-center">View Latest News
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                          <path d="M5 12h14M12 5l7 7-7 7"></path>
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>
              </section>

            <section class="section-style div-style bg-primary-900/15 dark:bg-gray-200/15">
                <livewire-partials.testimonial-slider />
            </section>

            <section class="section-style div-style pb-0">
                <livewire-partials.newsletter-form />
            </section>
        
            <livewire:saac.includes.footer-main />
        </div>
    </div>
</x-layouts.app>