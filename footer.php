<footer class="site-footer text-white mt-5 pt-5 pb-4" style="background-color: var(--brand-dark);">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary">
            <div class="col-lg-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-white text-decoration-none fw-bold fs-4 d-inline-block mb-2">
                    <?php bloginfo('name'); ?>
                </a>
                <p class="small text-white-50 mb-3">
                    Магазин керамічної плитки, керамограніту та сантехніки. Допомога з підбором, розрахунок кількості та зручне отримання замовлень.
                </p>
                <div class="small">
                    <span class="badge badge-brand-soft">Один магазин • Актуальний підбір</span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-2">
                <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--brand-orange);">Каталог</h3>
                <ul class="list-unstyled small vstack gap-2 mb-0">
                    <li>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="text-white-50 text-decoration-none">
                            Усі товари
                        </a>
                    </li>
                    <?php
                    $footer_cats = get_terms([
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'parent'     => 0,
                        'number'     => 5,
                    ]);
                    if (!empty($footer_cats) && !is_wp_error($footer_cats)) :
                        foreach ($footer_cats as $fcat) :
                            if ($fcat->slug === 'uncategorized') {
                                continue;
                            }
                            ?>
                            <li>
                                <a href="<?php echo esc_url(get_term_link($fcat)); ?>" class="text-white-50 text-decoration-none">
                                    <?php echo esc_html($fcat->name); ?>
                                </a>
                            </li>
                            <?php
                        endforeach;
                    endif;
                    ?>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--brand-orange);">Клієнтам</h3>
                <?php
                if (has_nav_menu('footer_menu')) {
                    wp_nav_menu([
                        'theme_location' => 'footer_menu',
                        'container'      => false,
                        'menu_class'     => 'list-unstyled small vstack gap-2 mb-0',
                        'fallback_cb'    => false,
                    ]);
                } else {
                    ?>
                    <ul class="list-unstyled small vstack gap-2 mb-0">
                        <li><a href="<?php echo esc_url(home_url('/dostavka-ta-oplata/')); ?>" class="text-white-50 text-decoration-none">Доставка та оплата</a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="text-white-50 text-decoration-none">Контакти</a></li>
                        <li><a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="text-white-50 text-decoration-none">Кошик</a></li>
                        <li><a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="text-white-50 text-decoration-none">Оформлення замовлення</a></li>
                    </ul>
                    <?php
                }
                ?>
            </div>

            <div class="col-lg-3">
                <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--brand-orange);">Контакти магазину</h3>
                <ul class="list-unstyled small text-white-50 vstack gap-2 mb-0">
                    <li>Адреса: вул. Прикладна, 10 (уточнити у замовниці)</li>
                    <li>Телефон: <a href="tel:+380000000000" class="text-white text-decoration-none">+38 (0XX) XXX-XX-XX</a></li>
                    <li>Графік: Пн–Сб 09:00–18:00, Нд — вихідний</li>
                </ul>
            </div>
        </div>

        <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50 gap-2">
            <div>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Всі права захищено.</div>
            <div>Працює на WordPress та WooCommerce</div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>