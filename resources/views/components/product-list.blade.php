<div class="col-lg-3 col-md-6 col-sm-10 mb-0">
   <div class="vertical-product-card rounded position-relative p-3 shadow bg-white">
      <div class="thumbnail position-relative text-center p-0 img-product-list">
         <a href="{{ route('product.index', ['sku'=>urlencode($row->seo ?? '')]) }}">
            <img src="{{ rtrim($crm, '/') . '/' . ltrim(trim(explode(',', $row->images)[0]), '/') }}" alt="{{ explode('_', $row->seo)[0] }}" class="img-fluid img-contain img-product-list">
         </a>
      </div>
      <div class="card-content px-2 py-1">
         <a href="{{ route('product.index', ['sku'=>urlencode($row->seo ?? '')]) }}" class="card-title fw-bold d-block mb-2" style="height: 72px;">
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
      <div itemprop="offers" itemscope class="pricing mt-2 mb-3" style="height: 24px;">
         @if (isset($item->regular_price))
            @if (isset($item->sale_price))
               <span itemprop="price" content="{{ number_format($row->sale_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->sale_price, 2, ',', '.') }}</span>
               <span class="fw-bold deleted ms-1">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
            @else
               <span itemprop="price" content="{{ number_format($row->regular_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
            @endif
            <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
         @endif
      </div>
      <div class="pb-0 py-0">
         <a href="{{ route('product.index', ['sku'=>$row->seo ?? '']) }}" class="btn btn-sm btn-outline-success">
            {{ trans($locale.'.Shop Now') }}<span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>
         </a>
      </div>
   </div>
</div>
