<section>
    @if(!is_null($content??null) && filled($content))
        {!! $content??'' !!}
    @else
    <div class="mx-auto mt-body-xl">
        <h3 class="text-center text-2xl">
            This info not updated yet
        </h3>
    </div>
    @endif
</section>