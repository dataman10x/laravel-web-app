<div class="body-container text-gray-800 dark:text-gray-200">
    <div>
        <div class="mb-14 flex flex-col justify-center items-center sm:flex-row sm:items-center sm:justify-between max-sm:gap-8">
            <h2 class="text-4xl text-center font-bold text-gray-900 dark:text-gray-200 lg:text-left">
                What our users are saying
            </h2>
            <!-- Slider controls -->
            @if(!is_null($testimonials??null))
            <div class="flex items-center gap-8">
                @if($current > 0)
                <button class="shadow-sm flex justify-center items-center border border-solid border-primary-600 hover:bg-primary-700 dark:bg-gray-700 dark:border-gray-600 hover:dark:bg-gray-800 hover:dark:border-gray-700 w-12 h-12 transition-all duration-500 rounded-full"
                    wire:click="previous">
                    <svg class="h-6 w-6 text-primary-600 hover:text-white dark:text-primary-200 hover:dark:text-gray-300" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M20.9999 12L4.99992 12M9.99992 6L4.70703 11.2929C4.3737 11.6262 4.20703 11.7929 4.20703 12C4.20703 12.2071 4.3737 12.3738 4.70703 12.7071L9.99992 18"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                @endif
            
                @if($current < count($ids) - 3)
                <button class="shadow-sm flex justify-center items-center border border-solid  border-primary-600 hover:bg-primary-700 dark:bg-gray-700 dark:border-gray-600 hover:dark:bg-gray-800 hover:dark:border-gray-700 w-12 h-12 transition-all duration-500 rounded-full"
                    wire:click="next">
                    <svg class="h-6 w-6 text-primary-600 hover:text-white dark:text-primary-200 hover:dark:text-gray-300" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M3 12L19 12M14 18L19.2929 12.7071C19.6262 12.3738 19.7929 12.2071 19.7929 12C19.7929 11.7929 19.6262 11.6262 19.2929 11.2929L14 6"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                @endif
            </div>
            @endif
        </div>

        @if(!is_null($testimonials??null))
        <div class="lg:flex grid grid-cols-1 lg:grid-cols-2 justify-center items-center gap-8">
            @if(!is_null($testimonials??null))
                @foreach($testimonials as $item)
                @php
                    $user = $item->user;
                    $profile = $user->profile??null;
                    $image = $item->avatar;
                    if(!is_null($image) && $image !== config('constants.default_images_paths.avatar')) {
                        $thumbDir = config('constants.disks.thumbs');
                        $avatarDir = config('constants.disks.avatar');
                        $image = "$thumbDir/$image";
                    }
                    $avatar = asset("storage/$image");
                    $tagline = null;
                    if(!is_null($user)) {
                        $tagline = $profile->tagline??$user->username;
                    }
                @endphp
                <div wire:key="{{$item->id}}">
                    <div class="shadow-md grow-0 lg:shadow-lg border bg-white border-gray-300 dark:bg-gray-700 dark:border-gray-300 hover:dark:text-gray-100 hover:dark:bg-gray-900 border-solid h-auto rounded-2xl p-6 transition-all duration-500 w-full hover:border-primary-600 slide-active:border-primary-600">
                        <p class="text-lg text-gray-500 hover:text-gray-800 dark:text-gray-200 hover:dark:text-gray-300 leading-8 transition-all duration-500 mb-9">
                            {{$item->message}}
                        </p>
                        <div class="flex items-center gap-5">
                            <img class="w-12 h-12 rounded-full flex-shrink-0 object-cover object-center" src="{{$avatar}}" alt="avatar" />
                            <div class="grid gap-1">
                                <h5 class="text-gray-900 dark:text-gray-400 font-medium transition-all duration-500  group-hover:text-primary-600 swiper-slide-active:text-primary-600">
                                @if(!is_null($user))
                                    <a href="{{route('profile', [$user->username])}}" wire:navigate>{{$item->name}}</a>
                                @else
                                    <a href="mailto:{{$item->email}}">{{$item->name}}</a>
                                @endif
                                </h5>
                                <span class="text-sm leading-6 text-gray-500">
                                    {{$tagline??'Guest'}}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
            <div>
                <div class="shadow-md lg:shadow-lg bg-white border border-solid h-auto border-gray-300 rounded-2xl p-6 transition-all duration-500 w-full hover:border-primary-600 slide-active:border-primary-600">
                    <p class="text-lg text-gray-500 leading-8 transition-all duration-500 mb-9 group-hover:text-gray-800">
                        We will appreciate you <a href="{{route('testimonials')}}" wire:navigate>write us a review</a> today
                    </p>
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>
    
    <div class="mt-3 text-xs flex justify-end">
        @if(count($testimonials??[]) > 0)
        <span class="me-3 lg:me-4">
            Join our happy Users to <a class="link-style" href="{{route('testimonials')}}" wire:navigate>write us a review</a>.
        </span>
        <span>
            Feel free to view all <a class="link-style" href="{{route('testimonials', ['list'])}}" wire:navigate>reviews</a>.
        </span>
        @else
        <span>
            Be the first to <a class="link-style" href="{{route('testimonials')}}" wire:navigate>write us a review</a>.
        </span>
        @endif
    </div>
</div>
