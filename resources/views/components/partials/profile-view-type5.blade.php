<div>
    @php
        $booleanKeys = config('constants.boolean_enum_type_1');
        $boolTrue = $booleanKeys[0];

        $avatarPath = $user->avatar??config('constants.default_images_paths.avatar');
        $avatar = asset("storage/$avatarPath");
        $guest = $user->guest??null;
        
        $auths = $user->setting??null;
        $authAbout = ($auths->my_about??$boolTrue) == $boolTrue? true: false;
        $authPhotos = ($auths->my_photos??$boolTrue) == $boolTrue? true: false;
        $authSocials = ($auths->my_socials??$boolTrue) == $boolTrue? true: false;
        $authPhone = ($auths->my_phone??$boolTrue) == $boolTrue? true: false;
        $authEmail = ($auths->my_email??$boolTrue) == $boolTrue? true: false;
        $authAddress = ($auths->my_address??$boolTrue) == $boolTrue? true: false;
    @endphp
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 min-h-screen flex items-center justify-center p-4 rounded-md lg:rounded-xl"
        x-data="{menu: false}">
        <div class="bg-white dark:!bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full p-8 transition-all duration-300 animate-fade-in">
            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/3 text-center mb-8 md:mb-0">
                    <img src="{{$avatar}}" alt="Profile Picture" class="rounded-full w-48 h-48 mx-auto mb-4 border-4 border-primary-800/25 dark:border-primary-200/25 transition-transform duration-300 hover:scale-105">
                    <h1 class="text-2xl font-bold text-primary-800 dark:text-white mb-2">{{$user->fullname}}</h1>
                    <p class="text-gray-600 dark:text-gray-300">{{$profile->tagline??$user->username}}</p>
                    <div class="pt-12 pb-8">
                        @if($authPhotos)
                        <a href="{{route('profile', [$user->username, 'gallery'])}}">
                            <button class="bg-secondary-900 hover:bg-secondary-800 dark:bg-secondary-200 dark:hover:bg-secondary-300 text-white dark:!text-gray-900 font-bold py-2 px-4 rounded-full">
                                View my Gallery
                            </button>
                        </a>
                        @else
                        <button class="bg-secondary-900 hover:bg-secondary-800 dark:bg-secondary-200 dark:hover:bg-secondary-300 text-white dark:!text-gray-900 font-bold py-2 px-4 rounded-full">
                            View my Gallery
                        </button>
                        @endif
                    </div>
                </div>
                <div class="md:w-2/3 md:pl-8">
                    <h2 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">About Me</h2>
                    @if(!is_null($guest))
                    <p class="pt-1 lg:pt-2 text-xs flex items-center justify-center lg:justify-start">
                        <svg class="size-6 text-primary-700/45 dark:text-primary-300/45 pr-2 lg:pr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 0 1-.657.643 48.39 48.39 0 0 1-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 0 1-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 0 0-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 0 1-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 0 0 .657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 0 1-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 0 0 5.427-.63 48.05 48.05 0 0 0 .582-4.717.532.532 0 0 0-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 0 0 .658-.663 48.422 48.422 0 0 0-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 0 1-.61-.58v0Z" />
                        </svg>
                        <span>
                            {{$guest->note??'Guest Account designated for testing purposes'}}
                        </span>
                    </p>
                    @endif
                    <p class="text-gray-700 dark:text-gray-300 mb-6">
                        @if($authAbout)
                            {!! $profile->about !!}
                        @else 
                            -n/a-
                        @endif
                    </p>

                    <div class="w-4/5 lg:w-full mx-auto flex flex-wrap items-center justify-around mt-4 mb-6">
                        @if(!is_null($profile->phone??null) && $authPhone)
                        <a href="tel:{{$profile->phone}}" data-tippy-content="@phone"> 
                            <svg class="size-5 lg:size-6 opacity-75 text-secondary-800 dark:text-secondary-200" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M27.36,6.15,25.09,3.88a3,3,0,0,0-4.54.35l-2.21,3a3,3,0,0,0-.44,2.66l.13.38c.27.89.62,2,.84,2.74a1,1,0,0,1-.05.7,12.44,12.44,0,0,1-2.08,3,1,1,0,0,0,0,1.42,1,1,0,0,0,1.41,0,14.14,14.14,0,0,0,2.46-3.51,2.92,2.92,0,0,0,.17-2.17c-.21-.72-.57-1.86-.85-2.75l-.12-.39A1,1,0,0,1,20,8.44l2.21-3a1,1,0,0,1,1.51-.12l.67.67-2,3.1a1,1,0,0,0,.84,1.54,1,1,0,0,0,.84-.45l1.77-2.74.16.15a2.59,2.59,0,0,1,.68,1.88c0,1.76-1.19,5-6.73,10.44-5.81,5.7-10.42,8-12.33,6.07L5.29,23.68A1,1,0,0,1,5,22.9a1,1,0,0,1,.41-.73l3-2.21a1,1,0,0,1,.88-.15l1.89.59L9.05,21.91a1,1,0,0,0-.24,1.4,1,1,0,0,0,.82.42,1,1,0,0,0,.57-.18L14,20.88a1,1,0,0,0,.25-1.4,1,1,0,0,0-.53-.36v0L9.92,17.9a3,3,0,0,0-2.66.44l-3,2.21a3,3,0,0,0-.35,4.54l2.27,2.28A4.31,4.31,0,0,0,9.3,28.63c2.52,0,6.32-1.75,12-7.32,4.84-4.75,7.31-8.74,7.33-11.86A4.46,4.46,0,0,0,27.36,6.15Z" />
                            </svg>
                        </a>
                        @endif
                        @if(!is_null($user->email??null) && $authEmail)
                        <div class="relative">                
                            <div class="absolute z-50 -mt-2 -ms-4 lg:-ms-6 w-[150px] text-gray-50 dark:text-gray-950 bg-gray-950 dark:bg-gray-50 rounded-lg p-1 lg:p-2 mx-auto flex flex-wrap items-center justify-between"
                                x-show="menu" x-transition.opacity x-on:click.outside="menu=false">
                                <div>
                                    <a class="link flex flex-col place-items-center" href="mailto:{{$user->email}}" data-tippy-content="@email">
                                        <svg class="size-4 lg:size-5 opacity-75 text-secondary-200 dark:text-secondary-800" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" />
                                        </svg>
                                        <span class="text-xs">
                                            Send Email
                                        </span>
                                    </a>
                                </div>
                                <div>
                                    <a class="link flex flex-col place-items-center" href="{{route('messenger', [$user->username])}}">
                                        <svg class="size-4 lg:size-5 opacity-75 text-secondary-200 dark:text-secondary-800" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                                        </svg>
                                        <span class="text-xs">
                                            Send DM
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <span class="link cursor-pointer" href="mailto:{{$user->email}}" data-tippy-content="@email"
                                x-on:click="menu=!menu" x-transition.opacity>
                                <svg class="size-6 lg:size-7 opacity-75 text-secondary-800 dark:text-secondary-200" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M28,13a1,1,0,0,0-1,1v8a1,1,0,0,1-1,1H6a1,1,0,0,1-1-1V14a1,1,0,0,0-2,0v8a3,3,0,0,0,.88,2.12A3,3,0,0,0,6,25H26a3,3,0,0,0,2.12-.88A3,3,0,0,0,29,22V14A1,1,0,0,0,28,13Z"/><path d="M15.4,18.8a1,1,0,0,0,1.2,0L28.41,9.94a1,1,0,0,0,.3-1.23,3.06,3.06,0,0,0-.59-.83A3,3,0,0,0,26,7H6a3,3,0,0,0-2.12.88,3.06,3.06,0,0,0-.59.83,1,1,0,0,0,.3,1.23ZM6,9H26a.9.9,0,0,1,.28,0L16,16.75,5.72,9A.9.9,0,0,1,6,9Z" />
                                </svg>
                            </span>
                        </div>
                        @endif
                        @if(!is_null($profile->whatsapp_social??null) && $authSocials)
                        <a class="link" href="{{$profile->whatsapp_social}}" data-tippy-content="@whatsapp_handle">
                            <svg class="size-5 lg:size-6 opacity-75 text-secondary-800 dark:text-secondary-200" style="display:block;fill:currentColor" data-donate="true" data-tag="wha" data-name="WhatsApp" viewBox="0 0 512 512" preserveAspectRatio="xMidYMid meet"><title>WhatsApp social icon</title>
                                <path d="M 469.257812 250.492188 C 469.257812 365.242188 375.507812 458.269531 259.839844 458.269531 C 223.132812 458.269531 188.652344 448.878906 158.636719 432.4375 L 42.703125 469.257812 L 80.492188 357.746094 C 61.4375 326.449219 50.460938 289.703125 50.460938 250.476562 C 50.476562 135.726562 144.199219 42.703125 259.867188 42.703125 C 375.523438 42.730469 469.257812 135.742188 469.257812 250.492188 Z M 259.824219 75.832031 C 162.753906 75.832031 83.789062 154.199219 83.789062 250.535156 C 83.789062 288.757812 96.253906 324.140625 117.324219 352.933594 L 95.347656 417.792969 L 162.976562 396.304688 C 190.792969 414.550781 224.078125 425.179688 259.824219 425.179688 C 356.898438 425.179688 435.886719 346.828125 435.886719 250.492188 C 435.917969 154.199219 356.910156 75.832031 259.824219 75.832031 Z M 365.589844 298.355469 C 364.285156 296.253906 360.863281 294.972656 355.742188 292.414062 C 350.636719 289.855469 325.367188 277.546875 320.679688 275.875 C 315.949219 274.164062 312.527344 273.304688 309.105469 278.40625 C 305.726562 283.511719 295.878906 294.972656 292.859375 298.394531 C 289.867188 301.804688 286.878906 302.234375 281.746094 299.71875 C 276.613281 297.128906 260.0625 291.789062 240.449219 274.445312 C 225.191406 260.925781 214.882812 244.273438 211.90625 239.167969 C 208.890625 234.078125 211.601562 231.324219 214.148438 228.792969 C 216.441406 226.5 219.28125 222.839844 221.851562 219.851562 C 224.425781 216.886719 225.273438 214.785156 226.984375 211.378906 C 228.667969 207.972656 227.820312 205.007812 226.554688 202.433594 C 225.273438 199.875 215.023438 174.839844 210.726562 164.644531 C 206.457031 154.460938 202.183594 156.144531 199.179688 156.144531 C 196.191406 156.144531 192.769531 155.726562 189.347656 155.726562 C 185.925781 155.726562 180.363281 156.964844 175.675781 162.070312 C 170.988281 167.175781 157.71875 179.484375 157.71875 204.550781 C 157.71875 229.640625 176.089844 253.832031 178.664062 257.222656 C 181.25 260.605469 214.1875 313.722656 266.363281 334.113281 C 318.5625 354.492188 318.5625 347.691406 327.964844 346.828125 C 337.398438 345.964844 358.34375 334.519531 362.601562 322.640625 C 366.882812 310.707031 366.882812 300.480469 365.589844 298.355469 Z M 365.589844 298.355469"></path>
                            </svg>
                        </a>
                        @endif
                        @if(!is_null($profile->facebook_social??null) && $authSocials)
                        <a class="link" href="{{$profile->facebook_social}}" data-tippy-content="@facebook_handle">
                            <svg class="size-5 lg:size-6 opacity-75 text-secondary-800 dark:text-secondary-200" style="display:block;fill:currentColor" data-donate="true" data-tag="twix" data-name="TwitterX" viewBox="0 0 32 32" preserveAspectRatio="xMidYMid meet"><title>Meta Facebook</title>
                                <path d="M5,19.5c0-4.6,2.3-9.4,5-9.4c1.5,0,2.7,0.9,4.6,3.6c-1.8,2.8-2.9,4.5-2.9,4.5c-2.4,3.8-3.2,4.6-4.5,4.6  C5.9,22.9,5,21.7,5,19.5 M20.7,17.8L19,15c-0.4-0.7-0.9-1.4-1.3-2c1.5-2.3,2.7-3.5,4.2-3.5c3,0,5.4,4.5,5.4,10.1  c0,2.1-0.7,3.3-2.1,3.3S23.3,22,20.7,17.8 M16.4,11c-2.2-2.9-4.1-4-6.3-4C5.5,7,2,13.1,2,19.5c0,4,1.9,6.5,5.1,6.5  c2.3,0,3.9-1.1,6.9-6.3c0,0,1.2-2.2,2.1-3.7c0.3,0.5,0.6,1,0.9,1.6l1.4,2.4c2.7,4.6,4.2,6.1,6.9,6.1c3.1,0,4.8-2.6,4.8-6.7  C30,12.6,26.4,7,22.1,7C19.8,7,18,8.8,16.4,11"></path>
                            </svg>
                        </a>
                        @endif
                        @if(!is_null($profile->x_social??null) && $authSocials)
                        <a href="{{$profile->x_social}}" data-tippy-content="@x_handle">
                            <svg class="size-3 lg:size-4 opacity-75 text-secondary-800 dark:text-secondary-200" style="display:block;fill:currentColor" data-donate="true" data-tag="twix" data-name="TwitterX" viewBox="0 0 512 512" preserveAspectRatio="xMidYMid meet"><title>Twitter X social icon</title>
                                <path d="M 304.757 216.824 L 495.394 0 L 450.238 0 L 284.636 188.227 L 152.475 0 L 0 0 L 199.902 284.656 L 0 512 L 45.16 512 L 219.923 313.186 L 359.525 512 L 512 512 M 61.456 33.322 L 130.835 33.322 L 450.203 480.317 L 380.811 480.317 "></path>
                            </svg>
                        </a>
                        @endif
                        @if(!is_null($profile->youtube_social??null) && $authSocials)
                        <a class="link" href="{{$profile->youtube_social}}" data-tippy-content="@youtube_handle">
                            <svg class="size-5 lg:size-7 opacity-75 text-secondary-800 dark:text-secondary-200" style="display:block;fill:currentColor" data-donate="true" data-tag="you" data-name="YouTube" viewBox="0 0 512 512" preserveAspectRatio="xMidYMid meet"><title>YouTube social icon</title>
                                <path d="M422.6 193.6c-5.3-45.3-23.3-51.6-59-54 -50.8-3.5-164.3-3.5-215.1 0 -35.7 2.4-53.7 8.7-59 54 -4 33.6-4 91.1 0 124.8 5.3 45.3 23.3 51.6 59 54 50.9 3.5 164.3 3.5 215.1 0 35.7-2.4 53.7-8.7 59-54C426.6 284.8 426.6 227.3 422.6 193.6zM222.2 303.4v-94.6l90.7 47.3L222.2 303.4z"></path>
                            </svg>
                        </a>
                        @endif
                        @if(!is_null($profile->website_social??null) && $authSocials)
                        <a href="{{$profile->website_social}}" data-tippy-content="@website_handle">
                            <svg class="size-4 lg:size-5 opacity-75 text-secondary-800 dark:text-secondary-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                            </svg>
                        </a>
                        @endif
                    </div>

                    <h2 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Contact Information</h2>
                    <ul class="space-y-2 text-gray-700 dark:text-gray-300">
                        <li class="flex items-center text-secondary-800 dark:text-secondary-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-primary-800 dark:text-primary-200" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            <a href="mailto:{{$user->email}}">
                                {{$user->email}}
                            </a>
                        </li>
                        @if(!is_null($profile->phone??null) && $authSocials)
                        <li class="flex items-center text-secondary-800 dark:text-secondary-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-primary-800 dark:text-primary-200" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                            </svg>
                            <a href="tel:{{$profile->phone}}">
                                {{$profile->phone}}
                            </a>
                        </li>
                        @endif
                        @if(!is_null($profile->address??null))
                        <li class="flex items-center text-secondary-800 dark:text-secondary-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-primary-800 dark:text-primary-200" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg> 
                            @if($authAddress)
                                {{$profile->address}}
                            @else 
                                -n/a-
                            @endif
                        </li>
                        @endif                
                        <li class="flex items-center text-secondary-800 dark:text-secondary-200">
                            <svg class="size-8 text-primary-700 dark:text-primary-200 pr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg> {{$views}} unique {{$views > 1? 'views': 'view'}}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>