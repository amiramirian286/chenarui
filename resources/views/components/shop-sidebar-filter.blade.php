<div class="shop-left-sidebar">
    <div class="back-button">
        <h3><i class="fa-solid fa-arrow-right"></i> بازگشت</h3>
    </div>


    <form method="GET" action="">
        <input name="filter" value="true" type="hidden" />
        <div class="accordion custome-accordion" id="accordionExample">

            <button class="btn btn-warning"
                style=" background: var(--theme-color); padding: 5px 15px; font-size: 13px; margin: auto; margin-top: 5px;">اعمال
                فیلتر‌ها</button>

            <a href="{{request()->Url()}}">
                <button class="btn btn-warning" type="button"
                style=" background: #F8F8F8; padding: 5px 15px; font-size: 13px; margin: auto; margin-top: 5px;">برداشتن
                فیلتر‌ها</button>
            </a>
            
        

            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <span>دسته ها</span>
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show"
                    aria-labelledby="panelsStayOpen-headingOne">
                    <div class="accordion-body">

                        <ul class="category-list custom-padding custom-height">
                            @foreach ($categories as $category)
                                @foreach ($category->children as $cats)
                                    <li>
                                        <div class="form-check ps-0 m-0 category-list-box">
                                            <input class="checkbox_animated" type="checkbox" name="category[]"
                                            @if(request()->get('category') && gettype(request()->get('category'))=='string' && in_array($cats->id, json_decode(request()->get('category')))) checked @endif
                                            @if(request()->get('category') && gettype(request()->get('category'))=='array' && in_array($cats->id, request()->get('category'))) checked @endif
                                                id="search_cat{{ $cats->id }}" value="{{ $cats->id }}">
                                            <label class="form-check-label" for="search_cat{{ $cats->id }}">
                                                <span class="name">{{ $cats->title }} </span>
                                                <span class="number">({{ $cats->allProducts()->count() }})</span>
                                            </label>
                                        </div>
                                    </li>
                                @endforeach
                            @endforeach

                        </ul>
                    </div>
                </div>

            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <span>انواع محصولات</span>
                    </button>
                </h2>

                <div id="collapseTwo" class="accordion-collapse collapse show"
                    aria-labelledby="panelsStayOpen-headingTwo">
                    <div class="accordion-body">
                        <ul class="category-list custom-padding">
                            <li>
                                <div class="form-check ps-0 m-0 category-list-box">
                                    <input class="checkbox_animated" name="mojudi"
                                        @if (request()->get('mojudi') == 'on') checked @endif type="checkbox" id="veget">
                                    <label class="form-check-label" for="veget">
                                        <span class="name">محصولات موجود</span>
                                    </label>
                                </div>
                            </li>

                            <li>
                                <div class="form-check ps-0 m-0 category-list-box">
                                    <input class="checkbox_animated" name="discount"
                                        @if (request()->get('discount') == 'on') checked @endif type="checkbox" id="non">
                                    <label class="form-check-label" for="non">
                                        <span class="name">محصولات با تخفیف</span>
                                    </label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>



            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        <span>قیمت</span>
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse show"
                    aria-labelledby="panelsStayOpen-headingThree">
                    <div class="accordion-body">
                        <div class="range-slider" style="color: black !important;">
                            <input style="color: black !important; display:none" type="text" name="price"
                                class="js-range-slider" value="" style="display:none">
                        </div>
                    </div>
                </div>
            </div>



            {{-- <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingFive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        <span>برند‌ها</span>
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse show"
                    aria-labelledby="panelsStayOpen-headingFive">
                    <div class="accordion-body">
                        <ul class="category-list custom-padding custom-height">
                            
                            @foreach ($brands as $brand)
                                <li>
                                    <div class="form-check ps-0 m-0 category-list-box">
                                        <input class="checkbox_animated brandCls" name="brand[]" type="checkbox"
                                        @if(request()->get('brand') && gettype(request()->get('brand'))=='string' && in_array($brand->id, json_decode(request()->get('brand')))) checked @endif
                                        @if(request()->get('brand') && gettype(request()->get('brand'))=='array' && in_array($brand->id, request()->get('brand'))) checked @endif
                                            value="{{ $brand->id }}" id="bnrand{{ $brand->id }}">
                                        <label class="form-check-label" for="flexCheckDefault5">
                                            <span class="name">{{ $brand->title }}</span>
                                        </label>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div> --}}



        </div>
    </form>


</div>
