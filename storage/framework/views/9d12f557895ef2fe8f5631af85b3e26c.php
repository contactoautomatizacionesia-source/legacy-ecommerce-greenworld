<section class="featured-products pb-20 position-relative overflow-hidden z-1">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-xl-5 col-md-8">
            <div class="section-title text-center">
               <h2 class="mb-3"><?php echo e(trans($locale.'.Featured Brand')); ?></h2>
               <p class="mb-0"><?php echo e(trans($locale.'.Featured Brand Text')); ?></p>
            </div>
         </div>
      </div>
      <div class="rl-selections-slider swiper mt-8">
         <div class="swiper-wrapper">
            <?php $__currentLoopData = $featured_brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <div class="vertical-product-card position-relative swiper-slide bg-white shadow rounded p-1" style="border: solid 3px!important; ">
                  <div class="banner-box overflow-hidden position-relative p-3 mb-1">
                     <h1 class="display-1 text-center">
                        <span class="gshop-subtitle text-dark mb-1 d-inline-block" >
                           <?php echo $row->name; ?>

                        </span>
                     </h1>
                     
                  </div>
               </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
         <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
         <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
      </div>
   </div>
</section>
<?php /**PATH E:\londo_repos\mundoverde\resources\views/home/brands.blade.php ENDPATH**/ ?>