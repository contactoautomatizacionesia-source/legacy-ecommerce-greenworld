<div class="shop-grid">
   @if (count($products) > 0)
      <div class="row g-4 justify-content-start">
         @foreach ($products as $row)
            @include('components.product-list-selection')
         @endforeach
      </div>
   @else
      <div class="row g-4 justify-content-center">
         <h3><small class="text-muted">{{trans($locale.'.Records not found') }} ...</small></h3>
      </div>
   @endif
</div>