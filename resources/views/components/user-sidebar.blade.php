<div class="col-xxl-3 col-lg-4">
    <div class="dashboard-left-sidebar">
        <div class="close-button d-flex d-lg-none">
            <button class="close-sidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="profile-box">
            <div class="cover-image">
                <img src="{{ asset('assets/images/inner-page/cover-img.jpg') }}" class="img-fluid blur-up lazyload"
                    alt="">
            </div>
            <div class="profile-contain">
                <div class="profile-image">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/vendor-page/user.avif') }}"
                            class="blur-up lazyload update_img" alt="">
                    </div>
                </div>

                <div class="profile-name">
                    <h3>{{ Auth::user()->fname }} {{ Auth::user()->lname }}</h3>
                    <h6 class="text-content">{{ Auth::user()->phone }}</h6>
                </div>
            </div>
        </div>

        <ul class="nav nav-pills user-nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{ route('user.dashboard') }}" class="nav-link @if ($route_name == 'user.dashboard') active @endif" aria-selected="true"><i
                        data-feather="home"></i>داشبورد</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-profile') }}"
                    class="nav-link
                @if ($route_name == 'user.user-profile') active @endif
                "
                    aria-selected="false"><i data-feather="user"></i>اطلاعات کاربری</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-addresses') }}" class="nav-link @if ($route_name == 'user.user-addresses') active @endif" aria-selected="false"><i
                        data-feather="map-pin"></i>آدرس‌های من</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-wishlist') }}" class="nav-link @if ($route_name == 'user.user-wishlist') active @endif" aria-selected="false"><i
                        data-feather="heart"></i>علاقه‌مندی‌های من</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-comments') }}" class="nav-link @if ($route_name == 'user.user-comments') active @endif" aria-selected="false"><i
                        data-feather="message-circle"></i>نظرات من</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('cart.show') }}" class="nav-link" aria-selected="false"><i data-feather="shopping-cart"></i>سبد
                    خرید</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-orders') }}" class="nav-link @if ($route_name == 'user.user-orders') active @endif" aria-selected="false"><i
                        data-feather="shopping-bag"></i>سفارش‌های من</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('user.user-wallet') }}" class="nav-link @if ($route_name == 'user.user-wallet') active @endif" aria-selected="false"><i
                        data-feather="credit-card"></i>کیف پول من</a>
            </li>

            <li class="nav-item" role="presentation">
                <a href={{ route('user.logout') }} class="nav-link" role="tab" aria-selected="false"><i
                        data-feather="log-out"></i>خروج</a>
            </li>
        </ul>
    </div>
</div>
