<div>
    @if($typingText??null)
    <h1 class="relative text-center font-mono text-2xl before:absolute before:inset-0 before:animate-typewriter before:bg-white dark:before:bg-slate-900 after:absolute after:inset-0 after:w-[0.125em] after:animate-caret after:bg-black">
        {{$typingText}}
    </h1>
    @endif
</div>