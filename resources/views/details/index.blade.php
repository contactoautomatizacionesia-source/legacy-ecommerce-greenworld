@extends('layouts.app')
@section('content')
<meta name="description" content="{{$keywords ?? ''}}">
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm">
         @include('components.viewHeader')

         <section class="product-details-area mb-10">
            <div class="container-fluid">
               <div class="row g-4">
                  <div class="col-xl-12">
                     <div class="product-details">
                        <div class="gstore-product-quick-view bg-white rounded-3 px-4">
                           <div class="row">
                              <div class="col-xl-6 align-self-end">
                                 <div class="quickview-double-slider">
                                    <div class="quickview-product-slider swiper">
                                       <div class="swiper-wrapper size-image-product">
                                          @if(isset($dataProduct->images) && !empty($dataProduct->images))
                                             @php
                                                $prod_images = explode(",", $dataProduct->images);
                                             @endphp
                                             @foreach ($prod_images as $img)
                                                <div class="swiper-slide text-center">
                                                   <img src="{{ rtrim($crm, '/') . '/' . ltrim($img, '/') }}" alt="images" onclick="galery()" class="img-fluid img-contain size-image-product">
                                                </div>
                                             @endforeach
                                          @endif
                                          @if( $dataProduct->product_type==='variable' )
                                             @foreach( $dataProducts as $item )
                                                @if(isset($item->variations_images) && !empty($item->variations_images))
                                                   @php
                                                      $prod_images_var = explode(",", $item->variations_images);
                                                   @endphp
                                                   @foreach ($prod_images_var as $imgvar)
                                                      <div class="swiper-slide text-center">
                                                         <img src="{{ rtrim($crm, '/') . '/' . ltrim($imgvar, '/') }}" alt="images" class="img-fluid img-contain size-image-product">
                                                      </div>
                                                   @endforeach
                                                @endif
                                             @endforeach
                                          @endif
                                       </div>
                                    </div>
                                    <div class="product-thumbnail-slider swiper mt-3">
                                       <div class="swiper-wrapper size-image-product-carousel">
                                          @if(isset($dataProduct->images) && !empty($dataProduct->images))
                                             @php
                                                $prod_images = explode(",", $dataProduct->images);
                                             @endphp
                                             @foreach ($prod_images as $img)
                                                <div class="swiper-slide product-thumb-single rounded-2 d-flex align-items-center justify-content-center">
                                                   <img src="{{ rtrim($crm, '/') . '/' . ltrim($img, '/') }}" alt="images" class="img-fluid img-contain size-image-product-carousel">
                                                </div>
                                             @endforeach
                                          @endif
                                          @if( $dataProduct->product_type==='variable' )
                                             @foreach ($dataProducts as $item)
                                                @if(isset($item->variations_images) && !empty($item->variations_images))
                                                   @php
                                                      $prod_images_var = explode(",", $item->variations_images);
                                                   @endphp
                                                   @foreach ($prod_images_var as $key => $imgvar)
                                                      <div class="swiper-slide product-thumb-single rounded-2 d-flex align-items-center justify-content-center">
                                                         <img id="IMGV-{{ $key }}" src="{{ rtrim($crm, '/') . '/' . ltrim($imgvar, '/') }}" alt="images" class="img-fluid img-contain size-image-product-carousel">
                                                      </div>
                                                   @endforeach
                                                @endif
                                             @endforeach
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-xl-6 pt-6">
                                 @foreach ($dataProducts as $key => $item)
                                    <div id="{{ $item->product_type==='variable' ? $item->variations_id : $item->id }}" class="product_info" {{ $key > 0 ? 'hidden' : '' }} >
                                       <h4 class="mt-4 mb-6">{{ $item->name }}</h4>
                                       @if ($item->brand_publish)
                                          <p class="mt-1 mb-6 text-sm">
                                             Marca:
                                             <span class="text-secondary">{{ $item->brand_name }}</span>
                                          </p>
                                       @endif
                                       <div itemprop="offers" itemscope class="pricing mt-2 mb-6 h4">
                                          @php
                                             if (isset($item->regular_price)) {
                                                if (isset($item->sale_price)) {
                                                   $regular_price = str_replace('.', '', $item->regular_price);
                                                   $sale_price = str_replace('.', '', $item->sale_price);
                                                   $regular_price = str_replace(',', '.', $regular_price);
                                                   $sale_price = str_replace(',', '.', $sale_price);
                                                }
                                             } else {
                                                $regular_price = str_replace('.', '', $item->regular_price);
                                                $regular_price = str_replace(',', '.', $regular_price);
                                             }
                                          @endphp
                                          @if (isset($item->regular_price)) {{-- precio oferta --}}
                                             @if (isset($item->sale_price))  {{-- precio venta --}}
                                                <span itemprop="price" content="{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->sale_price))), 2, '.', ',') }}" class="fw-bold text-danger">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->sale_price))), 2, ',', '.') }}</span>
                                                <span class="fw-bold deleted ms-1">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, ',', '.') }}</span>
                                             @else
                                                <span itemprop="price" content="{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, '.', ',') }}" class="fw-bold text-danger">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, ',', '.') }}</span>
                                             @endif
                                          @endif
                                          <span class="text-danger" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
                                       </div>
                                       <div class="widget-title d-flex mt-4 mb-6">
                                          <h6 class="mb-1 flex-shrink-0">{{ trans($locale.'.Description') }}</h6>
                                          <span class="hr-line w-100 position-relative d-block align-self-end ms-1"></span>
                                       </div>
                                       <p class="mb-6 h6">
                                          {!! $item->short_description!==null ? $item->short_description : $dataProduct->short_description !!}
                                       </p>
                                       @if (!isset($item->variations_id))
                                          @if($sell)
                                             <div class="alert alert-success py-1 px-3 shadow" role="alert">{{trans($locale.'.Stock available')}}</div>
                                          @else
                                             <div class="alert alert-warning py-1 px-3" role="alert">
                                                {{trans($locale.'.Product out of stock, not available at this time')}}
                                             </div>
                                             <button onclick="notification_stock('{{$item->sku}}', null, '{{$item->id}}')" class="btn btn-sm btn-primary" role="alert">
                                                {{trans($locale.'.Notify when in stock')}}
                                                <i class='fas fa-envelope-open-text'></i>
                                             </div>
                                          @endif
                                          @if($sell)
                                             <div class="alert alert-secondary py-1 px-3 shadow" role="alert">
                                                {{$delivery_forecast}}
                                             </div>
                                          @endif
                                          @if($sell)
                                             <div class="d-flex align-items-center gap-4 flex-wrap mb-3 ps-3">
                                                @if (!isset($item->variations_id))
                                                   <form id="form_card_add_prod_{{$item->id}}" class="form_card_add_prod" method="POST" action="{{route('cart.add')}}">
                                                    @csrf
                                                      <input name="product_id" type="hidden" value="{{$item->id}}">
                                                      <input name="variations_id" type="hidden" value="0">
                                                      <input name="brand_id" type="hidden" value="{{$item->brand_id}}">
                                                      <div class="d-flex align-items-center">
                                                         <div class="input-group input-group-sm ml-auto row">
                                                            <input id="quantity_simple" name="quantity" class="form-control text-center col-1" type="number" value="1">
                                                            <button type="button" onclick="card_add_prod({{$item->min_amount ?? 0}}, {{$item->multiple ?? 0}}, 'quantity_simple', '{{trans($locale.'.The minimum sales quantity')}}', '{{trans($locale.'.The sales quantity must be a multiple of')}}','{{$item->id}}')" class="btn btn-sm btn-secondary col-8 {{ $sell ? '':'disabled' }}">
                                                               <i class="fa-solid fa-bag-shopping"></i>
                                                               {{trans($locale.'.add to cart')}}
                                                            </button>
                                                         </div>
                                                      </div>
                                                   </form>
                                                @endif
                                             </div>
                                          @endif
                                       @endif
                                       @if (!is_null($item->prox_stock) && $item->prox_stock > 0)
                                          @if (is_null($item->prox_stock))
                                             <div class="alert alert-primary py-1 px-3" role="alert">
                                                {{trans($locale.'.Next stock entry on the way')}}, {{ $item->prox_stock }}, {{trans($locale.'.not foreseen')}}.
                                             </div>
                                          @else
                                             <div class="alert alert-primary py-1 px-3" role="alert">
                                                {{trans($locale.'.Next stock entry on the way')}}, {{ $item->prox_stock }}, {{trans($locale.'.planned')}} {{ $item->date_prox_stock }}
                                             </div>
                                          @endif
                                       @endif
                                       @if(!is_null($supplierBrand))
                                          @if(!is_null($supplierBrand["shipping_information"]))
                                             @if(trim($supplierBrand["shipping_information"]) !== "")
                                                <div class="border-top p-3">
                                                   <p class="text-secondary">
                                                      <i class="fas fa-info-circle text-dark"></i>
                                                      {{$supplierBrand["shipping_information"]}}
                                                   </p>
                                                </div>
                                             @endif
                                          @endif
                                       @endif
                                       <div class="mt-5 d-flex justify-content-start text-dark text-xs">
                                          <a class="text-dark me-5" href="https://verdeyvida.com/pages/condicionesgeneralesdeventa">
                                             <i class='fas fa-exchange-alt'></i>
                                             {{trans($locale.'.Exchanges and returns')}}
                                          </a>
                                          <a class="text-dark ms-5" href="https://verdeyvida.com/pages/ayudaysoporte">
                                             <i class='far fa-question-circle'></i>
                                             {{trans($locale.'.Need Help')}}
                                          </a>
                                       </div>
                                    </div>
                                 @endforeach
                              </div>
                           </div>
                        </div>

                        @if ( isset($item->variations_id) )
                           @php
                              $column_images = false;
                              foreach ($dataProducts as $item) {
                                 if(isset($item->variations_images) && !empty($item->variations_images)) {
                                    $column_images = true;
                                 }
                              }
                           @endphp
                           <div class="product-info-tab bg-white rounded-2 overflow-hidden mt-6 px-4">
                              <div class="wishlist-table bg-white">
                                 <table class="w-100">
                                    <thead>
                                       <tr>
                                          @if($column_images)
                                             <th class="text-start ps-6 py-1 fs-xs">
                                                {{ trans($locale.'.Image') }}
                                             </th>
                                          @endif
                                          <th class="text-start ps-6 py-1 fs-xs col-3">
                                             {{ trans($locale.'.Products') }}
                                          </th>
                                          @if (isset($dataProducts[0]->variations_description))
                                             <th class="text-start ps-6 py-1 fs-xs col-3">
                                                {{ trans($locale.'.Description') }}
                                             </th>
                                          @endif
                                          @foreach ($variations[0] as $row)
                                             <th class="text-center py-1 fs-xs">
                                                {{ $row['name'] }}
                                             </th>
                                          @endforeach
                                          <th class="text-center py-1 fs-xs col-2">
                                             {{ trans($locale.'.unit price') }}
                                          </th>
                                          <th id="th_df" class="text-center py-1 fs-xs col-2">
                                             {{ trans($locale.'.Delivery') }}
                                          </th>
                                          <th class="text-center py-1 fs-xs col-2">
                                             {{ trans($locale.'.Shop Now') }}
                                          </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       @foreach ($dataProducts as $key => $item)
                                          @php
                                             $type_management_stock = $options['type_management_stock'];

                                             if($item->type_management_stock !== null) {
                                                if($item->type_management_stock !== 1) {
                                                   $type_management_stock = $item->type_management_stock;
                                                }
                                             }

                                             switch($type_management_stock) {
                                                case 2: //No usar gestión de stock
                                                   $var_sell = true;
                                                   break;
                                                case 3: //No vender si no hay stock (Propio o del proveedor)
                                                   $stock_local = is_null($item->stock_local) ? 0 : $item->stock_local;
                                                   $supplier_stock = is_null($item->supplier_stock) ? 0 : $item->supplier_stock;
                                                   if (($supplier_stock + $stock_local) > 0) $var_sell = true;
                                                   if (($supplier_stock + $stock_local) === 0) $var_sell = false;
                                                   break;
                                                case 4: //No vender si no hay stock (Propio)
                                                   $stock_local = is_null($item->stock_local) ? 0 : $item->stock_local;
                                                   if ($stock_local > 0) $var_sell = true;
                                                   if ($stock_local === 0) $var_sell = false;
                                                   break;
                                                case 5: //El pedido se puede atrasar
                                                   $var_sell = true;
                                                   break;
                                             }
                                          @endphp
                                          <tr>
                                             @if($column_images)
                                                @if(isset($item->variations_images) && !empty($item->variations_images))
                                                   <td class="py-1 px-1">
                                                @else
                                                   <td class="py-9 px-1">
                                                @endif
                                                   @if(isset($item->variations_images) && !empty($item->variations_images))
                                                      @php
                                                         $var_images = explode(",", $item->variations_images);
                                                      @endphp
                                                      <div class="d-flex text-left">
                                                         @foreach ($var_images as $key_ => $img)
                                                            <img class="img-contain h-16 me-1" src="{{$crm.$img}}">
                                                            @if ($key_===3)
                                                               @break
                                                            @endif
                                                         @endforeach
                                                      </div>
                                                   @endif
                                                </td>
                                             @endif
                                             <td class="py-1">
                                                <h6 class="mb-1 mt-1 fs-xs">
                                                   {{ $item->variations_name }}
                                                </h6>
                                             </td>
                                             @if(isset($item->variations_description))
                                                <td class="py-1 fs-xs">
                                                   {{ $item->variations_description }}
                                                </td>
                                             @endif
                                             @foreach ($variations[$key] as $row)
                                                <td class="text-center py-1 fs-xs">
                                                   {{ $row["value"] }}
                                                </td>
                                             @endforeach
                                             <td class="text-end py-1 fs-xs">
                                                <div itemprop="offers" itemscope>
                                                   @if (isset($item->regular_price))
                                                      @if (isset($item->sale_price))
                                                         @if (doubleval(str_replace(',', '.', $item->sale_price)) > 0)
                                                            <script>
                                                               let EUREuro1 = new Intl.NumberFormat('de-DE', {
                                                                  style: 'currency',
                                                                  currency: 'EUR',
                                                               });
                                                               var sale_price = {!! str_replace(',', '.', $item->sale_price) !!};
                                                               var price = Number.parseFloat(sale_price.toString());
                                                               document.getElementById('price_mostrar').innerHTML = EUREuro1.format(price.toString());
                                                            </script>
                                                         @endif
                                                         <span itemprop="price" content="{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->sale_price))), 2, '.', ',') }}" class="price fw-bold text-primary">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->sale_price))), 2, ',', '.') }}</span>
                                                         <span class="fw-bold deleted ms-1">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, ',', '.') }}</span>
                                                      @else
                                                         @if (doubleval(str_replace(',', '.', $item->regular_price)) > 0)
                                                            <script>
                                                               let EUREuro2 = new Intl.NumberFormat('de-DE', {
                                                                  style: 'currency',
                                                                  currency: 'EUR',
                                                               });
                                                               var regular_price = {!! str_replace(',', '.', $item->regular_price) !!};
                                                               var price = Number.parseFloat(regular_price.toString());
                                                               document.getElementById('price_mostrar').innerHTML = EUREuro2.format(price.toString());
                                                            </script>
                                                         @endif
                                                         <span itemprop="price" content="{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, '.', ',') }}" class="price fw-bold text-primary">{{ number_format(floatval(str_replace(',', '.', str_replace('.', '', $item->regular_price))), 2, ',', '.') }}</span>
                                                      @endif
                                                   @else
                                                      <span itemprop="price" content="{{ number_format(doubleval($item->regular_price), 2, '.', ',') }}" class="price fw-bold text-primary">{{ number_format(0, 2, ',', '.') }}</span>
                                                   @endif
                                                   <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
                                                </div>
                                             </td>
                                             <td class="text-center py-1 fs-xs">
                                                @if($var_sell)
                                                   {{$df[$key]}}
                                                @else
                                                   {{trans($locale.'.exhausted')}}
                                                @endif
                                             </td>
                                             <td class="text-end py-1 fs-xs">
                                                @if($var_sell)
                                                   <form id="form_card_add_prod_{{$item->variations_id}}" method="POST" action="{{route('cart.add')}}" onsubmit="return false;">
                                                    @csrf
                                                      <input name="product_id" type="hidden" value="{{$item->id}}">
                                                      <input name="variations_id" type="hidden" value="{{$item->variations_id}}">
                                                      <input name="brand_id" type="hidden" value="{{$item->brand_id}}">
                                                      <div class="d-flex align-items-center">
                                                         <div class="input-group input-group-sm ml-auto">
                                                            <input id="quantity_{{$item->variations_id}}" name="quantity" class="form-control text-center" type="number" value="1" min="1">
                                                            <button type="button" onclick="card_add_prod({{$item->min_amount ?? 0}}, {{$item->multiple ?? 0}}, 'quantity_{{$item->variations_id}}', '{{trans($locale.'.The minimum sales quantity')}}', '{{trans($locale.'.The sales quantity must be a multiple of')}}', '{{$item->variations_id}}')" class="btn btn-secondary">
                                                               <span><i class="fa-solid fa-bag-shopping"></i></span>
                                                            </button>
                                                         </div>
                                                      </div>
                                                   </form>
                                                @else
                                                   <div class="alert alert-warning w-100 text-center py-0 mb-0" role="alert">{{trans($locale.'.exhausted')}}</div>
                                                   <button onclick="notification_stock('{{$item->sku}}', {{$item->variations_id}}, {{$item->id}})" type="button" class="btn btn-primary btn-sm w-100 py-0 rounded-2">
                                                      {{ trans($locale.'.Notify with stock')}}
                                                      <i class='fas fa-envelope-open-text'></i>
                                                   </button>
                                                @endif
                                             </td>
                                          </tr>
                                       @endforeach
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        @endif

                        <div class="product-info-tab bg-white rounded-2 overflow-hidden pt-6 mt-4">
                           <ul class="nav nav-tabs border-bottom justify-content-start gap-5 pt-info-tab-nav">
                              <li>
                                 <a href="#description" class="active" data-bs-toggle="tab">{{ trans($locale.'.Description') }}</a>
                              </li>
                           </ul>
                           <div class="tab-content">
                              <div class="tab-pane fade show active px-4 py-5 text-dark description_dp">
                                 {!! $dataProduct->description !!}
                              </div>
                              <style>
                                 .description_dp > li {
                                       text-align:-webkit-match-parent;
                                       display:list-item;
                                       text-indent: 1em;
                                       list-style: inside;
                                 }
                                 .description_dp > ul > ol{
                                    margin-left: -30px !important;
                                 }
                             </style>
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
            </div>
         </section>

         @if(isset($related_products))
            <section class="related-product-slider">
               <div class="container-fluid">
                  <div class="row align-items-center justify-content-between">
                     <div class="col-sm-8">
                        <div class="section-title text-center text-sm-start">
                           <h2 class="mb-0">{{ trans($locale.'.Related products') }}</h2>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="rl-slider-btns text-center text-sm-end mt-3 mt-sm-0">
                           <button class="rl-slider-btn slider-btn-prev"><i class="fas fa-arrow-left"></i></button>
                           <button class="rl-slider-btn slider-btn-next ms-3"><i class="fas fa-arrow-right"></i></button>
                        </div>
                     </div>
                  </div>
                  <div class="rl-products-slider swiper mt-5">
                     <div class="swiper-wrapper">
                        @foreach ($related_products as $row)
                           @include('components.product-slider')
                        @endforeach
                     </div>
                  </div>
               </div>
            </section>
         @endif

         @if(isset($blogs))
            @include('home.blogs')
         @endif

         @if(!isset($blogs) && !isset($related_products))
            <section class="related-product-slider mt-8">
               <div class="container-fluid">
                  <div class="row align-items-center justify-content-between">
                     <div class="col-sm-8">
                        <div class="section-title text-center text-sm-start">
                           <h2 class="mb-0">{{ trans($locale.'.You may be interested') }}</h2>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="rl-slider-btns text-center text-sm-end mt-3 mt-sm-0">
                           <button class="rl-slider-btn slider-btn-prev"><i class="fas fa-arrow-left"></i></button>
                           <button class="rl-slider-btn slider-btn-next ms-3"><i class="fas fa-arrow-right"></i></button>
                        </div>
                     </div>
                  </div>
                  <div class="rl-products-slider swiper mt-5">
                     <div class="swiper-wrapper">
                        @foreach ($topTrendingProducts as $row)
                           @include('components.product-slider')
                        @endforeach
                     </div>
                  </div>
               </div>
            </section>
         @endif

      </div>
   </div>
</div>
@include('components.galery-modal')
@include('components.notification-stock-modal')
<script>
// VIEW_ITEM DataLayer
@if(isset($dataProduct) && $dataProduct)
(function() {
    window.dataLayer = window.dataLayer || [];
    try {
        var item = {
            item_id: '{{ addslashes($dataProduct->sku ?? $dataProduct->id ?? '') }}',
            item_name: '{{ addslashes($dataProduct->name ?? '') }}',
            item_category: '{{ isset($dataProduct->category->name) ? addslashes($dataProduct->category->name) : "General" }}',
            item_brand: '{{ isset($dataProduct->brand->name) ? addslashes($dataProduct->brand->name) : "" }}',
            item_variant: '{{ addslashes($dataProduct->variations_name ?? "") }}',
            price: {{ isset($dataProduct->sale_price) && $dataProduct->sale_price > 0 ? str_replace(',', '.', $dataProduct->sale_price) : str_replace(',', '.', $dataProduct->regular_price ?? 0) }},
            quantity: 1
        };

        dataLayer.push({
            event: 'view_item',
            ecommerce: {
                currency: '{{ $coin }}',
                value: item.price,
                items: [item]
            }
        });

        @if(config('app.debug'))
        console.log('DataLayer view_item enviado:', item);
        @endif
    } catch (err) {
        console.error('Error en dataLayer view_item:', err);
    }
})();
@endif

// ADD_TO_CART DataLayer function
function sendAddToCartDataLayer(productData) {
    window.dataLayer = window.dataLayer || [];
    try {
        const item = {
            item_id: productData.sku || productData.id,
            item_name: productData.name,
            item_category: productData.category || 'General',
            item_brand: productData.brand || '',
            item_variant: productData.variation_name || '',
            price: parseFloat(productData.price) || 0,
            quantity: parseInt(productData.quantity) || 1
        };

        dataLayer.push({ ecommerce: null });
        dataLayer.push({
            event: 'add_to_cart',
            ecommerce: {
                currency: '{{ $coin }}',
                value: item.price * item.quantity,
                items: [item]
            }
        });

        @if(config('app.debug'))
        console.log('DataLayer add_to_cart enviado:', item);
        @endif
    } catch (err) {
        console.error('Error en dataLayer add_to_cart:', err);
    }
}

// Add to cart function with AJAX
function card_add_prod(min_amount, multiple, quantity_id, msg_min, msg_multiple, item_id, event) {
    event = event || window.event;
    const button = event.target;
    const quantity = parseInt(document.getElementById(quantity_id).value || 1);

    if (min_amount > 0 && quantity < min_amount) {
        alert(msg_min + ' ' + min_amount);
        return false;
    }

    if (multiple > 0 && quantity % multiple !== 0) {
        alert(msg_multiple + ' ' + multiple);
        return false;
    }

    const form = document.getElementById(`form_card_add_prod_${item_id}`);
    if (!form) {
        console.error('Form not found:', `form_card_add_prod_${item_id}`);
        return false;
    }

    const formData = new FormData(form);
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Agregando...';

    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.product_info) {
            const productData = {
                id: data.product_info.item_id || data.product_info.sku || data.product_info.id,
                sku: data.product_info.item_id || data.product_info.sku,
                name: data.product_info.item_name || data.product_info.name,
                category: data.product_info.item_category || '{{ isset($dataProduct->category->name) ? addslashes($dataProduct->category->name) : "General" }}',
                brand: data.product_info.item_brand || '{{ isset($dataProduct->brand->name) ? addslashes($dataProduct->brand->name) : "" }}',
                variation_name: data.product_info.item_variant || '',
                price: parseFloat(data.product_info.price) || 0,
                quantity: parseInt(data.product_info.quantity) || quantity
            };

            // Dispara add_to_cart
            sendAddToCartDataLayer(productData);

            // Actualiza UI
            updateCartUI(data);
        } else {
            showErrorMessage(data.message || 'Error al agregar producto al carrito');
        }
    })
    .catch(err => {
        console.error('Error AJAX add_to_cart:', err);
        showErrorMessage('Error al procesar la solicitud');
    })
    .finally(() => {
        button.disabled = false;
        button.innerHTML = originalText;
    });
}
</script>
@endsection

