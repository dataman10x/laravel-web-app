<footer class="bg-primary-950 dark:bg-gray-300 text-style-reverse">
    <div class="body-container py-6 lg:py-8">
        <div class="md:flex md:justify-between">
          <div class="flex-col mb-6 md:mb-0">
              <a href="{{route('saac.home')}}" class="flex items-center" wire:navigate>
                  <img src="{{asset('saac-files/logo.png')}}" class="h-8 me-3 rounded-full" alt="{{config('saac.app_name')}} Logo" />
                  <span class="self-center text-2xl font-semibold whitespace-nowrap text-white dark:text-primary-800">{{config('saac.app_name')}}</span>
              </a>

              <x-contents.footer-note />

              <p class="mt-2 lg:mt-3">
                <a href="{{route('about')}}" class="hover:underline link-style-reverse"
                    wire:navigate>About Us</a>
              </p>
          </div>
          <div class="grid grid-cols-1 gap-8 sm:gap-6 lg:grid-cols-2">
              <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase">Resources</h2>
                  <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    <li class="mb-4">
                          <a href="{{route('profile')}}" class="hover:underline link-style-reverse"
                            wire:navigate>Profiles</a>
                      </li>
                      <li class="mb-4">
                          <a href="{{route('testimonials')}}" class="hover:underline link-style-reverse"
                            wire:navigate>Testimonials</a>
                      </li>
                      <li>
                          <a href="{{route('saac.help')}}" class="hover:underline link-style-reverse"
                            wire:navigate>FAQ</a>
                      </li>
                  </ul>
              </div>
              @if((!is_null(env('SOCIAL_META')) && env('SOCIAL_META') !== '') || 
                    (!is_null(env('SOCIAL_X')) && env('SOCIAL_X') !== ''))
              <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase text-style-reverse">Follow us</h2>
                  <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    @if(!is_null(env('SOCIAL_META')) && env('SOCIAL_META') !== '')
                    <li class="mb-4">
                        <a href="{{env('SOCIAL_META')}}" class="hover:underline link-style-reverse">Meta</a>
                    </li>
                    @endif
                    @if(!is_null(env('SOCIAL_X')) && env('SOCIAL_X') !== '')
                    <li>
                        <a href="{{env('SOCIAL_X')}}" class="hover:underline link-style-reverse">X</a>
                    </li>
                    @endif
                  </ul>
              </div>
              @endif
              <!-- <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase text-style-reverse">Legal</h2>
                  <ul class="text-gray-500 dark:text-gray-400 font-medium">
                      <li class="mb-4">
                          <a href="#" class="hover:underline link-style-reverse">Privacy Policy</a>
                      </li>
                      <li>
                          <a href="#" class="hover:underline link-style-reverse">Terms &amp; Conditions</a>
                      </li>
                  </ul>
              </div> -->
          </div>
      </div>

      <div class="flex justify-center">
        <x-partials.social-icons />
      </div>

      <hr class="my-6 border-gray-200 sm:mx-auto dark:border-gray-700 lg:my-8" />
      <div>
          <div class="text-sm text-center w-full">
            © {{EMEXREVOLARTER_YEAR}} - {{now()->year}} {{EMEXREVOLARTER_NAME}}™. All Rights Reserved. Powered by <a href="{{CREATING_APP_URL}}" title="visit {{CREATING_APP_URL}} site" class="hover:underline">{{CREATING_APP_NAME}} v{{env('APP_VERSION')}}</a>
          </div>
      </div>
    </div>
</footer>
