<div class="title-rating">Đánh Giá & Nhận Xét Bài Viết</div>
<div class="average-rating">
    <div class="d-flex justify-content-between flex-wrap">
        <div class="average-rating-left text-center">
            <p>Trung bình</p>
            <span class="sst">{{$averageRating}}/5</span>
            <div class="rating text-warning" id="starRating">
                <span class="star" data-rating="1">★</span>
                <span class="star" data-rating="2">★</span>
                <span class="star" data-rating="3">★</span>
                <span class="star" data-rating="4">★</span>
                <span class="star" data-rating="5">★</span>
            </div>
        </div>
        <div class="col-md-6 col-12">
            @for ($i = 5; $i >= 1; $i--)
                <div class="d-flex align-items-center justify-content-center pb-1">
                    <small class="text-muted mr-2">
                        {{$i}} <span class="star">★</span>
                    </small>
                    <div class="progress mr-2" style="width:80%;height:10px">
                        <div class="progress-bar bg-warning"
                            role="progressbar"
                            style="width: {{$ratingPercentages[$i] ?? 0}}%"
                            aria-valuenow="{{$ratingPercentages[$i] ?? 0}}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>
                    <small class="text-muted" style="width:26px">
                        {{$ratingPercentages[$i] ?? 0}}%
                    </small>
                </div>
            @endfor
        </div>
        <div class="average-rating-right text-center d-flex align-self-center">
            <div>
                <p>Bạn đã đọc bài viết này</p>
                <span class="btn btn-primary show-form-rating">
                    Gửi nhận xét
                </span>
            </div>
        </div>
    </div>
</div>
<hr>
<ul class="list-comment position-relative">
    @if(count($ratingPost) > 0)
        @foreach($ratingPost as $val)
            @include("$moduleName.partial.comment_rating")
        @endforeach
    @endif
</ul>