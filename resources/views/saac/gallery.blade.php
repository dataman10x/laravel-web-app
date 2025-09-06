<x-layouts.app>
  <x-slot name="title">{{config('seo.gallery.title')}}</x-slot>
  <x-slot name="description">{{config('seo.gallery.description')}}</x-slot>
  <x-slot name="image">{{asset('storage/' . config('seo.gallery.image'))}}</x-slot>
  <x-slot name="keywords">{{config('seo.gallery.keywords')}}</x-slot>

    <div class="min-h-screen">
        <x-includes.topbar-main />

        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between">
                
            <!-- Display Container (not part of component) START -->
              <div class="w-full body-container lg:py-18 bg-gray-200 dark:bg-gray-700">
                <h1 class="body-header-style">
                  @if(!is_null($collection??null) && $collection == 'all')
                    Gallery Categories
                  @elseif(!is_null($collection??null) && $collection !== 'all')
                    {{ucfirst($collection)}} Category
                  @else
                    Gallery Page
                  @endif
                </h1>
                
                <!-- Carousel Body -->
                 @if($collection !== 'all')
                  <livewire:partials.gallery-slider />
                 @endif
                
              </div>
            <!-- Display Container (not part of component) END -->

            <section class="body-container">
                
                <div class="div-style">
                    <livewire:partials.gallery-list category="{{$collection}}" />
                </div>
            </section>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>