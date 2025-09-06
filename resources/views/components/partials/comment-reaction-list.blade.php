<div>
    @php
        $pageCat = config('constants.disks.page');
        
        try{
            $thumbDir = config('constants.disks.thumbs');
            $getImg = $post->image;
            $author = $post->author;
            $image = asset("storage/$getImg");
            $avatar = asset("storage/$thumbDir/$author->avatar");
            $getCat = $post->category;
            $catName = $getCat->name;
            $getDate = $post->created_at;
            $dateString = $getDate->format('M d, Y');
        }catch (\Throwable $th) {
            $x = '';
        }
    @endphp

    <div class="body-container">
        <h3 class="body-header-style">
            Users who Reacted
        </h3>

        <div class="my-2 lg:my-3">
            @if($category == $pageCat)
            <a class="link-style" href="{{route('pages', [$post->slug])}}">
                Return
            </a>
            @else
            <a class="link-style" href="{{route('blog', [$getCat->slug, $post->slug])}}">
                Return
            </a>
            @endif
        </div>
        @if(count($reactions??[]) > 0)
        <div class="col space-y-2 lg:space-y-3">
            @foreach($reactions as $item)
            @php
                $user = $item->reactionUser();
                $avatar = asset("storage/$thumbDir/$user->avatar");
                $username = $user->username;
                $fullname = $user->fullname;
                $icon = $item->reaction;
                $svg = svg($icon)->toHtml();
                $diff = $item->updated_at->diffForHumans();
            @endphp
            <div>
                <a href="{{route('profile', [$username])}}">
                    <div class="flex">
                        <img src="{{$avatar}}" class="rounded-full size-5 lg:size-6" />
                        <span class="ms-1 lg:ms-2">
                            {{$fullname}}
                        </span>
                        <button class="size-5 lg:size-7 text-primary-800 hover:text-primary-900 dark:text-gray-400 hover:dark:text-gray-500 ms-1 lg:ms-2">
                            {!! $svg !!}
                        </button>
                        <span class="ms-1 lg:ms-2">
                            {{$diff}}
                        </span>
                    </div>
                </a>
            </div>
            @endforeach

            <div class="mt-4 lg:mt-8">
                {{$reactions->links()}}
            </div>
        </div>
        </div>
        @else
        <div class="py-body-md lg:py-body-lg">
            <h2>
                This Post has no reactions yet
            </h2>
        </div>
        @endif
    </div>
</div>