
<section class="breadscrumb-section pt-0">
    <div class="container-fluid-lg">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ $title??'فاقد دسته‌بندی' }} </h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('index') }}" aria-label="Home icon">
                                    <i class="fa-solid fa-house"></i>
                                </a>
                            </li>
                            @foreach($category as $cat)
                                @if($cat)
                                <li class="breadcrumb-item active" aria-current="page">{{ $cat }}</li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>


