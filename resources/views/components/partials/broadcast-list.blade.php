<ul class="grid grid-cols-1 gap-1 md:gap-2 lg:gap-3" aria-labelledby="mega-menu-full-cta-button"
    live:model="$broadcastData">
    @if(count($broadcastData??[]) > 0)
        @foreach($broadcastData as $item)
        <li id="{{$item->id}}" class="rounded bg-primary-50 dark:bg-primary-900">                
            <a href="{{route('broadcasts', [$item->id])}}" class="flex h-full p-3 rounded-lg hover:bg-primary-100 hover:dark:bg-primary-950">
                <span class="h-14 w-14 md:h-16 md:w-16 lg:h-18 lg:w-18 pe-2 md:pe-3 lg:pe-4 text-gray-900/35 dark:text-white/35">
                    {!! svg($item->icon)->toHtml() !!}
                </span>
                <div class="grow">
                    <div class="font-semibold">{{$item->title}}</div>
                    <span class="text-sm font-light text-gray-500 dark:text-gray-400">
                        {{$item->broadcast}}
                    </span>
                </div>
                <span class="text-xs font-light text-gray-500 dark:text-gray-400">
                    {{$item->updated_at->diffForHumans()}}
                </span>
            </a>
        </li>
        @endforeach
        <li>
            {{$broadcastData->links()}}
        </li>
    @else
    <li>
        <div class="text-gray-500 dark:text-gray-400">
            --- No Broadcast was found ---
        </div>
    </li>
    @endif
</ul>