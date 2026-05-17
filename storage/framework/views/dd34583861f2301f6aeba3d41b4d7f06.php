
<div class="d-md-none mb-3 text-center px-3">
   <button class="btn btn-outline-success w-100 rounded-3 shadow-sm" 
           type="button" 
           data-bs-toggle="offcanvas" 
           data-bs-target="#mobileSidebar" 
           aria-controls="mobileSidebar">
      <i class="bi bi-filter"></i> <?php echo e(trans($locale . '.categories')); ?>

   </button>
</div>



<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileSidebarLabel"><?php echo e(trans($locale . '.categories')); ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body p-0">
      
      <?php echo $__env->make('shop-grid.sidebar-content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
   </div>
</div>


<div class="gshop-sidebar overflow-hidden bg-white rounded shadow fs-xs d-none d-md-block">
   <?php echo $__env->make('shop-grid.sidebar-content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php /**PATH E:\londo_repos\mundoverde\resources\views/shop-grid/sidebar.blade.php ENDPATH**/ ?>