<div> 
    <div class="product-box product-box-bg wow fadeIn">
        <div class="product-header">
            <div class="product-image">

                @if ($product->isOutOfStock())
                    <span style="color:white; background:#ff2c2c; border-radius:100%; padding:5px; font-size:10px; position:absolute; top:5px; right:5px; z-index:1">ناموجود</span>
                @endif

                @if ($variety->DiscountPercent())
                    <span style="background:#e1414a;color:#fff; border-radius:5px; font-size:14px; position:absolute; top:5px; left:5px; z-index:1; padding:1px 13px 0px">{{$variety->DiscountPercent()}} %</span>
                @endif

                <a href="{{ route('product.detail', ['id' => $product->id]) }}">
                    <img width="155" height="140" src="{{ asset('storage/' . $product->image_path) }}"
                        alt="{{ $product->fa_name }}" class="img-fluid blur-up lazyload" style="border-radius:10px">
                </a>

                <ul class="product-option" style="width: fit-content;padding: 5px 10px;right: -10px;">
                    <li data-bs-toggle="tooltip" data-bs-placement="top" title="افزودن به لیست علاقه‌مندی">
                        <a href="{{ route('user.add-to-wishlist', $product->id) }}">
                            <i data-feather="heart"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="product-footer">
            <div class="{{ route('product.detail', ['id' => $product->id]) }}">

                <a href="{{ route('product.detail', ['id' => $product->id]) }}">
                    <h5 class="name"
                        style="color: black;font-size: 1.3125rem!important;font-weight: 700;line-height: 26px;height: 52px;display: flex;align-items: center;">
                        {{ mb_substr($product->fa_name, 0, 45) }}
                        @if ($product->fa_name != mb_substr($product->fa_name, 0, 45))
                            ...
                        @endif
                    </h5>
                </a>

                @php
                    $minPrice = $product->minFinalPrice();
                    $maxPrice = $product->maxFinalPrice();
                @endphp
                
                <h5 class="price" style="font-size: 13px;font-family: 'yekanBakhLight';color: #222;font-weight: 500;">
                    @if($minPrice && $maxPrice)
                        @if($minPrice == $maxPrice)
                            {{ number_format($minPrice) }} <span style="color:#e34348">تومان</span>
                        @else
                            از {{ number_format($minPrice) }} تا {{ number_format($maxPrice) }} <span style="color:#e34348"> تومان</span>
                        @endif
                    @else
                        <span class="text-content">ناموجود</span>
                    @endif
                </h5>

                <div class="add-to-cart-box bg-white" style="margin: auto;">
                    <a href="{{ route('product.detail', ['id' => $product->id]) }}">

                        <button class="btn btn-add-cart btn-add-cart--icon-only" type="button"
                            style="border-radius:10px; background-color:#e54545; color:#fff">
                            <span class="btn-text">اضافه کردن به سبد خرید</span>
                            <i class="fa fa-shopping-cart btn-icon" aria-hidden="true"></i>
                        </button>

                        <div class="cart_qty qty-box">
                            <div class="input-group bg-white">

                                <button type="button" class="qty-left-minus bg-gray" data-type="minus" data-field="">
                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                </button>

                                <input class="form-control input-number qty-input" type="text" name="quantity"
                                    value="0">

                                <button type="button" class="qty-right-plus bg-gray" data-type="plus" data-field="">
                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                </button>

                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* پایه دکمه */
.btn-add-cart--icon-only {
    position: relative;
    overflow: hidden;
    height: 40px;
    min-height: 40px;
    padding: 0 12px;
    line-height: 0;          /* خیلی مهم برای وسط شدن آیکون */
}

/* متن و آیکون – حالت پایه */
.btn-add-cart--icon-only .btn-text,
.btn-add-cart--icon-only .btn-icon {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.25s ease, transform 0.25s ease;
}

/* حالت عادی */
.btn-add-cart--icon-only .btn-text {
    opacity: 1;
    transform: translateY(0);
    line-height: 1; /* برای متن */
}

.btn-add-cart--icon-only .btn-icon {
    opacity: 0;
    transform: translateY(10px);
    font-size: 18px;
}

/* روی هاور کارت */
.product-box:hover .btn-add-cart--icon-only .btn-text {
    opacity: 0;
    transform: translateY(-10px);
}

.product-box:hover .btn-add-cart--icon-only .btn-icon {
    opacity: 1;
    transform: translateY(0);
}

/* موبایل (hover نداریم → حالت عادی) */
@media (hover: none) {
    .btn-add-cart--icon-only .btn-text {
        opacity: 1;
        transform: translateY(0);
    }
    .btn-add-cart--icon-only .btn-icon {
        opacity: 0;
        transform: translateY(10px);
    }
}


</style>
