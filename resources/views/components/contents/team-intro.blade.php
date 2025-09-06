<div>
@if(count($members??[]) > 0)
@php
    $authPremium = in_array('team_members', ACTIVE_PREMIUM_SERVICES)? true: false;
@endphp
    @if($authPremium)
    <section class="py-5 lg:py-14">
        <h3 class="body-header-style">Meet Our Team</h3>
        <div class="mb-28">
            {!! $content??'' !!}
        </div>

        <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-1 md:gap-2 lg:gap-4 m-auto justify-center">
            @php
                $thumbDisk = config('constants.disks.thumbs');
                $noImage = config('constants.default_images_paths.avatar');
            @endphp
            @foreach($members as $profile)
            @php
                $profileUrl = null;
                $user = $profile->user;
                $avatar = asset("storage/$thumbDisk/$noImage");
                $fullname = $profile->fullname;
                $position = $profile->position;
                $getAvatar = $profile->avatar;
                $memberSince = "Listed since " . $profile->created_at->diffForHumans();

                if(!is_null($getAvatar)) {
                    $avatar = asset("storage/$thumbDisk/$getAvatar");
                }

                try{
                    if(is_null($getAvatar)) {
                        $user = $profile->user;
                        $avatar = asset("storage/$thumbDisk/$user->avatar");
                    }
                    $profileUrl = $user->username;
                } catch (\Throwable $th) {
                    $xxx = '';
                }
            @endphp
            <div class="relative mb-32 max-w-sm mx-auto">
                <div class="rounded overflow-hidden shadow-md text-gray-900 dark:text-gray-200 bg-gray-200 dark:bg-gray-800">
                    <div class="absolute -mt-20 w-full flex justify-center">
                        <div class="h-32 w-32">
                            <img src="{{$avatar}}" class="rounded-full object-cover h-full w-full shadow-md" />
                        </div>
                    </div>
                    <div class="px-6 mt-16">
                        <h1 class="font-bold text-3xl text-center mb-1 text-secondary-950 dark:text-secondary-200">
                            @if(!is_null($profileUrl))
                            <a href="{{route('profile', [$user->username])}}" class="hover:!text-secondary-900 hover:dark:!text-secondary-100">
                                <span class="line-clamp-1">
                                    {{$fullname}}
                                </span>
                            </a>
                            @else
                            <span class="line-clamp-1 hover:!text-primary-900 hover:dark:!text-primary-100">
                                {{$fullname}}
                            </span>
                            @endif
                        </h1>
                        <p class="text-gray-800 dark:text-gray-300 text-sm">
                            <span class="flex justify-center">
                                {{$position}}
                            </span>
                        </p>
                        <p class="text-center text-gray-600 dark:text-gray-300 text-xs pt-3 font-normal pb-1 lg:pb-2 line-clamp-1 md:line-clamp-2 lg:line-clamp-3">
                            {{$memberSince}}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @else
    <section class="py-5 lg:py-14">
        <h3 class="body-header-style">Meet Our Team</h3>
        <p class="text-center mt-4 lg:mt-8">
            {{PREMIUM_SERVICE_NOTES['team_members']}}
        </p>
    </section>
    @endif
@endif
</div>