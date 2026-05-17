@extends('blog.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="blog-listing-section">
            <div class="container-fluid">
               <div class="row g-4">

                  <div class="col-xl-8">
                     <div class="blog-listing">
                        @foreach ($articles->data as $row)
                           @include('blog.article')
                        @endforeach
                        <nav aria-label="...">
                           <ul class="pagination mt-10 mb-10">
                              @foreach( $articles->links as $link )
                                 <li class="page-item {{ ( is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '') ) }}">
                                    <a class="page-link btn-sm text-sm" href="{{ $link->url }}">{!! $link->label !!}</a>
                                 </li>
                              @endforeach
                           </ul>
                        </nav>
                     </div>
                  </div>

                  <div class="col-xl-4">
                     <div class="gshop-sidebar">
                        <div class="sidebar-widget search-widget bg-white pt-5 pb-4 px-4 border-top">
                           <div class="widget-title d-flex mb-3">
                              <h6 class="mb-0 flex-shrink-0">{{trans($locale.'.Recent Post')}}</h6>
                              <span class="hr-line w-100 position-relative d-block align-self-end ms-1"></span>
                           </div>
                           <ul class="sidebar-posts">
                              @foreach ($articles_recent as $row)
                                 @include('blog.post')
                              @endforeach
                           </ul>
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
