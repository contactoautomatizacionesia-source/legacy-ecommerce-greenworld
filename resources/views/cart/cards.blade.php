@php
   $total_n = (isset($cart->subtotal) ? $cart->subtotal:0) - (isset($cart->descuentos) ? $cart->descuentos:0) + (isset($cart->gastosenvio) ? $cart->gastosenvio:0);
@endphp
<div class="accordion-item mt-0">
   <h2 class="accordion-header">
      <button onclick="select_payment(1)" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{$type_payment['id']}}" aria-expanded="false" aria-controls="flush-collapse{{$type_payment['id']}}">
         <table class="w-100 me-4">
            <tr>
               <td class="text-end">
                  <img src="{{ env('APP_URL') }}/assets/img/pays/visa.png" alt="paypal" class="img-fluid img-pay">
                  <img src="{{ env('APP_URL') }}/assets/img/pays/mastercard.png" alt="paypal" class="img-fluid img-pay">
               </td>
            </tr>
            <tr><td class="text-end lead"><strong>{{ trans($locale.'.Credit Card or Debit Card') }}</strong></td></tr>
            <tr><td class="text-end">Aceptamos la mayoria de tarjetas.</td></tr>
            <tr><td class="text-end"><strong>{{trans($locale.'.Total Price')}}: {{ Illuminate\Support\Number::currency($total_n, in:$coin, locale:$locale) }}</strong></td></tr>
         </table>
      </button>
   </h2>
   <div id="flush-collapse{{$type_payment['id']}}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
         <div class="accordion-body">
            <input type="hidden" id="payment_id" name="type_payment_id" value="{{$type_payment['id']}}">
            <input type="hidden" id="amount" value="{{$total_n}}">
            <input type="hidden" id="coin" value="{{$coin}}">
            <input type="hidden" id="order" value="UN-001">
            <input type="hidden" id="locale" value="{{$locale}}">

            <form id="formTPVirtualBBVA" action="" method="POST">
               <input type="hidden" name="Ds_SignatureVersion"/>
               <input type="hidden" name="Ds_MerchantParameters"/>
               <input type="hidden" name="Ds_Signature"/>

               <button id="pay_tpv_bbva" type="button" class="btn btn-secondary btn-md rounded w-100">
                  {{ trans($locale.'.Pay') }} <i class='fas fa-money-bill-wave'></i>
               </button>
            </form>
         </div>
      </div>
   </div>
</div>
