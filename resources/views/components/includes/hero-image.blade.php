<div class="clippath-div-style">
    <div class="hero-style"
        style="background-image: url('{{$image??null}}'); clip-path:polygon({{CLIPPATH_HERO_IMAGE}})">
        <div class="backdrop-style div-center-style">
            <h1 class="hero-header-style">
                {{$title??'Oops!'}}
            </h1>
        </div>
    </div>
</div>
<div class="mt-4 body-container min-h-24">
    <div class="body-description-style">
        {{$excerpt??''}}
    </div>
    <div class="body-author-style">
        by {{$user??null}} {{$diffTime??null}}
    </div>
</div>