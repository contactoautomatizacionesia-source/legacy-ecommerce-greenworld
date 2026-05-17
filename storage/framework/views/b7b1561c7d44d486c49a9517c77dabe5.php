<div class="gstore-breadcrumb-a position-relative z-1 overflow-hidden my-3">
    <img src="<?php echo e(env('APP_URL')); ?>/assets/img/shapes/bg-shape-6.png" alt="bg-shape"
        class="position-absolute start-0 z--1 w-100 bg-shape">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb-content d-flex">
                    <nav>
                        <ol class="breadcrumb justify-content-center">
                            <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="breadcrumb-item fw-bold <?php echo e(is_null($row['href']) ? 'active' : ''); ?>"
                                    <?php echo e(is_null($row['href']) ? 'aria-current=page' : ''); ?>>
                                    <?php if(is_null($row['href'])): ?>
                                        <!-- TRADUCCIÓN PARA BREADCRUMB ACTIVO -->
                                        <?php
                                            $translationKey = $locale . '.' . $row['name'];
                                            $translated = __($translationKey);
                                        ?>

                                        <?php if($translated === $translationKey): ?>
                                            <?php echo e($row['name']); ?>

                                        <?php else: ?>
                                            <?php echo e($translated); ?>

                                        <?php endif; ?>
                                        <!-- FIN TRADUCCIÓN -->
                                    <?php else: ?>
                                        <a href="<?php echo e($row['href']); ?>">
                                            <!-- TRADUCCIÓN PARA BREADCRUMB CON ENLACE -->
                                            <?php
                                                $translationKey = $locale . '.' . $row['name'];
                                                $translated = __($translationKey);
                                            ?>

                                            <?php if($translated === $translationKey): ?>
                                                <?php echo e($row['name']); ?>

                                            <?php else: ?>
                                                <?php echo e($translated); ?>

                                            <?php endif; ?>
                                            <!-- FIN TRADUCCIÓN -->
                                        </a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-4 d-flex align-items-end justify-content-center">
                <div class="text-center section-title">
                    
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH E:\londo_repos\mundoverde\resources\views/components/viewHeader.blade.php ENDPATH**/ ?>