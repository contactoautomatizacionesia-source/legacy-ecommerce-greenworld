<div class="vertical-product-card rounded-2 position-relative swiper-slide">
   <div class="thumbnail position-relative text-center p-4 bg-white">
      <img src="<?php echo e(rtrim($crm, '/') . '/' . ltrim(trim(explode(",", $row->images)[0]), '/')); ?>" alt="<?php echo e(explode('_', $row->seo)[0]); ?>" class="img-fluid img-contain img-details-interesed">
   </div>
   <div class="card-content">
      <a href="<?php echo e(route('product.index', ['sku'=>$row->seo ?? '1'])); ?>" class="card-title fw-bold d-block mb-2 size-name">
         <?php echo e(trim($row->name)); ?>

      </a>
      <div class="mt-15 mb-3 d-flex">
         <?php if(isset($row->product_type) && $row->product_type == 'variable'): ?>
            <span class="me-2 fw-bold"><?php echo e(trans($locale . '.from')); ?></span>
         <?php endif; ?>
         <div itemprop="offers" itemscope>
            <?php if(isset($row->regular_price) && $row->regular_price > 0): ?>
               <?php if(isset($row->sale_price) && $row->sale_price > 0): ?>
                  <span itemprop="price" content="<?php echo e(number_format($row->sale_price, 2, '.', ',')); ?>" class="fw-bold text-primary"><?php echo e(number_format($row->sale_price, 2, ',', '.')); ?></span>
                  <span class="fw-bold deleted ms-1"><?php echo e(number_format($row->regular_price, 2, ',', '.')); ?></span>
               <?php else: ?>
                  <span itemprop="price" content="<?php echo e(number_format($row->regular_price, 2, '.', ',')); ?>" class="fw-bold text-primary"><?php echo e(number_format($row->regular_price, 2, ',', '.')); ?></span>
               <?php endif; ?>
               <span class="text-primary" itemprop="priceCurrency" content="<?php echo e($coin); ?>"><?php echo e(preg_replace('/\p{Z}+/u', '', $symbol)); ?></span>
            <?php else: ?>
               <span itemprop="price" content="<?php echo e(number_format($row->regular_price, 2, '.', ',')); ?>" class="fw-bold text-primary"><?php echo e(number_format(0, 2, ',', '.')); ?></span>
               <span class="text-primary" itemprop="priceCurrency" content="<?php echo e($coin); ?>"><?php echo e(preg_replace('/\p{Z}+/u', '', $symbol)); ?></span>
            <?php endif; ?>
         </div>
      </div>
      <a href="<?php echo e(route('product.index', ['sku'=>$row->seo ?? '1'])); ?>" class="btn btn-sm btn-outline-success w-100">
         <?php if($row->product_type == 'variable'): ?>
            <?php echo e(trans($locale.'.explore more')); ?>

         <?php elseif($row->product_type == 'simple'): ?>
            <?php echo e(trans($locale.'.Shop Now')); ?>

         <?php endif; ?>
         <span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>
      </a>
   </div>
</div>
<?php /**PATH E:\londo_repos\mundoverde\resources\views/components/product-slider.blade.php ENDPATH**/ ?>