<div class="lg:w-1/3 md:w-1/2 bg-white dark:bg-gray-700 rounded-lg p-8 flex flex-col md:ml-auto w-full mt-10 md:mt-0 relative z-10 shadow-md">

    <h2 class="text-gray-900 dark:text-white text-lg mb-1 font-medium title-font">Feedback</h2>
    <p class="leading-relaxed mb-5 text-gray-600 dark:text-gray-100">Please, enter your concerns, we will handle them.</p>
    
    <form wire:submit.prevent="sendMessage" method="post">
        <div x-data="{ uploading: false, progress: 0, loading: $wire.entangle('loading') }" x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-cancel="uploading = false"
        x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress">

            <div class="relative mb-4">
                <label for="name" class="leading-7 text-sm text-gray-600 dark:text-gray-200">Name</label>
                <input type="text" id="name" name="name" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                    wire:model="name"
                    @if($name) value="{{$name}}" readonly @endif
                    />
            </div>

            <div class="relative mb-4">
                <label for="email" class="leading-7 text-sm text-gray-600 dark:text-gray-200">Email</label>
                <input type="email" id="email" name="email" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                    wire:model="email"
                    @if($email) value="{{$email}}" readonly @endif
                    />
            </div>

            <div class="relative mb-4">
                <label for="title" class="leading-7 text-sm text-gray-600 dark:text-gray-200">Subject</label>
                <input type="text" id="title" name="title" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                    wire:model="title" />
            </div>
            
            <div class="relative mb-4">
                <label for="message" class="leading-7 text-sm text-gray-600 dark:text-gray-200">Message</label>
                <textarea id="message" name="message" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 h-32 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6 transition-colors duration-200 ease-in-out"
                    wire:model.live="message"></textarea>
                <p class="text-right text-xs italic opacity-45">
                    words: {{str_word_count($message)}}
                </p>
            </div>
            
            <div class="relative mb-4 form-group">    
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="small_size">Upload images, {{config('constants.max_mail_upload')}} max. (optional)</label>
                <input id="file" type="file" multiple class="block w-full mb-5 text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                    form-control @error('uploads') is-invalid @enderror"
                    wire:model="uploads"
                    aria-describedby="uploads-error"
                    >
                @error('uploads.*')
                    <span id="uploads-error" class="text-danger">
                        {{$message}}
                    </span>
                @enderror
                @error('uploads')
                    <span id="uploads-error" class="text-danger">
                        {{$message}}
                    </span>
                @enderror
            </div>
            
            <!-- Progress Bar -->
            <div x-show="uploading" class="mt-2">
                <progress max="100" x-bind:value="progress" class="w-full"></progress>
                <p class="text-sm text-gray-500 mt-1">Uploading: <span x-text="progress"></span>%</p>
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
            
            <!-- <button class="text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300 border-0 py-2 px-6 focus:outline-none rounded text-lg"
                wire:click="sendMessage()"
                x-text="loading? 'Sending...': 'Send'">
            </button> -->
        
            <!-- <button type="submit"  class="text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300 border-0 py-2 px-6 focus:outline-none rounded text-lg"
                x-text="loading? 'Sending...': 'Send'">
            </button> -->
            <button type="submit" :disabled="uploading"
                x-on:click="loading=true"
                :class="uploading ? 'text-white bg-gray-500 dark:text-gray-800 cursor-not-allowed' : 'text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300'"
                class="border-0 mt-2 px-4 py-2 rounded-md"
                x-text.live="loading? 'Sending...': 'Send'">
            </button>
            
            
            <p class="text-xs text-gray-500 dark:text-gray-300 mt-3">You may not send multiple requests. We're fast with responses.</p>
            
        </div>
    </form>
</div>
