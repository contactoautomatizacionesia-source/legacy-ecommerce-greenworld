<div class="modal fade" id="galery-modal">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header border-bottom-0">
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>         
         <div class="modal-body py-0">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-md-8 text-center">
                     @if(isset($dataProduct->images) && !empty($dataProduct->images))
                        @php
                           $prod_images = explode(",", $dataProduct->images);
                        @endphp
                        @foreach ($prod_images as $img)
                           <figure class="figure image-container">
                              <img id="box_main" src="{{$crm.$img}}" class="img-fluid img-cover fullImage" style="max-height: 450px;">
                              <figcaption class="figure-caption">
                                 <span id="variation_name" class="text-primary text-bold">{{ $dataProduct->name }}</span>
                                 @if ($item->brand_publish)
                                    <br>
                                    <span class="text-primary text-bold">{{ $item->brand_name }}</span>
                                 @endif
                              </figcaption>
                           </figure>
                           @break
                        @endforeach
                        <style>
                           .image-container img {
                              transition: transform 0.3s ease-in-out;
                           }
                           .image-container img:hover {
                              transform: scale(2);
                           }                 
                        </style>
                     @else
                        @if( $dataProduct->product_type==='variable' )
                           @foreach ($dataProducts as $item)
                              @if(isset($item->variations_images) && !empty($item->variations_images))
                                 @php
                                    $prod_images_var = explode(",", $item->variations_images);
                                 @endphp
                                 @foreach ($prod_images_var as $imgvar)
                                    <figure class="figure">
                                       <img id="box_main" src="{{$crm.$imgvar}}" class="img-fluid img-cover" style="max-height: 450px;">
                                       <figcaption class="figure-caption">
                                          <span id="variation_name" class="text-primary text-bold">
                                             {{ $dataProduct->variations_name }}
                                          </span>
                                          @if ($item->brand_publish)
                                             <span class="text-primary text-bold">{{ $item->brand_name }}</span>
                                          @endif
                                       </figcaption>
                                    </figure>
                                    @break
                                 @endforeach
                              @endif
                           @endforeach
                        @endif
                     @endif
                  </div>
                  <div class="col-md-4 ms-auto">
                     @if(isset($dataProduct))
                        <h6 class="text-primary">{{ $dataProduct->name }}</h6>
                        <p>{!! $dataProduct->short_description !!}</p>
                     @endif
                     <div class="row">
                        @if(isset($dataProduct->images) && !empty($dataProduct->images))
                           @php
                              $prod_images = explode(",", $dataProduct->images);
                           @endphp
                           @foreach ($prod_images as $img)
                              <div class="col-md-3 mb-1">
                                 <img src="{{$crm.$img}}" onclick="galery_image('{{$crm.$img}}', '{{$dataProduct->name}}')" class="img-fluid border border-3 border-gray" style="width: 53px; height: 53px;">
                              </div>
                           @endforeach
                        @endif
                        @if( $dataProduct->product_type==='variable' )
                           @foreach ($dataProducts as $item)
                              @if(isset($item->variations_images) && !empty($item->variations_images))
                                 @php
                                    $prod_images_var = explode(",", $item->variations_images);
                                 @endphp
                                 @foreach ($prod_images_var as $imgvar)
                                    <div class="col-md-3 mb-1">
                                       <img src="{{$crm.$imgvar}}" onclick="galery_image('{{$crm.$imgvar}}', '{{$item->variations_name}}')" class="img-fluid border border-3 border-gray" style="width: 53px; height: 53px;">
                                    </div>
                                 @endforeach
                              @endif
                           @endforeach
                        @endif
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
