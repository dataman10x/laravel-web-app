<section>
    @if(!is_null($content??null) && filled($content))
        <div class="div-style">
            {!! $content??'' !!}
        </div>
    @endif
</section>