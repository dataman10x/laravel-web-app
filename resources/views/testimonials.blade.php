<x-layouts.app>
    <x-slot name="title">{{config('seo.testimonial.title')}}</x-slot>
    <x-slot name="description">{{config('seo.testimonial.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.testimonial.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.testimonial.keywords')}}</x-slot>

    <div class="min-h-screen">
        <x-includes.topbar-main />
        
        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between">
            @if(!is_null($list??null))
            <x-partials.testimonial-list />
            @else
            <section class="body-center-style">
                <livewire-partials.testimonial-form />
            </section>
            @endif
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>