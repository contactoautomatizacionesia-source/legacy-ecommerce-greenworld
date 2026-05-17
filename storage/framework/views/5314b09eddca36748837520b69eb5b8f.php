<?php echo $__env->make('layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<body style="overflow-x: hidden;">
    <div class="main-wrapper">
        <?php if(isset($options['notif_toolbar_status']) && $options['notif_toolbar_status'] !== null): ?>
        <div class="alert <?php echo $options['notif_toolbar_status']; ?> mb-0 text-center p-1 rounded-0" role="alert">
            <?php echo $options['notif_toolbar_text']; ?>

        </div>
        <?php endif; ?>
        <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.loading-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.dialog-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <button class="scroll-top-btn text-white"><i class="fa fa-arrow-up"></i></button>

    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/jquery-3.6.0.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/jquery-ui.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js" crossorigin="anonymous"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/swiper-bundle.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/countdown.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/range-slider.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/waypoints.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/counterup.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/typer.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/app.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/utilities.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/simplebar.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/parallax-scroll.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/assets/js/vendors/isotop.pkgd.min.js"></script>

    <?php echo $__env->make('components.policies-cookies', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>

    
    <script>
        // SOLUCIÓN: Código autocomplete MEJORADO y DEPURADO
        document.addEventListener('DOMContentLoaded', function() {
            console.log('[AUTOCOMPLETE] Script iniciado');

            const input = document.getElementById('search-input');
            const list = document.getElementById('suggestions-list');

            // Validaciones básicas
            if (!input) {
                console.error('[AUTOCOMPLETE] ❌ Input #search-input no encontrado');
                return;
            }
            if (!list) {
                console.error('[AUTOCOMPLETE] ❌ Lista #suggestions-list no encontrada');
                return;
            }

            console.log('[AUTOCOMPLETE] ✅ Elementos encontrados. Listeners configurados.');

            let debounceTimer;

            // EVENT LISTENER PRINCIPAL: input
            input.addEventListener('input', function(e) {
                console.log('[AUTOCOMPLETE] Input event disparado. Valor:', this.value);

                clearTimeout(debounceTimer);
                const term = this.value.trim();

                // Limpiar lista si el término es muy corto
                if (term.length < 2) {
                    console.log('[AUTOCOMPLETE] Término muy corto (<2). Ocultando lista.');
                    list.style.display = 'none';
                    list.innerHTML = '';
                    return;
                }

                console.log('[AUTOCOMPLETE] Término válido. Esperando 300ms antes de fetch...');

                debounceTimer = setTimeout(() => {
                    console.log('[AUTOCOMPLETE] Ejecutando fetch para:', term);
                    fetchSuggestions(term);
                }, 300);
            });

            // EVENT LISTENER: click afuera de la lista
            document.addEventListener('click', (e) => {
                const form = input.closest('form');
                if (form && !form.contains(e.target)) {
                    console.log('[AUTOCOMPLETE] Click detectado afuera del form. Ocultando.');
                    list.style.display = 'none';
                }
            });

            // EVENT LISTENER: submit del formulario
            input.closest('form').addEventListener('submit', (e) => {
                console.log('[AUTOCOMPLETE] Form submit detectado. Ocultando lista.');
                list.style.display = 'none';
            });

            // FUNCIÓN: Fetch de sugerencias
            async function fetchSuggestions(term) {
                try {
                    const url = `/search/autocomplete?q=${encodeURIComponent(term)}`;
                    console.log('[AUTOCOMPLETE] Fetching:', url);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    console.log('[AUTOCOMPLETE] Response status:', response.status);

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('[AUTOCOMPLETE] Datos recibidos. Cantidad:', Array.isArray(data) ? data.length : Object.keys(data).length);
                    console.log('[AUTOCOMPLETE] Datos:', data);

                    renderSuggestions(data);
                } catch (error) {
                    console.error('[AUTOCOMPLETE] ❌ Error en fetch:', error.message);
                    list.innerHTML = '<li style="padding: 10px; text-align: center; color: red;">Error al cargar sugerencias</li>';
                    list.style.display = 'block';
                }
            }

            // FUNCIÓN: Renderizar sugerencias
            function renderSuggestions(data) {
                list.innerHTML = '';

                // Convertir objeto a array si es necesario
                let items = Array.isArray(data) ? data : Object.values(data);

                console.log('[AUTOCOMPLETE] Items a renderizar:', items.length);

                if (!items || items.length === 0) {
                    console.log('[AUTOCOMPLETE] Sin resultados. Ocultando lista.');
                    list.style.display = 'none';
                    return;
                }

                items.forEach((item, index) => {
                    console.log(`[AUTOCOMPLETE] Renderizando item ${index}:`, item.name);

                    const li = document.createElement('li');
                    li.style.cssText = 'display: block; padding: 0; margin: 0; list-style: none;';

                    const a = document.createElement('a');
                    a.href = item.url || '#';
                    a.style.cssText = `
                        display: flex;
                        align-items: center;
                        padding: 10px 12px;
                        text-decoration: none;
                        color: #333;
                        border-bottom: 1px solid #eee;
                        width: 100%;
                        box-sizing: border-box;
                        background: white;
                        transition: background-color 0.2s;
                    `;

                    // Hover effect
                    a.addEventListener('mouseenter', () => {
                        a.style.backgroundColor = '#f5f5f5';
                    });
                    a.addEventListener('mouseleave', () => {
                        a.style.backgroundColor = 'white';
                    });

                    // Contenido
                    let html = '';

                    if (item.image) {
                        html += `<img src="${item.image}" alt="${item.name}" style="width: 40px; height: 40px; margin-right: 10px; object-fit: cover; border-radius: 4px; flex-shrink: 0;">`;
                    }

                    html += `
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 500; font-size: 0.9em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${escapeHtml(item.name)}</div>
                            <div style="font-size: 0.75em; color: #999;">SKU: ${escapeHtml(item.sku)}</div>
                        </div>
                    `;

                    a.innerHTML = html;

                    // Evento click en el item
                    a.addEventListener('click', (e) => {
                        e.preventDefault();
                        console.log('[AUTOCOMPLETE] Click en item:', item.name);
                        window.location.href = item.url;
                    });

                    li.appendChild(a);
                    list.appendChild(li);
                });

                list.style.display = 'block';
                console.log('[AUTOCOMPLETE] ✅ Lista visible con', items.length, 'items');
            }

            // FUNCIÓN: Escapar HTML para evitar XSS
            function escapeHtml(text) {
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, (m) => map[m]);
            }
        });
    </script>

    
    <?php if(session('force_reload')): ?>
    <script>
        console.log('[LOCALE] Cambio de idioma detectado - Forzando recarga...');

        // Forzar recarga completa de la página (hard refresh)
        if (!sessionStorage.getItem('locale_reloaded')) {
            sessionStorage.setItem('locale_reloaded', 'true');
            console.log('[LOCALE] Primera carga después de cambio - Recargando...');

            // Hard reload desde el servidor
            setTimeout(function() {
                window.location.reload(true);
            }, 100);
        } else {
            // Ya se hizo la recarga, limpiar el flag
            console.log('[LOCALE] Recarga completada - Limpiando flag');
            sessionStorage.removeItem('locale_reloaded');
        }
    </script>
    <?php endif; ?>

</body>
</html>
<?php /**PATH E:\londo_repos\mundoverde\resources\views/layouts/app.blade.php ENDPATH**/ ?>