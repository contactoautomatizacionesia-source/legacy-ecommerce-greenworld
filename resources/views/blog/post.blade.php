<li class="d-flex align-items-center gap-3">
   <div class="thumbnail rounded-2 overflow-hidden">
      <a href="{{ route('blog.details', ['blog_id'=>$row->slug]) }}">
         @if( $row->image!==null )
            <img src="{{$crm}}/blogs/{{$row->image}}" alt="blog thumb" class="img-fluid">
         @else
            <img src="/assets/img/gallery/gallery-1.jpg" alt="blog thumb" class="img-fluid">
         @endif
      </a>
   </div>
   <div class="posts-content">
      <a href="{{ route('blog.details', ['blog_id'=>$row->slug]) }}" class="fw-bold d-block mt-2 blog-title">
         {!! $row->name !!}
      </a>
   </div>
</li>
