@php
    $header = 'Information tip';
    $icon = '📡';

    switch($type) {
        case "success":
            $header = 'Yipee!';
            $icon = '💚';
        break;
        case "warning":
            $header = 'Warning';
            $icon = '⚠';
        break;
        case "danger":
            $header = 'Oops!';
            $icon = '📛';
        break;
        case "message":
            $header = 'Take Note please';
            $icon = '🗣';
        break;
    }
@endphp

<div>
    @if(!is_null($message) && $message !== '')
        @if($mode == 1)
        <div class="border-t border-b 
            @if($type == 'success')
                bg-green-700 border-green-500 text-green-100
                dark:bg-green-100 dark:border-green-200 dark:text-green-700
            @elseif($type == 'warning')
                bg-yellow-700 border-yellow-500 text-yellow-100
                dark:bg-yellow-100 dark:border-yellow-200 dark:text-yellow-700
            @elseif($type == 'danger')
                bg-red-700 border-red-500 text-red-100
                dark:bg-red-100 dark:border-red-200 dark:text-red-700
            @elseif($type == 'message')
                bg-gray-700 border-gray-500 text-gray-100
                dark:bg-gray-100 dark:border-gray-200 dark:text-gray-700
            @else
                bg-blue-700 border-blue-500 text-blue-100
                dark:bg-blue-100 dark:border-blue-200 dark:text-blue-700
            @endif
            px-4 py-3" role="alert">
            <p class="font-bold">{{$icon}}{{$header}}</p>
            <p class="text-sm">
                {{$message??'--NOTHING WAS SUPPLIED!--'}}
            </p>
        </div>
        @elseif($mode == 2)
        <div class="text-center py-4 lg:px-4">
            <div class="p-2 items-center leading-none  
                @if($type == 'success')
                    bg-green-800 text-green-100
                    dark:bg-green-100 dark:text-green-800
                @elseif($type == 'warning')
                    bg-yellow-800 text-yellow-100
                    dark:bg-yellow-100 dark:text-yellow-800
                @elseif($type == 'danger')
                    bg-red-800 text-red-100
                    dark:bg-red-100 dark:text-red-800
                @elseif($type == 'message')
                    bg-gray-800 text-gray-100
                    dark:bg-gray-100 dark:text-gray-800
                @else
                    bg-blue-800 text-blue-100
                    dark:bg-blue-100 dark:text-blue-800
                @endif
                lg:rounded-full flex lg:inline-flex" role="alert">
                <span class="flex rounded-full text-style bg-style uppercase p-2 text-xs font-bold mr-3">
                    {{$icon}}
                </span>
                <span class="font-semibold mr-2 text-left flex-auto">
                    {{$message??'--NOTHING WAS SUPPLIED!--'}}
                </span>
                <svg class="fill-current opacity-75 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M12.95 10.707l.707-.707L8 4.343 6.586 5.757 10.828 10l-4.242 4.243L8 15.657l4.95-4.95z"/></svg>
            </div>
        </div>
        @elseif($mode == 3)
        <div class="border-l-4
            @if($type == 'success')
                bg-green-100 border-green-500 text-green-700
                dark:bg-green-700 dark:border-white dark:text-white
            @elseif($type == 'warning')
                bg-yellow-100 border-yellow-500 text-yellow-700
                dark:bg-yellow-700 dark:border-white dark:text-white
            @elseif($type == 'danger')
                bg-red-100 border-red-500 text-red-700
                dark:bg-red-700 dark:border-white dark:text-white
            @elseif($type == 'message')
                bg-gray-100 border-gray-500 text-gray-700
                dark:bg-gray-700 dark:border-white dark:text-white
            @else
                bg-blue-100 border-blue-500 text-blue-700
                dark:bg-blue-700 dark:border-white dark:text-white
            @endif
            p-4" role="alert">
            <p class="font-bold text-left">
                {{$icon}}{{$header}}
            </p>
            <p class="text-left">
                {{$message??'--NOTHING WAS SUPPLIED!--'}}
            </p>
        </div>
        @elseif($mode == 4)
        <div role="alert">
            <div class=" 
            @if($type == 'success')
                bg-green-500 text-white
                dark:bg-white dark:text-green-500
            @elseif($type == 'warning')
                bg-yellow-500 text-white
                dark:bg-white dark:text-yellow-500
            @elseif($type == 'danger')
                bg-red-500 text-white
                dark:bg-white dark:text-red-500
            @elseif($type == 'message')
                bg-gray-500 text-white
                dark:bg-white dark:text-gray-500
            @else
                bg-blue-500 text-white
                dark:bg-white dark:text-blue-500
            @endif
            font-bold rounded-t px-4 py-2 text-left">
              {{$icon}}{{$header}}
            </div>
            <div class="border border-t-0 rounded-b 
            @if($type == 'success')
                border-green-400 bg-green-100 text-green-700
                dark:border-white dark:bg-green-700 dark:text-green-100
            @elseif($type == 'warning')
                border-yellow-400 bg-yellow-100 text-yellow-700
                dark:border-white dark:bg-yellow-700 dark:text-yellow-100
            @elseif($type == 'danger')
                border-red-400 bg-red-100 text-red-700
                dark:border-white dark:bg-red-700 dark:text-red-100
            @elseif($type == 'message')
                border-gray-400 bg-gray-100 text-gray-700
                dark:border-white dark:bg-gray-700 dark:text-gray-100
            @else
                border-blue-400 bg-blue-100 text-blue-700
                dark:border-white dark:bg-blue-700 dark:text-blue-100
            @endif
            px-4 py-3">
              <p class="text-left">
                {{$message??'--NOTHING WAS SUPPLIED!--'}}
              </p>
            </div>
        </div>
        @else
        <div class="flex items-center 
            @if($type == 'success')
                bg-green-500 dark:bg-green-100
            @elseif($type == 'warning')
                bg-yellow-500 dark:bg-yellow-100
            @elseif($type == 'danger')
                bg-red-500 dark:bg-red-100
            @elseif($type == 'message')
                bg-gray-500 dark:bg-gray-100
            @else
                bg-blue-500 dark:bg-blue-100
            @endif
            text-white dark:text-gray-800 text-sm font-bold px-4 py-3" role="alert">
            <span class="w-4 mr-2">{{$icon}}</span>
            <p>
                {{$message??'--NOTHING WAS SUPPLIED!--'}}
            </p>
        </div>
        @endif
    @endif
</div>