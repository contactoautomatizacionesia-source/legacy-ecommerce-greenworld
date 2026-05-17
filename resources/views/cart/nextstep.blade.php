@extends('layouts.app')

@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <div class="checkout-section">
            <div class="container-fluid">
               <div class="row g-4 ps-3">
                  <div class="col-xl-7 bg-white rounded shadow pb-3">
                     @if (isset($type_payments) && count($type_payments) !== 0)
                        <h4 class="my-6 text-primary">
                           <strong>{{ trans($locale.'.Choose the payment method') }}</strong>
                        </h4>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                           @foreach($type_payments as $type_payment)
                              @if ($type_payment['id'] === 1)
                                 @include('cart.cards')
                              @elseif ($type_payment['id'] === 2)
                                 @include('cart.paypal')
                              @elseif ($type_payment['id'] === 3)
                                 @include('cart.tranfer')
                              @elseif ($type_payment['id'] === 4)
                                 @include('cart.cashdelivery')
                              @elseif ($type_payment['id'] === 5)
                                 @include('cart.googlepay')
                              @elseif ($type_payment['id'] === 6)
                                 @include('cart.bizum')
                              @endif
                           @endforeach
                        </div>
                     @else
                        <h4 class="my-6 text-primary">
                           <strong>¡{{trans($locale.'.Welcome to Mundo en Verde')}}!</strong>
                        </h4>
                        <figure>
                           <blockquote class="blockquote bg-white">
                              <p>{!!trans($locale.'.Payments disabled p-1')!!}.</p>
                           </blockquote>
                           <blockquote class="blockquote bg-white">
                              <p>{!!trans($locale.'.Payments disabled p-2')!!}.</p>
                           </blockquote>
                           <blockquote class="blockquote bg-white">
                              <p><strong>¿{!!trans($locale.'.Payments disabled p-3')!!}?</strong></p>
                           </blockquote>
                           <blockquote class="blockquote bg-white">
                              <p>{!!trans($locale.'.Payments disabled p-4')!!}</p>
                           </blockquote>
                           <blockquote class="blockquote bg-white">
                              <p><strong><a href="javascript:void(0)" onclick="window.scrollTo(0, document.body.scrollHeight);">{!!trans($locale.'.Payments disabled p-5')!!}.</a></strong></p>
                           </blockquote>
                           <blockquote class="blockquote bg-white">
                              <p>{!!trans($locale.'.Payments disabled p-6')!!}.</p>
                           </blockquote>
                        </figure>
                     @endif
                  </div>
                  <div class="col-xl-5">
                     <form id="formCartProcess" method="post" action="{{route('cart.process')}}" class="needs-validation" novalidate>
                    @csrf
                        <input type="hidden" id="payment" name="payment" required>

                        <div class="d-flex border-bottom mb-3 bg-white rounded shadow ps-3 pe-6">
                           <table class="sidebar-table w-100">
                              <tr>
                                 <td class="delivery_forecast text-left text-justify">
                                    <div class="d-flex pt-3">
                                       <i class='fas fa-shipping-fast text-secondary me-3'></i>
                                       <strong>{{ trans($locale.'.Estimated delivery date') }}:</strong>
                                       <button onclick="delivery_forecast()" class="btn btn-sm btn-outline-secondary ms-auto">
                                          <i class='fas fa-calculator'></i>
                                       </button>
                                    </div>
                                    <p class="ms-1">
                                       @if (is_null($cart->deliveryforecast))
                                          {{ trans($locale.'.Not defined') }}
                                       @else
                                          entre el
                                          {{ explode("@", $cart->deliveryforecast)[0] }} y el
                                          {{ explode("@", $cart->deliveryforecast)[1] }}
                                       @endif
                                    </p>
                                 </td>
                              </tr>
                           </table>
                        </div>

                        <div class="checkout-sidebar">
                           <div class="sidebar-widget checkout-sidebar p-6 bg-white rounded shadow pt-6 pb-6">
                              <div class="widget-title d-flex border-bottom mb-3">
                                 <h6 class="mb-3 flex-shrink-0 text-primary">{{ trans($locale.'.Order Summery') }}</h6>
                              </div>
                              <table class="sidebar-table w-100">
                                 <tr>
                                    <td>{{ trans($locale.'.Items') }}({{ count($cart->data) }}):</td>
                                    <td id="td_products" class="text-end">{{ Illuminate\Support\Number::currency($cart->subtotal, in:$coin, locale:$locale) }}</td>
                                 </tr>
                                 @if($cart->descuentos > 0)
                                    <tr>
                                       <td>{{ trans($locale.'.Discounts') }}:</td>
                                       <td id="td_discounts" class="text-end">{{ Illuminate\Support\Number::currency($cart->descuentos, in:$coin, locale:$locale) }}</td>
                                    </tr>
                                 @endif
                                 <tr>
                                    <td>{{ trans($locale.'.Free shipping') }}:</td>
                                    <td id="td_free_shipping" class="text-end">{{ Illuminate\Support\Number::currency($cart->gastosenvio, in:$coin, locale:$locale) }}</td>
                                 </tr>
                                 <tr id="tr_managementcosts" class="{{$cart->managementcosts==0 ? 'd-none':''}}">
                                    <td>{{ trans($locale.'.Management costs') }}:</td>
                                    <td id="td_managementcosts" class="text-end">{{ Illuminate\Support\Number::currency($cart->managementcosts, in:$coin, locale:$locale) }}</td>
                                 </tr>
                              </table>
                              <span class="sidebar-spacer d-block mt-1 opacity-50 mb-3"></span>
                              <table class="sidebar-table w-100">
                                 <tr>
                                    @php
                                       $total_n = (isset($cart->subtotal) ? $cart->subtotal:0) - (isset($cart->descuentos) ? $cart->descuentos:0) + (isset($cart->gastosenvio) ? $cart->gastosenvio:0);
                                    @endphp
                                    <td class="pb-1 pt-3">{{trans($locale.'.Total')}}</td>
                                    <td id="total_n" class="text-end">{{ Illuminate\Support\Number::currency($total_n, in:$coin, locale:$locale) }}</td>
                                 </tr>
                              </table>
                           </div>
                        </div>

                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
