<?php
/**
 * Template Name: GoEcom Wishlist
 */
get_header();
?>
<main id="primary" class="ge-main ge-shop ge-wishlist-page">
    <div class="ge-container">
        <nav aria-label="Breadcrumb" class="ge-wishlist-crumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goecom-tech' ); ?></a>
            <span> / </span>
            <span><?php esc_html_e( 'Wishlist', 'goecom-tech' ); ?></span>
        </nav>

        <header class="ge-wishlist-head">
            <h1><?php esc_html_e( 'My Wishlist', 'goecom-tech' ); ?></h1>
            <p><?php esc_html_e( 'Products you saved for later. Click the heart again to remove.', 'goecom-tech' ); ?></p>
        </header>

        <div id="ge-wishlist-loading" class="ge-wishlist-loading">
            <span class="ge-wishlist-spinner" aria-hidden="true"></span>
            <span><?php esc_html_e( 'Loading your wishlist…', 'goecom-tech' ); ?></span>
        </div>

        <div id="ge-wishlist-empty" class="ge-wishlist-empty" hidden>
            <div class="ge-wishlist-empty__inner">
                <div class="ge-wishlist-empty__icon" aria-hidden="true">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h2><?php esc_html_e( 'Your wishlist is empty', 'goecom-tech' ); ?></h2>
                <p><?php esc_html_e( 'Browse products and tap the heart icon to save them here.', 'goecom-tech' ); ?></p>
                <a href="<?php echo esc_url( function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/') ); ?>" class="ge-wishlist-cta">
                    <?php esc_html_e( 'Continue shopping', 'goecom-tech' ); ?>
                </a>
            </div>
        </div>

        <div id="ge-wishlist-grid" class="goecom-product-grid ge-wishlist-grid" hidden></div>
    </div>
</main>

<script>
(function(){
    function readWishlist(){
        try { var raw = document.cookie.split('; ').find(function(c){return c.indexOf('ge_wishlist=')===0;}); return raw ? JSON.parse(decodeURIComponent(raw.split('=')[1])) : []; } catch(e){ return []; }
    }
    var ids = readWishlist();
    var loading = document.getElementById('ge-wishlist-loading');
    var empty = document.getElementById('ge-wishlist-empty');
    var grid = document.getElementById('ge-wishlist-grid');
    function show(el){ if(el){ el.hidden = false; } }
    function hide(el){ if(el){ el.hidden = true; } }
    if (!ids.length) { hide(loading); show(empty); return; }

    var fd = new FormData();
    fd.append('action','goecom_get_wishlist');
    fd.append('nonce', (window.GoEcomCart && window.GoEcomCart.nonce) || '');
    fd.append('ids', ids.join(','));
    fetch((window.GoEcomCart && window.GoEcomCart.ajax_url) || '/wp-admin/admin-ajax.php', { method:'POST', body:fd, credentials:'same-origin' })
        .then(function(r){ return r.json(); })
        .then(function(res){
            hide(loading);
            if (res && res.success && res.data && res.data.html) {
                grid.innerHTML = res.data.html;
                show(grid);
            } else {
                show(empty);
            }
        })
        .catch(function(){ hide(loading); show(empty); });
})();
</script>

<?php get_footer();
