<div class="vertical-product-card rounded-2 position-relative swiper-slide">
   <div class="thumbnail position-relative text-center p-4 bg-white">
      <img src="{{ rtrim($crm, '/') . '/' . ltrim(trim(explode(",", $row->images)[0]), '/') }}" alt="{{ explode('_', $row->seo)[0] }}" class="img-fluid img-contain img-details-interesed">
   </div>
   <div class="card-content">
      <a href="{{ route('product.index', ['sku'=>$row->seo ?? '1']) }}" class="card-title fw-bold d-block mb-2 size-name">
         {{ trim($row->name) }}
      </a>
      <div class="mt-15 mb-3 d-flex">
         @if (isset($row->product_type) && $row->product_type == 'variable')
            <span class="me-2 fw-bold">{{ trans($locale . '.from') }}</span>
         @endif
         <div itemprop="offers" itemscope>
            @if (isset($row->regular_price) && $row->regular_price > 0)
               @if (isset($row->sale_price) && $row->sale_price > 0)
                  <span itemprop="price" content="{{ number_format($row->sale_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->sale_price, 2, ',', '.') }}</span>
                  <span class="fw-bold deleted ms-1">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
               @else
                  <span itemprop="price" content="{{ number_format($row->regular_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
               @endif
               <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
            @else
               <span itemprop="price" content="{{ number_format($row->regular_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format(0, 2, ',', '.') }}</span>
               <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
            @endif
         </div>
      </div>
      <a href="{{ route('product.index', ['sku'=>$row->seo ?? '1']) }}" class="btn btn-sm btn-outline-success w-100">
         @if ($row->product_type == 'variable')
            {{ trans($locale.'.explore more') }}
         @elseif ($row->product_type == 'simple')
            {{ trans($locale.'.Shop Now') }}
         @endif
         <span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>
      </a>
   </div>
</div>
