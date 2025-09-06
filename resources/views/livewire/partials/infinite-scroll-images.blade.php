@php
    $sizeWidth = 'w-' . config('constants.scroller_widths.HUGE');
    $thumbDir = config('constants.disks.thumbs');
@endphp
<section
    x-data="{ open: false, activeSlide: 0, images: $wire.entangle('images')}"
    x-on:keydown.escape.window="open=false; activeSlide=0"
    x-on:keydown.arrow-right.window="activeSlide = activeSlide === images.length - 1 ? 0 : activeSlide + 1"
    x-on:keydown.arrow-left.window="activeSlide = activeSlide === 0 ? images.length - 1 : activeSlide - 1">

    @if(count($slides??[]) > 0)
    <x-partials.infinite-scroller :speed="$speed" class="z-20">
        @foreach($slides as $key => $slide)
        @php
            $thumb = asset("storage/$thumbDir/$slide->avatar");
            $linkUrl = $slide->link_url;
            $sizeWidth = 'w-' . $slide->size_width??'auto';
        @endphp
            <li class="relative min-h-52 max-h-60  rounded-lg overflow-hidden text-gray-50 dark:text-gray-900"
                wire:key="{{$slide->id}}">
                <div class="absolute bottom-0 flex flex-col w-full place-items-center p-1 lg:p-2 bg-gradient-to-t from-gray-950/95 to-primary-700/65 dark:from-primary-50/95 dark:to-primary-300/65">
                    <span class="font-bold line-clamp-1 text-xl text-center">
                        {{$slide->title}}
                    </span>
                    <span class="text-center line-clamp-1 my-2 lg:my-3">
                        {{$slide->sub_title}}
                    </span>
                    <span class="text-xs text-center line-clamp-3">
                        {{$slide->summary}}
                    </span>           
                    @if(!is_null($linkUrl))
                        <a class="text-xs link-style" href="{{$linkUrl}}">
                            view more
                        </a>
                    @endif
                </div>
                <img class="h-full {{$sizeWidth}} aspect-auto cursor-pointer" src="{{$thumb}}" alt="{{$slide->title}}"
                    x-on:click="open=true; activeSlide={{$key}}" />
            </li>
        @endforeach
    </x-partials.infinite-scroller>

    <div class="fixed top-0 left-0 z-50 w-full h-full flex items-center justify-center" style="background-color: rgba(0, 0, 0, 0.808);" 
        x-cloak x-show="open">
        <div class="flex items-center justify-start w-12 m-2 ml-6 mb-4 md:m-2 z-50 absolute top-14 right-4">
          <button
                class="text-white w-12 h-12 rounded-full flex items-center justify-center focus:outline-none"
                style="background-color: rgba(0,0,0,.4);"
                x-on:click="open=false">
                <svg xmlns="http://www.w3.org/2000/svg viewBox="0 0 24 24 stroke="currentColor" fill="none" stroke-width="2" class="size-5 shrink-0" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
          </button>
        </div>
        <div class="h-full w-full z-40 flex items-center justify-center overflow-hidden"
            x-show.transition="open" >    
          <template x-for="(slide, index) in images" :key="index"
            x-transition.opacity x-on:click.outside="open=false">
            <div class="h-full w-full flex items-center justify-center absolute">
              <div class="absolute top-0 bottom-0 py-2 md:py-24 px-2 flex flex-col items-center justify-center"
                   x-show="activeSlide === index" 
                   x-transition:enter="transition ease-out duration-150"
                   x-transition:enter-start="opacity-0 transform scale-90"
                   x-transition:enter-end="opacity-100 transform scale-100"
                   x-transition:leave="transition ease-in duration-150"
                   x-transition:leave-start="opacity-100 transform scale-100"
                   x-transition:leave-end="opacity-0 transform scale-90">
    
                  <img :src="slide" class="object-contain max-w-full max-h-full rounded shadow-lg" />
                  <div 
                       class="bg-white rounded-full flex-shrink-0 px-3 py-1 shadow-sm leading-tight text-xs lg:text-sm max-w-sm text-center mx-4 mt-4 hidden md:block"
                  >
                    Image <span x-text="index + 1"></span>
                  </div>
                  
                  <div class="fixed text-white text-sm font-bold bottom-0 w-40 h-12 mb-2 hidden md:flex justify-center items-center"
                       x-show="activeSlide === index">
                    <span class="w-12 text-right" x-text="index + 1"></span>
                    <span class="w-4 text-center">/</span>
                    <span class="w-12 text-left" x-text="images.length"></span>
                  </div>
              </div>
            </div>
          </template>
    
          <div class="fixed z-30 bottom-14 mb-4 md:mb-2 flex justify-center">
            <div class="flex items-center justify-end w-12 mr-3 md:mr-16">
              <button 
                type="button"
                class="text-white w-12 h-12 rounded-full focus:outline-none flex items-center justify-center" 
                style="background-color: rgba(0,0,0,.4);"
                x-on:click="activeSlide = activeSlide === 0 ? images.length - 1 : activeSlide - 1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="3" class="size-5 md:size-6 pr-0.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
              </button>
            </div>
            <div class="flex items-center justify-start w-12 md:ml-16">
              <button 
                type="button"
                class="text-white font-bold w-12 h-12 rounded-full focus:outline-none flex items-center justify-center"
                style="background-color: rgba(0,0,0,.4);"
                x-on:click="activeSlide = activeSlide === images.length - 1 ? 0 : activeSlide + 1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="3" class="size-5 md:size-6 pl-0.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
              </button>
            </div>
          </div>
    
    
        </div>
    </div>
    @endif
</section>