@extends('layouts.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <div class="row g-4 ps-3">
            <div class="col-xl-3 pe-0 pt-0 mb-3" style="padding-top: -0.75rem;">
               @include('shop-grid.sidebar')
            </div>

            <div class="col-xl-9">
               @if ( $sub_categories !== null && count($sub_categories) > 0 )
                  <section class="gshop-category-section pb-3">
                     <div class="container-fluid">
                        <div class="rounded bg-white px-3">
                           <div class="row justify-content-center g-4">
                              @if(count($sub_categories) < 3)
                                 @foreach ($sub_categories as $row)
                                    @if ( json_decode($category_id) !== $row['cat1_id'] )
                                       <div class="col-sm-3">
                                          <div class="vertical-product-card rounded-2 position-relative swiper-slide mb-7">
                                             <div class="horizontal-product-card card-md d-sm-flex align-items-center bg-white rounded-2 gap-3">
                                                <div class="gshop-animated-iconbox-a text-center shadow rounded position-relative overflow-hidden">
                                                   <div class="animated-icon d-inline-flex align-items-center justify-content-center position-relative">
                                                      <img src="{{ $crm }}/categories/{{ $row['cat1_image'] }}" alt="flower" class="img-fluid img-contain">
                                                   </div>
                                                   <a href="{{ env('APP_URL') }}/comprar/{{ $row['cat1_slug'] }}" class="text-dark fs-sm fw-bold d-block text-sm">
                                                      @php
                                                         $translationKey = $locale . '.' . $row['cat1_name'];
                                                         $translated = __($translationKey);
                                                      @endphp

                                                      @if ($translated === $translationKey)
                                                         {{ $row['cat1_name'] }}
                                                      @else
                                                         {{ $translated }}
                                                      @endif
                                                   </a>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    @endif
                                 @endforeach
                              @else
                                 <div class="rl-products-slider swiper mt-3">
                                    <div class="swiper-wrapper">
                                       @foreach ($sub_categories as $row)
                                          @if ( json_decode($category_id) !== $row['cat1_id'] )
                                             <div class="vertical-product-card rounded-2 position-relative swiper-slide mb-7">
                                                <div class="horizontal-product-card card-md d-sm-flex align-items-center bg-white rounded-2 gap-3">
                                                   <div class="gshop-animated-iconbox-a text-center shadow rounded position-relative overflow-hidden">
                                                      <div class="animated-icon d-inline-flex align-items-center justify-content-center position-relative">
                                                         <img src="{{ $crm }}/categories/{{ $row['cat1_image'] }}" alt="flower" class="img-fluid img-contain">
                                                      </div>
                                                      <a href="{{ env('APP_URL') }}/comprar/{{ $row['cat1_slug'] }}" class="text-dark fs-sm fw-bold d-block text-sm">
                                                         @php
                                                            $translationKey = $locale . '.' . $row['cat1_name'];
                                                            $translated = __($translationKey);
                                                         @endphp

                                                         @if ($translated === $translationKey)
                                                            {{ $row['cat1_name'] }}
                                                         @else
                                                            {{ $translated }}
                                                         @endif
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                          @endif
                                       @endforeach
                                    </div>
                                    <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-secondary fw-bold"></div>
                                    <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-secondary fw-bold"></div>
                                 </div>
                              @endif
                           </div>
                        </div>
                     </div>
                  </section>
               @endif

               <section class="gshop-gshop-grid ptb-60">
                  <div class="container-fluid">
                     @if (isset($shopGridProducts))
                        @if ($level_cat===1 || $level_cat===0)
                           <div class="row g-4 justify-content-center mb-3 px-3">
                              <div class="col-xl-12 text-center text-muted bg-white rounded pt-3">
                                 @if ( $category_name === "*")
                                    <h4 class="px-2 mb-3 text-success text-center">{{ trans($locale.'.Product List') }}</h4>
                                 @else
                                    <h3 class="px-2 mb-3 text-muted">
                                       @php
                                          $translationKey = $locale . '.' . $category_name;
                                          $translated = __($translationKey);
                                       @endphp

                                       @if ($translated === $translationKey)
                                          {{ $category_name }}
                                       @else
                                          {{ $translated }}
                                       @endif
                                    </h3>
                                 @endif
                                 @if ( $category_description !== null && $category_description !== "" )
                                    <p id="category_description" class="text-justify">
                                       @php
                                          $translationKey = $locale . '.' . $category_description;
                                          $translated = __($translationKey);
                                       @endphp

                                       @if ($translated === $translationKey)
                                          {!! $category_description !!}
                                       @else
                                          {!! $translated !!}
                                       @endif
                                    </p>
                                 @endif
                              </div>
                           </div>
                        @else
                           @if ($shopGridProducts->total > 0)
                              <div class="row g-4 justify-content-center mb-3 px-3">
                                 <div class="col-xl-12 text-center text-muted bg-white rounded pt-3">
                                    @if ( $category_name === "*")
                                       <h4 class="px-2 mb-3 text-success text-center">{{ trans($locale.'.Product List') }}</h4>
                                    @else
                                       <h3 class="px-2 mb-3 text-muted">
                                          @php
                                             $translationKey = $locale . '.' . $category_name;
                                             $translated = __($translationKey);
                                          @endphp

                                          @if ($translated === $translationKey)
                                             {{ $category_name }}
                                          @else
                                             {{ $translated }}
                                          @endif
                                       </h3>
                                    @endif
                                    @if ( $category_description !== null && $category_description !== "" )
                                       <p id="category_description" class="text-justify">
                                          @php
                                             $translationKey = $locale . '.' . $category_description;
                                             $translated = __($translationKey);
                                          @endphp

                                          @if ($translated === $translationKey)
                                             {!! $category_description !!}
                                          @else
                                             {!! $translated !!}
                                          @endif
                                       </p>
                                    @endif
                                 </div>
                              </div>
                           @endif
                        @endif
                     @endif

                     @include('shop-grid.list')

                     @if (isset($shopGridProducts))
                        @if ($level_cat===1 || $level_cat===0)
                           @if ($category_body !== null && $category_body !== "")
                              <div class="row g-4 justify-content-center px-3">
                                 <div class="col-xl-12 text-center text-muted bg-white rounded-mb mb-6">
                                    @php
                                       // Usar una clave específica basada en el ID o nombre de la categoría
                                       $categoryKey = 'category_body_' . $category_id; // o $category_name, $category_slug
                                       $translationKey = $locale . '.' . $categoryKey;
                                       $translated = __($translationKey);
                                    @endphp

                                    @if ($translated === $translationKey)
                                       {!! $category_body !!}
                                    @else
                                       {!! $translated !!}
                                    @endif
                                 </div>
                              </div>
                           @endif
                        @else
                           @if ($shopGridProducts->total > 0)
                              @if ($category_body !== null && $category_body !== "")
                                 <div class="row g-4 justify-content-center px-3">
                                    <div class="col-xl-12 text-center text-muted bg-white rounded-mb mb-6">
                                       @php
                                          // Usar una clave específica basada en el ID o nombre de la categoría
                                          $categoryKey = 'category_body_' . $category_id; // o $category_name, $category_slug
                                          $translationKey = $locale . '.' . $categoryKey;
                                          $translated = __($translationKey);
                                       @endphp

                                       @if ($translated === $translationKey)
                                          {!! $category_body !!}
                                       @else
                                          {!! $translated !!}
                                       @endif
                                    </div>
                                 </div>
                              @endif
                           @endif
                        @endif
                     @endif

                  </div>
               </section>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   $('.collapse').collapse();
</script>
@endsection