<x-layouts.app>
    <x-slot name="title">{{config('seo.broadcast.title')}}</x-slot>
    <x-slot name="description">{{config('seo.broadcast.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.broadcast.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.broadcast.keywords')}}</x-slot>

    <div>
        <x-includes.topbar-main />
        
        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between body-style">
            <div>
                <section class="body-container">
                    @if(is_null($id))
                    <h1 class="body-header-style">
                        Broadcasts
                    </h1>
                    @endif
                    
                    @if(!is_null($id??null))
                        <div class="div-style">
                            <x-partials.broadcast-view id="{{$id}}" />
                        </div>
                    @else
                        <div class="div-style">
                            <x-partials.broadcast-list />
                        </div>
                    @endif
                </section>
            </div>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>