@php
   $total_n = (isset($cart->subtotal) ? $cart->subtotal:0) - (isset($cart->descuentos) ? $cart->descuentos:0) + (isset($cart->gastosenvio) ? $cart->gastosenvio:0);
@endphp
<div class="accordion-item mt-0">
   <h2 class="accordion-header">
      <button onclick="select_payment(6)" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{$type_payment['id']}}" aria-expanded="false" aria-controls="flush-collapse{{$type_payment['id']}}">
         <table class="w-100 me-4">
            <tr>
               <td class="text-end">
                  <img src="{{ env('APP_URL') }}/assets/img/pays/bizum.png" alt="bizum" class="img-cover" style="height: 50px; width: 100px;">
               </td>
            </tr>
            <tr><td class="text-end lead"><strong>Bizum</strong></td></tr>
            <tr><td class="text-end">{{trans($locale.'.Management costs')}}: {{ Illuminate\Support\Number::currency($cart->managementcosts, in:$coin, locale:$locale) }}</td></tr>
            <tr><td class="text-end"><strong>{{trans($locale.'.Total Price')}}: {{ Illuminate\Support\Number::currency($total_n, in:$coin, locale:$locale) }}</strong></td></tr>
         </table>
      </button>
   </h2>
   <div id="flush-collapse{{$type_payment['id']}}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-center">
         <input type="hidden" name="type_payment_id" value="{{ $type_payment['id'] }}">

         <button onclick="cart_proccess()" id="cart_proccess" class="btn btn-secondary btn-md rounded mt-3 w-50 mb-3">
            {{trans($locale.'.Make payment and complete purchase')}}
         </button>
      </div>
   </div>
</div>
