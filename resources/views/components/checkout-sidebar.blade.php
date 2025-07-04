<div class="col-xxl-3 col-lg-4">
    <!-- Nav tabs -->
    <ul class="nav nav-pills nav-justified custom-navtab" id="myTab" role="tablist">
        
        <li class="nav-item" role="presentation" data-step="1">
            <div class="nav-link  @if(request()->routeIs('cart.show')) active @endif" id="shopping-cart" 
                style="cursor: default;">
                <div class="nav-item-box">
                    <div>
                        <span>مرحله 1</span>
                        <h4>سبد خرید</h4>
                    </div>
                    <lord-icon target=".nav-item" src="https://cdn.lordicon.com/ggihhudh.json"
                        trigger="loop-on-hover"
                        colors="primary:#121331,secondary:#646e78,tertiary:#0baf9a" class="lord-icon">
                    </lord-icon>
                </div>
            </div>
        </li>

        <li class="nav-item" role="presentation" data-step="2">
            <div class="nav-link  @if(request()->routeIs('address.show')) active @endif" id="delivery-address" style="cursor: default;" >
                <div class="nav-item-box">
                    <div>
                        <span>مرحله 2</span>
                        <h4>نشانی تحویل</h4>
                    </div>
                    <lord-icon target=".nav-item" src="https://cdn.lordicon.com/oaflahpk.json"
                        trigger="loop-on-hover" colors="primary:#0baf9a" class="lord-icon">
                    </lord-icon>
                </div>
            </div>
        </li>

        <li class="nav-item" role="presentation" data-step="3">
            <div class="nav-link   @if(request()->routeIs('send.show')) active @endif" id="delivery-option" style="cursor: default;">
                <div class="nav-item-box">
                    <div>
                        <span>مرحله 3</span>
                        <h4>روش ارسال</h4>
                    </div>
                    <lord-icon target=".nav-item" src="https://cdn.lordicon.com/jyijxczt.json"
                        trigger="loop-on-hover"
                        colors="primary:#3a3347,secondary:#0baf9a,tertiary:#ebe6ef,quaternary:#646e78"
                        class="lord-icon">
                    </lord-icon>
                </div>
            </div>
        </li>

        <li class="nav-item" role="presentation" data-step="4">
            <div class="nav-link   @if(request()->routeIs('checkout.show')) active @endif " id="payment-option" style="cursor: default;" >
                <div class="nav-item-box">
                    <div>
                        <span>مرحله 4</span>
                        <h4>گزینه های پرداخت</h4>
                    </div>
                    <lord-icon target=".nav-item" src="https://cdn.lordicon.com/qmcsqnle.json"
                        trigger="loop-on-hover" colors="primary:#0baf9a,secondary:#0baf9a"
                        class="lord-icon">
                    </lord-icon>
                </div>
            </div>
        </li>
    </ul>
</div>

<script>
    
    window.onload = function () {
        @if(request()->routeIs('cart.show'))  var i = 1 @endif
        @if(request()->routeIs('address.show')) var i = 2 @endif
        @if(request()->routeIs('send.show'))  var i = 3 @endif
        @if(request()->routeIs('checkout.show')) var i = 4 @endif

        const container = document.querySelector("#myTab"); // کلاس سکشن اسکرولی
        const step3 = document.querySelector('[data-step="'+i+'"]'); // آیتم سوم
        
        if (container && step3) {
            const scrollPosition = step3.offsetLeft - (container.offsetWidth / 2) + (step3.offsetWidth / 2);
            container.scrollTo({ left: scrollPosition, behavior: "smooth" });
        }      
        };

</script>

