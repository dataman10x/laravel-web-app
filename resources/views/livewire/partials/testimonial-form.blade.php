<div class="body-container div-center-style">
    <div class="max-w-xl mx-auto flex w-full flex-col border rounded-lg text-gray-800 dark:text-gray-300 bg-white dark:bg-gray-900 p-3 lg:p-5"
        x-data="{spinner: $wire.entangle('loading')}">
        <h2 class="title-font mb-1 text-lg font-medium">Testimonial</h2>
        <p class="mb-5 leading-relaxed">
            If you find our products & services helpful, please leave a review
        </p>
        <div class="mb-4">
            <label for="name" class="text-sm leading-7">Name</label>
            <input type="name" id="name" name="name" class="w-full rounded border border-gray-300 bg-white py-1 px-3 text-base leading-8 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                wire:model="name"
                @if($name) value="{{$name}}" readonly @endif
                />
        </div>
        <div class="mb-4">
            <label for="email" class="text-sm leading-7">Email</label>
            <input type="email" id="email" name="email" class="w-full rounded border border-gray-300 bg-white py-1 px-3 text-base leading-8 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                wire:model="email"
                @if($email) value="{{$email}}" readonly @endif
                />
        </div>
        <div class="mb-4">
            <label for="message" class="text-sm leading-7">Message</label>
            <textarea id="message" name="message" class="h-32 w-full resize-none rounded border border-gray-300 bg-white py-1 px-3 text-base leading-6 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                wire:model.live="message" wire:click="checkGuest()"></textarea>
            <p class="text-right text-xs italic opacity-45">
                words: {{str_word_count($message)}}
            </p>
        </div>
        
        @if($success || $error)
        <div>
            @if($error)
            <span class="text-xs mb-1 text-red-800 dark:text-red-300">
                {{$error}}
            </span>
            @endif
            @if($success)
            <span class="text-xs mb-1 text-green-800 dark:text-green-300">
                {{$success}}
            </span>
            @endif
        </div>
        @endif
        
        <button class="rounded border-0 text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300 py-2 px-6 text-lg focus:outline-none"
            wire:click="saveData()"
            x-text="spinner? 'Sending...': 'Send'">
        </button>
        <p class="mt-3 text-xs">
            Feel free to view other <a class="link-style" href="{{route('testimonials', ['list'])}}" wire:navigate>reviews</a>.
        </p>
    </div>
</div>
