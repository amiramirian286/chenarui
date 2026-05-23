<div class="mb-30 pb-3">
              
  <div class="card pricing-card border border" style="border-radius: 20px;">
    <div class="card-body text-center">
      <span class="badge" style="background-color: {{ $item->tag_label_color }}">{{$item->tag_label}}</span>
      <h5 class="pt-3">{{ $item->title }}</h5>
      <div class="pricing-card-price monthly active">
        {{$item->base_price}}<span>میلیون تومان</span>
      </div>
      <span class="text-muted">{{ $item->sub_title }}</span>
      <ul class="list-icon d-table mx-auto pt-4 text-right">
        @foreach ($item->price_list_items as $price_list_item )
        
        <li>
          <i class="fe-icon-check-circle text-muted"></i>{{ $price_list_item->label }}: 
            <strong>{{ $price_list_item->value }}</strong>         
        </li>
        @endforeach
                    
      </ul>
    </div>
    <div class="card-footer text-center">
      <a class="btn" href="{{ $header_phone?->link }}">
      <i class="fe-icon-shopping-cart text-lg">
      </i>همین الان سفارش دهید</a>
    </div>
  </div>
</div>