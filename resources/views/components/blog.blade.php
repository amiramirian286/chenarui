<div>
    <div class="blog-box">
        <div class="blog-box-image">
            <div class="blog-image">
                <a href="{{ route('blog-detail',$blog->id) }}" target="_blank" class="rounded-3" aria-label="Read more">
                    <img src="{{ asset('storage/'. $blog->image_path) }}" class="bg-img blur-up lazyload" alt="{{ $blog->title }}">
                </a>
            </div>
        </div>

        <a href="{{ route('blog-detail',$blog->id) }}" target="_blank" class="blog-detail d-block" aria-label="blog">
            <h3 style="color: black !important;">{{ $blog->title }}</h3>
            <h4 style="color: black !important;">{!! Str::words(strip_tags($blog->des), 10, ' ...') !!}</h4>
        </a>
    </div>
</div>
