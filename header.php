<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header bg-white border-bottom sticky-top">
    <!-- Рядок 1: Логотип — Навігація — Кошик -->
    <div class="top-nav-bar py-2 border-bottom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <button type="button"
                    id="mobile-drawer-open"
                    class="btn btn-outline-dark btn-sm d-inline-flex d-md-none align-items-center justify-content-center p-2"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Відкрити меню">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
            <div class="d-flex flex-wrap align-items-center gap-3 gap-lg-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo text-decoration-none fw-bold fs-4 d-inline-flex align-items-center gap-2" style="color: var(--brand-dark);">
                    <span><?php bloginfo('name'); ?></span>
                </a>

                <nav class="header-main-nav d-flex flex-wrap align-items-center gap-3 small fw-semibold">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="text-decoration-none nav-quick-link">Головна</a>
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="text-decoration-none nav-quick-link">Магазин</a>
                    <a href="<?php echo esc_url(home_url('/dostavka-ta-oplata/')); ?>" class="text-decoration-none nav-quick-link">Доставка та оплата</a>
                    <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="text-decoration-none nav-quick-link">Контакти</a>
                </nav>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="btn btn-outline-brand btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Кошик</span>
                    <span class="badge bg-dark text-white rounded-pill header-cart-count">
                        <?php echo (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0; ?>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- Рядок 2: Каталог — Пошук -->
    <div class="search-sub-bar py-2" style="background-color: #fafafa;">
        <div class="container d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 gap-md-3">
            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 flex-grow-1" style="max-width: 820px;">
                <div class="catalog-dropdown-wrap position-relative flex-shrink-0">
                    <button type="button"
                            id="catalog-menu-toggle"
                            class="btn btn-brand px-3 py-2 w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2"
                            aria-expanded="false"
                            aria-controls="catalog-dropdown-panel">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                        <span>Каталог</span>
                        <svg class="catalog-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                   <div id="catalog-dropdown-panel" class="catalog-dropdown-panel catalog-mega-panel shadow-xl rounded-4 border bg-white p-3 p-md-4" hidden>
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center pb-3 mb-3 border-bottom gap-2">
                            <div>
                                <span class="badge badge-brand-soft mb-1">Візуальний каталог</span>
                                <h2 class="h6 fw-bold mb-0">Оберіть розділ або категорію товарів</h2>
                            </div>
                            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-brand btn-sm px-3 py-2">
                                Усі товари каталогу →
                            </a>
                        </div>

                        <div class="catalog-mega-grid">
                            <?php
                            $header_cats = get_terms([
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => false,
                                'parent'     => 0,
                            ]);

                            $rendered_any = false;

                            if (!empty($header_cats) && !is_wp_error($header_cats)) :
                                foreach ($header_cats as $hcat) :
                                    if ($hcat->slug === 'uncategorized') {
                                        continue;
                                    }
                                    $rendered_any = true;
                                    $thumb_id  = get_term_meta($hcat->term_id, 'thumbnail_id', true);
                                    $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'medium') : '';

                                    $child_cats = get_terms([
                                        'taxonomy'   => 'product_cat',
                                        'hide_empty' => false,
                                        'parent'     => $hcat->term_id,
                                        'number'     => 4,
                                    ]);
                                    ?>
                                    <div class="catalog-visual-card rounded-3 border p-2 p-sm-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <a href="<?php echo esc_url(get_term_link($hcat)); ?>" class="catalog-visual-thumb-link d-block text-decoration-none mb-2">
                                                <?php if ($thumb_url) : ?>
                                                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($hcat->name); ?>" class="catalog-visual-img">
                                                <?php else : ?>
                                                    <div class="catalog-visual-placeholder d-flex align-items-center justify-content-center">
                                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                                        </svg>
                                                    </div>
                                                <?php endif; ?>
                                            </a>

                                            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                                <a href="<?php echo esc_url(get_term_link($hcat)); ?>" class="catalog-visual-title fw-bold text-decoration-none">
                                                    <?php echo esc_html($hcat->name); ?>
                                                </a>
                                                <span class="badge badge-brand-soft flex-shrink-0"><?php echo (int) $hcat->count; ?></span>
                                            </div>

                                            <?php if (!empty($child_cats) && !is_wp_error($child_cats)) : ?>
                                                <ul class="list-unstyled small vstack gap-1 mt-2 mb-2">
                                                    <?php foreach ($child_cats as $subcat) : ?>
                                                        <li>
                                                            <a href="<?php echo esc_url(get_term_link($subcat)); ?>" class="catalog-subcat-link text-decoration-none">
                                                                • <?php echo esc_html($subcat->name); ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>

                                        <a href="<?php echo esc_url(get_term_link($hcat)); ?>" class="btn btn-outline-brand btn-sm w-100 mt-2">
                                            Відкрити розділ
                                        </a>
                                    </div>
                                    <?php
                                endforeach;
                            endif;

                            if (!$rendered_any) :
                                ?>
                                <div class="p-4 text-center border rounded-3">
                                    <p class="text-muted small mb-3">Категорії ще додаються. Перегляньте повний список товарів у каталозі.</p>
                                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-brand btn-sm">
                                        Перейти до всіх товарів
                                    </a>
                                </div>
                                <?php
                            endif;
                            ?>
                        </div>

                        <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                            <span class="text-muted">Потрібен підбір під площу чи консультація по залишках?</span>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="tel:+380000000000" class="btn btn-outline-secondary btn-sm">Зателефонувати</a>
                                <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="btn btn-outline-brand btn-sm">Контакти магазину</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="header-search flex-grow-1">
                    <?php
                    if (function_exists('get_product_search_form')) {
                        get_product_search_form();
                    } else {
                        get_search_form();
                    }
                    ?>
                </div>
            </div>

            <div class="small text-muted d-none d-xl-flex align-items-center gap-2">
                <span>Телефон:</span>
                <a href="tel:+380000000000" class="fw-bold text-dark text-decoration-none">+38 (0XX) XXX-XX-XX</a>
            </div>
        </div>
    </div>
</header>
<div id="mobile-drawer-backdrop" class="mobile-drawer-backdrop" hidden></div>

<aside id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true" aria-label="Мобільне меню">
    <div class="mobile-drawer-header d-flex align-items-center justify-content-between p-3 border-bottom">
        <span class="fw-bold fs-5" style="color: var(--brand-dark);"><?php bloginfo('name'); ?></span>
        <button type="button"
                id="mobile-drawer-close"
                class="btn btn-light btn-sm border rounded-3 px-2 py-1"
                aria-label="Закрити меню">
            ✕
        </button>
    </div>

    <div class="mobile-drawer-body p-3 vstack gap-4 overflow-y-auto">
        <div>
            <div class="small fw-bold text-uppercase text-muted mb-2">Навігація</div>
            <nav class="vstack gap-1">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-drawer-link px-3 py-2 rounded-2 text-decoration-none fw-semibold">Головна</a>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="mobile-drawer-link px-3 py-2 rounded-2 text-decoration-none fw-semibold">Усі товари</a>
                <a href="<?php echo esc_url(home_url('/dostavka-ta-oplata/')); ?>" class="mobile-drawer-link px-3 py-2 rounded-2 text-decoration-none fw-semibold">Доставка та оплата</a>
                <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="mobile-drawer-link px-3 py-2 rounded-2 text-decoration-none fw-semibold">Контакти</a>
            </nav>
        </div>

        <div>
            <div class="small fw-bold text-uppercase text-muted mb-2">Категорії</div>
            <ul class="list-unstyled vstack gap-1 mb-0">
                <?php
                $drawer_cats = get_terms([
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => false,
                    'parent'     => 0,
                ]);

                if (!empty($drawer_cats) && !is_wp_error($drawer_cats)) :
                    foreach ($drawer_cats as $dcat) :
                        if ($dcat->slug === 'uncategorized') {
                            continue;
                        }
                        ?>
                        <li>
                            <a href="<?php echo esc_url(get_term_link($dcat)); ?>" class="mobile-drawer-link d-flex justify-content-between align-items-center px-3 py-2 rounded-2 text-decoration-none">
                                <span class="fw-semibold"><?php echo esc_html($dcat->name); ?></span>
                                <span class="badge badge-brand-soft"><?php echo (int) $dcat->count; ?></span>
                            </a>
                        </li>
                        <?php
                    endforeach;
                endif;
                ?>
            </ul>
        </div>

        <div class="p-3 rounded-3 border" style="background-color: var(--brand-orange-light); border-color: #fdba74 !important;">
            <div class="fw-bold small mb-1">Потрібна консультація?</div>
            <div class="small text-muted mb-2">Підкажемо по наявності та допоможемо з вибором.</div>
            <a href="tel:+380000000000" class="btn btn-brand btn-sm w-100">
                Зателефонувати
            </a>
        </div>
    </div>
</aside>