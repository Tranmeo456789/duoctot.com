@php
    use App\Helpers\Form as FormTemplate;
    use App\Helpers\Template as Template;
    use App\Helpers\MyFunction;
    $formInputAttr = config('myconfig.template.form_element.input');
    $elements = [
        [
            'label' => '',
            'element' => Form::file('albumImage[]', array_merge($formInputAttr, [
                'multiple' => 'multiple',
                'accept' => 'image/*'
            ])),
            'fileAttach' => null,
            'type' => 'fileAttachPreview',
            'widthInput' => 'col-12',
        ]
    ];
    $formInputWidth['widthInput'] = 'col-12';
@endphp
<div class="question-often content-rating-post mt-3" id="new-reviews">
    @include("$moduleName.pages.post.child_detail.content_rating_post")
</div>
{{-- Modal đánh giá bài viết --}}
<div class="modal" id="ratingModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="ratingModalLabel" style="font-size: 20px;">
                    Nhận xét bài viết
                </div>
                <button type="button" class="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div style="overflow: scroll">
                <div class="modal-body" style="height: 400px">
                    <div class="rating text-center mb-2" id="starRating">
                        <span class="star star-big active" data-rating="1">★</span>
                        <span class="star star-big active" data-rating="2">★</span>
                        <span class="star star-big active" data-rating="3">★</span>
                        <span class="star star-big active" data-rating="4">★</span>
                        <span class="star star-big active" data-rating="5">★</span>
                    </div>
                    <div class="content-quest">
                        <div class="row mb-3">
                            <div class="col-12 mb-3">
                                <input name="fullname"
                                    value="{{ e(Session::get('user')['fullname'] ?? '') }}"
                                    placeholder="Họ và tên">
                            </div>
                            <div class="col-12">
                                <input name="phone"
                                    value="{{ e(Session::get('user')['phone'] ?? '') }}"
                                    placeholder="Số điện thoại">
                            </div>
                        </div>
                        <div>
                            <textarea name="content"
                                placeholder="Nhập nhận xét bài viết..."></textarea>
                        </div>
                        <div class="tcy-upload-content text-center f-w-600">
                            {!! FormTemplate::show($elements, $formInputWidth) !!}
                        </div>
                        {{ csrf_field() }}
                        <span class="btn btn-primary submit-comment rounded-pill btn-block"
                            data-user="{{ Session::get('user')['user_id'] ?? '' }}"
                            data-url="{{ route('fe.post.addCommentPost') }}"
                            data-post="{{ $item['id'] }}"
                            data-parentid="0"
                            data-rating="5">
                            Gửi nhận xét
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Modal trả lời đánh giá --}}
<div class="modal" id="replyModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="replyModalLabel" style="font-size: 20px;">
                    Trả lời
                </div>
                <button type="button" class="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="content-quest">
                    <div class="row mb-3">
                        <div class="col-12 mb-3">
                            <input name="fullname"
                                value="{{ e(Session::get('user')['fullname'] ?? '') }}"
                                placeholder="Họ và tên">
                        </div>
                        <div class="col-12">
                            <input name="phone"
                                value="{{ e(Session::get('user')['phone'] ?? '') }}"
                                placeholder="Số điện thoại">
                        </div>
                    </div>
                    <textarea name="content"
                        placeholder="Nhập nội dung trả lời"></textarea>
                    {{ csrf_field() }}
                    <span class="btn btn-primary submit-comment"
                        data-user="{{ Session::get('user')['user_id'] ?? '' }}"
                        data-url="{{ route('fe.post.addCommentPost') }}"
                        data-post="{{ $item['id'] }}"
                        data-parentid="">
                        Gửi trả lời
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .modal {
        background-color: rgba(0, 0, 0, 0.5);
    }
</style>
