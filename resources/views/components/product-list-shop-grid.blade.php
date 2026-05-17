<div class="col-lg-3 col-md-4 col-sm-10 mb-0">
   <div class="vertical-product-card rounded position-relative p-3 shadow bg-white">
      <div class="thumbnail position-relative text-center p-0 img-product-list">
         <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}">
            <img src="{{ $crm.trim(explode(',', $row->images)[0]) }}" alt="{{ explode('_', $row->seo)[0] }}" class="img-fluid img-contain img-product-list">
         </a>
      </div>
      <div class="card-content px-2 py-1">
         <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}" class="card-title fw-bold d-block mb-2" style="height: 72px;">
            <!-- TRADUCCIÓN PARA EL NOMBRE DEL PRODUCTO -->
            @php
               $translationKey = $locale . '.' . $row->name;
               $translated = __($translationKey);
            @endphp

            @if ($translated === $translationKey)
               {{ $row->name }}
            @else
               {{ $translated }}
            @endif
            <!-- FIN TRADUCCIÓN -->
         </a>
      </div>
      <div class="pricing mt-2 mb-3 d-flex" style="height: 24px;">
         @if (isset($row->product_type) && $row->product_type == 'variable')
            <span class="me-2 fw-bold">{{ trans($locale . '.from') }}</span>
         @endif
         <div itemprop="offers" itemscope>
            @if ($row->regular_price > 0)
               @if ($row->sale_price > 0)
                  <span itemprop="price" content="{{ number_format($row->sale_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->sale_price, 2, ',', '.') }}</span>
                  <span class="fw-bold deleted ms-1">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
               @else
                  <span itemprop="price" content="{{ number_format($row->regular_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->regular_price, 2, ',', '.') }}</span>                  
               @endif
               <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
            @endif
         </div>
      </div>
      <div class="pb-0 py-0">
         <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}" class="btn btn-sm btn-outline-success w-100">
            @if ($row->product_type == 'variable')
               {{ trans($locale.'.explore more') }}
            @elseif ($row->product_type == 'simple')
               {{ trans($locale.'.Shop Now') }}
            @endif
            <span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>
         </a>
      </div>
   </div>
</div>