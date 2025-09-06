<div>
    <x-slot name="title">{{$title}}</x-slot>
    <x-slot name="description">{{$description}}</x-slot>
    <x-slot name="image">{{$image}}</x-slot>

    <div class="body-style">
        <x-includes.topbar-main />

        <livewire:saac.includes.nav-main />

        <div>        
            <section class="body-style min-h-screen">
                {{$slot}}
            </section>
        
            <livewire:saac.includes.footer-main />
        </div>
    </div>
</div>
