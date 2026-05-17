<section class="featured-products pb-20 position-relative overflow-hidden z-1 mt-3">
    <div class="container-fluid">
        <div class="rl-banner-slider swiper">
            <div class="swiper-wrapper">
                <?php if(is_array($images_banner) && !empty($images_banner)): ?>
                    <?php $__currentLoopData = $images_banner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded position-relative swiper-slide">
                            <div class="position-relative text-center bg-white">
                                <a href="<?php echo e($banner['url'] ?? '#'); ?>">
                                    <img src="<?php echo e($crm); ?>/<?php echo e($banner['image'] ?? 'placeholder.jpg'); ?>" class="d-block w-100" alt="<?php echo e($banner['image_name'] ?? 'Banner'); ?>">
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="rounded position-relative swiper-slide">
                        <div class="position-relative text-center bg-white">
                            <p>No banners disponibles.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
            <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
        </div>
    </div>
</section><?php /**PATH E:\londo_repos\mundoverde\resources\views/home/banner.blade.php ENDPATH**/ ?>