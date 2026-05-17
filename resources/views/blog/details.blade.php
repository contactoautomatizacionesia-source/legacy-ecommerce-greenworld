@extends('blog.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="blog-details">
            <div class="container-fluid">
               <div class="row g-4">

                  <div class="col-xl-8">
                     <div class="blog-details-content bg-white rounded-2 py-6 px-5">
                        <div class="thumbnail rounded-2 overflow-hidden">
                           @if( isset($article->image) && $article->image!==null )
                              <img src="{{$crm}}/blogs/{{$article->image}}" alt="{{ $article->name }}" class="img-fluid">
                           @else
                              <img src="/assets/img/blog/blog-thumb-lg-1.jpg" alt="blog thumb" class="img-fluid">
                           @endif
                        </div>
                        <div class="blog-meta d-flex align-items-center gap-3 flex-wrap mt-5">
                           <span class="fs-xs fw-medium"><i class="fa-solid fa-tags me-2"></i>{{$article->categories_name ?? ''}}</span>
                           {{-- <span class="fs-xs fw-medium"><i class="fa-regular fa-clock me-2"></i>{{date_format(date_create($article->created_at),"M d, Y")}}</span> --}}
                           {{-- <span class="fs-xs fw-medium"><i class="fa-regular fa-comments me-2"></i>{{date_format(date_create($article->updated_at),"M d, Y")}}</span> --}}
                        </div>
                        <span class="hr-line w-100 position-relative d-block my-4"></span>
                        <h1>{{ $article->name ?? '' }}</h1>
                        <p>{!! $article->description ?? '' !!}</p>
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
