<div class="py-4 lg:py-6 text-white dark:text-gray-900 bg-primary-900/70 dark:bg-gray-200/80">
    <div class="body-container">
        <div class="max-w-screen-xl mx-auto lg:flex lg:items-center p-3 lg:p-6 ml-10"
            x-data="{loading:$wire.entangle('loading')}">
            <div class="lg:w-0 lg:flex-1">
                <h2 id="newsletter-headline"
                    class="text-2xl leading-9 tracking-tight text-primary-200 dark:text-primary-950 font-semilbold sm:text-4xl sm:leading-10">
                    Sign up for our newsletter
                </h2>
                <p class="max-w-3xl mt-3">
                    Stay up-to-date on news and updates about our products & services by email.
                </p>
            </div>
            <div class="max-w-md mt-8 lg:mt-0 lg:ml-8">
                <form wire:submit.prevent="submit">
                    @if($errors->any())
                    <div class="text-xs text-red-200 dark:text-red-800">
                        @foreach($errors->all() as $error)
                        <span>{{$error??''}}</span>
                        @endforeach
                    </div>
                    @else
                    <div class="text-xs text-amber-200 dark:text-amber-800"
                        x-cloak x-show="loading">
                        <span>processing...</span>
                    </div>
                    @endif
                    <div class="sm:flex items-center">
                        <input name="email" type="email" required="required" placeholder="Enter your email" aria-label="Email address" class="w-full px-5 py-3 text-base leading-6 transition duration-150 ease-in-out border-2 rounded-md appearance-none focus:outline-none sm:max-w-xs border-gray-200 text-gray-900 placeholder-gray-500 focus:placeholder-gray-400 bg-white dark:text-gray-100 dark:border-gray-800 dark:bg-gray-900"
                            wire:model="email">
                        <div class="mt-3 sm:mt-0 sm:ml-3 sm:flex-shrink-0">
                            <button type="submit" class="block px-5 py-3 text-white dark:text-primary-900 transition duration-100 ease-in-out bg-secondary-900 dark:bg-secondary-200 border border-transparent rounded shadow-sm hover:bg-secondary-800 hover:dark:bg-secondary-300 focus:border-secondary-500 focus:ring-2 focus:ring-secondary-500 focus:outline-none focus:ring-opacity-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                x-on:click="loading=true"
                                x-text="loading?'processing...':'Notify Me'"
                                x-cloak x-show="!loading">
                            </button>
                        </div>
                    </div>
                </form>
                <p class="mt-3 text-sm leading-5">
                    We will never spam or share your email under any circustance.
                </p>
            </div>
        </div>
    </div>
</div>
