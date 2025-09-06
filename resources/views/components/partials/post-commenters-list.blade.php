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
            Users who Commented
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
        @if(count($commenters??[]) > 0)
        <div class="col space-y-2 lg:space-y-3">
            @foreach($commenters as $user)
            @php
                $avatar = asset("storage/$thumbDir/$user->avatar");
                $username = $user->username;
                $fullname = $user->fullname;
            @endphp
            <div>
                <a href="{{route('profile', [$username])}}">
                    <div class="flex">
                        <img src="{{$avatar}}" class="rounded-full size-5 lg:size-6" />
                        <span class="ms-1 lg:ms-2">
                            {{$fullname}}
                        </span>
                    </div>
                </a>
            </div>
            @endforeach

            <div class="mt-4 lg:mt-8">
                {{$commenters->links()}}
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