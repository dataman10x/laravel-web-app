<div class="w-full place-items-center flex flex-col md:ml-auto mt-10 md:mt-0 relative z-10"
    x-data="{uploading: false, progress: 0, loading: $wire.entangle('loading'), openform:false, opentips:false, openimage:false, openfile:false}"
    >

    <div class="w-full md:w-1/2 lg:w-3/5 bg-gray-400 dark:bg-gray-500 shadow-md rounded-lg p-0.5 lg:p-1"
        x-cloak x-show="!openform" x-transition.opacity
        x-on:click="openform=true">
        <div class="relative">
            <input 
              type="text" 
              placeholder="Enter text..." 
              class="w-full pl-4 pr-10 py-2 border border-gray-200 dark:border-gray-500 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-gray-50 dark:bg-gray-700"
            />
            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="size-4 lg:size-5 link-style cursor-pointer" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    x-on:click="openimage=!openimage">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>                      
                <svg class="size-4 lg:size-5 link-style cursor-pointer" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    x-on:click="openfile=!openfile">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                </svg>
            </div>
          </div>
    </div>
    
    @if(!is_null($targetUser??null))
    <h2 class="text-gray-900 dark:text-white text-lg mb-1 font-medium title-font"
        x-cloak x-show="openform">
        @if(is_null($type))
            @if($targetUser->id == $user->id)
                Replying {{$senderUser->firstname??null}} ...
            @else
                Add your reply
            @endif
        @else
            @if($type == 'edit')
                Edit your Reply
            @else
                Edit your Message
            @endif
        @endif
    </h2>

    <div class="text-xs text-center text-gray-500 dark:text-gray-300 mt-3 mb-5"
        x-cloak x-show="opentips" x-transition.opacity>
        <p>
            {{$name??''}}, you may attach images and other file types.
        </p>
                
        <p class="mt-1 lg:mt-2">
            @if(is_null($type))
                You may not send multiple replies. The User will respond when the message is read (double tick).
            @else
                This form overrides the text and file(s) associated with the message. Existing image(s) and other file(s) 
                are replaced only when you upload new ones.
            @endif
        </p>
    </div>

    <form class="w-full md:w-1/2 lg:w-3/5 bg-gray-100 dark:bg-gray-800 shadow-md rounded-lg p-0.5 lg:p-1"
        wire:submit.prevent="sendMessage" method="post" enctype="multipart/form-data"
        x-cloak x-show="openform"
        x-transition:enter="transition duration-500"
        x-transition:enter-start="transform translate-y-full"
        x-transition:enter-end="transform translate-y-0"
        x-transition:leave="transition duration-200"
        x-transition:leave-start="transform"
        x-transition:leave-end="transform translate-y-full"
        x-on:click.outside="openform = false; opentips = false">
        <div x-on:livewire-upload-start="uploading = true"
            x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-cancel="uploading = false"
            x-on:livewire-upload-error="uploading = false"
            x-on:livewire-upload-progress="progress = $event.detail.progress">

            <div class="relative mb-4">
                @if($type == 'editall')
                <div class="relative mb-4">
                    <label for="title" class="leading-7 text-sm text-gray-600 dark:text-gray-200">Subject</label>
                    <input type="text" value="{{$title??''}}" id="title" name="title" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                        wire:model="title" />
                </div>
                @endif
                <div class="flex justify-between items-center px-2">
                    <span class="flex items-center text-gray-600 dark:text-gray-200">
                        <label for="message" class="leading-7 text-sm">Message</label>
                        <svg class="size-4 lg:size-5 ms-1 lg:ml-2 cursor-help opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            x-on:click="opentips=!opentips">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>                          
                    </span>
                    <p class="text-right text-xs italic opacity-45 text-gray-600 dark:text-gray-200">
                        words: {{str_word_count($message)}}
                    </p>
                </div>
                <textarea id="message" name="message" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 h-32 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6 transition-colors duration-200 ease-in-out"
                    wire:model.live="message">
                </textarea>
                
                <div class="px-2 flex justify-end opacity-45">
                    <svg class="size-4 lg:size-5 link-style cursor-pointer" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        x-on:click="openimage=!openimage">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>                      
                    <svg class="size-4 lg:size-5 ms-2 link-style cursor-pointer" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        x-on:click="openfile=!openfile">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                    </svg>
                </div>
            </div>
            
            <div class="relative mb-4 form-group">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="small_size"
                    x-cloak x-show="openimage" x-transition.opacity>
                    Upload images, {{config('constants.max_mail_upload')}} max. (optional)
                </label>
                <input id="upload" type="file" multiple class="block w-full mb-5 text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                    form-control @error('uploads') is-invalid @enderror"
                    wire:model="uploads"
                    aria-describedby="uploads-error"
                    x-cloak x-show="openimage" x-transition.opacity>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="small_size"
                    x-cloak x-show="openfile" x-transition.opacity>
                    Upload files (none images), {{config('constants.max_dm_file_upload')}} max. (optional)
                </label>
                <input id="file" type="file" multiple class="block w-full mb-5 text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                    form-control @error('uploads') is-invalid @enderror"
                    wire:model="files"
                    aria-describedby="uploads-error"
                    x-cloak x-show="openfile" x-transition.opacity>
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
    
            <div class="flex place-content-center w-full my-4 lg:my-8">
                <button class="w-1/2 md:w-1/3 lg:w-1/4 body-button-outline-style" type="submit" :disabled="uploading"
                    x-on:click="loading=true"
                    :class="uploading ? 'text-white bg-gray-500 dark:text-gray-800 cursor-not-allowed' : 'text-white bg-secondary-800 hover:bg-secondary-700 dark:text-gray-800 dark:bg-secondary-200 hover:dark:bg-secondary-300'"
                    class="border-0 mt-2 px-4 py-2 rounded-md"
                    x-text.live="loading? 'Sending...': 'Send'">
                </button>
            </div>            
        </div>
    </form>
    @else
    <h2 class="text-gray-900 dark:text-white text-4xl lg:text-9xl mb-1 font-medium text-center">
        User Not found!
    </h2>
    @endif
</div>
