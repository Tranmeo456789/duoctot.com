@extends('shop.layouts.frontend')
@section('content')
<style>
    .ai-page {
        padding-bottom: 35px;
        color: #333;
    }

    .ai-heading {
        margin-bottom: 8px;
        color: #05afe3;
        font-size: 28px;
        font-weight: 700;
    }

    .ai-description {
        color: #666;
        line-height: 1.7;
        margin-bottom: 22px;
    }

    .ai-search {
        display: flex;
        width: 100%;
        max-width: 650px;
        margin: 0 auto 25px;
        border: 1px solid #ddd;
        border-radius: 6px;
        overflow: hidden;
        background: #fff;
    }

    .ai-search input {
        flex: 1;
        min-width: 0;
        height: 46px;
        padding: 0 15px;
        border: 0;
        outline: none;
        font-size: 15px;
    }

    .ai-search button {
        width: 52px;
        border: 0;
        background: #05afe3;
        color: #fff;
        font-size: 18px;
        cursor: pointer;
    }

    .ai-search button:hover {
        background: #0398c5;
    }

    .ai-alphabet-box {
        padding: 18px;
        margin-bottom: 25px;
        background: #f7fbfd;
        border: 1px solid #e4f0f5;
        border-radius: 8px;
    }

    .ai-alphabet-title {
        margin-bottom: 13px;
        font-size: 16px;
        font-weight: 700;
    }

    .ai-alphabet {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .ai-alphabet a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: 1px solid #dce7ec;
        border-radius: 5px;
        background: #fff;
        color: #333;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s;
    }

    .ai-alphabet a:hover,
    .ai-alphabet a.active {
        background: #05afe3;
        border-color: #05afe3;
        color: #fff;
    }

    .ai-alphabet a.ai-number {
        width: 48px;
    }

    .ai-result-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 2px solid #05afe3;
    }

    .ai-result-heading h2 {
        margin: 0;
        color: #222;
        font-size: 21px;
        font-weight: 700;
    }

    .ai-result-count {
        color: #777;
        font-size: 13px;
    }

    .ai-group {
        margin-bottom: 22px;
    }

    .ai-group-letter {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        padding: 8px 12px;
        border-left: 4px solid #05afe3;
        background: #f3faff;
        color: #05afe3;
        font-size: 19px;
        font-weight: 700;
    }

    .ai-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 25px;
    }

    .ai-item {
        display: flex;
        align-items: center;
        min-height: 46px;
        padding: 9px 5px;
        border-bottom: 1px solid #eee;
    }

    .ai-item a {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        color: #333;
        font-size: 15px;
        line-height: 1.5;
        text-decoration: none;
        transition: color .2s;
    }

    .ai-item a:hover {
        color: #05afe3;
    }

    .ai-item-icon {
        flex-shrink: 0;
        color: #05afe3;
        font-size: 14px;
    }

    .ai-empty {
        padding: 35px 15px;
        text-align: center;
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 6px;
        color: #777;
    }

    .ai-pagination {
        margin-top: 25px;
    }

    .ai-pagination .pagination {
        justify-content: center;
        flex-wrap: wrap;
    }

    .ai-clear-filter {
        color: #05afe3;
        font-size: 13px;
        text-decoration: none;
    }

    @media (max-width: 767px) {
        .ai-heading {
            font-size: 24px;
        }

        .ai-alphabet-box {
            padding: 13px;
        }

        .ai-alphabet {
            gap: 6px;
        }

        .ai-alphabet a {
            width: 32px;
            height: 34px;
            font-size: 13px;
        }

        .ai-alphabet a.ai-number {
            width: 42px;
        }

        .ai-list {
            grid-template-columns: 1fr;
        }

        .ai-result-heading h2 {
            font-size: 19px;
        }

        .ai-item {
            min-height: 43px;
        }
    }
</style>
<div class="wp-inner mt-2 ai-page">
    {{-- Breadcrumb --}}
    <div id="breadcrumb-wp">
        <ul class="list-item clearfix">
            <li>
                <a href="{{ route('home') }}">Trang chủ</a>
            </li>
            <li>
                <a href="{{ route('fe.activeIngredient') }}">Hoạt chất</a>
            </li>
        </ul>
    </div>
    <div class="mt-3">
        {{-- Tiêu đề --}}
        <h1 class="ai-heading">Danh mục hoạt chất</h1>
        <p class="ai-description">
            Tra cứu thông tin các hoạt chất, dược chất được sử dụng trong
            lĩnh vực y dược. Tìm kiếm hoạt chất theo tên hoặc lựa chọn
            chữ cái tương ứng để xem danh sách.
        </p>
        {{-- Tìm kiếm --}}
        <form action="{{ route('fe.activeIngredient') }}"
              method="GET"
              class="ai-search">
            <input type="text"
                   name="q"
                   value="{{ $keyword }}"
                   placeholder="Nhập tên hoạt chất cần tìm kiếm..."
                   autocomplete="off">
            <button type="submit" aria-label="Tìm kiếm">
                <i class="fa fa-search"></i>
            </button>
        </form>
        {{-- Bộ lọc chữ cái --}}
        <div class="ai-alphabet-box">
            <div class="ai-alphabet-title">
                Tra cứu hoạt chất theo chữ cái
            </div>
            <div class="ai-alphabet">
                @foreach (range('A', 'Z') as $char)
                    <a href="{{ route('fe.activeIngredient', ['letter' => $char]) }}"
                       class="{{ $letter == $char ? 'active' : '' }}">
                        {{ $char }}
                    </a>
                @endforeach
                <a href="{{ route('fe.activeIngredient', ['letter' => '0']) }}"
                   class="ai-number {{ $letter == '0' ? 'active' : '' }}">
                    0–9
                </a>
            </div>
        </div>
        {{-- Kết quả --}}
        <div class="ai-result-heading">
            <h2>
                @if ($keyword)
                    Kết quả tìm kiếm: "{{ $keyword }}"
                @elseif ($letter)
                    Hoạt chất bắt đầu bằng chữ {{ $letter == '0' ? 'số' : $letter }}
                @else
                    Danh sách hoạt chất
                @endif
            </h2>
            <span class="ai-result-count">
                {{ $items->total() }} hoạt chất
            </span>
        </div>
        @if ($items->count() > 0)
            @php
                $groupedItems = $items->getCollection()->groupBy(function ($item) {
                    $firstChar = mb_substr(trim($item->title), 0, 1, 'UTF-8');
                    return preg_match('/^[0-9]$/', $firstChar)
                        ? '0-9'
                        : mb_strtoupper($firstChar, 'UTF-8');
                });
            @endphp
            @foreach ($groupedItems as $groupLetter => $groupItems)
                <div class="ai-group">
                    <div class="ai-group-letter">
                        {{ $groupLetter }}
                    </div>
                    <div class="ai-list">
                        @foreach ($groupItems as $ingredient)
                            <div class="ai-item">
                                <a href="{{ route('fe.activeIngredient.detail', $ingredient->slug) }}"
                                   title="{{ $ingredient->title }}">
                                    <i class="fa fa-angle-right ai-item-icon"></i>
                                    <span>{{ $ingredient->title }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            {{-- Phân trang --}}
            <div class="ai-pagination">
                {{ $items->appends(request()->query())->links() }}
            </div>
        @else
            <div class="ai-empty">
                <i class="fa fa-search fa-2x mb-3"></i>
                <p class="mb-2">
                    Không tìm thấy hoạt chất phù hợp.
                </p>
                <a href="{{ route('fe.activeIngredient') }}"
                   class="ai-clear-filter">
                    Xem toàn bộ danh sách hoạt chất
                </a>
            </div>
        @endif
    </div>
</div>
@endsection