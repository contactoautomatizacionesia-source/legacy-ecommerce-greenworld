<header class="gheader position-relative z-2 header-sticky">
   <div class="ghead-topbar bg-primary d-none d-lg-block">
      <div class="container-fluid">
         <div class="row align-items-center">
            <div class="col-xxl-3 col-xl-2">
               <div class="topbar-info d-none d-xl-block">
                  <p class="text-white fs-sm fw-medium mb-0">{{ trans($locale.'.Blog') }} {{ $options['company_name'] }}</p>
               </div>
            </div>
            <div class="col-xxl-6 col-xl-4">
               <form class="search-form d-flex align-items-center" method="GET" action="{{ route('blog.index') }}">
                  <input type="hidden" name="category" value="*">
                  <input type="text" name="criteria" placeholder="{{ trans($locale.'.search') }}..." class="form-control form-control-sm input">
                  <button type="submit" class="submit-icon-btn-secondary">
                     <i class="fa-solid fa-magnifying-glass"></i>
                  </button>
               </form>
            </div>
            <div class="col-xxl-3 col-xl-9">
               <ul class="d-flex align-items-center justify-content-center justify-content-xl-end topbar-info-right menu-categories">
                  <li class="nav-item dropdown tt-language-dropdown">
                     <a href="javascript:void()" class="dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                        @foreach ($languages as $row)
                           @if ($row['code'] === $locale)
                              <img src="{{ env('APP_URL') }}/assets/img/flags/{{ $row['code'] }}.svg" alt="country" class="img-fluid me-1">
                              {{ $row['name'] }}
                           @endif
                        @endforeach
                     </a>
                     <ul class="dropdown-menu dropdown-menu-end menu-categories" data-popper-placement="bottom-end">
                        @foreach ($languages as $row)
                           <li>
                              <a class="dropdown-item" href="{{ route('country', ['code'=>$row['code']]) }}">
                                 <img src="{{ env('APP_URL') }}/assets/img/flags/{{ $row['code'] }}.svg" alt="country" class="img-fluid me-1">
                                 {{ $row['name'] }}
                              </a>
                           </li>
                        @endforeach
                     </ul>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>

   <div class="container-fluid">
      <div class="gshop-navbar bg-white rounded ps-lg-5 position-relative">
         <div class="row align-items-center">
            <div class="col-xxl-2 col-xl-3 col-md-3 col-5">
               <a href="/" class="logo">
                  <img src="{{ env('APP_URL') }}/assets/img/logo.png" alt="logo" class="img-fluid">
               </a>
            </div>
            <div class="col-xxl-10 col-xl-9 col-md-9 col-7">
               <div class="gshop-navbar-right d-flex align-items-center justify-content-end position-relative">
                  <a href="/" target="_blank" class="category-dropdown-btn fw-bold d-none d-sm-inline-block">
                     {{ trans($locale.'.Store') }}
                  </a>
                  <div class="category-dropdown position-relative d-none d-md-inline-block"></div>
                  <nav class="gshop-navmenu ms-3 d-none d-xl-block ms-6">
                     <ul class="d-flex align-itmes-center menu-categories">
                        @foreach ($blogs_categories as $category)
                           <li class="has-submenu">
                              <a href="blog?category={{ urlencode($category->name ?? '')  }}">
                                 {{ $category->name ?? ''}}
                              </a>
                           </li>
                        @endforeach
                     </ul>
                  </nav>
                  <button class="gshop-offcanvas-btn offcanvas-toggle ms-3">
                     <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5892 0C1.66061 0 0.0917969 1.56893 0.0917969 3.4974C0.0917969 5.42588 1.65997 6.9947 3.5892 6.9947C5.51844 6.9947 7.08661 5.42588 7.08661 3.4974C7.08661 1.56893 5.51768 0 3.5892 0Z" fill="white" />
                        <path d="M14.909 0C12.9805 0 11.4116 1.56893 11.4116 3.4974C11.4116 5.42588 12.9805 6.9947 14.909 6.9947C16.8376 6.9947 18.4068 5.42588 18.4068 3.4974C18.4068 1.56893 16.8383 0 14.909 0Z" fill="white" />
                        <path d="M26.411 6.99481C28.3391 6.99481 29.9084 5.42599 29.9084 3.49751C29.9084 1.56903 28.3404 0 26.411 0C24.4815 0 22.9136 1.56893 22.9136 3.4974C22.9136 5.42588 24.4827 6.99481 26.411 6.99481Z" fill="white" />
                        <path d="M3.49805 18.2016C5.42653 18.2016 6.99578 16.6331 6.99578 14.7043C6.99578 12.7754 5.42653 11.2066 3.49805 11.2066C1.56958 11.2066 0 12.7755 0 14.7043C0 16.6331 1.56958 18.2016 3.49805 18.2016Z" fill="white" />
                        <path d="M14.8172 18.2016C16.7454 18.2016 18.3146 16.6331 18.3146 14.7043C18.3146 12.7754 16.7467 11.2066 14.8172 11.2066C12.8881 11.2066 11.3198 12.7754 11.3198 14.7043C11.3198 16.6331 12.8888 18.2016 14.8172 18.2016Z" fill="white" />
                        <path d="M26.3205 18.2016C28.2494 18.2016 29.8179 16.6331 29.8179 14.7043C29.8179 12.7754 28.2494 11.2066 26.3205 11.2066C24.3916 11.2066 22.8218 12.7754 22.8218 14.7043C22.8218 16.6331 24.391 18.2016 26.3205 18.2016Z" fill="white" />
                        <path d="M3.57813 22.3786C1.64965 22.3786 0.0800781 23.9471 0.0800781 25.876C0.0800781 27.8041 1.64965 29.3733 3.57813 29.3733C5.50661 29.3733 7.07543 27.8049 7.07543 25.876C7.07543 23.9471 5.50661 22.3786 3.57813 22.3786Z" fill="white" />
                        <path d="M14.898 22.3786C12.9694 22.3786 11.3999 23.9471 11.3999 25.876C11.3999 27.8041 12.9688 29.3733 14.898 29.3733C16.8261 29.3733 18.3953 27.8049 18.3953 25.876C18.3953 23.9471 16.8261 22.3786 14.898 22.3786Z" fill="white" />
                        <path d="M26.4002 22.3786C24.4721 22.3786 22.9028 23.9471 22.9028 25.876C22.9028 27.8041 24.4721 29.3733 26.4002 29.3733C28.3291 29.3733 29.8976 27.8049 29.8976 25.876C29.8976 23.9471 28.3284 22.3786 26.4002 22.3786Z" fill="white" />
                     </svg>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</header>

<div class="offcanvas_menu position-fixed">
   <div class="tt-short-info d-none d-md-none d-lg-none d-xl-block">
      <button class="offcanvas-close"><i class="fa-solid fa-xmark"></i></button>
      <a href="/" class="logo-wrapper d-inline-block mb-9">
         <img src="{{env('APP_URL')}}/assets/img/logo.png" alt="logo" />
      </a>
      <div class="contact-info mt-3">
         <h5 class="mb-3">{{ trans($locale.'.Contact Info') }}</h5>
         <address class="mb-5">
            <i class='fas fa-map-marker-alt'></i>
            {{ $options['address'] ?? '' }} - ({{ $options['postal_code'] ?? '' }}), {{ $options['city_name'] ?? '' }}, {{ $options['province_name'] ?? '' }}, {{ $options['country_name'] ?? '' }} <br />
            <a class="mt-3 mb-3" href="tel:{{ $options['telephone'] ?? '' }}">
               <i class='fas fa-phone me-2'></i>
               {{ $options['telephone'] ?? '' }}
            </a>
            <br>
            <a class="mt-3 mb-3" href="tel:{{ $options['whatsapp'] ?? '' }}">
               <i class='fab fa-whatsapp-square me-2'></i>
               {{ $options['whatsapp'] ?? '' }}
            </a>
            <br>
            <a class="mt-3 mb-3" href="mailto:{{ $options['email'] ?? '' }}">
               <i class='fas fa-envelope-open me-2'></i>
               {{ $options['email'] ?? '' }}
            </a>
         </address>
         <div class="social-contact">
            <a href="javascript:void()"><i class="fab fa-facebook-f"></i></a>
            <a href="javascript:void()"><i class="fab fa-instagram"></i></a>
         </div>
      </div>
   </div>
   <div class="mobile-menu d-md-block d-lg-block d-xl-none">
      <button class="offcanvas-close"><i class="fa-solid fa-xmark"></i></button>
      <a href="/" class="d-inline-block mb-5"><img src="{{ env('APP_URL') }}/assets/img/logo.png" alt="logo" /></a>
      <nav class="mobile-menu-wrapper mt-4">
         <ul class="menu-categories">
            @foreach ($blogs_categories as $row)
               <li class="has-submenu">
                  <a href="{{ env('APP_URL') }}/comprar/{{ $row->name ?? '' }}" class="d-flex align-items-center">
                     <span>{{ $row->name ?? '' }}</span>
                  </a>
               </li>
            @endforeach
         </ul>
      </nav>
      <div class="contact-info mt-8">
         <h5 class="mb-3">Contact Info</h5>
         <address>
            {{ $options['address'] ?? '' }} - ({{ $options['postal_code'] ?? '' }}), {{ $options['city_name'] ?? '' }}, {{ $options['province_name'] ?? '' }}, {{ $options['country_name'] ?? '' }} <br />
            <a href="tel:{{ $options['telephone'] ?? '' }}">{{ $options['telephone'] ?? '' }}</a> <br />
            <a href="mailto:{{ $options['email'] ?? '' }}">{{ $options['email'] ?? '' }}</a>
         </address>
         <div class="social-contact">
            <a href="javascript:void()"><i class="fab fa-facebook-f"></i></a>
            <a href="javascript:void()"><i class="fab fa-twitter"></i></a>
            <a href="javascript:void()"><i class="fab fa-instagram"></i></a>
            <a href="javascript:void()"><i class="fab fa-linkedin-in"></i></a>
         </div>
      </div>
   </div>
</div>
