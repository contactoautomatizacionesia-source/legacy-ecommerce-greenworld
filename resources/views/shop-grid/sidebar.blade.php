{{-- BOTÓN TOGGLE SOLO PARA MOBILE --}}
<div class="d-md-none mb-3 text-center px-3">
   <button class="btn btn-outline-success w-100 rounded-3 shadow-sm" 
           type="button" 
           data-bs-toggle="offcanvas" 
           data-bs-target="#mobileSidebar" 
           aria-controls="mobileSidebar">
      <i class="bi bi-filter"></i> {{ trans($locale . '.categories') }}
   </button>
</div>


{{-- SIDEBAR COMO OFFCANVAS PARA MÓVIL --}}
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileSidebarLabel">{{ trans($locale . '.categories') }}</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body p-0">
      {{-- Reutilizamos el mismo sidebar --}}
      @include('shop-grid.sidebar-content')
   </div>
</div>

{{-- SIDEBAR FIJO PARA ESCRITORIO --}}
<div class="gshop-sidebar overflow-hidden bg-white rounded shadow fs-xs d-none d-md-block">
   @include('shop-grid.sidebar-content')
</div>
