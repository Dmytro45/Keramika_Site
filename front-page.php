<?php get_header(); ?>

<main class="front-page">
    <section class="hero-section py-5 border-bottom" style="background: linear-gradient(135deg, #fff7ed 0%, #ffffff 65%);">
        <div class="container py-lg-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge badge-brand-soft px-3 py-2 mb-3">Магазин плитки та сантехніки</span>
                    <h1 class="display-5 fw-bold mb-3">
                        Кераміка, керамограніт та сантехніка для вашого ремонту
                    </h1>
                    <p class="lead text-muted mb-4">
                        Актуальні колекції для ванної кімнати, кухні та підлоги. Допоможемо підібрати матеріали, розрахувати потрібну кількість та оформити самовивіз або доставку.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-brand btn-lg px-4">
                            Перейти до каталогу
                        </a>
                        <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="btn btn-outline-secondary btn-lg px-4">
                            Адреса магазину
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 bg-white border rounded-4 shadow-sm">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge btn-brand rounded-pill px-3 py-1">Сервіс</span>
                            <h2 class="h5 fw-bold mb-0">Зручний підбір під ваш проєкт</h2>
                        </div>
                        <ul class="list-unstyled mb-0 vstack gap-3 text-secondary">
                            <li class="d-flex align-items-start gap-2">
                                <span class="fw-bold" style="color: var(--brand-orange);">01.</span>
                                <span>Зразки колекцій можна оглянути наживо в нашому магазині</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <span class="fw-bold" style="color: var(--brand-orange);">02.</span>
                                <span>Точний розрахунок квадратури та кількості упаковок із запасом</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <span class="fw-bold" style="color: var(--brand-orange);">03.</span>
                                <span>Швидке замовлення онлайн або резерв товару в магазині</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="small text-uppercase fw-semibold" style="color: var(--brand-orange);">Асортимент</span>
                    <h2 class="h3 fw-bold mb-0">Категорії товарів</h2>
                </div>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-outline-brand btn-sm">
                    Увесь каталог →
                </a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                <?php
                $categories = get_terms([
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => false,
                    'parent'     => 0,
                ]);

                if (!empty($categories) && !is_wp_error($categories)) :
                    foreach ($categories as $category) :
                        if ($category->slug === 'uncategorized') {
                            continue;
                        }
                        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                        $image_url    = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : wc_placeholder_img_src('medium');
                        ?>
                        <div class="col">
                            <a href="<?php echo esc_url(get_term_link($category)); ?>" class="card category-card h-100 text-decoration-none text-dark shadow-sm">
                                <div class="overflow-hidden rounded-top">
                                    <img src="<?php echo esc_url($image_url); ?>" class="card-img-top" alt="<?php echo esc_attr($category->name); ?>" style="height: 210px; object-fit: cover;">
                                </div>
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="h5 card-title fw-bold mb-1"><?php echo esc_html($category->name); ?></h3>
                                        <span class="small text-muted">Позицій: <?php echo (int) $category->count; ?></span>
                                    </div>
                                    <span class="btn btn-sm badge-brand-soft rounded-circle px-2 py-1">→</span>
                                </div>
                            </a>
                        </div>
                        <?php
                    endforeach;
                else :
                    echo '<div class="col-12"><p class="text-muted">Додайте категорії в розділі «Товари → Категорії».</p></div>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light border-top border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="small text-uppercase fw-semibold" style="color: var(--brand-orange);">Вітрина</span>
                    <h2 class="h3 fw-bold mb-0">Популярні пропозиції</h2>
                </div>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-brand btn-sm">
                    Дивитися всі товари
                </a>
            </div>

            <?php echo do_shortcode('[products limit="6" columns="3" orderby="date" order="DESC" visibility="visible"]'); ?>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <div class="col">
                    <div class="h-100 p-4 border rounded-3 bg-white">
                        <div class="fw-bold fs-4 mb-2" style="color: var(--brand-orange);">01</div>
                        <h3 class="h6 fw-bold">Офлайн-шоурум</h3>
                        <p class="small text-muted mb-0">Можна оцінити фактуру, відтінок та якість плитки наживо перед покупкою.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 border rounded-3 bg-white">
                        <div class="fw-bold fs-4 mb-2" style="color: var(--brand-orange);">02</div>
                        <h3 class="h6 fw-bold">Підбір та розрахунок</h3>
                        <p class="small text-muted mb-0">Допоможемо порахувати кількість плитки, клей та затирку під вашу площу.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 border rounded-3 bg-white">
                        <div class="fw-bold fs-4 mb-2" style="color: var(--brand-orange);">03</div>
                        <h3 class="h6 fw-bold">Прямі постачальники</h3>
                        <p class="small text-muted mb-0">Працюємо з перевіреними брендами кераміки, керамограніту та сантехніки.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 border rounded-3 bg-white">
                        <div class="fw-bold fs-4 mb-2" style="color: var(--brand-orange);">04</div>
                        <h3 class="h6 fw-bold">Зручне отримання</h3>
                        <p class="small text-muted mb-0">Самовивіз зі складу магазину або доставка за вашою адресою.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="p-4 p-lg-5 rounded-4 text-white" style="background-color: var(--brand-dark);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="h3 fw-bold mb-2">Потрібна допомога з вибором плитки чи сантехніки?</h2>
                        <p class="text-white-50 mb-0">
                            Завітайте до нашого магазину або зателефонуйте — підкажемо по наявності, строках поставки та супутніх матеріалах.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="<?php echo esc_url(home_url('/kontakty/')); ?>" class="btn btn-brand btn-lg px-4">
                            Зв'язатися з нами
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>