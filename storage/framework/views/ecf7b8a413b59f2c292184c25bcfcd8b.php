<!-- resources/views/components/product-slider-home.blade.php -->
<div class="vertical-product-card rounded-2 position-relative swiper-slide py-6">
    <div class="thumbnail position-relative text-center">
        <?php
            $image = isset($row->images) && is_string($row->images) ? trim(explode(",", $row->images)[0]) : '';
            $alt = isset($row->seo) && is_string($row->seo) ? explode('_', $row->seo)[0] : 'Producto';
        ?>
        <?php if(!empty($image)): ?>
            <img src="<?php echo e(rtrim($crm, '/') . '/' . ltrim($image, '/')); ?>" alt="<?php echo e($alt); ?>" class="img-fluid img-contain img-details-interesed">
        <?php else: ?>
            <img src="<?php echo e($crm); ?>/placeholder.jpg" alt="Producto no disponible" class="img-fluid img-contain img-details-interesed">
        <?php endif; ?>
        
    </div>
    <div class="card-content">
        <a href="<?php echo e(route('product.index', ['sku' => isset($row->seo) ? $row->seo : '#'])); ?>" class="card-title fw-bold d-block mb-2 size-name">
            <?php echo e(isset($row->name) ? trim($row->name) : 'Producto sin nombre'); ?>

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
                    <span itemprop="price" content="<?php echo e(number_format(0, 2, '.', ',')); ?>" class="fw-bold text-primary"><?php echo e(number_format(0, 2, ',', '.')); ?></span>
                    <span class="text-primary" itemprop="priceCurrency" content="<?php echo e($coin); ?>"><?php echo e(preg_replace('/\p{Z}+/u', '', $symbol)); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?php echo e(route('product.index', ['sku' => isset($row->seo) ? $row->seo : '#'])); ?>" class="btn btn-sm btn-outline-success w-100">
            <?php if(isset($row->product_type) && $row->product_type == 'variable'): ?>
                <?php echo e(trans($locale . '.explore more')); ?>

            <?php elseif(isset($row->product_type) && $row->product_type == 'simple'): ?>
                <?php echo e(trans($locale . '.Shop Now')); ?>

            <?php else: ?>
                <?php echo e(trans($locale . '.Ver producto')); ?>

            <?php endif; ?>
            <span class="ms-1"></span>
        </a>
    </div>
</div>
<?php /**PATH E:\londo_repos\mundoverde\resources\views/components/product-slider-home.blade.php ENDPATH**/ ?>