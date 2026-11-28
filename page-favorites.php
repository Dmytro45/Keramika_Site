<?php
/**
 * Template Name: Обрані товари
 */

get_header();
?>

<main class="container py-4">
    <div class="p-4 mb-4 rounded-4 border d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background: linear-gradient(135deg, #fff7ed 0%, #ffffff 70%);">
        <div>
            <span class="badge badge-brand-soft mb-2">Список бажань</span>
            <h1 class="h2 fw-bold mb-1"><?php the_title(); ?></h1>
            <p class="text-muted small mb-0">Товари, які ви позначили сердечком. Список зберігається у вашому браузері.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-outline-brand px-3 py-2">
                До каталогу
            </a>
            <button type="button" id="clear-all-favorites-btn" class="btn btn-outline-secondary btn-sm px-3 py-2">
                Очистити обрані
            </button>
        </div>
    </div>

    <div id="favorites-products-container">
        <div id="favorites-empty-state" class="p-5 text-center bg-white border rounded-4 shadow-sm" style="display: none;">
            <div class="fw-bold fs-5 mb-2">Список обраних товарів поки порожній</div>
            <p class="text-muted small mb-4">Натисніть іконку сердечка на картці або сторінці товару, щоб зберегти його тут.</p>
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-brand px-4 py-2">
                Перейти до товарів
            </a>
        </div>

        <div id="favorites-grid-target" class="favorites-dynamic-grid"></div>
    </div>
</main>

<?php
get_footer();