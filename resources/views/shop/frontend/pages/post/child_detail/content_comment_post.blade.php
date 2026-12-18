<ul class="list-comment position-relative">
    @if(isset($commentPost) && count($commentPost) > 0)
        @foreach($commentPost as $val)
            @include("$moduleName.partial.comment_rating")
        @endforeach
    @endif
</ul>