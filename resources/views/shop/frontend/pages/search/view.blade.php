@extends('shop.layouts.frontend_search_in_menu')
@section('headadd')
<style>
    .prev-btn,.next-btn {top: 50%;transform: translateY(-50%);border: none;padding: 10px;cursor: pointer;z-index: 10;font-size: 30px;}
.search-user-item {display: flex;align-items: center;text-decoration: none;color: #333;border: 1px solid #eee;border-radius: 5px;background: #fff;}
.search-user-item:hover {
    background: #f8f8f8;
    text-decoration: none;
}
.search-user-avatar {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 50%;
    flex-shrink: 0;
}
.search-user-name {
    font-size: 15px;
    font-weight: 600;
}
.search-user-info {
    min-width: 0;
    flex: 1;
}
.search-user-name {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 4px;
}
.search-user-detail {
    font-size: 13px;
    color: #666;
    margin-top: 3px;
    overflow-wrap: anywhere;
}
.pagination-scroll-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.pagination-scroll-wrapper::-webkit-scrollbar {
    display: none;
}
.pagination-scroll-wrapper .pagination {
    flex-wrap: nowrap;
    display: inline-flex;
    width: max-content;
    margin: 0 auto;
}
.pagination-scroll-wrapper .page-link {
    white-space: nowrap;
}
@media (max-width: 767px) {
    .pagination-scroll-wrapper {
        justify-content: flex-start;
        padding: 0 8px;
    }
}
</style>
<script>document.addEventListener("DOMContentLoaded",function(){if(document.querySelector(".banner_doitac")){var s1=tns({container:".banner_doitac",items:1,slideBy:1,loop:!0,speed:400,autoplay:!0,autoplayTimeout:5e3,autoplayButtonOutput:!1,controls:!1,nav:!1,mouseDrag:!0,touch:!0,gutter:4,edgePadding:0,onInit:function(){document.querySelector(".banner_doitac").classList.remove("cS-hidden")}})}if(document.querySelector(".banner_doitac_mobi")){var s2=tns({container:".banner_doitac_mobi",items:1,slideBy:1,loop:!0,speed:400,autoplay:!0,autoplayTimeout:5e3,autoplayButtonOutput:!1,controls:!1,nav:!1,mouseDrag:!0,touch:!0,gutter:4,edgePadding:0,onInit:function(){document.querySelector(".banner_doitac_mobi").classList.remove("cS-hidden")}})}var s3;if(document.querySelector(".list_thumb_user")){s3=tns({container:".list_thumb_user",items:1,slideBy:1,loop:!0,speed:400,autoplay:!1,autoplayTimeout:5e3,autoplayButtonOutput:!1,controls:!1,nav:!1,mouseDrag:!0,touch:!0,gutter:4,edgePadding:0,autoHeight:!0,onInit:function(){document.querySelector(".list_thumb_user").classList.remove("cS-hidden")}})}var pb=document.querySelector(".prev-btn"),nb=document.querySelector(".next-btn");if(s3&&pb)pb.addEventListener("click",function(){s3.goTo("prev")});if(s3&&nb)nb.addEventListener("click",function(){s3.goTo("next")})});</script>
@endsection
@section('content')
<div>
    <div class="wp-inner">
        @if(isset($totalResult) && $totalResult > 0)
       <div class="title-header-search">Tìm thấy <span class="font-weight-bold">{{$totalResult}}</span> kết quả với từ khóa "<span class="font-weight-bold">{{$keyword}}</span>"</div>
       @else
       <div class="title-header-search">Không tìm thấy kết quả với từ khóa "<span class="font-weight-bold">{{$keyword}}</span>"</div>
       <div class="lc-searchpost-inner py-2">
            <p class="font-weight-bold">Hãy thử lại bằng cách:</p>
            <ul class="list-group">
                <li>* Kiểm tra lỗi chính tả của từ khoá đã nhập</li>
                <li>* Thử lại bằng từ khoá khác</li>
                <li>* Thử lại bằng những từ khoá tổng quát hơn</li>
                <li>* Thử lại bằng những từ khoá ngắn gọn hơn</li>
            </ul>
       </div>
       @endif
    </div>
</div>
<div class="cbr py-2">
    <div class="wp-inner">
        <div class="search-result">
            <div id="searchProductList" data-search-url="{{ route('fe.search.saveHome') }}" data-keyword="{{ $keyword }}">
                @include("$moduleName.pages.search.child_view.list_product", ['items' => $itemSearch])
            </div>
            <div id="searchProductPagination" class="mt-3">
                @include("$moduleName.pages.search.child_view.pagination", ['itemSearch' => $itemSearch])
            </div>
            @if(isset($userSearch) && $userSearch && $userSearch->total() > 0)
                <div class="search-users mb-3">
                    <div id="searchUserList">
                        @include("$moduleName.pages.search.child_view.list_user", [
                            'userSearch' => $userSearch
                        ])
                    </div>
                    <div id="searchUserPagination" class="mt-3">
                        @include("$moduleName.pages.search.child_view.pagination_user", [
                            'userSearch' => $userSearch
                        ])
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="local">
    @include("$moduleName.templates.local_drugstore")
</div>
<div class="wp-inner mt-3 mt-lg-4">
    <div class="feedback-customer">
        @include("$moduleName.templates.feedback_customer")
    </div>
</div>
<script>
(function () {
    var listContainer = document.getElementById('searchProductList');
    var paginationContainer = document.getElementById('searchProductPagination');
    if (!listContainer || !paginationContainer) {
        return;
    }
    var searchUrl = listContainer.getAttribute('data-search-url');
    var keyword = listContainer.getAttribute('data-keyword');
    var isLoading = false;
    function loadSearchPage(page) {
        if (isLoading || !page || page < 1) {
            return;
        }
        isLoading = true;
        var url = searchUrl
            + '?keyword=' + encodeURIComponent(keyword)
            + '&page=' + encodeURIComponent(page);
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP error: ' + response.status);
            }

            return response.json();
        })
        .then(function (data) {
            listContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;

            // Cập nhật URL để có thể tải lại đúng trang
            var newUrl = searchUrl
                + '?keyword=' + encodeURIComponent(keyword)
                + '&page=' + data.currentPage;

            window.history.replaceState({}, '', newUrl);

            listContainer.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        })
        .catch(function (error) {
            console.error('Lỗi phân trang tìm kiếm sản phẩm:', error);
        })
        .finally(function () {
            isLoading = false;
        });
    }
    // Dùng event delegation để không phải bind lại sau mỗi lần AJAX
    paginationContainer.addEventListener('click', function (e) {
        var link = e.target.closest('.page-link');
        if (!link) {
            return;
        }
        e.preventDefault();
        var pageItem = link.closest('.page-item');

        if (!pageItem || pageItem.classList.contains('disabled')) {
            return;
        }
        if (pageItem.classList.contains('active')) {
            return;
        }
        var page = parseInt(link.getAttribute('data-page'), 10);
        if (!page || isNaN(page)) {
            return;
        }
        loadSearchPage(page);
    });
})();
(function () {
    var listContainer = document.getElementById('searchUserList');
    var paginationContainer = document.getElementById('searchUserPagination');
    if (!listContainer || !paginationContainer) {
        return;
    }
    var searchUrl = document.getElementById('searchProductList')
        .getAttribute('data-search-url');
    var keyword = document.getElementById('searchProductList')
        .getAttribute('data-keyword');
    var isLoading = false;
    function loadUserPage(page) {
        if (isLoading || !page || page < 1) {
            return;
        }
        isLoading = true;
        var url = searchUrl
            + '?keyword=' + encodeURIComponent(keyword)
            + '&ajax_users=1'
            + '&user_page=' + encodeURIComponent(page);
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP error: ' + response.status);
            }

            return response.json();
        })
        .then(function (data) {
            listContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;

            listContainer.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        })
        .catch(function (error) {
            console.error('Lỗi phân trang người dùng:', error);
        })
        .finally(function () {
            isLoading = false;
        });
    }
    paginationContainer.addEventListener('click', function (e) {
        var link = e.target.closest('[data-user-page]');
        if (!link) {
            return;
        }
        e.preventDefault();
        var pageItem = link.closest('.page-item');
        if (!pageItem ||
            pageItem.classList.contains('disabled') ||
            pageItem.classList.contains('active')) {
            return;
        }
        var page = parseInt(link.getAttribute('data-user-page'), 10);
        if (!page || isNaN(page)) {
            return;
        }
        loadUserPage(page);
    });
})();
</script>
@endsection