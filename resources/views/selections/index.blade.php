@extends('layouts.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="gshop-gshop-grid ptb-60">
            <div class="container-fluid">
               <div class="row g-4">
                  <div class="col-xl-12">
                     <div class="row g-4 justify-content-center mb-3 px-3">
                        <div class="col-xl-12 text-center text-muted bg-white rounded pt-3">
                           <h3 class="px-2 mb-3 text-muted">{{$title}}</h3>
                           <p id="category_description" class="text-justify">{!! $selection->description !!}</p>
                        </div>
                     </div>
                     @include('selections.list')
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
@endsection