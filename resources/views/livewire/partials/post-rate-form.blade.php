<div class="mt-body-md lg:mt-body-lg flex justify-end">
    <div class="flex justify-center items-center bg-white dark:bg-gray-700 p-8 shadow-lg shadow-slate-200 dark:shadow-slate-600 rounded-lg w-auto space-x-1 lg:space-x-2">
        
      <div class="w-full mx-auto max-w-xl flex flex-col  justify-center relative">
        <div class="mt-2 lg:mt-4 flex items-center justify-center gap-x-6">
          @if(!is_null($ratings??null))
          @php
              $extras = config('constants.post_extras.raters');
          @endphp
            @foreach($ratings['raters'] as $item)
            @php
              $thumbDir = config('constants.disks.thumbs');
              $author = $item->rater;
              $avatar = asset("storage/$thumbDir/$author->avatar");
            @endphp
              <div class="hidden sm:block -space-x-2 overflow-hidden">
                <a href="{{route('profile', [$author->username])}}">
                  <img class="inline-block h-10 w-10 rounded-full ring-2 ring-gray-200 dark:ring-gray-500" src="{{$avatar}}" alt="{{$author->fullname}}" title="view {{$author->fullname}} profile" />
                </a>
              </div>
            @endforeach
              <div class="boder-none sm:border-l-2 border-gray-400/50 dark:border-gray-400 sm:pl-8">
                  <div class="flex justify-center sm:justify-start">
                      <h3 class="text-2xl font-semibold mr-2">
                        <a class="link-style text-2xl lg:text-4xl font-bold lg:font-extrabold" href="{{route('blog', [$category, $id, $extras])}}">
                          {{$ratings['average']}}
                        </a>
                      </h3>
          
                      <svg class="size-8 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="yellow" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                      </svg>
                  </div>
                  <div>
                      <h3 class="text-sm">Rated by {{$ratings['ratersCount']}} on this site.</h3>
                  </div>
              </div>
            @else
              <p>
                Be the first to rate this Post
              </p>
            @endif
        </div>

        @if(!is_null($user??null))

        <div class="prose border-t pt-3 mt-3 lg:pt-4 lg:mt-4 text-gray-500 dark:text-gray-300 prose-sm prose-headings:font-normal prose-headings:text-xl">
          <p class="text-balance">
            Add your rating by clicking on any of the stars and click again to remove it.
           </p>
        </div>
        
        <div x-data="{ rating: $wire.entangle('rating') }" class="flex flex-col gap-4 w-full justify-center mx-auto mt-3 pt-3">
         <!-- Display Stars -->
         <div class="flex gap-2"> 
            <template x-for="(star, index) in [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]" :key="index"> 
              <svg wire:click="addRating" @click="rating = (rating === index) ? -1 : index" :class="{ 'text-orange-500': index <= rating, 'text-gray-400': index > rating }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"></path>
              </svg> 
            </template>
           <!-- <svg @click="rating = (rating === index) ? -1 : index" :class="{ 'text-orange-500': index <= rating, 'text-gray-400': index > rating }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer text-gray-400">
             <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"></path>
           </svg> -->
         </div> <!-- Display Current Rating -->
         <div class="mt-2"> <span x-text="(rating === -1) ? '0 stars' : rating + 1 + ' stars'" class="text-gray-500 dark:text-gray-300">0 stars</span> </div>
        </div>
        @else
        <p class="flex justify-center">
            <span>
                Authorization is needed to add rating
            </span>
        </p>
        @endif
      </div>

    </div>
</div>
