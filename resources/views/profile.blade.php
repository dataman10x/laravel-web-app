<x-layouts.app>
  <x-slot name="title">{{config('seo.profile.title')}}</x-slot>
  <x-slot name="description">{{config('seo.profile.description')}}</x-slot>
  <x-slot name="image">{{asset('storage/' . config('seo.profile.image'))}}</x-slot>
  <x-slot name="keywords">{{config('seo.profile.keywords')}}</x-slot>

    <div class="min-h-screen">
        <x-includes.topbar-main />
        
        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between">
            <section class="body-container">
                
                <div class="div-style">
                  @if($id)
                    <x-partials.profile-view :id="$id" :gallery="$gallery" />
                  @else
                    <x-partials.profile-list />
                  @endif

                </div>
            </section>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>