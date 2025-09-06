<section>
    @if(!is_null($content??null) && filled($content))
        <div class="body-container div-style">
            {!! $content??'' !!}
        </div>
    @endif
</section>