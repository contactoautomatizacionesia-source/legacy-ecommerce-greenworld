@extends('layouts.app')

@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="cart-section ptb-30 mb-4">
            <div class="container-fluid">
               <div class="select-all d-flex align-items-center justify-content-between bg-white rounded p-4 mb-3">
                  <div class="d-inline-flex gap-2 align-items-center">
                     <div class="theme-checkbox">
                        <input type="checkbox" id="select-all">
                        <span class="checkbox-field"><i class="fa-solid fa-check"></i></span>
                     </div>
                     <label for="select-all">
                        {{ trans($locale.'.Detail the cart') }} ({{ count($cart->data) }} {{ str(trans($locale.'.items'))->upper() }})
                     </label>
                  </div>
                  <form method="post" action="{{ route('cart.forget') }}" class="d-none d-sm-block">
                    @csrf
                     <button type="submit" class="btn btn-outline-secondary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ trans($locale.'.Clear') }}">
                        <i class="fas fa-trash-alt"></i>
                     </button>
                  </form>
               </div>
               <div class="row g-4">
                  <div class="col-xl-7">
                     <div class="rounded-2 overflow-hidden mb-6">
                        <table class="cart-table w-100 bg-white">
                           {{-- <thead class="bg-primary text-white rounded">
                              <th scope="col"><i class='fas fa-grip-vertical'></i></th>
                              <th scope="col">{{trans($locale.'.image')}}</th>
                              <th scope="col">{{trans($locale.'.category')}}</th>
                              <th scope="col">{{trans($locale.'.quantity')}}</th>
                           </thead> --}}
                           <tbody class="pt-3">
                              @php
                                 $subtotal = 0;
                                 $categoria_name = "";
                                 $categoria_slug = "";
                              @endphp
                              @foreach ($cart_groups as $key1 => $group)
                                 <tr>
                                    <td colspan="4" class="px-4" style="background-color: rgb(247, 247, 247);">
                                       <div class="d-flex flex-column flex-sm-row flex-md-row flex-lg-row">
                                          <span class="me-2 text-muted">Envío {{$key1+1}} de {{count($cart_groups)}}</span>
                                          <span class="me-2 badge bg-primary text-white ms-auto">{{ $group['delivery_forecast'] ?? '' }}</span>
                                       </div>
                                       <div class="d-flex flex-column text-success flex-sm-row flex-md-row flex-lg-row justify-content-start">
                                          @if ($group['logistics_group_id'] > 1)
                                             <span class="me-2 mt-4 bg-light py-1 px-5 rounded">
                                                <i class='fab fa-empire'></i>
                                                <strong>{{$group['logistics_group_name']}}</strong>
                                             </span>
                                          @endif
                                       </div>
                                    </td>
                                 </tr>
                                 @foreach ($cart->data as $key2 => $prod)
                                    @if ($prod->logistics_group_id == $group['logistics_group_id']) {{-- && $prod->brand_id == $group['brand_id'] --}}
                                       @php
                                          $index = array_search($prod->id, array_column($products_bcs, 'products_id'));
                                          $categoria_name = $products_bcs[$index]["cat2_name"];
                                          $categoria_slug = $products_bcs[$index]["cat2_slug"];
                                       @endphp
                                       <tr>
                                          <td class="text-center">
                                             <a href="{{ route('cart.delete', ['product_id' => $prod->id]) }}" class="text-secondary">
                                                <span class="me-2"><i class="fa-solid fa-trash-can"></i></span>
                                             </a>
                                          </td>
                                          <td>
                                             <a href="{{route('product.index', ['sku'=>urlencode($products_bcs[$index]['seo'])])}}">
                                                <img src="{{$crm.explode(',', trim($prod->images ?? ''))[0]}}" alt="product-thumb" class="img-cart img-cover">
                                             </a>
                                          </td>
                                          <td class="text-start">
                                             <h6 class="mb-2 mt-2">
                                                <a href="{{ route('product.index', ['sku'=>urlencode($products_bcs[$index]['seo'])]) }}">
                                                   {{ $prod->name }}
                                                </a>
                                             </h6>
                                             <a href="{{ route('shop_grid.index', ['category_id' => $categoria_slug]) }}">
                                                <span class="me-2"><strong>{{ $categoria_name }}</strong></span>
                                             </a>
                                             <div class="mb-2 mt-2">
                                                <span class="text-gray fw-bold">{{ trans($locale.'.unit price') }}:</span>
                                                <br class="d-lg-none">
                                                <input name="unit_price[]" class="unit_price{{ $key2 }} text-gray border-0 text-left" type="text" value="{{ Illuminate\Support\Number::currency($prod->precio, in:$coin, locale:$locale) }}">
                                             </div>
                                             <div class="mb-2 mt-2">
                                                <span class="text-gray fw-bold d-lg-none">{{ trans($locale.'.price') }}:</span>
                                                <br class="d-lg-none">
                                                <input name="total_price[]" class="price{{ $key2 }} text-secondary h4 fw-bold border-0 text-left" type="text" value="{{ Illuminate\Support\Number::currency($prod->precio * $prod->quality, in:$coin, locale:$locale) }}">
                                             </div>
                                          </td>
                                          <td>
                                             <div class="product-qty d-inline-flex align-items-center">
                                                <button {{ ($prod->quality <= $data_to_validate_product[$key2]['min_amount']) ? 'disabled' : '' }} class="decrese-{{ $key2 }}"
                                                   onclick="quantity_js({{ $key2 }},'quality{{ $key2 }}','-','unit_price{{ $key2 }}','price{{ $key2 }}','{{ $prod->id }}', '{{ $data_to_validate_product[$key2]['min_amount'] ?? 0 }}')">
                                                      <i class='fas fa-minus'></i>
                                                </button>
                                                <input type="number" name="quality" class="quality{{ $key2 }} text-center" onchange="quantity_js({{ $key2 }},'quality{{ $key2 }}','','unit_price{{ $key2 }}','price{{ $key2 }}','{{ $prod->id }}', '{{ $data_to_validate_product[$key2]['min_amount'] ?? 0 }}')" type="text" value="{{ $prod->quality }}">
                                                <button class="increase-{{ $key2 }}"
                                                   onclick="quantity_js({{ $key2 }},'quality{{ $key2 }}','+','unit_price{{ $key2 }}','price{{ $key2 }}','{{ $prod->id }}', '{{ $data_to_validate_product[$key2]['min_amount'] ?? 0 }}')">
                                                      <i class='fas fa-plus'></i>
                                                </button>
                                             </div>
                                          </td>
                                       </tr>
                                    @endif
                                    @php
                                       $subtotal = $subtotal + ($prod->precio * $prod->quality)
                                    @endphp
                                 @endforeach
                              @endforeach
                           </tbody>
                        </table>
                        <span class="span_minimum_sale d-none">{{ trans($locale.'.minimum sale') }}</span>
                        <span class="span_is_from d-none">{{ trans($locale.'.is from') }}</span>
                     </div>
                  </div>
                  <div class="col-xl-5">
                     
                     <form id="formCart" method="POST" action="{{ route('cart.checkout') }}" class="needs-validation" novalidate>
                        @csrf
                        <div class="cart-summery bg-white rounded py-3 px-3">
                           <table class="w-100">
                              <tr>
                                 <td class="pb-3">
                                    <h5 class="mb-0 fw-medium">{{ trans($locale.'.subtotal') }}</h5>
                                 </td>
                                 <td class="pb-3">
                                    <h5 class="mb-0 fw-semibold text-end">
                                       <input readonly name="subtotal" class="subtotal mb-0 fw-semibold text-end border-0 w-100" type="text" value="{{ $cart->subtotal == 0 ? Illuminate\Support\Number::currency($subtotal, in:$coin, locale:$locale) : Illuminate\Support\Number::currency($cart->subtotal, in:$coin, locale:$locale) }}">
                                    </h5>
                                 </td>
                              </tr>
                              <tr class="tr-discounts {{ ($cart->descuentos == 0) ? 'd-none' : '' }}">
                                 <td class="pb-3">
                                    <h5 class="mb-0 fw-medium">{{ trans($locale.'.Discounts') }}</h5>
                                 </td>
                                 <td class="pb-3">
                                    <h5 class="mb-0 fw-semibold text-end">
                                       <input readonly name="descuentos" class="descuentos mb-0 fw-semibold text-end border-0 w-100" type="text" value="{{ Illuminate\Support\Number::currency($cart->descuentos, in:$coin, locale:$locale) }}">
                                    </h5>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="pb-3 d-flex">
                                    <h5 class="mb-0 fw-medium me-2">{{ trans($locale.'.Free shipping') }}</h5>
                                    <button type="button" onclick="shipping_costs()" class="btn btn-sm py-1 px-2 text-secondary border border-secondary d-none d-sm-block" data-bs-toggle="tooltip" data-bs-title="{{ trans($locale.'.Shipping costs') }}">
                                       <i class="fa fa-truck"></i>
                                    </button>
                                 </td>
                                 <td class="pb-3">
                                    <h5 class="mb-0 fw-semibold text-end">
                                       <input name="portesgratis" class="gastosenvio portesgratis mb-0 fw-semibold text-end border-0 w-100" type="text" value="{{ Illuminate\Support\Number::currency($cart->gastosenvio, in:$coin, locale:$locale) }}">
                                    </h5>
                                 </td>
                              </tr>
                              <tr class="border-top mt-3">
                                 <td colspan="2" class="pb-1 pt-3 mt-3 mb-6">
                                    <h5 class="mb-0">{{ trans($locale.'.Returns and refunds conditions') }}</h5>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="pb-1 pt-1">
                                    <h5 class="mb-0 fw-medium">{{ trans($locale.'.country') }}</h5>
                                 </td>
                                 <td class="text-end pb-1 pt-1">
                                    <select disabled="true" name="billing_country" onchange="provinces_html('{{ $api }}', this)" class="form-control billing_country border disabled" aria-label="{{ trans($locale.'.Country') }}" required>
                                       @if(isset($cart->billing->billing_country))
                                          @foreach($countries as $row)
                                             @if( $row['code']==="ES" )
                                                <option selected value="{{ $row['code'] }}">{{ $row['name'] }}</option>
                                             @else
                                                <option value="{{ $row['code'] }}" onclick="cities_html('{{ $api }}', '{{ $row['code'] }}', 'billing_city')">{{ $row['name'] }}</option>
                                             @endif
                                          @endforeach
                                       @else
                                          @foreach($countries as $row)
                                             <option {{ $row['code'] === 'ES' ? 'selected' : '' }} value="{{ $row['code'] }}">{{ $row['name'] }}</option>
                                          @endforeach
                                       @endif
                                    </select>
                                    <div class="invalid-feedback">{{ trans($locale.'.Select the shipping country') }}</div>
                                 </td>
                              </tr>
                              <tr class="border-bottom">
                                 <td class="pb-1 pt-1">
                                    <h5 class="mb-0 fw-medium">{{ trans($locale.'.Province') }}</h5>
                                 </td>
                                 <td class="text-end pb-3 mb-3 pt-1">
                                    <select name="billing_state" class="form-control billing_state" onchange="shipping_costs()" aria-label="{{ trans($locale.'.Province') }}" required>
                                       @if (isset($cart->shipping->shipping_state))
                                          @foreach($provinces as $row)
                                             @if ($row->id === intval($cart->shipping->shipping_state))
                                                <option selected value="{{ $row->id }}">{{ $row->name }}</option>
                                             @else
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                             @endif
                                          @endforeach
                                       @else
                                          <option selected value>{{ trans($locale.'.Select') }}</option>
                                          @foreach($provinces as $row)
                                             <option value="{{ $row->id }}">{{ $row->name }}</option>
                                          @endforeach
                                       @endif
                                    </select>
                                    <div class="invalid-feedback">{{ trans($locale.'.Select the shipping province') }}</div>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="pb-1 pt-3">
                                    <h5 class="mb-0">{{ trans($locale.'.Total') }}</h5>
                                 </td>
                                 <td class="text-end pb-1 pt-1">
                                    <h5 class="mb-0">
                                       @php
                                          $total_n = (isset($cart->subtotal) ? $cart->subtotal:0) - (isset($cart->descuentos) ? $cart->descuentos:0) + (isset($cart->gastosenvio) ? $cart->gastosenvio:0);
                                       @endphp
                                       <input readonly name="total" class="total mb-0 fw-semibold text-end border-0 w-100" type="text" value="{{ Illuminate\Support\Number::currency($total_n, in:$coin, locale:$locale, precision: 2) }}">
                                    </h5>
                                 </td>
                              </tr>
                           </table>
                           <p class="my-3">
                              {{ trans($locale.'.shipping options will be updated during checkout') }}.
                           </p>
                           <div class="btns-group d-flex gap-3">
                              {{-- <button id="check_out" type="button" class="btn btn-primary btn-sm {{ !$sales ? 'disabled' : '' }} {{ count($cart->data) == 0 ? 'disabled' : '' }}">
                                 {{ trans($locale.'.Check Out') }} <i class="fa fa-check"></i>
                              </button> --}}
                              <button id="check_out" type="button" class="btn btn-primary btn-sm {{ count($cart->data) == 0 ? 'disabled' : '' }}">
                                 {{ trans($locale.'.Check Out') }} <i class="fa fa-check"></i>
                              </button>
                              <a href="/comprar/*" class="btn btn-outline-secondary border-secondary btn-sm">
                                 {{ trans($locale.'.continue shopping') }} <i class="fas fa-store"></i>
                              </a>
                           </div>
                        </div>
                     </form>

                     <div id="notify" class="voucher-box pt-3 px-3 position-relative z-1 overflow-hidden bg-white rounded mb-3">
                        @if (isset($sales_rules->categories->list))
                           @foreach ($sales_rules->categories->list as $cat)
                              @php
                                 $categoria_name = '';
                                 $monto_categoria = 0;

                                 foreach ($cart->data as $key => $prod) {
                                    $index = array_search($prod->id, array_column($products_bcs, 'products_id'));

                                    if (($products_bcs[$index]["categories_id"] == $cat) || ($products_bcs[$index]["cat2_id"] == $cat) || ($products_bcs[$index]["cat1_id"] == $cat)) {

                                       if ($products_bcs[$index]["categories_id"] == $cat) $categoria_name = $products_bcs[$index]["categories_name"];
                                       if ($products_bcs[$index]["cat2_id"] == $cat) $categoria_name = $products_bcs[$index]["cat2_name"];
                                       if ($products_bcs[$index]["cat1_id"] == $cat) $categoria_name = $products_bcs[$index]["cat1_name"];

                                       $minimum_sale = $sales_rules->categories->minimum_spending;
                                       $price = floatval($prod->precio) * floatval($prod->quality);
                                       $monto_categoria += $price;

                                       // Productos excluidos en la categoria
                                       if (isset($sales_rules->categories->products_rules)) {
                                          if (in_array($products_bcs[$index]["products_id"], $sales_rules->categories->products_rules)) {
                                             $monto_categoria -= $price;
                                          }
                                       }

                                       // Proveedores excluidos en la categoria
                                       if (isset($sales_rules->categories->supplires_rules)) {
                                          if (in_array($products_bcs[$index]["suppliers_id"], $sales_rules->categories->supplires_rules)) {
                                             $monto_categoria -= $price;
                                          }
                                       }
                                    }
                                 }
                              @endphp
                              @if ($monto_categoria < floatval($sales_rules->categories->minimum_spending) && $monto_categoria > 0)
                                 @php
                                    $sales = false;
                                 @endphp
                                 <div class="alert alert-danger py-2 px-3" role="alert">
                                    {{ trans($locale.'.minimum sale') }}
                                    <strong>{{ $categoria_name }}</strong>
                                    {{ trans($locale.'.is from') }}
                                    @if (isset($minimum_sale))
                                       {{ Illuminate\Support\Number::currency($minimum_sale, in:$coin, locale:$locale) }}
                                    @endif
                                 </div>
                              @else
                                 @php
                                    $sales = true;
                                 @endphp
                              @endif
                           @endforeach
                        @endif
                        {{-- // --}}
                        @if (isset($sales_rules->brands->list))
                           @foreach ($sales_rules->brands->list as $bran)
                              @php
                                 $brand_name = "";
                                 $monto_brand = 0;

                                 foreach ($cart->data as $key => $prod) {
                                    $index = array_search($prod->id, array_column($products_bcs, 'products_id'));

                                    if ($products_bcs[$index]["brands_id"] == $bran) {
                                       if (($prod->precio * $prod->quality) < floatval($sales_rules->brands->minimum_spending)) {
                                          $brand_name = $products_bcs[$index]["brands_name"];
                                          $minimum_sale = $sales_rules->brands->minimum_spending;
                                          $price = floatval($prod->precio) * floatval($prod->quality);
                                          $monto_brand += $price;
                                       }

                                       // Productos excluidos en la marca
                                       if (isset($sales_rules->brands->products_rules)) {
                                          if (in_array($products_bcs[$index]["products_id"], $sales_rules->brands->products_rules)) {
                                             $monto_brand -= $price;
                                          }
                                       }

                                       // Proveedores excluidos en la marca
                                       if (isset($sales_rules->brands->supplires_rules)) {
                                          if (in_array($products_bcs[$index]["suppliers_id"], $sales_rules->brands->supplires_rules)) {
                                             $monto_brand -= $price;
                                          }
                                       }
                                    }
                                 }
                              @endphp
                              @if ($monto_brand < floatval($sales_rules->brands->minimum_spending) && $monto_brand > 0)
                                 @php
                                    $sales = false;
                                 @endphp
                                 <div class="alert alert-danger py-2 px-3" role="alert">
                                    {{ trans($locale.'.minimum sale') }}
                                    <strong>{{ $brand_name }}</strong>
                                    {{ trans($locale.'.is from') }}
                                    @if (isset($minimum_sale))
                                       {{ Illuminate\Support\Number::currency($minimum_sale, in:$coin, locale:$locale) }}
                                    @endif
                                 </div>
                              @else
                                 @php
                                    $sales = true;
                                 @endphp
                              @endif
                           @endforeach
                        @endif
                     </div>

                     <div class="voucher-box py-3 px-3 position-relative z-1 overflow-hidden bg-white rounded">
                        <img src="{{ env('APP_URL') }}/assets/img/shapes/circle-half.png" alt="circle shape" class="position-absolute end-0 top-0 z--1">
                        <h4 class="mb-3">{{ trans($locale.'.what would you like to do next') }}?</h4>
                        <p class="mb-7">
                           {{ trans($locale.'.choose if you have a discount code or reward points') }}<br>
                           {{ trans($locale.'.you are want to use or would like to estimate your delivery cost') }}.
                        </p>
                        <div class="input-group input-group-sm rounded w-50">
                           <input id="code_voucher" type="text" placeholder="{{ trans($locale.'.enter your voucher cod') }}" class="form-control {{ count($cart->data) == 0 ? 'disabled' : '' }}">
                           <div class="input-group-append">
                              <button id="apply_voucher" type="button" class="btn btn-secondary btn-sm {{ count($cart->data) == 0 ? 'disabled' : '' }}">
                                 {{ str(trans($locale.'.apply voucher'))->title() }}
                              </button>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
@endsection
