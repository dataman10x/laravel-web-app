<section>
    @if(!is_null($content??null) && filled($content))
        <div class="grow mt-2 md:mt-3 lg:mt-4">
            {!! $content??'' !!}
        </div>
    @endif
</section>