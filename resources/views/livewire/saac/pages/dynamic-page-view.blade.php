<x-layouts.saac.main>
    <x-slot name="title">{{$pageData->title??'Dynamic Page'}}</x-slot>
    <x-slot name="description">{{$pageData->excerpt??'Pages created by the Admin with different purposes'}}</x-slot>
    <x-slot name="image">{{asset('storage/' . $pageData->image)}}</x-slot>

    <section>
        @if(!is_null($pageData->image??null))
            <x-includes.hero-image :data="$pageData" :path="$imagePath" />
        @else
            <x-includes.hero-text :data="$pageData" />
        @endif

        
        @php
            $commentRxnCount = count($pageData->parentCommentReactions()??[]);
            $replyRxnCount = count($pageData->parentReplyReactions()??[]);
            $getCat = config('constants.disks.page');
            $ctCount = count($pageData->comments()??[]);
            $rpCount = count($pageData->parentReplies()??[]);
            
            $sumRxnCount = $commentRxnCount + $replyRxnCount;
            $sumCmmCount = $ctCount + $rpCount;
            
            $reactionCount = $pageData->numberForHumans($sumRxnCount);
            $commentCount = $pageData->numberForHumans($sumCmmCount);
            $viewsCount = $pageData->numberForHumans($uniqueViews);
        @endphp

        

        <section class="section-style">
            <div class="body-container py-4 flex flex-row items-center justify-between">
                <span class="py-1 text-sm font-regular mr-1 flex flex-row items-center opacity-70">
                    <svg class="size-6 text-gray-900/55 dark:text-gray-400/55" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span class="ml-1 link-style">
                        Stats
                    </span>
                </span>
        
                <p>
                    <button title="Number of comments" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                            {{$commentCount}}
                          </div>
                        </span>
                    </button>
                    <button title="Number of likes" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                                {{$reactionCount}}
                            </div>
                        </span>
                    </button>
                    <button title="Number of views" class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-70">
                            <div class="inline-flex justify-center items-center px-[0.1rem] py-[0.1rem] min-w-[1.3rem] border-1 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs italic">
                                {{$viewsCount}}
                            </div>
                        </span>
                    </button>
                </p>
            </div>
        </section>
        @if($extras == config('constants.post_extras.reacters') || 
            $extras == config('constants.post_extras.commenters') ||
            $extras == config('constants.post_extras.raters'))
            @if($extras == config('constants.post_extras.reacters'))
                <x-partials.comment-reaction-list :post="$pageData" :category="$getCat" :id="$pageData->slug" :extras="$extras" :cid="$cid" />
            @elseif($extras == config('constants.post_extras.commenters'))
                <x-partials.post-commenters-list :post="$pageData" :category="$getCat" />
            @elseif($extras == config('constants.post_extras.raters'))
                <x-partials.post-rating-list :post="$pageData" />
            @endif
        @else
            <section class="section-style">
                @if (!is_null($pageData??null))
                <article class="body-container">
                    <div class="div-style">
                        {!! $pageData->body??'' !!}
                    </div>
                </article>
                @else
                <div class="body-center-style">
                    <div class="mx-auto max-w-screen-sm text-center md:text-2xl lg:text-3xl font-bold mt-8 lg:mt-14">
                        We couldn't find the requested information at the moment.
                    </div>
                </div>
                @endif
            </section>

            @if(!is_null($parentPage??null))
            <section class="body-container section-style">
                <div class="div-style">
                    <h3 class="body-header-style text-start">{{$pageData->parentSectionLabel->label??'Parent Page'}}</h3>
                    
                    <ul class="max-w divide-y divide-gray-200 dark:divide-gray-700">
                        @php
                            $icon = null;
                            try{
                                $icon = 'storage/' . $parentPage->image;
                            }catch(\Throwable $th) {
                                //
                            }
                            if(is_null($icon)) {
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
                                    <a href="{{route('pages', [$parentPage->slug])}}">
                                        {{$parentPage->title}}
                                    </a>
                                </p>
                                <p class="text-sm truncate text-style">
                                    {{$parentPage->excerpt}}
                                </p>
                            </div>
                            <div class="inline-flex items-center text-xs text-style">
                                by {{$parentPage->user}} <br />
                                {{$parentPage->created_at->diffForHumans()}}
                            </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>
            @endif

            @if(count($childrenPages??[]) > 0)
            <section class="body-container section-style">
                <div class="div-style">
                    <h3 class="body-header-style text-start">{{$pageData->childSectionLabel->label??'Children Pages'}}</h3>

                    <div class="flex flex-wrap justify-center items-center">
                        @foreach($childrenPages as $child)
                        @php
                            $icon = 'storage/' . $child->image;
                            if(is_null($child->image)) {
                                $icon = 'storage/' . config('constants.default_images_paths.no_image');
                            }
                        @endphp
                        <div class="max-w-screen mx-auto m-2 md:m-3 lg:m-4">
                            <!-- Centering wrapper -->
                            <div class="relative flex flex-col shadow-md w-96 bg-clip-border rounded-xl text-style bg-white dark:bg-primary-900">
                                <div class="relative w-full overflow-hidden bg-clip-border rounded-t-xl rounded-b-none text-gray-700 bg-white h-48">
                                    <img
                                        src="{{asset($icon)}}"
                                        alt="card-image" class="object-cover w-full h-full" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-lg font-bold text-style">
                                            {{$child->title}}
                                        </p>
                                        <p class="text-style text-xs">
                                            {{$child->created_at->diffForHumans()}}
                                        </p>
                                    </div>
                                    <p class="text-style opacity-75 truncate">
                                        {{$child->excerpt}}
                                    </p>
                                    <p class="text-style text-end text-xs opacity-75">
                                        - by {{$child->user}}
                                    </p>
                                </div>
                                <div class="p-6 pt-0">
                                    <a href="{{route('pages', [$child->slug])}}" class="link-button" type="button">
                                        View Page
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-4 lg:mt-8">
                        {{$childrenPages->links()}}
                    </div>
                </div>
            </section>
            @endif

            @if(count($relatedPages??[]) > 0)
            <section class="body-container section-style mb-body-md lg:mb-body-lg">
                <div class="div-style">
                    <h3 class="body-header-style text-start">Related Pages</h3>

                    <div class="flex flex-wrap justify-center items-center">
                        @foreach($relatedPages as $page)
                        @php
                            $icon = 'storage/' . $page->image;
                            if(is_null($page->image)) {
                                $icon = 'storage/' . config('constants.default_images_paths.no_image');
                            }
                        @endphp
                        <div class="max-w-screen mx-auto m-2 md:m-3 lg:m-4">
                            <!-- Centering wrapper -->
                            <div class="relative flex flex-col shadow-md w-96 bg-clip-border rounded-xl text-style bg-white dark:bg-primary-900">
                                <div class="relative w-full overflow-hidden bg-clip-border rounded-t-xl rounded-b-none text-gray-700 bg-white h-48">
                                    <img
                                        src="{{asset($icon)}}"
                                        alt="card-image" class="object-cover w-full h-full" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-lg font-bold text-style">
                                            {{$page->title}}
                                        </p>
                                        <p class="text-style text-xs">
                                            {{$page->created_at->diffForHumans()}}
                                        </p>
                                    </div>
                                    <p class="text-style opacity-75 truncate">
                                        {{$page->excerpt}}
                                    </p>
                                    <p class="text-style text-end text-xs opacity-75">
                                        - by {{$page->user}}
                                    </p>
                                </div>
                                <div class="p-6 pt-0">
                                    <a href="{{route('pages', [$page->slug])}}" class="link-button" type="button">
                                        View Page
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-4 lg:mt-8">
                        {{$relatedPages->links()}}
                    </div>
                </div>
            </section>
            @endif

            <div class="body-container section-style mb-body-md lg:mb-body-lg">
                <livewire:partials.page-comment :category="$pagesMode" :id="$slug" />
            </div>
        @endif

    </section>
</x-layouts.saac.main>