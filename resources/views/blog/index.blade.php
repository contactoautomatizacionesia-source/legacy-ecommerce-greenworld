@extends('blog.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="blog-listing-section mt-2">
            <div class="container-fluid">

               <div class="row g-4 mb-9">
                  <div class="col-xl-12">
                     <div class="blog-listing">
                        <article class="blog-card rounded-2 overflow-hidden bg-white">
                           @if (isset($blog_config->show_image))
                              @if ($blog_config->show_image == 1)
                                 <div class="thumbnail overflow-hidden mb-9">
                                    <img src="{{$crm}}/{{ isset($blog_config->image->image) ? $blog_config->image->image : 'null' }}" alt="{{ $blog_config->title }}" class="img-fluid rounded-top w-100 img-cover" style="max-height: 350px;">
                                 </div>
                              @endif
                           @endif
                           <div class="blog-card-content p-0 mt-4 text-center px-6">
                              <h3 class="mb-0 text-primary mb-9">
                                 {!! isset($blog_config->title) ? $blog_config->title : 'Titulo del blog' !!}
                              </h3>
                              <p id="description_b" class="description_b" class="mb-0 mb-5 px-6">
                                 {!! isset($blog_config->description) ? $blog_config->description : 'Descripción del blog' !!}
                              </p>
                              @if (isset($blog_config->slogan))
                                 <p id="description_b" class="description_b" class="mb-0 mb-5 px-6">
                                    {!! isset($blog_config->slogan) ? $blog_config->slogan : 'Descripción del blog' !!}
                                 </p>
                              @endif
                           </div>
                        </article>
                     </div>
                  </div>
               </div>

               <div class="row g-4 justify-content-center">
                  <div class="widget-title mb-3 text-center">
                     <h5 class="mb-0">{{trans($locale.'.Latest articles')}}</h5>
                  </div>
               </div>

               <div class="row g-4 justify-content-center">
                  @foreach ($articles->data as $key => $row)
                     <div class="col-xl-3 col-md-4">
                        <article class="blog-card rounded-2 overflow-hidden bg-white">
                           <div class="thumbnail overflow-hidden">
                              <a href="{{ route('blog.details', ["blog_id" => $row->slug]) }}">
                                 <img src="{{ isset($row->image) ? $crm.'/blogs/'.$row->image : '' }}" alt="{{ $row->name }}" class="img-fluid img-contain">
                              </a>
                           </div>
                           <div class="blog-card-content">
                              <span class="gshop-subtitle fs-xxs mb-1 d-inline-block text-secondary">
                                 {{ $row->categories_name }}
                              </span>
                              <a href="{{ route('blog.details', ["blog_id" => $row->slug]) }}" class="mb-3">
                                 <h4 class="mb-3" style="height: 85px !important;">{{ $row->name }}</h4>
                              </a>
                              <p class="mb-3" style="height: 96px;">{!! $row->short_description ?? 'Descripción corta' !!}</p>
                              <a href="{{ route('blog.details', ["blog_id" => $row->slug]) }}" class="btn btn-primary-light btn-md">
                                 {{ trans($locale.'.Read more') }}
                                 <span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                              </a>
                           </div>
                        </article>
                     </div>
                  @endforeach
               </div>

               <div class="row g-4">
                  <div class="col-12 d-flex justify-content-center">
                     <nav class="text-center">
                        <ul class="pagination mt-6 mb-6">
                           @foreach( $articles->links as $link )
                              <li class="page-item {{ (is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '')) }}">
                                 @php
                                    $url = null;
                                    if (isset($link->url)) $url = env('APP_URL') . "/blog?" . explode("?", $link->url)[1];
                                 @endphp
                                 <a class="page-link btn-sm text-sm" href="{{ $url }}">{!! $link->label !!}</a>
                              </li>
                           @endforeach
                        </ul>
                     </nav>
                  </div>
               </div>

            </div>
         </section>

      </div>
   </div>
</div>
@endsection
