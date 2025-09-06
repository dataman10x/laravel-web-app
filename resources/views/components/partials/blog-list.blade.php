<section>
    @if(count($focus??[]) > 0 && filled($focus))
    <h2 class="body-header-style text-left mb-3 lg:mb-5">
        Featured Posts
    </h2>
    <div class="mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($focus as $fitem)
        @php
            $thumbDir = config('constants.disks.thumbs');
            $getImg = $fitem->image;
            $image = asset("storage/$thumbDir/$getImg");
            $getCat = $fitem->category;
            $catName = $getCat->name;
            $getDate = $fitem->created_at;
            $dateDay = $getDate->format('d');
            $dateMonth = $getDate->format('M');
        
            $rgCount = count($fitem->ratings()??[]);
            $commentRxnCount = count($fitem->parentCommentReactions()??[]);
            $replyRxnCount = count($fitem->parentReplyReactions()??[]);
            $ctCount = count($fitem->comments()??[]);
            $rpCount = count($fitem->parentReplies()??[]);
            
            $sumRxnCount = $commentRxnCount + $replyRxnCount;
            $sumCmmCount = $ctCount + $rpCount;
    
            $ratingCount = strlen($rgCount) > 2?substr($rgCount, 0, 2) . '+': $rgCount;
            $reactionCount = strlen($sumRxnCount) > 2?substr($sumRxnCount, 0, 2) . '+': $sumRxnCount;
            $commentCount = strlen($sumCmmCount) > 2?substr($sumCmmCount, 0, 2) . '+': $sumCmmCount;
        @endphp
        <div class="rounded overflow-hidden shadow-lg flex flex-col justify-end">

            <div class="relative">
                <img class="w-full" src="{{$image}}" alt="{{$fitem->title}}" />
                <div  class="hover:bg-transparent transition duration-300 absolute bottom-0 top-0 right-0 left-0 bg-gray-900 opacity-25"></div>
                <div class="absolute bottom-0 left-0 text-sm px-4 py-2 text-white bg-primary-800 hover:bg-white hover:text-primary-900 dark:text-gray-300 dark:bg-gray-800/60 hover:dark:bg-gray-300 hover:dark:text-gray-800 transition duration-500 ease-in-out">
                    <a href="{{route('blog', [$getCat->slug])}}">
                        {{$catName}}
                    </a>
                </div>

                <div
                    class="text-sm absolute top-0 right-0 text-white bg-primary-800 hover:bg-white hover:text-primary-900 dark:text-gray-300 dark:bg-gray-800/60 hover:dark:bg-gray-300 hover:dark:text-gray-800 px-4 rounded-full h-16 w-16 flex flex-col items-center justify-center mt-3 mr-3 transition duration-500 ease-in-out">
                    <span class="font-bold">{{$dateDay}}</span>
                    <small>{{$dateMonth}}</small>
                </div>
            </div>
            <div class="px-6 py-4 dark:bg-gray-800">
                <a href="{{route('blog', [$getCat->slug, $fitem->slug])}}" class="link-style font-semibold text-lg inline-block transition duration-500 ease-in-out">
                  <span class="line-clamp-1">
                    {{$fitem->title}}
                  </span>
                </a>
                <p class="text-gray-800 dark:text-gray-300 text-sm line-clamp-2">
                    {{$fitem->excerpt}}
                </p>
            </div>
            <div class="px-6 py-4 flex flex-row items-center justify-between bg-gray-100 dark:bg-gray-700">
                <span class="py-1 text-sm font-regular mr-1 flex flex-row items-center opacity-70">
                    <svg class="size-6 text-gray-900/55 dark:text-gray-400/55" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-xs text-gray-800 dark:text-gray-300">
                        {{$getDate->diffForHumans()}}
                    </span>
                </span>

                <p>
                    <button class="ms-2.5 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                          <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                            {{$commentCount}}
                          </div>
                        </span>
                    </button>
                    <button class="ms-2.5 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                            <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                              {{$ratingCount}}
                            </div>
                        </span>
                    </button>
                    <button class="ms-2.5 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                            <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                                {{$reactionCount}}
                            </div>
                        </span>
                    </button>
                </p>
            </div>
        </div>
        @endforeach
        </div>
    </div>
    <div class="mt-3 lg:mt-6 text-right mb-body-md md:mb-body-lg lg:mb-body-xl">
        <a class="link-style" href="{{route('blog', ['featured'])}}">
            View All Featured Posts
        </a>
    </div>
    @endif

    @if(filled($content) && count($content??[]) > 0)
    <h2 class="body-header-style text-left mb-3 lg:mb-5">
        {{$category == 'featured'? 'Featured': 'More'}} Posts
    </h2>

    <div class="mx-auto mb-6 lg:mb-10">
        <div class="mx-auto mt-12 grid max-w-lg gap-5 lg:max-w-none lg:grid-cols-3">
            @foreach($content as $citem)
            @php
                $thumbDir = config('constants.disks.thumbs');
                $getImg = $citem->image;
                $author = $citem->author;
                $image = asset("storage/$thumbDir/$getImg");
                $avatar = asset("storage/$thumbDir/$author->avatar");
                $getCat = $citem->category;
                $catName = $getCat->name??'-N/A-';
                $getDate = $citem->created_at;
                $dateString = $getDate->format('M d, Y');
        
                $rgCount = count($citem->ratings()??[]);
                $commentRxnCount = count($citem->parentCommentReactions()??[]);
                $replyRxnCount = count($citem->parentReplyReactions()??[]);
                $ctCount = count($citem->comments()??[]);
                $rpCount = count($citem->parentReplies()??[]);
                
                $sumRxnCount = $commentRxnCount + $replyRxnCount;
                $sumCmmCount = $ctCount + $rpCount;
        
                $ratingCount = strlen($rgCount) > 2?substr($rgCount, 0, 2) . '+': $rgCount;
                $reactionCount = strlen($sumRxnCount) > 2?substr($sumRxnCount, 0, 2) . '+': $sumRxnCount;
                $commentCount = strlen($sumCmmCount) > 2?substr($sumCmmCount, 0, 2) . '+': $sumCmmCount;
            @endphp
            <div class="flex flex-col overflow-hidden rounded-lg shadow-lg">
              <div class="flex-shrink-0">
                <img class="h-48 w-full object-cover" src="{{$image}}" alt="{{$citem->title}}">
              </div>
              <div class="flex flex-1 flex-col justify-between bg-white dark:bg-gray-800 p-6">
                <div class="flex-1 h-10">
                  <p class="text-sm font-medium text-primary-900 dark:text-gray-300">
                    <a href="{{route('blog', [$getCat->slug])}}" class="hover:underline">
                        {{$catName}}
                    </a>
                  </p>
                  <a href="{{route('blog', [$getCat->slug, $citem->slug])}}" class="mt-2 block">
                    <p class="text-xl font-semibold link-style  line-clamp-1">
                        {{$citem->title}}
                    </p>
                    <p class="mt-3 text-base text-gray-600 dark:text-gray-400 line-clamp-3">
                        {{$citem->excerpt}}
                    </p>
                  </a>
                </div>

                <div class="flex justify-end">
                    <button class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                        <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                          <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                            {{$commentCount}}
                          </div>
                        </span>
                      </button>
                      <button class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                        <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                          </svg>
                          <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                            <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                              {{$ratingCount}}
                            </div>
                          </span>
                        </button>
                        <button class="ms-3 text-gray-800 hover:text-gray-400 focus:text-gray-500 dark:text-gray-400 hover:dark:text-gray-500 py-4 px-1 relative border-2 border-transparent rounded-full focus:outline-none transition duration-150 ease-in-out" aria-label="Cart">
                            <svg class="size-6 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                            </svg>
                            <span class="absolute inset-0 object-right-top -mr-6 opacity-40">
                              <div class="inline-flex items-center px-1.5 py-0.5 border-2 text-white border-white bg-red-500 hover:bg-red-600 dark:text-red-700 dark:border-white dark:bg-white hover:dark:bg-gray-300 hover:dark:text-red-800 rounded-full text-xs font-semibold leading-3">
                                {{$reactionCount}}
                              </div>
                            </span>
                          </button>
                </div>

                <div class="mt-6 flex items-center">
                  <div class="flex-shrink-0">
                    <a href="{{route('profile', [$author->username])}}">
                      <span class="sr-only">{{$author->fullname}}</span>
                      <img class="h-10 w-10 rounded-full" src="{{$avatar}}" alt="{{$author->fullname}}">
                    </a>
                  </div>
                  <div class="ml-3 text-sm text-gray-900 dark:text-gray-400">
                    <p class=" font-medium">
                      <a href="{{route('profile', [$author->username])}}" class="hover:underline">
                        {{$author->fullname}}
                      </a>
                    </p>
                    <div class="flex space-x-1">
                      <time datetime="2020-03-16">{{$dateString}}</time>
                      <span aria-hidden="true">·</span>
                      <span>
                        {{$getDate->diffForHumans()}}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 lg:mt-8 flex justify-between">
            <span></span>
            @if($category == 'featured' || $category == 'categories')
            <span class="text-right">
                <a class="link-style" href="{{route('blog')}}">
                    Return
                </a>
            </span>
            @else
            <span>
                <a class="link-style" href="{{route('blog', ['categories'])}}">
                    View All Categories
                </a>
            </span>
            @endif
            {{$content->links()}}
        </div>
    </div>
    @else
        <x-slot name="title">Blog Content not found!</x-slot>
        <x-notfound-content>
            <x-slot name="header">Oops! Not found</x-slot>
            Blog content is not yet updated. You may contact the Admin.
        </x-notfound-content>
    @endif
</section>