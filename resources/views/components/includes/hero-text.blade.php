<div class="clippath-div-style">
    <div class="hero-style bg-secondary-600" style="clip-path:polygon(0% 0%, 100% 0%, 100% 100%, 70% 90%, 0% 100%)">
        <div class="backdrop-style div-center-style">
            <h1 class="hero-header-style">
                {{$title??'Oops!'}}
            </h1>
        </div>
    </div>
</div>
<div class="-mt-4 body-container p-8 min-h-24">
    <div class="body-description-style">
        {{$excerpt??''}}
    </div>
    <div class="body-author-style">
        by {{$user??null}} {{$diffTime??null}}
    </div>
</div>