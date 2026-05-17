<article class="blog-card rounded-2 overflow-hidden bg-white p-5">
   <div class="thumbnail overflow-hidden">
      <a href="{{ route('blog.details', ['blog_id'=>$row->slug]) }}">
         @if( $row->image!==null )
            <img src="{{$crm}}/blogs/{{$row->image}}" alt="{{ $row->name }}" class="img-fluid rounded-top">
         @else
            <img src="/assets/img/blog/blog-thumb-lg-1.jpg" alt="blog thumb" class="img-fluid rounded-top">
         @endif
      </a>
   </div>
   <div class="blog-card-content p-0 mt-4">
      <div class="blog-meta d-flex align-items-center gap-3 mb-2">
         <span class="fs-xs fw-medium">
            <i class="fa-solid fa-tags me-1"></i>{{$row->categories_name}}
         </span>
      </div>
      <a href="{{ route('blog.details', ['blog_id'=>$row->slug]) }}">
         <h3 class="mb-3">{!! $row->name !!}</h3>
      </a>
      <p id="description_b" class="description_b" class="mb-0 mb-5">
         {!! $row->description !!}
      </p>
      <a href="{{ route('blog.details', ['blog_id'=>$row->slug]) }}" class="btn btn-outline-primary btn-md">
         {{trans($locale.'.explore more')}}<span class="ms-2"><i class="fas fa-arrow-right"></i></span>
      </a>
   </div>
</article>
