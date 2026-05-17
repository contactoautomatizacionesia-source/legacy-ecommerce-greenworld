<?php if(isset ($blogs) && count($blogs->data) > 0): ?>
    <section class="blog-section pt-10 pb-20 position-relative overflow-hidden z-1 px-3">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="section-title text-center mb-4">
                        <h2 class="mb-2">
                            <a href="<?php echo e(route('blog.index')); ?>">
                                <?php echo e(trans($locale.'.Learn more with our blog')); ?>

                            </a>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <?php $__currentLoopData = $blogs->data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($key < 3): ?>
                        <div class="col-xl-4 col-md-6" style="height: 698px;">
                            <article class="blog-card rounded-2 overflow-hidden bg-white">
                                <div class="thumbnail overflow-hidden img-home-browser-recent-post">
                                    <a href="<?php echo e(route('blog.index')); ?>">
                                        <img src="<?php echo e(isset($row->image) ? $crm.'/blogs/'.$row->image : $crm.'/blogs/placeholder.jpg'); ?>" alt="<?php echo e(isset($row->name) ? $row->name : 'Blog Post'); ?>" class="img-fluid img-contain">
                                    </a>
                                </div>
                                <div class="blog-card-content">
                                    <?php if(isset($row->categories_name)): ?>
                                        <span class="gshop-subtitle fs-xxs mb-1 d-inline-block text-secondary">
                                            <?php echo e($row->categories_name); ?>

                                        </span>
                                    <?php endif; ?>
                                    <a href="<?php echo e(route('blog.index')); ?>">
                                        <h4 class="mb-3"><?php echo e(isset($row->name) ? $row->name : 'Sin título'); ?></h4>
                                    </a>
                                    <a href="<?php echo e(route('blog.details', ['blog_id' => isset($row->id)])); ?>" class="btn btn-primary-light btn-md">
                                        <?php echo e(trans($locale.'.explore more')); ?>

                                        <span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php endif; ?><?php /**PATH E:\londo_repos\mundoverde\resources\views/home/blogs.blade.php ENDPATH**/ ?>