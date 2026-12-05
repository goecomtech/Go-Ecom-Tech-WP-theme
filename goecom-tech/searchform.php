<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<form role="search" method="get" class="ge-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="s"><?php esc_html_e( 'Search', 'goecom-tech' ); ?></label>
    <input type="search" id="s" name="s" placeholder="<?php esc_attr_e( 'Search…', 'goecom-tech' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
    <button type="submit"><?php echo goecom_icon( 'search', 18 ); ?></button>
</form>
