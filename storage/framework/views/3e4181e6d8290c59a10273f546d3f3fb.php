<section class="featured-products pb-20 position-relative overflow-hidden z-1 trending-products-area">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-xl-6">
            <div class="section-title text-center mb-4">
               <h3 class="mb-2"><?php echo e(trans($locale.'.Featured Brand Products')); ?></h3>
            </div>
         </div>
      </div>
      <div class="rl-featured-products-slider swiper">
         <div class="swiper-wrapper">
            <?php $__currentLoopData = $config_featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php echo $__env->make('components.product-slider-home', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
         <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
         <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
      </div>
   </div>
</section><?php /**PATH E:\londo_repos\mundoverde\resources\views/home/featuredProducts.blade.php ENDPATH**/ ?>