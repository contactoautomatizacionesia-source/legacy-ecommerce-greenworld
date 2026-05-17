<div class="shop-grid">
   <?php if($level_cat === 3): ?>
      <?php if( $shopGridProducts !== null && $shopGridProducts->total > 0 ): ?>
         <div class="row g-4 justify-content-start">
            <?php $__currentLoopData = $shopGridProducts->data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php echo $__env->make('components.product-list-shop-grid', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
         <nav class="d-flex">
            <ul class="pagination mt-10 mb-10">
               <?php $__currentLoopData = $shopGridProducts->links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li class="page-item <?php echo e(( is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '') )); ?>">
                     <a class="page-link btn-sm text-sm" href="<?php echo e(!is_null($link->url) ? route('shop_grid.index', [ 'category_id' => str($category_slug .'?'. explode('?', $link->url)[1]) ]) : 'javascript:void(0)'); ?>"><?php echo $link->label; ?></a>
                  </li>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <ul class="pagination mt-10 mb-10 ms-auto">
               <li class="page-item page-link rounded">
                  <?php echo e(trans($locale.'.total')); ?>: <span class="me-3"></span> 
                  <?php echo e($shopGridProducts->total); ?> <span class="me-3"></span> 
                  <?php echo e(trans($locale.'.Products')); ?>.
               </li>
            </ul>
         </nav>
      <?php else: ?>
         <div class="row g-4 justify-content-center">
            <h6>
               <strong><?php echo trans($locale.'.Records not found 1'); ?>.</strong>
               <br><br>
               <small class="text-muted mb-6"><?php echo trans($locale.'.Records not found 2'); ?></small>
               <br><br>
               <strong><?php echo trans($locale.'.Records not found 3'); ?></strong>
            </h6>
         </div>
      <?php endif; ?>
   <?php elseif($level_cat === 2): ?>
      <?php if( $shopGridProducts !== null && $shopGridProducts->total > 0 ): ?>
         <div class="row g-4 justify-content-start">
            <?php $__currentLoopData = $shopGridProducts->data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php echo $__env->make('components.product-list-shop-grid-2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
         <nav class="d-flex">
            <ul class="pagination mt-10 mb-10">
               <?php $__currentLoopData = $shopGridProducts->links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li class="page-item <?php echo e(( is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '') )); ?>">
                     <a class="page-link btn-sm text-sm" href="<?php echo e(!is_null($link->url) ? route('shop_grid.index', [ 'category_id' => str($category_slug .'?'. explode('?', $link->url)[1]) ]) : 'javascript:void(0)'); ?>"><?php echo $link->label; ?></a>
                  </li>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <ul class="pagination mt-10 mb-10 ms-auto">
               <li class="page-item page-link rounded">
                  <?php echo e(trans($locale.'.total')); ?>: <span class="me-3"></span> 
                  <?php echo e($shopGridProducts->total); ?> <span class="me-3"></span> 
                  <?php echo e(trans($locale.'.Products')); ?>.
               </li>
            </ul>
         </nav>
      <?php else: ?>
         <div class="row g-4 justify-content-center">
            <h6>
               <strong><?php echo trans($locale.'.Records not found 1'); ?>.</strong>
               <br><br>
               <small class="text-muted mb-6"><?php echo trans($locale.'.Records not found 2'); ?></small>
               <br><br>
               <strong><?php echo trans($locale.'.Records not found 3'); ?></strong>
            </h6>
         </div>
      <?php endif; ?>
   <?php else: ?>
      <?php if( $categoriesGroup !== null && count($categoriesGroup) > 0 ): ?>
         <?php
            $sinProductos = TRUE;
         ?>
         <?php $__currentLoopData = $categoriesGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
               if ($level_cat === 0) {
                  $cat_id = $ri->cat1_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat1_id) == $cat_id;
                  }) : [];
               }
               if ($level_cat === 1) {
                  $cat_id = $ri->cat2_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat2_id) == $cat_id;
                  }) : [];
               }
               if ($level_cat === 2) {
                  $cat_id = $ri->cat_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat_id) == $cat_id;
                  }) : [];
               }
            ?>
            <?php if( $products !== null && count($products) > 0 ): ?>
               <?php
                  $sinProductos = FALSE;
               ?>
               <div class="row g-4 justify-content-start">
                  <div class="d-flex">
                     <?php if($level_cat === 0): ?>
                        <h5 class="text-success">
                           <a href="<?php echo e(route('shop_grid.index', [ 'category_id' => $ri->cat1_slug ])); ?>">
                              <!-- TRADUCCIÓN PARA CAT1_NAME -->
                              <?php
                                 $translationKey = $locale . '.' . $ri->cat1_name;
                                 $translated = __($translationKey);
                              ?>

                              <?php if($translated === $translationKey): ?>
                                 <?php echo e($ri->cat1_name); ?>

                              <?php else: ?>
                                 <?php echo e($translated); ?>

                              <?php endif; ?>
                              <!-- FIN TRADUCCIÓN -->
                           </a>
                        </h5>
                        <a href="<?php echo e(route('shop_grid.index', [ 'category_id' => $ri->cat1_slug ])); ?>" class="btn btn-primary-light btn-sm ms-auto fs-5 py-0 d-none d-sm-block">
                           <?php echo e(trans($locale.'.explore more')); ?> 
                           <!-- TRADUCCIÓN PARA CAT1_NAME EN EL BOTÓN -->
                           <?php
                              $translationKey = $locale . '.' . $ri->cat1_name;
                              $translated = __($translationKey);
                           ?>

                           <?php if($translated === $translationKey): ?>
                              <?php echo e($ri->cat1_name); ?>

                           <?php else: ?>
                              <?php echo e($translated); ?>

                           <?php endif; ?>
                           <!-- FIN TRADUCCIÓN -->
                           <span class="ms-2 "><i class="fas fa-arrow-right"></i></span>
                        </a>
                     <?php endif; ?>
                     <?php if($level_cat === 1): ?>
                        <h5 class="text-success">
                           <a href="<?php echo e(route('shop_grid.index', [ 'category_id' => $ri->cat2_slug ])); ?>">
                              <!-- TRADUCCIÓN PARA CAT2_NAME -->
                              <?php
                                 $translationKey = $locale . '.' . $ri->cat2_name;
                                 $translated = __($translationKey);
                              ?>

                              <?php if($translated === $translationKey): ?>
                                 <?php echo e($ri->cat2_name); ?>

                              <?php else: ?>
                                 <?php echo e($translated); ?>

                              <?php endif; ?>
                              <!-- FIN TRADUCCIÓN -->
                           </a>
                        </h5>
                        <a href="<?php echo e(route('shop_grid.index', [ 'category_id' => $ri->cat2_slug ])); ?>" class="btn btn-primary-light btn-sm ms-auto fs-5 py-0 d-none d-sm-block">
                           <?php echo e(trans($locale.'.explore more')); ?> 
                           <!-- TRADUCCIÓN PARA CAT2_NAME EN EL BOTÓN -->
                           <?php
                              $translationKey = $locale . '.' . $ri->cat2_name;
                              $translated = __($translationKey);
                           ?>

                           <?php if($translated === $translationKey): ?>
                              <?php echo e($ri->cat2_name); ?>

                           <?php else: ?>
                              <?php echo e($translated); ?>

                           <?php endif; ?>
                           <!-- FIN TRADUCCIÓN -->
                           <span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                        </a>
                     <?php endif; ?>
                  </div>
                  <?php if(count($products) < 3): ?>
                     <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-sm-3">
                           <?php echo $__env->make('components.product-slider', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                     <div class="rl-products-slider swiper mb-10 bg-blue">
                        <div class="swiper-wrapper">
                           <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <?php echo $__env->make('components.product-slider', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-secondary fw-bold"></div>
                        <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-secondary fw-bold"></div>
                     </div>
                  <?php endif; ?>
               </div>
            <?php endif; ?>
         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         <?php if($sinProductos): ?>
            <div class="row g-4 justify-content-center">
               <h6>
                  <strong><?php echo trans($locale.'.Records not found 1'); ?>.</strong>
                  <br><br>
                  <small class="text-muted mb-6"><?php echo trans($locale.'.Records not found 2'); ?></small>
                  <br><br>
                  <strong><?php echo trans($locale.'.Records not found 3'); ?></strong>
               </h6>
            </div>
         <?php endif; ?>
      <?php endif; ?>
   <?php endif; ?>
</div><?php /**PATH E:\londo_repos\mundoverde\resources\views/shop-grid/list.blade.php ENDPATH**/ ?>