@extends('layouts.app')

@section('content')
<div class="container-fluid">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')
            
         <section class="ab-about-section position-relative z-1 overflow-hidden mb-10">
            <div class="container-fluid">
               <div class="row g-5 g-xl-4 bg-white rounded shadow py-3 mx-1">
                  <div class="col-xl-5">
                     <div class="ab-left">
                        <img src="assets/img/about/recentpost.png" alt="image" class="img-fluid mb-20">
                        <div class="text-end">
                           <div class="ab-quote p-4 text-start">
                              <h4 class="mb-0 fw-normal text-white">
                                 “{{ trans($locale . '.slogan') }}” <br>
                                 <span class="fs-md fw-medium position-relative">Mundoenverde</span></h4>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-7">
                     <div class="ab-about-right">
                        <h2 class="mb-4">{{ trans($locale . '.About us') }}</h2>
                        <p class="mb-8 text-break">{{ trans($locale . '.aboutus-1') }}.</p>
                        <p class="mb-8">{{ trans($locale . '.aboutus-2') }}.</p>
                        <div class="row g-4">
                           <div class="col-md-12">
                              <div class="image-box py-6 px-4 image-box-border">
                                 <div class="icon position-relative mb-5">
                                    <img src="assets/img/about/hand-icon.svg" alt="hand icon" class="img-fluid">
                                 </div>
                                 <p class="mb-0">{{ trans($locale . '.aboutus-3') }}.</p><br>
                                 <p class="mb-0">{{ trans($locale . '.aboutus-4') }}.</p><br>
                                 <p class="mb-0">{{ trans($locale . '.aboutus-5') }}.</p><br>
                                 <p class="mb-0">{{ trans($locale . '.aboutus-6') }}.</p><br>
                                 <p class="mb-0">{{ trans($locale . '.aboutus-7') }}.</p>
                              </div>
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