<x-layouts.app>
    <x-slot name="title">{{config('seo.contact.title')}}</x-slot>
    <x-slot name="description">{{config('seo.contact.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.contact.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.contact.keywords')}}</x-slot>

    <div>
        <x-includes.topbar-main />
        
        <livewire:saac.includes.nav-main />

        <div class="flex flex-col justify-between min-h-screen">
            <div>       
                <section class="body-container">
                    <h1 class="body-header-style">
                        Contact Page
                    </h1>
                </section>

                <x-contents.contact-intro />

                <section class="section-style">
                    <section class="text-gray-600 body-font relative">
                        <div class="absolute inset-0 bg-gray-300">
                            <iframe src="{{config('saac.maps.location')}}" 
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="container px-5 py-24 mx-auto flex w-full">
                            <livewire:partials.contact-form />
                        </div>
                    </section>
                </section>
            </div>
        
            <livewire:saac.includes.footer-main />
        </div>
    </div>
</x-layouts.app>