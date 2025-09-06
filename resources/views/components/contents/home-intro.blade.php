<section>
    @if(!is_null($content??null) && filled($content))
        <div class="py-5 lg:py-14 min-h-[50vh]">
            {!! $content??'' !!}
        </div>
    @endif
</section>