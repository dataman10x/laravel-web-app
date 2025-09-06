<x-layouts.app>
    <x-slot name="title">{{config('seo.blog.title')}}</x-slot>
    <x-slot name="description">{{env('APP_NAME')}} {{config('seo.blog.description')}}</x-slot>
    <x-slot name="image">{{config('seo.blog.image')}}</x-slot>
    <x-slot name="keywords">{{asset('storage/' . config('seo.blog.keywords'))}}</x-slot>

    <div>
        <x-includes.topbar-main />

        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between min-h-screen">
            <div class="body-container"> 
                @if(is_null($id))
                <h1 class="body-header-style">
                    Blog Posts
                </h1>

                <x-contents.blog-intro />
                @endif

                <section class="div-style">
                    @if(!is_null($category??null) && !is_null($id??null))
                        <x-partials.blog-view :id="$id" :category="$category" :extras="$extras" :cid="$cid" />
                    @elseif(!is_null($category??null) && $category !== 'categories' && $category !== 'featured' && is_null($id))
                        <x-partials.blog-posts :category="$category" />
                    @else
                        <x-partials.blog-list :category="$category" />
                    @endif
                </section>
            </div>
        
            <livewire:includes.footer-main />
        </div>
    </div>
</x-layouts.app>