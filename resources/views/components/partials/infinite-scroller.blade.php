<section
    x-data="{}"
    x-init="$nextTick(() => {
        let ul = $refs.logos;
        ul.insertAdjacentHTML('afterend', ul.outerHTML);
        ul.nextSibling.setAttribute('aria-hidden', 'true');
    })"
    class="w-full inline-flex flex-nowrap overflow-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]"
>
    @if($speed == config('constants.infinite_scroller_speeds.slow'))
    <ul x-ref="logos" class="infinite-scroller flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll-slow">
        {{$slot}}
    </ul>
    @elseif($speed == config('constants.infinite_scroller_speeds.fast'))
    <ul x-ref="logos" class="infinite-scroller flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll-fast">
        {{$slot}}
    </ul>
    @elseif($speed == config('constants.infinite_scroller_speeds.bolt'))
    <ul x-ref="logos" class="infinite-scroller flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll-bolt">
        {{$slot}}
    </ul>
    @else
    <ul x-ref="logos" class="infinite-scroller flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll-norm">
        {{$slot}}
    </ul>
    @endif
</section>