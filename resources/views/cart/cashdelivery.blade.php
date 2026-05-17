@php
   $total_n = (isset($cart->subtotal) ? $cart->subtotal:0) - (isset($cart->descuentos) ? $cart->descuentos:0) + (isset($cart->gastosenvio) ? $cart->gastosenvio:0);
   $options = json_decode($type_payment['options']);

   $comission_cost = 0;
   if (isset($options->cashondelivery_comission_minimun) && $options->cashondelivery_comission_minimun != "" && $options->cashondelivery_comission_minimun != "0")
   {
       $comission_cost = floatval($options->cashondelivery_comission_minimun);
         $total_n = $total_n + $comission_cost;
    }

@endphp
<div class="accordion-item mt-0">
   <h2 class="accordion-header">
      <button onclick="select_payment(4)" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{$type_payment['id']}}" aria-expanded="false" aria-controls="flush-collapse{{$type_payment['id']}}">
         <table class="w-100 me-4">
            <tr><td class="text-end lead"><strong>{{ trans($locale.'.cash on delivery') }}</strong></td></tr>
            <tr class="{{$comission_cost==0 ? 'd-none':''}}"><td class="text-end">{{trans($locale.'.Management costs')}}: {{ Illuminate\Support\Number::currency($comission_cost, in:$coin, locale:$locale) }}</td></tr>
            <tr><td class="text-end"><strong>{{trans($locale.'.Total Price')}}: {{ Illuminate\Support\Number::currency($total_n, in:$coin, locale:$locale) }}</strong></td></tr>
         </table>
      </button>
   </h2>
   <div id="flush-collapse{{$type_payment['id']}}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-center">
         <input type="hidden" name="cashdelivery_comission" value="{{$comission_cost}}">
         <input type="hidden" name="type_payment_id" value="{{ $type_payment['id'] }}">

         <button onclick="cart_proccess()" id="cart_proccess" type="button" class="btn btn-secondary btn-md rounded mt-3 w-50 mb-3">
            {{trans($locale.'.Make payment and complete purchase')}}
         </button>
      </div>
   </div>
</div>
