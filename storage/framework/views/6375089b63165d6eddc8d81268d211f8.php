<?php $__env->startSection('content'); ?>
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         <?php echo $__env->make('components.viewHeader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

         <section class="section-404 position-relative overflow-hidden z-1">
            <div class="container">
               <div class="row align-items-center justify-content-center">
                  <div class="col-xl-6">
                     <div class="content-404 text-center">
                        <img src="<?php echo e(env('APP_URL')); ?>/assets/img/shapes/error-500.jpg" width="50%" alt="error 500" class="img-fluid mb-5 d-none d-md-inline-block">
                        <h3 class="fw-bold display-1 mb-0">500</h3>
                        <h2 class="mt-3"><?php echo e(__('Sorry, Internal Server Error')); ?></h2>
                        <p class="mb-6"><?php echo e(__('The page you are looking for might have been removed had its name changed or is temporarily unavailable.')); ?></p>
                        <a href="<?php echo e($error['url']); ?>" class="btn btn-outline-danger btn-sm">
                           <p><?php echo e(__('Back to')); ?></p>
                           <?php echo e($error['title']); ?>

                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\londo_repos\mundoverde\resources\views/500.blade.php ENDPATH**/ ?>