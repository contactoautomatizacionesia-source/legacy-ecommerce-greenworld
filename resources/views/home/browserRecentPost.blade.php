<section class="blog-section pt-20 pb-20 position-relative overflow-hidden z-1 px-3">
   <div class="container-fluit">
      <div class="row justify-content-center">
         <div class="col-xl-5 col-md-8">
            <div class="section-title text-center">
               <h2 class="mb-3">
                  <a href="{{ route('blog.index') }}">
                     {{ trans($locale.'.Learn more with our blog') }}
                     <i class="fa fa-long-arrow-right"></i>
                  </a>
               </h2>
            </div>
         </div>
      </div>
      <div class="row g-4 justify-content-center mt-3">
         @foreach ($blogs->data as $key => $row)
            @if ($key < 3)
               <div class="col-xl-4 col-md-6">
                  <article class="blog-card rounded-2 overflow-hidden bg-white">
                     <div class="thumbnail overflow-hidden img-home-browser-recent-post">
                        <a href="{{ route('blog.index') }}">
                           <img src="{{ isset($row->image) ? $crm.'/blogs/'.$row->image : '' }}" alt="{{ $row->name }}" class="img-fluid img-contain">
                        </a>
                     </div>
                     <div class="blog-card-content">
                        <a href="{{ route('blog.index') }}">
                           <h4 class="mb-3">{{ $row->name }}</h4>
                        </a>
                        <span class="gshop-subtitle fs-xxs mb-1 text-dark d-inline-block">
                           {{ $row->categories_name }}
                        </span>
                        <h4></h4>
                        <a href="{{ route('blog.details', ["blog_id" => $row->id]) }}" class="btn btn-primary-light btn-md mt-3">
                           {{ trans($locale.'.explore more') }}
                           <span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                        </a>
                     </div>
                  </article>
               </div>
            @endif
         @endforeach
      </div>
   </div>
</section>
