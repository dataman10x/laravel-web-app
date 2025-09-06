<div>    
    <h1 class="body-header-style div-center-style text-gray-900/35 dark:text-white/35">
        <span class="flex items-center">
            <span class="size-6 md:size-8 lg:size-10 me-0 md:me-1 lg:me-2">
                {!! svg($broadcastData->icon)->toHtml() !!}
            </span>
            <span>
                {{$broadcastData->type}}
            </span>
        </span>
    </h1> 

    <p class="div-center-style pb-4 lg:pb-5 text-gray-900/35 dark:text-white/45">
        <span class="items-center">
            <span class="size-6 md:size-8 lg:size-10">
                {{$uniqueViews}} unique {{$uniqueViews > 1? 'views': 'view'}}
            </span>
        </span>
    </p>

    <section>
        <div class="mt-2 lg:mt-4 body-header-style text-left">
            {{$broadcastData->title}}
        </div>

        <div>
            {{$broadcastData->broadcast}}
        </div>

        <div class="text-right text-xs mt-body-sm lg:mt-body-lg text-gray-900/25 dark:text-white/25">
            updated by: {{$broadcastData->author->fullname}}
        </div>
    </section>
</div>