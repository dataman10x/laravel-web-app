<section>
    @if(!is_null($profile??null))
    @php
        $types = config('constants.profile_type_keys');
        $user = $profile->user;
        $avatarPath = $user->avatar??config('constants.default_images_paths.avatar');
        $image = asset("storage/$avatarPath");
    @endphp
    <x-slot name="title">{{$user->fullname}} Profile</x-slot>
    <x-slot name="description">{{$profile->about??"About User have not been updated yet."}}</x-slot>
    <x-slot name="image">{{$image}}</x-slot>
    <x-slot name="keywords">{{$profile->tagline??"user profile"}},{{$user->username}},{{$user->fullname}}</x-slot>

    <div class="min-h-[85vh]">
        @if($gallery == 'gallery')
            <livewire:partials.profile-gallery :user="$user" :profile="$profile" />
        @elseif($type == $types['type2'])
            <x-partials.profile-view-type2 :user="$user" :profile="$profile" :views="$uniqueViews" />
        @elseif($type == $types['type3'])
            <x-partials.profile-view-type3 :user="$user" :profile="$profile" :views="$uniqueViews" />
        @elseif($type == $types['type4'])
            <x-partials.profile-view-type4 :user="$user" :profile="$profile" :views="$uniqueViews" />
        @elseif($type == $types['type5'])
            <x-partials.profile-view-type5 :user="$user" :profile="$profile" :views="$uniqueViews" />
        @else
        {{$gallery}}
            <x-partials.profile-view-type1 :user="$user" :profile="$profile" :views="$uniqueViews" />
        @endif
    </div>
    @else
        <x-slot name="title">User not found!</x-slot>
        <x-notfound-content>
            <x-slot name="header">Oops! Not found</x-slot>
            Requested User with username: {{$id}} may not have setup a profile, or the account doesn't exist.
        </x-notfound-content>
    @endif
</section>