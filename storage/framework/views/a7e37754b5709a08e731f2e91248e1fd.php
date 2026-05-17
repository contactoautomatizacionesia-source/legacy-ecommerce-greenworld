<?php $__env->startSection('content'); ?>
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         <?php echo $__env->make('components.viewHeader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

         <div class="row g-4 ps-3">
            <div class="col-xl-3 pe-0 pt-0 mb-3" style="padding-top: -0.75rem;">
               <?php echo $__env->make('shop-grid.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="col-xl-9">
               <?php if( $sub_categories !== null && count($sub_categories) > 0 ): ?>
                  <section class="gshop-category-section pb-3">
                     <div class="container-fluid">
                        <div class="rounded bg-white px-3">
                           <div class="row justify-content-center g-4">
                              <?php if(count($sub_categories) < 3): ?>
                                 <?php $__currentLoopData = $sub_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if( json_decode($category_id) !== $row['cat1_id'] ): ?>
                                       <div class="col-sm-3">
                                          <div class="vertical-product-card rounded-2 position-relative swiper-slide mb-7">
                                             <div class="horizontal-product-card card-md d-sm-flex align-items-center bg-white rounded-2 gap-3">
                                                <div class="gshop-animated-iconbox-a text-center shadow rounded position-relative overflow-hidden">
                                                   <div class="animated-icon d-inline-flex align-items-center justify-content-center position-relative">
                                                      <img src="<?php echo e($crm); ?>/categories/<?php echo e($row['cat1_image']); ?>" alt="flower" class="img-fluid img-contain">
                                                   </div>
                                                   <a href="<?php echo e(env('APP_URL')); ?>/comprar/<?php echo e($row['cat1_slug']); ?>" class="text-dark fs-sm fw-bold d-block text-sm">
                                                      <?php
                                                         $translationKey = $locale . '.' . $row['cat1_name'];
                                                         $translated = __($translationKey);
                                                      ?>

                                                      <?php if($translated === $translationKey): ?>
                                                         <?php echo e($row['cat1_name']); ?>

                                                      <?php else: ?>
                                                         <?php echo e($translated); ?>

                                                      <?php endif; ?>
                                                   </a>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    <?php endif; ?>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              <?php else: ?>
                                 <div class="rl-products-slider swiper mt-3">
                                    <div class="swiper-wrapper">
                                       <?php $__currentLoopData = $sub_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <?php if( json_decode($category_id) !== $row['cat1_id'] ): ?>
                                             <div class="vertical-product-card rounded-2 position-relative swiper-slide mb-7">
                                                <div class="horizontal-product-card card-md d-sm-flex align-items-center bg-white rounded-2 gap-3">
                                                   <div class="gshop-animated-iconbox-a text-center shadow rounded position-relative overflow-hidden">
                                                      <div class="animated-icon d-inline-flex align-items-center justify-content-center position-relative">
                                                         <img src="<?php echo e($crm); ?>/categories/<?php echo e($row['cat1_image']); ?>" alt="flower" class="img-fluid img-contain">
                                                      </div>
                                                      <a href="<?php echo e(env('APP_URL')); ?>/comprar/<?php echo e($row['cat1_slug']); ?>" class="text-dark fs-sm fw-bold d-block text-sm">
                                                         <?php
                                                            $translationKey = $locale . '.' . $row['cat1_name'];
                                                            $translated = __($translationKey);
                                                         ?>

                                                         <?php if($translated === $translationKey): ?>
                                                            <?php echo e($row['cat1_name']); ?>

                                                         <?php else: ?>
                                                            <?php echo e($translated); ?>

                                                         <?php endif; ?>
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                          <?php endif; ?>
                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-secondary fw-bold"></div>
                                    <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-secondary fw-bold"></div>
                                 </div>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                  </section>
               <?php endif; ?>

               <section class="gshop-gshop-grid ptb-60">
                  <div class="container-fluid">
                     <?php if(isset($shopGridProducts)): ?>
                        <?php if($level_cat===1 || $level_cat===0): ?>
                           <div class="row g-4 justify-content-center mb-3 px-3">
                              <div class="col-xl-12 text-center text-muted bg-white rounded pt-3">
                                 <?php if( $category_name === "*"): ?>
                                    <h4 class="px-2 mb-3 text-success text-center"><?php echo e(trans($locale.'.Product List')); ?></h4>
                                 <?php else: ?>
                                    <h3 class="px-2 mb-3 text-muted">
                                       <?php
                                          $translationKey = $locale . '.' . $category_name;
                                          $translated = __($translationKey);
                                       ?>

                                       <?php if($translated === $translationKey): ?>
                                          <?php echo e($category_name); ?>

                                       <?php else: ?>
                                          <?php echo e($translated); ?>

                                       <?php endif; ?>
                                    </h3>
                                 <?php endif; ?>
                                 <?php if( $category_description !== null && $category_description !== "" ): ?>
                                    <p id="category_description" class="text-justify">
                                       <?php
                                          $translationKey = $locale . '.' . $category_description;
                                          $translated = __($translationKey);
                                       ?>

                                       <?php if($translated === $translationKey): ?>
                                          <?php echo $category_description; ?>

                                       <?php else: ?>
                                          <?php echo $translated; ?>

                                       <?php endif; ?>
                                    </p>
                                 <?php endif; ?>
                              </div>
                           </div>
                        <?php else: ?>
                           <?php if($shopGridProducts->total > 0): ?>
                              <div class="row g-4 justify-content-center mb-3 px-3">
                                 <div class="col-xl-12 text-center text-muted bg-white rounded pt-3">
                                    <?php if( $category_name === "*"): ?>
                                       <h4 class="px-2 mb-3 text-success text-center"><?php echo e(trans($locale.'.Product List')); ?></h4>
                                    <?php else: ?>
                                       <h3 class="px-2 mb-3 text-muted">
                                          <?php
                                             $translationKey = $locale . '.' . $category_name;
                                             $translated = __($translationKey);
                                          ?>

                                          <?php if($translated === $translationKey): ?>
                                             <?php echo e($category_name); ?>

                                          <?php else: ?>
                                             <?php echo e($translated); ?>

                                          <?php endif; ?>
                                       </h3>
                                    <?php endif; ?>
                                    <?php if( $category_description !== null && $category_description !== "" ): ?>
                                       <p id="category_description" class="text-justify">
                                          <?php
                                             $translationKey = $locale . '.' . $category_description;
                                             $translated = __($translationKey);
                                          ?>

                                          <?php if($translated === $translationKey): ?>
                                             <?php echo $category_description; ?>

                                          <?php else: ?>
                                             <?php echo $translated; ?>

                                          <?php endif; ?>
                                       </p>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           <?php endif; ?>
                        <?php endif; ?>
                     <?php endif; ?>

                     <?php echo $__env->make('shop-grid.list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                     <?php if(isset($shopGridProducts)): ?>
                        <?php if($level_cat===1 || $level_cat===0): ?>
                           <?php if($category_body !== null && $category_body !== ""): ?>
                              <div class="row g-4 justify-content-center px-3">
                                 <div class="col-xl-12 text-center text-muted bg-white rounded-mb mb-6">
                                    <?php
                                       // Usar una clave específica basada en el ID o nombre de la categoría
                                       $categoryKey = 'category_body_' . $category_id; // o $category_name, $category_slug
                                       $translationKey = $locale . '.' . $categoryKey;
                                       $translated = __($translationKey);
                                    ?>

                                    <?php if($translated === $translationKey): ?>
                                       <?php echo $category_body; ?>

                                    <?php else: ?>
                                       <?php echo $translated; ?>

                                    <?php endif; ?>
                                 </div>
                              </div>
                           <?php endif; ?>
                        <?php else: ?>
                           <?php if($shopGridProducts->total > 0): ?>
                              <?php if($category_body !== null && $category_body !== ""): ?>
                                 <div class="row g-4 justify-content-center px-3">
                                    <div class="col-xl-12 text-center text-muted bg-white rounded-mb mb-6">
                                       <?php
                                          // Usar una clave específica basada en el ID o nombre de la categoría
                                          $categoryKey = 'category_body_' . $category_id; // o $category_name, $category_slug
                                          $translationKey = $locale . '.' . $categoryKey;
                                          $translated = __($translationKey);
                                       ?>

                                       <?php if($translated === $translationKey): ?>
                                          <?php echo $category_body; ?>

                                       <?php else: ?>
                                          <?php echo $translated; ?>

                                       <?php endif; ?>
                                    </div>
                                 </div>
                              <?php endif; ?>
                           <?php endif; ?>
                        <?php endif; ?>
                     <?php endif; ?>

                  </div>
               </section>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   $('.collapse').collapse();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\londo_repos\mundoverde\resources\views/shop-grid/index.blade.php ENDPATH**/ ?>