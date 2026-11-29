@if($userSearch->count() > 0)
    @foreach($userSearch as $user)
        <a href="{{ $user->linkShop }}"
           class="search-user-item d-flex align-items-center mb-2 p-2">

            <img
                src="{{ $user->imgThumb }}"
                alt="{{ $user->fullname }}"
                class="search-user-avatar mr-3"
            >

            <div class="search-user-info">
                <div class="search-user-name">
                    {{ $user->fullname }}
                </div>

                @if(!empty($user->phone))
                    <div class="search-user-detail">
                        SĐT: {{ $user->phone }}
                    </div>
                @endif

                @if(!empty($user->address))
                    <div class="search-user-detail">
                        Địa chỉ: {{ $user->address }}
                    </div>
                @endif
            </div>
        </a>
    @endforeach
@endif