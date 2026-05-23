@extends('layout.header')
@section('page_name')
    سبد خرید
@endsection
@section('content')


    <x-breadcrumb title="سبد خرید" :category="['خدمات', 'سبد‌خرید']" />

    <section class="checkout-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row g-sm-4 g-3">

                <x-msg-handle />
                <x-checkout-sidebar />

                <div class="col-xxl-9 col-lg-8">
                    <!-- Tab panes -->
                    <div class="tab-content" id="progressBar">


                        <div class="tab-pane active" id="s-cart" role="tabpanel" aria-labelledby="shopping-cart">
                            <form action="{{ route('cartUpdate') }}" method="post">
                                @csrf
                                <h2 class="tab-title">سبد خرید</h2>

                                @if (session()->has('stock'))
                                    @foreach (session()->get('stock') as $er)
                                        <div class="alert alert-danger"
                                            style="display: flex;align-items: center;justify-content: space-between;">
                                            <div class="txt-danger">{{ $er }}</div>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close" style="margin-top: 16px;"></button>
                                        </div>
                                    @endforeach
                                @endif
                                @if (session()->has('max'))
                                    @foreach (session()->get('max') as $er)
                                        <div class="alert alert-danger"
                                            style="display: flex;align-items: center;justify-content: space-between;">
                                            <div class="txt-danger">{{ $er }}</div>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close" style="margin-top: 16px;"></button>
                                        </div>
                                    @endforeach
                                @endif
                                @if (session()->has('min'))
                                    @foreach (session()->get('min') as $er)
                                        <div class="alert alert-danger"
                                            style="display: flex;align-items: center;justify-content: space-between;">
                                            <div class="txt-danger">{{ $er }}</div>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close" style="margin-top: 16px;"></button>
                                        </div>
                                    @endforeach
                                @endif



                                @if ($carts->count() > 0)
                                    <div class="cart-table p-0">
                                        <div class="table-responsive p-3">
                                            <table class="table">
                                                <tbody>

                                                    @foreach ($carts as $cart)
                                                        


                                                        {{-- @if ($cart->priceDown() || $cart->priceUp())
                                                            <tr class="product-box-contain">
                                                                @if ($cart->priceUp())
                                                                    <td style="padding-bottom: 0;border: none;">
                                                                        <p class="price-up">
                                                                            <i class="fa-solid fa-arrow-up"></i>
                                                                            این خدمت {{ $cart->priceUp() }} تومان افزایش
                                                                            قیمت
                                                                            داشته است.
                                                                        </p>
                                                                    </td>
                                                                @endif

                                                                @if ($cart->priceDown())
                                                                    <td style="padding-bottom: 0;border: none;">
                                                                        <p class="price-down">
                                                                            <i class="fa-solid fa-arrow-down"></i>
                                                                            این خدمت {{ $cart->priceDown() }} تومان کاهش
                                                                            قیمت
                                                                            داشته است.
                                                                        </p>
                                                                    </td>
                                                                @endif

                                                            </tr>
                                                        @endif --}}

                                                        @php

                                                            if ($cart->product_variant_id) {
                                                                $product_variant = App\Models\ProductVariant::where(
                                                                    'product_id',
                                                                    $cart->product_id,
                                                                )->find($cart->product_variant_id);
                                                            }
                                                            $max = $cart->product_variant_id
                                                                ? min(
                                                                    $product_variant->max_order,
                                                                    $product_variant->stock + $cart->quantity,
                                                                )
                                                                : min(
                                                                    $cart->product->base_stock + $cart->quantity,
                                                                    $cart->product->base_max_order,
                                                                );

                                                        @endphp
                                                        {{ $cart->priceUpdated() }}
                                                        <tr class="product-box-contain">
                                                            <td class="product-detail">
                                                                <div class="product border-0">
                                                                    <a href="{{ route('product.detail', ['id' => $cart->product->id]) }}"
                                                                        class="product-image">
                                                                        <img src="{{ asset('storage/' . $cart->product->image_path) }}"
                                                                            class="img-fluid blur-up lazyload"
                                                                            alt="">
                                                                    </a>
                                                                    <div class="product-detail">
                                                                        <ul>
                                                                            <li class="name">
                                                                                <a
                                                                                    href="{{ route('product.detail', ['id' => $cart->product->id]) }}">{{ $cart->product->fa_name }}</a>
                                                                            </li>
                                                                            <li class="text-content"><span
                                                                                    class="text-title">
                                                                                    {{ $cart->product->en_name }}</span>
                                                                            </li>
                                                                            <li class="text-content">

                                                                                @if ($cart->product_variant_id)
                                                                                    @foreach ($product_variant->product_variant_details as $detail)
                                                                                        {{ $detail->product_variety_detail->variety_detail->variety->title }}:
                                                                                        {{ $detail->product_variety_detail->variety_detail->title }}
                                                                                        @if (!$loop->last)
                                                                                            |
                                                                                        @endif
                                                                                    @endforeach
                                                                                @endif
                                                                            </li>


                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td class="price">
                                                                <h4 class="table-title text-content mb-1">قیمت هر عدد</h4>
                                                                <h5>
                                                                    {{ number_format($cart->price) }} تومان
                                                                </h5>
                                                                @if ($cart->original_price > $cart->price)
                                                                    <del class="text-content"
                                                                        style="font-size:12px"><?= number_format($cart->original_price) ?>تومان
                                                                    </del>
                                                                @endif

                                                            </td>

                                                            <td class="quantity">
                                                                <h4 class="table-title text-content">تعداد</h4>
                                                                <div class="quantity-price">
                                                                    <div class="cart_qty">
                                                                        <div class="input-group">

                                                                            <button type="button" class="qty-left-minus"
                                                                                data-type="minus" data-field=""
                                                                                onclick="changePrices('-1', '1','{{ $max }}','{{ $cart->id }}', '{{ $cart->original_price }}', '{{ $cart->price }}')"
                                                                                id="minusBTN{{ $cart->id }}"
                                                                                title="حداقل میزان سفارش این خدمت  1  می‌باشد "
                                                                                @if (1 == $cart->quantity) disabled @endif>
                                                                                <i class="fa fa-minus"
                                                                                    aria-hidden="true"></i>
                                                                            </button>

                                                                            <input
                                                                                class="form-control input-number qty-input item-counter basket-items"
                                                                                max="{{ $max }}"
                                                                                name="quantity-{{ $cart->id }}"
                                                                                min="1"
                                                                                id="quantites{{ $cart->id }}"
                                                                                value="{{ $cart->quantity }}"
                                                                                data-row-id="{{ $cart->id }}"
                                                                                min="1">

                                                                            <button type="button" class="qty-right-plus"
                                                                                data-type="plus" data-field=""
                                                                                onclick="changePrices('+1', '1','{{ $max }}','{{ $cart->id }}', '{{ $cart->original_price }}', '{{ $cart->price }}')"
                                                                                id="plusBTN{{ $cart->id }}"
                                                                                title="حداکثر میزان سفارش این خدمت {{ $max }} می‌باشد"
                                                                                @if ($max == $cart->quantity) disabled @endif>

                                                                                <i class="fa fa-plus"
                                                                                    aria-hidden="true"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td class="subtotal">
                                                                <h4 class="table-title text-content">جمع کل</h4>


                                                                <h5 id="total_price_preview{{ $cart->id }}">
                                                                    {{ number_format($cart->price * $cart->quantity) }}
                                                                    تومان</h5>
                                                                @if ($cart->original_price > $cart->price)
                                                                    <h6 class="theme-color" style="text-wrap: nowrap ;"
                                                                        id="total_dis_preview{{ $cart->id }}">
                                                                        سود شما :
                                                                        {{ number_format(($cart->original_price - $cart->price) * $cart->quantity) }}
                                                                        تومان
                                                                    </h6>
                                                                @endif
                                                            </td>

                                                            <td class="save-remove">
                                                                <h4 class="table-title text-content">عملیات</h4>
                                                                <a class="remove close_button"
                                                                    href="{{ route('cart.delete', ['id' => $cart->id]) }}">حذف</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="button-group">
                                        <ul class="button-group-list">
                                            <li>
                                                <a href="{{ route('shop') }}">
                                                    <button type="button"
                                                        class="btn btn-light shopping-button text-dark">
                                                        <i class="fa-solid fa-arrow-right-long ms-0"></i>
                                                        بازگشت به خدمات
                                                    </button>
                                                </a>
                                            </li>
                                            <div>
                                                <li>
                                                    <button type="submit" name="updatecart"
                                                        class="btn btn-animation proceed-btn">
                                                        بروزرسانی سبد
                                                    </button>
                                                </li>
                                                <li>
                                                    <a href="{{ route('address.show') }}">
                                                        <button type="button" class="btn btn-animation proceed-btn">
                                                            ادامه
                                                        </button>
                                                    </a>
                                                </li>
                                            </div>
                                        </ul>
                                    </div>
                                @else
                                    سبد خرید شما خالی می‌باشد.
                                @endif
                            </form>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .price-up {
            color: rgb(218, 0, 0);
            background: white;
            padding: 12px;
            border-radius: 5px;
            box-shadow: 2px 2px 3px #00000017;
            margin: 0
        }

        .price-down {
            color: rgb(0, 160, 0);
            background: white;
            padding: 12px;
            border-radius: 5px;
            box-shadow: 2px 2px 3px #00000017;
            margin: 0
        }
    </style>


    <script>
        function changePrices(t, min, max, id, discount, price) {

            console.log('t:',t,'min:', min, 'max:', max, 'discount:', discount, 'price:',price)

            const q = Number($('#quantites' + id).val()) + Number(t) * 2;
            
            console.log('q:', q)

            if (q < min) {
                $('#minusBTN' + id).attr('disabled', true);
                $('#plusBTN' + id).attr('disabled', false);
            } else
            if (q > max) {
                alert(' حداکثر میزان سفارش این خدمت ' + max + ' می‌باشد ');
                $('#plusBTN' + id).attr('disabled', true);
                $('#minusBTN' + id).attr('disabled', false);
            }
            if (q <= max && q >= min) {
                $('#minusBTN' + id).attr('disabled', false);
                $('#plusBTN' + id).attr('disabled', false);
            }

            const cur_q = Number($('#quantites' + id).val()) + Number(t)

            const original_price = Number(discount);
            const price1 = Number(price);
            if (original_price == price1) {
                $('#total_price_preview' + id).html((cur_q * price).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +
                    ' تومان ');
            } else {
                const soud = original_price - price1;
                $('#total_dis_preview' + id).html(' سود شما: ' + (cur_q * soud).toString().replace(/\B(?=(\d{3})+(?!\d))/g,
                    ',') + ' تومان ');
                $('#total_price_preview' + id).html((cur_q * price1).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +
                    ' تومان ');
            }

        }
    </script>

    <script>
        // Disable main.js productCounter to prevent duplicate handlers
        window.productCounterDisabled = true;

        // Cart quantity counter functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Handle minus button clicks
            document.querySelectorAll('.count-minus.cart-quantity-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var rowId = this.getAttribute('data-row-id');
                    var input = document.querySelector('input[data-row-id="' + rowId + '"]');

                    if (input) {
                        var currentVal = parseInt(input.value) || 1;
                        var minVal = parseInt(input.getAttribute('min')) || 1;

                        if (currentVal > minVal) {
                            input.value = currentVal - 1;
                            // Trigger change event to update any listeners
                            input.dispatchEvent(new Event('change'));
                        }
                    }
                });
            });

            // Handle plus button clicks
            document.querySelectorAll('.count-plus.cart-quantity-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var rowId = this.getAttribute('data-row-id');
                    var input = document.querySelector('input[data-row-id="' + rowId + '"]');

                    if (input) {
                        var currentVal = parseInt(input.value) || 1;
                        var maxVal = parseInt(input.getAttribute('max')) || 999;

                        if (currentVal < maxVal) {
                            input.value = currentVal + 1;
                            // Trigger change event to update any listeners
                            input.dispatchEvent(new Event('change'));
                        } else {
                            // Optional: Show message that max quantity reached
                            console.log('حداکثر تعداد قابل سفارش: ' + maxVal);
                        }
                    }
                });
            });

            // Handle direct input changes (validate min/max)
            document.querySelectorAll('.basket-items').forEach(function(input) {
                input.addEventListener('change', function() {
                    var val = parseInt(this.value) || 1;
                    var minVal = parseInt(this.getAttribute('min')) || 1;
                    var maxVal = parseInt(this.getAttribute('max')) || 999;

                    if (val < minVal) {
                        this.value = minVal;
                    } else if (val > maxVal) {
                        this.value = maxVal;
                        // Optional: Show message that max quantity reached
                        console.log('حداکثر تعداد قابل سفارش: ' + maxVal);
                    }
                });

                // Prevent negative numbers and enforce min on input
                input.addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 1;
                    }
                });
            });
        });
    </script>
@endsection
