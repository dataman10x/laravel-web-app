<div class="relative rounded-lg block md:flex items-center mb-5 lg:mb-8 bg-gray-100 dark:bg-gray-800 shadow-xl" style="min-height: 19rem;">
    <div class="relative w-full md:w-2/5 h-full overflow-hidden rounded-t-lg md:rounded-t-none md:rounded-l-lg" style="min-height: 19rem;">
      <img class="absolute inset-0 w-full h-full object-cover object-center" src="{{$latest??asset('storage/demo/site.jpg')}}" alt="">
      <div class="absolute inset-0 w-full h-full bg-primary-900 opacity-75"></div>

      @if($category??null)
      <div class="absolute inset-0 w-full h-full flex items-center justify-center text-4xl font-bold opacity-85 fill-current text-white/40">
          <span> 
            {{ucfirst($category)}}
          </span>
      </div>
      @else
      <div class="absolute inset-0 w-full h-full flex items-center justify-center text-6xl font-extrabold opacity-85 fill-current text-white">
          <span class="dark:text-white/40"> 
            Latest
          </span>
      </div>
      @endif
    </div>
    <div class="w-full md:w-3/5 h-full flex items-center bg-gray-100 dark:bg-gray-800 rounded-lg">
      <div class="p-12 md:pr-24 md:pl-16 md:py-12">  

        @if(!is_null($description??null))
            <p class="w-full text-gray-600 dark:text-gray-50">
                {{$description}}
            </p>
        @else
            <x-contents.gallery-intro />
        @endif

        <div class=" flex flex-col lg:flex-row">
            @if($category??null)
            <a href="{{route('gallery', [$category])}}" class="flex items-baseline mt-3 me-0 lg:!me-14 text-indigo-600 dark:text-indigo-300 hover:text-indigo-900 hover:dark:text-indigo-200 focus:text-indigo-900">
              <span>View this Category</span>
              <span class="text-xs ml-1">&#x279c;</span>
            </a>
            @endif
    
            <a href="{{route('gallery', ['all'])}}" class="flex items-baseline mt-3 text-indigo-600 dark:text-indigo-300 hover:text-indigo-900 hover:dark:text-indigo-200 focus:text-indigo-900">
              <span>View all categories at once</span>
              <span class="text-xs ml-1">&#x279c;</span>
            </a>
        </div>
      </div>
      <svg class="hidden md:block absolute inset-y-0 h-full w-24 fill-current text-gray-100 dark:text-gray-800 -ml-12" viewBox="0 0 100 100" preserveAspectRatio="none">
        <polygon points="50,0 100,0 50,100 0,100" />
      </svg>
    </div>

    @if($current > 0)
    <button class="absolute top-0 mt-32 left-0 bg-white dark:!bg-gray-700 rounded-full shadow-md h-12 w-12 text-2xl text-indigo-600 dark:text-indigo-50 hover:text-indigo-400 hover:dark:text-indigo-300 focus:text-indigo-400 -ml-3 lg:-ml-6 focus:outline-none focus:shadow-outline"
        wire:click="previous">
      <span class="block" style="transform: scale(-1);">&#x279c;</span>
    </button>
    @endif

    @if($current < count($ids) - 1)
    <button class="absolute top-0 mt-32 right-0 bg-white dark:!bg-gray-700 rounded-full shadow-md h-12 w-12 text-2xl text-indigo-600 dark:text-indigo-50 hover:text-indigo-400 hover:dark:text-indigo-300 focus:text-indigo-400 -mr-3 lg:-mr-6 focus:outline-none focus:shadow-outline"
        wire:click="next">
      <span class="block" style="transform: scale(1);">&#x279c;</span>
    </button>
    @endif
</div>