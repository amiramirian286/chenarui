<div class="col-xxl-4 col-sm-6">
    <div class="blog-box wow fadeInUp">
        <div class="blog-image">
            <a href="{{ route('blog-detail', $blog->id) }}">
                <img src="{{ asset('storage/'. $blog->image_path) }}" class="bg-img blur-up lazyload" alt="{{ $blog->title }}">
            </a>
        </div>

        <div class="blog-contain">
            <div class="blog-label">
                <span class="time"><i data-feather="clock"></i>
                    <span>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($blog->created_at)) }}</span></span>
                <span class="super"><i data-feather="user"></i>
                    <span>{{ $shop_name }}</span></span>
            </div>
            <a href="{{ route('blog-detail', $blog->id) }}">
                <h3>{{ $blog->title }}</h3>
            </a>
            <button onclick="location.href = '{{ route('blog-detail', $blog->id) }}';" class="blog-button">بیشتر بخوانید
                <i class="fa-solid fa-left-long"></i></button>
        </div>
    </div>
</div>
