<div class="relative">
    <div class="w-full h-full max-w-xs xl:max-w-lg 2xl:max-w-2xl text-gray-900 bg-gray-100 dark:text-gray-100 dark:bg-gray-900 rounded-md flex items-center">
        <select class="bg-transparent uppercase font-bold text-sm p-4 mr-4" name="search" id="search"
            wire:model.live="category">
            @if(count($categories??[]))
                @foreach($categories as $cat)
                    <option class="text-gray-900 bg-gray-100 dark:text-gray-100 dark:bg-gray-900" value="{{$cat['key']}}">{{$cat['label']}}</option>
                @endforeach
            @else        
                <option>-- Categories Not set --</option>
            @endif
        </select>
        <input class="h-full w-body-xl lg:w-full border-l border-gray-300 bg-transparent font-semibold text-sm pl-4" type="text" placeholder="I'm searching for ..."
            wire:model.live="search" />
        <svg class="ml-auto h-8 px-4 text-gray-700 dark:text-gray-200 cursor-pointer" aria-hidden="true" focusable="false" data-prefix="far" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-search fa-w-16 fa-9x size-8"
            wire:click="getData"><path fill="currentColor" d="M508.5 468.9L387.1 347.5c-2.3-2.3-5.3-3.5-8.5-3.5h-13.2c31.5-36.5 50.6-84 50.6-136C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c52 0 99.5-19.1 136-50.6v13.2c0 3.2 1.3 6.2 3.5 8.5l121.4 121.4c4.7 4.7 12.3 4.7 17 0l22.6-22.6c4.7-4.7 4.7-12.3 0-17zM208 368c-88.4 0-160-71.6-160-160S119.6 48 208 48s160 71.6 160 160-71.6 160-160 160z"></path></svg>
    </div>

    @if(count($searchResults??[]) > 0 && is_null($search))
        <div class="p-3 rounded w-full flex flex-col absolute top-14 text-slate-50 bg-slate-900 dark:text-slate-900 dark:bg-slate-100">
            <span class="font-thin mb-2 text-xs text-slate-50/50 dark:text-slate-900/50">
                There are {{ $searchResults->count() }} results.
            </span>
            @foreach($searchResults->groupByType() as $type => $modelSearchResults)
            <h2 class="text-primary-200 dark:text-primary-900">{{ $type }}</h2>
            
            @foreach($modelSearchResults as $searchResult)
                <ul>
                    <a class="text-secondary-300 dark:text-secondary-900" href="{{ $searchResult->url }}">{{ $searchResult->title }}</a>
                </ul>
            @endforeach
        @endforeach
        </div>
    @elseif(!is_null($search) && $search !== '')
        <div class="mx-auto flex p-3 rounded w-full absolute top-14 text-slate-900 bg-slate-200 dark:text-slate-200 dark:bg-slate-900">
            <span>
                fetching {{$category??$categories['all']['key']}}
            </span>
            <x-partials.loading-dots h="3" w="3" light="bg-primary-900" dark="bg-primary-200" />
        </div>
    @endif
</div>