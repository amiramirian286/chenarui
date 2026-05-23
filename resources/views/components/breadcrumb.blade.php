{{-- <section class="breadscrumb-section pt-0">
    <div class="container-fluid-lg">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ $title ?? 'فاقد دسته‌بندی' }} </h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('index') }}" aria-label="Home icon">
                                    <i class="fa-solid fa-house"></i>
                                </a>
                            </li>
                            @foreach ($category as $cat)
                                @if ($cat)
                                    <li class="breadcrumb-item active" aria-current="page">{{ $cat }}</li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section> --}}


<div class="page-title d-flex" aria-label="Page title"
    style="background-image: url({{ asset('assets/images/help-hero-bg.jpg') }});    background-size: cover;">
    <div class="container text-right align-self-center">
        <h1 class="page-title-heading" style="color:#ffffff !important;">{{ $title ?? 'فاقد دسته‌بندی' }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('index') }}" style="color:#ffffff !important;">صفحه
                        اصلی</a>
                </li>
                @foreach ($category as $cat)
                    @if ($cat)
                        <li class="breadcrumb-item"><a href="blog" style="color:#ffffff !important;">{{ $cat }}</a></li>
                    @endif
                @endforeach
            </ol>
        </nav>
        @if ($subtitle)
            <div class="page-title-subheading">
                {{ $subtitle }}
            </div>
        @endif
    </div>
</div>
