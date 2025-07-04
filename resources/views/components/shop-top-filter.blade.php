<div class="top-filter-menu">
    <div class="category-dropdown">
        <h5 class="text-content">مرتب سازی بر اساس :</h5>
        <div class="dropdown">
            <form method="get" action="" id="sortForm" >
                {{-- Compelete By Js --}}
                <input name="sort" id="sort" type="hidden" value="{{ request()->get('sort') }}" /> 
              
                @if(request('category'))<input name="category" type="hidden" 
                @if(request()->get('category') && gettype(request()->get('category'))=='string') value="{{request('category')}}" @endif
                @if(request()->get('category') && gettype(request()->get('category'))=='array') value="{{json_encode(request('category'))}}" @endif
                /> @endif


                @if(request('mojudi'))<input name="mojudi" type="hidden" value="{{request('mojudi')}}" /> @endif
                @if(request('discount'))<input name="discount" type="hidden" value="{{request('discount')}}" /> @endif
                @if(request('price'))<input name="price" type="hidden" value="{{request('price')}}" /> @endif


                @if(request('brand') )<input name="brand" type="hidden" 
                @if(request()->get('brand') && gettype(request()->get('brand'))=='string') value="{{request('brand')}}" @endif
                @if(request()->get('brand') && gettype(request()->get('brand'))=='array') value="{{json_encode(request('brand'))}}" @endif
                /> @endif


                <input name="filter" value="true" type="hidden" />

                <button class="dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown">
                    <span>
                         @switch(request()->get('sort'))
                             @case('new')
                                 جدید‌‌‌‌ترین
                                 @break
                             @case('low')
                                 ارزان‌ترین
                                 @break
                             @case('high')
                                 گران‌ترین
                                 @break
                             @case('off')
                                 بیشترین تخفیف
                                 @break
                             @case('aToz')
                                 نام محصول (ترتیب حروف الفبا)
                                 @break
                             @case('rating')
                                 محبوب‌‌ترین
                                 @break
                             @default
                             جدید‌‌‌‌ترین
                                 
                         @endswitch
                        
                       
                    </span> <i class="fa-solid fa-angle-down"></i>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li>
                        <a class="dropdown-item" id="new" onclick="Sort('new')">جدید‌‌‌‌ترین</a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="low" onclick="Sort('low')">ارزان‌ترین</a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="high" onclick="Sort('high')">گران‌ترین</a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="off" onclick="Sort('off')">بیشترین تخفیف</a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="aToz" onclick="Sort('aToz')">نام محصول (ترتیب حروف الفبا)</a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="rating" onclick="Sort('rating')">محبوب‌‌ترین</a>
                    </li>
                </ul>
            </form>
        </div>
    </div>

    <script>
        function Sort(x){
            $('#sort').val(x);
            $('#sortForm').submit();
        }
    </script>

    <div class="grid-option">
        <ul>
            <li class="three-grid d-xxl-inline-block d-none">
                <a href="javascript:void(0)">
                    <img src="{{ asset('assets/svg/grid-3.svg')}}" class="blur-up lazyload" alt="">
                </a>
            </li>
            <li class="grid-btn active">
                <a href="javascript:void(0)">
                    <img src="{{ asset('assets/svg/grid-4.svg')}}" class="blur-up lazyload d-lg-inline-block d-none" alt="">
                    <img src="{{ asset('assets/svg/grid.svg')}}" class="blur-up lazyload img-fluid d-lg-none d-inline-block" alt="">
                </a>
            </li>
            <li class="list-btn">
                <a href="javascript:void(0)">
                    <img src="{{ asset('assets/svg/list.svg')}}" class="blur-up lazyload" alt="">
                </a>
            </li>
        </ul>
    </div>
</div>

@if(request()->get('price'))
    <h4 class="my-3" style="color: #FF9800;background: #f8f8f8;padding: 12px;">نتایج قیمت از
       {{ number_format(explode(';', request()->get('price'))[0]) }}
        تومان
        تا
        {{ number_format(explode(';', request()->get('price'))[1]) }}
        تومان
    </h4>
@endif