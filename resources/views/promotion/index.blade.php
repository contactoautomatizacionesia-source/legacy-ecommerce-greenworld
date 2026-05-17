@extends('layouts.app')

@section('content')
<div class="container-fluid">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')
         
         <section class="ab-about-section position-relative z-1 overflow-hidden mb-10">
            <div class="container">
               @foreach ($selections as $item)
                  <div class="row g-5 g-xl-4 bg-white rounded shadow py-6 px-6 mx-1 mb-9">
                     <div class="col-xl-12">
                        @include('promotion.list')
                     </div>   
                  </div>
               @endforeach
            </div>
         </section> 

      </div>
   </div>
</div>
@endsection