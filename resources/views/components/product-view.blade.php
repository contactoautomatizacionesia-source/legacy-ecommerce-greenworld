<div class="horizontal-product-card card-md d-sm-flex align-items-center bg-white rounded shadow gap-3 mt-4 p-3">
   <div class="thumbnail position-relative rounded size-img-featured-products">
      <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}">
         @if ( $row->images !== null )
            <img src="{{ rtrim($crm, '/') . '/' . ltrim(trim(explode(",", $row->images)[0]), '/') }}" alt="{{ explode('_', $row->seo)[0]  }}" class="img-fluid img-contain image-product-view">
         @endif
      </a>
   </div>
   <div class="card-content mt-3 mt-sm-0">
      <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}" class="d-block fs-sm fw-bold text-heading title d-block">
         {{ trim($row->name) }}
      </a>
      <div class="pricing mt-2 mb-6 d-flex" style="height: 24px;">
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
      <a href="{{ route('product.index', ['sku'=>urlencode($row->seo)]) }}" class="mt-6 fs-xs fw-bold d-inline-block explore-btn">
         {{ trans($locale.'.Shop Now') }}<span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>
      </a>
   </div>
<script>
    (function() {
        window.dataLayer = window.dataLayer || [];
        try {
            var itemName = '{{ addslashes(trim($row->name ?? '')) }}';
            var itemCategory = '{{ isset($row->category->name) ? addslashes($row->category->name) : 'General' }}';
            var itemListName = '{{ isset($itemListName) ? addslashes($itemListName) : 'Lista de Productos' }}';
            var salePrice = {{ $row->sale_price ?? 0 }};
            var regularPrice = {{ $row->regular_price ?? 0 }};
            var itemPrice = (salePrice > 0) ? salePrice : regularPrice;

            dataLayer.push({
                'event': 'view_item_list',
                'ecommerce': {
                    'item_list_name': itemListName,
                    'items': [{
                        'item_id': '{{ $row->sku ?? '' }}',
                        'item_name': itemName,
                        'item_category': itemCategory,
                        'price': itemPrice,
                        'item_list_name': itemListName,
                        'index': {{ $loop->index ?? 0 }},
                        'quantity': 1
                    }]
                }
            });
        } catch (error) {
            console.error('Error en dataLayer de product-view:', error);
        }
    })();
</script>
</div>
