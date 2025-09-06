<section>
    @if(count($slides??[]) > 0)
    @php
        $prefix = config('constants.gradient_direction_prefix');
        $directionList = config('constants.gradient_directions');
        $scrollerWidths = config('constants.scroller_widths');
    @endphp
    <x-partials.infinite-scroller :speed="$speed">
        @foreach($slides as $key => $slide)
        @php
            $linkUrl = $slide->link_url;
            $getFromColor = $slide->from_rgba;
            $getToColor = $slide->to_rgba;
            $getTextColor = $slide->text_color;

            $linkLabel = $slide->link_label??'view more';
            $directStr = $slide->direction == 'NONE'? $directionList['TOP_TO_BOTTOM']: $directionList[$slide->direction];
            $widthStr = $scrollerWidths[$slide->size_width??'AUTO'];
            $direction = $prefix . $directStr;

            $textColor = "text-gray-700 dark:text-gray-100";
            $gradient = "bg-gray-100 dark:bg-gray-700";

            if((!is_null($getTextColor) && !is_null($getFromColor) && !is_null($getToColor)) || 
                (!is_null($getTextColor) && (!is_null($getFromColor) || !is_null($getToColor)))) {
                    $hexFrom = !is_null($getFromColor)?$this->rgbaToHex($getFromColor): 'transparent';
                    $hexTo = !is_null($getToColor)?$this->rgbaToHex($getToColor): 'transparent';
                    $hexText = !is_null($getTextColor)?$this->rgbaToHex($getTextColor): '#000000';
                    $fromRgba = "from-[$hexFrom]";
                    $toRgba = "to-[$hexTo]";
                    $textColor = "text-[$hexText]";
                    $gradient = "$direction $fromRgba $toRgba";
            }

            $sizeWidth = 'w-' . $widthStr;
            
        @endphp
        <li class="{{$sizeWidth??'w-full'}} {{$textColor}}"
            wire:key="{{$slide->id}}">
            <div class="flex flex-col w-full rounded-md place-items-center p-1 lg:p-2 {{$gradient}}">
                <span class="font-bold line-clamp-1 text-xl text-center">
                    {{$slide->title}}
                </span>
                <span class="text-center line-clamp-1 my-2 lg:my-3">
                    {{$slide->sub_title}}
                </span>
                <span class="text-xs text-center line-clamp-4">
                    {{$slide->summary}}
                </span>                
                @if(!is_null($linkUrl))
                    <a class="text-xs link-style" href="{{$linkUrl}}">
                        {{$linkLabel}}
                    </a>
                @endif
            </div>
        </li>
        @endforeach
    </x-partials.infinite-scroller>
    @endif
</section>