<div class="col-xl-4 col-md-4 col-sm-6 mb-30 ">
    <div class="product-card mx-auto mb-3 pt-0 rounded">
        <a class="product-thumb" href="{{ route('product.detail', ['id' => $product->id]) }}"><img
                src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" /></a>
        <div class="product-card-body"><a class="product-meta" href="{{ route('product.detail', ['id' => $product->id]) }}">{{ $product->category?->title }}</a>
            <h5 class="product-title"><a href="{{ route('product.detail', ['id' => $product->id]) }}">{{ $product->title }}</a></h5><span class="product-price">
                {{ number_format($product->price) }} تومان</span>
        </div>

    </div>
</div>
