@extends('layout.header')
@section('page_name')
    سبد خرید
@endsection
@section('content')


    <x-breadcrumb title="سبد خرید" :category="['فروشگاه', 'سبد‌خرید']" />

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
                                                        <input name="variety_detail_id[]"
                                                            value="{{ $cart->variety_detail_id }}" id="final_subVarId"
                                                            type="hidden" />
                                                        <input name="product_id[]" value="{{ $cart->product->id }}"
                                                            id="" type="hidden" />
                                                        <input name="cart_id[]" value="{{ $cart->id }}" id=""
                                                            type="hidden" />

                                                            {{-- {{dd($cart->priceDown())}} --}}
                                                        @if ($cart->priceDown() || $cart->priceUp())
                                                            <tr class="product-box-contain">
                                                                @if ($cart->priceUp())
                                                                    <td style="padding-bottom: 0;border: none;">
                                                                        <p class="price-up">
                                                                            <i class="fa-solid fa-arrow-up"></i>
                                                                            این محصول {{ $cart->priceUp() }} تومان افزایش
                                                                            قیمت
                                                                            داشته است.
                                                                        </p>
                                                                    </td>
                                                                @endif

                                                                @if ($cart->priceDown())
                                                                    <td style="padding-bottom: 0;border: none;">
                                                                        <p class="price-down">
                                                                            <i class="fa-solid fa-arrow-down"></i>
                                                                            این محصول {{ $cart->priceDown() }} تومان کاهش
                                                                            قیمت
                                                                            داشته است.
                                                                        </p>
                                                                    </td>
                                                                @endif

                                                            </tr>
                                                            @endif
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
                                                                                {{ $cart->variety_detail->variety->title . ' : ' . $cart->variety_detail->title }}
                                                                            </li>


                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td class="price">
                                                                <h4 class="table-title text-content mb-1">قیمت هر عدد</h4>

                                                                <h5>
                                                                    @if ($cart->productVariety->discounted_price)
                                                                        {{ number_format($cart->productVariety->discounted_price) }}
                                                                        تومان
                                                                        <del class="text-content"
                                                                            style="font-size:12px"><?= number_format($cart->productVariety->price) ?>تومان
                                                                        </del>
                                                                    @else
                                                                        {{ number_format($cart->productVariety->price) }}
                                                                        تومان
                                                                    @endif
                                                                </h5>

                                                            </td>

                                                            <td class="quantity">
                                                                <h4 class="table-title text-content">تعداد</h4>
                                                                <div class="quantity-price">
                                                                    <div class="cart_qty">
                                                                        <div class="input-group">

                                                                            <button type="button" class="qty-left-minus"
                                                                                data-type="minus" data-field=""
                                                                                onclick="changePrices('-1', '{{ $cart->productVariety->min }}','{{ $cart->productVariety->max }}','{{ $cart->id }}', '{{ $cart->productVariety->discounted_price }}', '{{ $cart->productVariety->price }}')"
                                                                                id="minusBTN{{ $cart->id }}"
                                                                                title="حداقل میزان سفارش این محصول  {{$cart->productVariety->min}}  می‌باشد "
                                                                                @if ($cart->productVariety->min == $cart->quantity) disabled @endif>
                                                                                <i class="fa fa-minus"
                                                                                    aria-hidden="true"></i>
                                                                            </button>

                                                                            <input
                                                                                class="form-control input-number qty-input"
                                                                                type="text" name="quantity[]"
                                                                                id="quantites{{ $cart->id }}"
                                                                                value="{{ $cart->quantity }}"
                                                                                min="1">

                                                                            <button type="button" class="qty-right-plus"
                                                                                data-type="plus" data-field=""
                                                                                onclick="changePrices('+1', '{{ $cart->productVariety->min }}','{{ $cart->productVariety->max }}','{{ $cart->id }}', '{{ $cart->productVariety->discounted_price }}', '{{ $cart->productVariety->price }}')"
                                                                                id="plusBTN{{ $cart->id }}"
                                                                                title="حداکثر میزان سفارش این محصول {{$cart->productVariety->max}} می‌باشد"
                                                                                @if ($cart->productVariety->max == $cart->quantity) disabled @endif>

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
                                                                    @if ($cart->productVariety->discounted_price)
                                                                        {{ number_format($cart->productVariety->discounted_price * $cart->quantity) }}
                                                                    @else
                                                                        {{ number_format($cart->productVariety->price * $cart->quantity) }}
                                                                    @endif تومان
                                                                </h5>
                                                                @if ($cart->productVariety->discounted_price)
                                                                    <h6 class="theme-color" style="text-wrap: nowrap ;"
                                                                        id="total_dis_preview{{ $cart->id }}">
                                                                        سود شما :
                                                                        {{ number_format(($cart->productVariety->price - $cart->productVariety->discounted_price) * $cart->quantity) }}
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
                                                        بازگشت به فروشگاه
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
                                                    <button type="button" 
                                                        class="btn btn-animation proceed-btn">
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

            const q = Number($('#quantites' + id).val()) + Number(t) * 2;


            // console.log( '*q');
            if (q < min) {
                alert(' حداقل میزان سفارش این محصول ' + min + ' می‌باشد ');
                $('#minusBTN' + id).attr('disabled', true);
                $('#plusBTN' + id).attr('disabled', false);
            } else
            if (q > max) {
                alert(' حداکثر میزان سفارش این محصول ' + max + ' می‌باشد ');
                $('#plusBTN' + id).attr('disabled', true);
                $('#minusBTN' + id).attr('disabled', false);
            }
            // else{

            if (q <= max && q >= min) {
                $('#minusBTN' + id).attr('disabled', false);
                $('#plusBTN' + id).attr('disabled', false);
            }

            const cur_q = Number($('#quantites' + id).val()) + Number(t)

            const discount1 = Number(discount);
            const price1 = Number(price);
            if (!discount1) {
                // alert('here2');
                $('#total_price_preview' + id).html((cur_q * price).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +
                    ' تومان ');
            } else {
                // alert('here');
                const soud = price1 - discount1;
                $('#total_dis_preview' + id).html(' سود شما: ' + (cur_q * soud).toString().replace(/\B(?=(\d{3})+(?!\d))/g,
                    ',') + ' تومان ');
                $('#total_price_preview' + id).html((cur_q * discount1).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +
                    ' تومان ');
            }
            // }

        }
    </script>
@endsection
