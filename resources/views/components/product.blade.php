<div> 
    <div class="product-box product-box-bg wow fadeIn">
        <div class="product-header">
            <div class="product-image">

                @if ($product->isOutOfStock())
                    <span style="color:white; background:#ff2c2c; border-radius:100%; padding:5px; font-size:10px; position:absolute; top:5px; right:5px; z-index:1">ناموجود</span>
                @endif

                @if ($variety->DiscountPercent())
                    <span style="color:rgb(0, 0, 0); background:#ffc72c; border-radius:5px; padding:5px; font-size:14px; position:absolute; top:5px; left:5px; z-index:1; padding:1px 13px 0px">{{$variety->DiscountPercent()}} %</span>
                @endif


                <a href="{{ route('product.detail', ['id' => $product->id]) }}">
                    <img width="155" height="140" src="{{ asset('storage/' . $product->image_path) }}"
                        alt="{{ $product->fa_name }}" class="img-fluid blur-up lazyload">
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
                        style="color: black;font-size: 15px;font-weight: bold;line-height: 26px;height: 52px; display: flex;align-items: center;">
                        {{ mb_substr($product->fa_name, 0, 45) }}
                        @if ($product->fa_name != mb_substr($product->fa_name, 0, 45))
                            ...
                        @endif
                    </h5>
                </a>

                <a
                    href="{{ $product->brand->link }}">
                    <span class="span-name" style="height: 42px;">
                        {{ mb_substr($product->brand->title, 0, 45) }}
                        @if ($product->brand->title != mb_substr($product->brand->title, 0, 45))
                            ...
                        @endif
                    </span>
                </a>


                <h5 class="price">

                    @if ($variety->discounted_price)
                        {{ number_format($variety->discounted_price) }}تومان
                        <del class="text-content">
                            {{ number_format($variety->price) }}تومان
                        </del>
                    @else
                            {{ number_format($variety->price) }}تومان
                    @endif
                </h5>




                <div class="product-rating mt-2">
                    <ul class="rating">
                        <li>
                            <i data-feather="star" @if ($product->avgRate() >= 1) class="fill" @endif></i>
                        </li>
                        <li>
                            <i data-feather="star" @if ($product->avgRate() >= 2) class="fill" @endif></i>
                        </li>
                        <li>
                            <i data-feather="star" @if ($product->avgRate() >= 3) class="fill" @endif></i>
                        </li>
                        <li>
                            <i data-feather="star" @if ($product->avgRate() >= 4) class="fill" @endif></i>
                        </li>
                        <li>
                            <i data-feather="star" @if ($product->avgRate() >= 5) class="fill" @endif></i>
                        </li>
                    </ul>
                    <span class="review">{{ $product->reviews->count() }} نظر</span>
                </div>

                <div class="add-to-cart-box bg-white" style="margin: auto;">
                    <a href="{{ route('product.detail', ['id' => $product->id]) }}">

                        <button class="btn btn-add-cart">مشاهده
                            <span class="add-icon bg-light-gray">
                                <i class="fa-solid fa-plus"></i>
                            </span>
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
