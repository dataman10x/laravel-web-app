<x-layouts.app>
    <x-slot name="title">{{config('seo.messenger.title')}}</x-slot>
    <x-slot name="description">{{config('seo.messenger.description')}}</x-slot>
    <x-slot name="image">{{asset('storage/' . config('seo.messenger.image'))}}</x-slot>
    <x-slot name="keywords">{{config('seo.messenger.keywords')}}</x-slot>

    <div class="body-style">
        <x-includes.topbar-main />
        
        <livewire:includes.nav-main />

        <div class="flex flex-col justify-between">
            @if(Auth::check())
                @if(!is_null($id??null) && $id !== 'view' && is_null($message??null))
                <section class="body-center-style">
                    <livewire-partials.messenger-create-form :id="$id" />
                </section>
                @elseif($id == 'reply' && !is_null($message??null))
                    @if(!is_null($reply??null) && !is_null($extras??null))
                    <livewire-partials.messenger-edit-form :id="$id" :message="$message" :reply="$reply" :extras="$extras" />
                    @else
                    <livewire-partials.messenger-replies :message="$message" :reply="$reply" :extras="$extras" />
                    @endif
                @else
                    @if($id == 'view' && is_numeric($message))
                        <livewire-partials.messenger-view :message="$message" :reply="$reply" />
                    @else
                        <livewire-partials.messenger-list :message="$message" />
                    @endif
                @endif
            @else
                <section class="body-center-style text-xl lg:text-3xl">
                    <div>
                        <a class="link-style text-xl lg:text-3xl font-extrabold" href="{{route('app.login')}}" title="Login">
                            Login
                        </a>
                        to send DM
                    </div>
                </section>
            @endif
        
        </div>
        <livewire:includes.footer-main />
    </div>
</x-layouts.app>