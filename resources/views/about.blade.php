<x-layouts.app>
    <x-slot name="title">{{config('seo.about.title')}}</x-slot>
    <x-slot name="description">{{config('seo.about.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.about.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.about.keywords')}}</x-slot>

    <div>
        <x-includes.topbar-main />
        
        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between min-h-screen">
            <div>       
                <section class="body-container">
                    <h1 class="body-header-style">
                        About Us Page
                    </h1>
                </section>
                
                <livewire:partials.infinite-scroll-images />

                <livewire:partials.infinite-scroll-notes />

                <section class="body-container section-style div-style min-h-[90vh]">
                    <x-contents.about-intro />

                    <x-contents.team-intro />
                </section>
            </div>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>