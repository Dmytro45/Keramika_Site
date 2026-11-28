<?php

function keramika_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'header_top_menu' => 'Верхнє меню в шапці',
        'catalog_menu'    => 'Меню каталогу категорій',
        'footer_menu'     => 'Меню в підвалі',
    ]);
}
add_action('after_setup_theme', 'keramika_theme_setup');
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
function keramika_enqueue_assets() {
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', [], '5.3.3');
    wp_enqueue_style('keramika-style', get_stylesheet_uri(), ['bootstrap-css'], '1.0');
    wp_enqueue_style('keramika-main', get_template_directory_uri() . '/assets/css/main.css', ['keramika-style'], '1.0');

    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', [], '5.3.3', true);
    wp_enqueue_script('keramika-js', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'keramika_enqueue_assets');

function keramika_widgets_init() {
    register_sidebar([
        'name'          => 'Сайдбар каталогу (фільтри)',
        'id'            => 'shop-sidebar',
        'description'   => 'Віджети фільтрів для сторінки каталогу та категорій товарів',
        'before_widget' => '<div id="%1$s" class="widget %2$s p-3 mb-4 bg-white border rounded-3">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="h6 fw-bold mb-3">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'keramika_widgets_init');

add_action('woocommerce_after_shop_loop_item_title', 'keramika_show_sku_in_loop', 5);
function keramika_show_sku_in_loop() {
    global $product;
    if (!$product) {
        return;
    }
    $sku = $product->get_sku() ? $product->get_sku() : '—';
    echo '<div class="small text-muted mb-2">Артикул: <span class="fw-semibold text-dark">' . esc_html($sku) . '</span></div>';
}

add_filter('woocommerce_add_to_cart_fragments', 'keramika_cart_count_fragment');

function keramika_cart_count_fragment($fragments) {
    ob_start();
    ?>
    <span class="badge bg-danger ms-1 header-cart-count">
        <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
    </span>
    <?php
    $fragments['span.header-cart-count'] = ob_get_clean();
    return $fragments;
}

require_once get_template_directory() . '/inc/supplier-sync.php';


add_action('woocommerce_single_product_summary', 'keramika_render_contact_cta_box', 35);
add_action('woocommerce_proceed_to_checkout', 'keramika_render_contact_cta_box', 25);
add_filter('woocommerce_show_page_title', '__return_false');
add_action('woocommerce_before_shop_loop_item_title', 'keramika_wishlist_heart_button', 15);
function keramika_render_contact_cta_box() {
    ?>
    <div class="p-3 my-3 rounded-3 border" style="background-color: var(--brand-orange-light); border-color: #fdba74 !important;">
        <div class="fw-bold small mb-1">Потрібна консультація або розрахунок кількості?</div>
        <div class="small text-muted mb-2">Підкажемо по наявності, упаковках та доставці.</div>
        <div class="d-flex flex-wrap gap-2">
            <a href="tel:+380000000000" class="btn btn-brand btn-sm">Зателефонувати</a>
            <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="btn btn-outline-brand btn-sm">Контакти</a>
        </div>
    </div>
    <?php
}
function keramika_wishlist_heart_button() {
    global $product;
    if (!$product) {
        return;
    }
    $pid = $product->get_id();
    ?>
    <button type="button"
            class="product-fav-btn"
            data-product-id="<?php echo esc_attr($pid); ?>"
            aria-label="Додати в улюблене"
            title="Улюблений товар">
        <svg class="heart-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
    </button>
    <?php
}
add_filter('woocommerce_loop_add_to_cart_link', 'keramika_action_buttons_in_loop', 10, 2);
function keramika_action_buttons_in_loop($html, $product) {
    if (!$product) {
        return $html;
    }

    $pid        = $product->get_id();
    $product_url = esc_url($product->get_permalink());
    $title_attr = esc_attr($product->get_name());
    $sku_attr   = esc_attr($product->get_sku());
    $add_url    = esc_url($product->add_to_cart_url());

    $in_cart = false;
    if (WC()->cart) {
        $cart_id = WC()->cart->generate_cart_id($pid);
        $in_cart = (bool) WC()->cart->find_product_in_cart($cart_id);
    }

    $cart_classes = 'product-cart-btn add_to_cart_button ajax_add_to_cart';
    $cart_label   = 'В кошик';
    if ($in_cart) {
        $cart_classes .= ' is-in-cart';
        $cart_label    = 'У кошику';
    }

    ob_start();
    ?>
    <div class="product-card-actions d-flex align-items-center gap-2 mt-3 pt-2 border-top">
        <a href="<?php echo $product_url; ?>" class="btn btn-outline-secondary btn-sm flex-grow-1 product-details-btn">
            Детальніше
        </a>

        <?php if ($product->is_purchasable() && $product->is_in_stock()) : ?>
            <a href="<?php echo $add_url; ?>"
               data-quantity="1"
               data-product_id="<?php echo esc_attr($pid); ?>"
               data-product_sku="<?php echo $sku_attr; ?>"
               aria-label="<?php echo esc_attr($cart_label . ': ' . $title_attr); ?>"
               class="<?php echo esc_attr($cart_classes); ?>"
               rel="nofollow">
                <svg class="cart-svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="cart-btn-label"><?php echo esc_html($cart_label); ?></span>
            </a>
        <?php else : ?>
            <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="btn btn-outline-brand btn-sm">
                Уточнити
            </a>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

add_action('wp_footer', 'keramika_card_interactions_script');
function keramika_card_interactions_script() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const STORAGE_KEY = 'keramika_fav_products_v1';
        let onlyFavoritesActive = false;

        const catalogToggle = document.getElementById('catalog-menu-toggle');
        const catalogPanel = document.getElementById('catalog-dropdown-panel');
        const drawerOpenBtn  = document.getElementById('mobile-drawer-open');
        const drawerCloseBtn = document.getElementById('mobile-drawer-close');
        const drawerEl       = document.getElementById('mobile-nav-drawer');
        const drawerBackdrop = document.getElementById('mobile-drawer-backdrop');
        
        if (drawerOpenBtn && drawerEl && drawerBackdrop) {
            function openMobileDrawer() {
                drawerBackdrop.hidden = false;
                requestAnimationFrame(function () {
                    drawerBackdrop.classList.add('is-open');
                    drawerEl.classList.add('is-open');
                });
                drawerEl.setAttribute('aria-hidden', 'false');
                drawerOpenBtn.setAttribute('aria-expanded', 'true');
                document.body.classList.add('drawer-open');
            }

            function closeMobileDrawer() {
                drawerBackdrop.classList.remove('is-open');
                drawerEl.classList.remove('is-open');
                drawerEl.setAttribute('aria-hidden', 'true');
                drawerOpenBtn.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('drawer-open');
                setTimeout(function () {
                    if (!drawerEl.classList.contains('is-open')) {
                        drawerBackdrop.hidden = true;
                    }
                }, 260);
            }

            drawerOpenBtn.addEventListener('click', function (e) {
                e.preventDefault();
                openMobileDrawer();
            });

            if (drawerCloseBtn) {
                drawerCloseBtn.addEventListener('click', closeMobileDrawer);
            }

            drawerBackdrop.addEventListener('click', closeMobileDrawer);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && drawerEl.classList.contains('is-open')) {
                    closeMobileDrawer();
                }
            });
        }
        if (catalogToggle && catalogPanel) {
            function openCatalogMenu() {
                catalogPanel.hidden = false;
                requestAnimationFrame(() => catalogPanel.classList.add('is-open'));
                catalogToggle.setAttribute('aria-expanded', 'true');
                catalogToggle.classList.add('is-open');
            }

            function closeCatalogMenu() {
                catalogPanel.classList.remove('is-open');
                catalogToggle.setAttribute('aria-expanded', 'false');
                catalogToggle.classList.remove('is-open');
                setTimeout(() => {
                    if (!catalogPanel.classList.contains('is-open')) {
                        catalogPanel.hidden = true;
                    }
                }, 180);
            }

            catalogToggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (catalogPanel.hidden || !catalogPanel.classList.contains('is-open')) {
                    openCatalogMenu();
                } else {
                    closeCatalogMenu();
                }
            });

            document.addEventListener('click', function (e) {
                if (!catalogPanel.hidden && !catalogPanel.contains(e.target) && !catalogToggle.contains(e.target)) {
                    closeCatalogMenu();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !catalogPanel.hidden) {
                    closeCatalogMenu();
                }
            });
        }
        function getFavorites() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
            } catch (e) {
                return [];
            }
        }

        function saveFavorites(list) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
            } catch (e) {}
        }

        function applyFavoriteFilter() {
            const favs = getFavorites();
            document.querySelectorAll('.woocommerce ul.products li.product').forEach(function (card) {
                const favBtn = card.querySelector('.product-fav-btn');
                const pid = favBtn ? String(favBtn.dataset.productId) : '';
                if (!onlyFavoritesActive) {
                    card.style.display = '';
                } else {
                    card.style.display = favs.includes(pid) ? '' : 'none';
                }
            });
        }

        const favs = getFavorites();
        document.querySelectorAll('.product-fav-btn').forEach(function (btn) {
            const id = String(btn.dataset.productId);
            if (favs.includes(id)) {
                btn.classList.add('is-fav');
                btn.setAttribute('aria-pressed', 'true');
            } else {
                btn.setAttribute('aria-pressed', 'false');
            }

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let current = getFavorites();
                const idx = current.indexOf(id);
                const nowFav = idx === -1;

                if (nowFav) {
                    current.push(id);
                    btn.classList.add('is-fav');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    current.splice(idx, 1);
                    btn.classList.remove('is-fav');
                    btn.setAttribute('aria-pressed', 'false');
                }

                saveFavorites(current);
                btn.classList.remove('pop-anim');
                void btn.offsetWidth;
                btn.classList.add('pop-anim');

                if (onlyFavoritesActive) {
                    applyFavoriteFilter();
                }
            });
        });

        const favFilterBtn = document.getElementById('toggle-fav-filter-btn');
        if (favFilterBtn) {
            favFilterBtn.addEventListener('click', function () {
                onlyFavoritesActive = !onlyFavoritesActive;
                favFilterBtn.classList.toggle('is-active', onlyFavoritesActive);
                favFilterBtn.setAttribute('aria-pressed', onlyFavoritesActive ? 'true' : 'false');
                applyFavoriteFilter();
            });
        }

        function markButtonInCart(btn) {
            if (!btn) return;
            btn.classList.remove('loading', 'added');
            btn.classList.add('is-in-cart');

            const labelEl = btn.querySelector('.cart-btn-label');
            if (labelEl) {
                labelEl.textContent = 'У кошику';
            }

            btn.classList.remove('cart-anim');
            void btn.offsetWidth;
            btn.classList.add('cart-anim');
        }

        document.querySelectorAll('.product-cart-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const labelEl = btn.querySelector('.cart-btn-label');
                if (labelEl && !btn.classList.contains('is-in-cart')) {
                    labelEl.textContent = 'Додаємо...';
                }
            });
        });

        if (window.jQuery) {
            jQuery(document.body).on('added_to_cart', function (event, fragments, cart_hash, $button) {
                document.querySelectorAll('a.added_to_cart').forEach(function (el) {
                    el.remove();
                });

                if ($button && $button.length) {
                    const pid = $button.attr('data-product_id');
                    if (pid) {
                        document.querySelectorAll('.product-cart-btn[data-product_id="' + pid + '"]').forEach(function (btn) {
                            markButtonInCart(btn);
                        });
                    } else {
                        markButtonInCart($button[0]);
                    }
                }
            });
        }
        document.querySelectorAll('form.cart .single_add_to_cart_button').forEach(function (singleBtn) {
            singleBtn.addEventListener('click', function () {
                singleBtn.classList.add('is-in-cart', 'cart-anim');
                setTimeout(function () {
                    singleBtn.classList.remove('cart-anim');
                }, 460);
            });
        });
    });
    </script>
    <?php
}
add_action('woocommerce_after_add_to_cart_button', 'keramika_single_product_fav_button');
function keramika_single_product_fav_button() {
    global $product;
    if (!$product) {
        return;
    }
    $pid = $product->get_id();
    ?>
    <button type="button"
            class="product-fav-btn single-fav-btn ms-2"
            data-product-id="<?php echo esc_attr($pid); ?>"
            aria-label="Додати в улюблене"
            title="Улюблений товар">
        <svg class="heart-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        <span class="single-fav-label small fw-semibold ms-1">В обране</span>
    </button>
    <?php
}

add_action('woocommerce_product_meta_start', 'keramika_single_stock_badge');
function keramika_single_stock_badge() {
    global $product;
    if (!$product) {
        return;
    }
    if ($product->is_in_stock()) {
        echo '<div class="mb-2"><span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">В наявності</span></div>';
    } else {
        echo '<div class="mb-2"><span class="badge bg-secondary-subtle text-secondary border px-3 py-2">Під замовлення / уточнюйте</span></div>';
    }
}
add_action('wp_ajax_keramika_load_favorites', 'keramika_load_favorites_handler');
add_action('wp_ajax_nopriv_keramika_load_favorites', 'keramika_load_favorites_handler');
function keramika_load_favorites_handler() {
    $raw_ids = isset($_POST['ids']) ? (array) wp_unslash($_POST['ids']) : [];
    $ids     = array_values(array_unique(array_filter(array_map('absint', $raw_ids))));

    if (empty($ids)) {
        wp_send_json_success(['html' => '']);
    }

    $query = new WP_Query([
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'post__in'       => $ids,
        'orderby'        => 'post__in',
        'posts_per_page' => count($ids),
    ]);

    ob_start();
    if ($query->have_posts()) {
        woocommerce_product_loop_start();
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product');
        }
        woocommerce_product_loop_end();
    }
    wp_reset_postdata();

    wp_send_json_success(['html' => ob_get_clean()]);
}