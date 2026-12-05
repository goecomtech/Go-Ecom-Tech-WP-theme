<?php
/**
 * GoEcom Tech — Elementor template importer
 *
 * Adds an admin page (Tools → GoEcom Templates) where admins can install
 * pre-built Header / Footer templates into the Elementor template library
 * with a single click. Works with Elementor Pro Theme Builder.
 *
 * @package GoEcomTech
 * @since 1.7.3
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Template_Importer {

    const TEMPLATES = array(
        'header' => array(
            'file'  => 'header.json',
            'title' => 'GoEcom Tech — Header',
            'doc'   => 'header',
        ),
        'footer' => array(
            'file'  => 'footer.json',
            'title' => 'GoEcom Tech — Footer',
            'doc'   => 'footer',
        ),
    );

    public static function init() {
        add_action( 'admin_menu',         array( __CLASS__, 'menu' ) );
        add_action( 'admin_post_goecom_import_template', array( __CLASS__, 'handle_import' ) );
    }

    public static function menu() {
        add_management_page(
            __( 'GoEcom Templates', 'goecom-tech' ),
            __( 'GoEcom Templates', 'goecom-tech' ),
            'manage_options',
            'goecom-templates',
            array( __CLASS__, 'render_page' )
        );
    }

    public static function render_page() {
        if ( ! current_user_can( 'manage_options' ) ) return;
        $imported = isset( $_GET['imported'] ) ? sanitize_text_field( wp_unslash( $_GET['imported'] ) ) : '';
        $error    = isset( $_GET['error'] )    ? sanitize_text_field( wp_unslash( $_GET['error'] ) )    : '';
        $elementor_active = did_action( 'elementor/loaded' );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'GoEcom Tech — Ready-to-use Templates', 'goecom-tech' ); ?></h1>
            <?php if ( ! $elementor_active ) : ?>
                <div class="notice notice-warning"><p><?php esc_html_e( 'Elementor is required to import these templates. Please install & activate Elementor first.', 'goecom-tech' ); ?></p></div>
            <?php endif; ?>
            <?php if ( $imported ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php
                    /* translators: %s template title */
                    printf( esc_html__( 'Imported "%s" successfully. Open Elementor → Templates → Saved Templates (or Theme Builder) to use it.', 'goecom-tech' ), esc_html( $imported ) );
                ?></p></div>
            <?php endif; ?>
            <?php if ( $error ) : ?>
                <div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
            <?php endif; ?>

            <p style="font-size:14px;max-width:780px"><?php esc_html_e( 'Click "Import" to add a fully-designed Header or Footer to your Elementor library. After import, edit it in Elementor and (with Elementor Pro) assign it under Templates → Theme Builder → Header / Footer.', 'goecom-tech' ); ?></p>

            <table class="widefat striped" style="max-width:780px;margin-top:18px">
                <thead><tr>
                    <th><?php esc_html_e( 'Template', 'goecom-tech' ); ?></th>
                    <th><?php esc_html_e( 'Type', 'goecom-tech' ); ?></th>
                    <th style="width:160px"><?php esc_html_e( 'Action', 'goecom-tech' ); ?></th>
                </tr></thead>
                <tbody>
                    <?php foreach ( self::TEMPLATES as $key => $tpl ) : ?>
                        <tr>
                            <td><strong><?php echo esc_html( $tpl['title'] ); ?></strong></td>
                            <td><?php echo esc_html( ucfirst( $tpl['doc'] ) ); ?></td>
                            <td>
                                <?php $url = wp_nonce_url( admin_url( 'admin-post.php?action=goecom_import_template&tpl=' . $key ), 'goecom_import_template_' . $key ); ?>
                                <a class="button button-primary" href="<?php echo esc_url( $url ); ?>"<?php disabled( ! $elementor_active ); ?>><?php esc_html_e( 'Import', 'goecom-tech' ); ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2 style="margin-top:30px"><?php esc_html_e( 'Gutenberg Block Patterns', 'goecom-tech' ); ?></h2>
            <p><?php esc_html_e( 'Header & Footer block patterns are also available directly inside the WordPress block editor. Open any page → click the "+" → Patterns → "GoEcom Tech".', 'goecom-tech' ); ?></p>
        </div>
        <?php
    }

    public static function handle_import() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Forbidden' );
        $key = isset( $_GET['tpl'] ) ? sanitize_key( $_GET['tpl'] ) : '';
        if ( ! isset( self::TEMPLATES[ $key ] ) ) wp_die( 'Invalid template' );
        check_admin_referer( 'goecom_import_template_' . $key );

        if ( ! did_action( 'elementor/loaded' ) ) {
            self::redirect( '', __( 'Elementor must be active to import templates.', 'goecom-tech' ) );
        }

        $tpl  = self::TEMPLATES[ $key ];
        $path = GOECOM_DIR . '/inc/elementor-templates/' . $tpl['file'];
        if ( ! file_exists( $path ) ) {
            self::redirect( '', __( 'Template file missing.', 'goecom-tech' ) );
        }
        $data = json_decode( file_get_contents( $path ), true );
        if ( empty( $data ) || empty( $data['content'] ) ) {
            self::redirect( '', __( 'Invalid template JSON.', 'goecom-tech' ) );
        }

        // Create Elementor library post
        $post_id = wp_insert_post( array(
            'post_type'   => 'elementor_library',
            'post_status' => 'publish',
            'post_title'  => $tpl['title'],
        ) );
        if ( is_wp_error( $post_id ) || ! $post_id ) {
            self::redirect( '', __( 'Could not create template post.', 'goecom-tech' ) );
        }

        // Mark as section type so Elementor opens it correctly
        update_post_meta( $post_id, '_elementor_template_type', 'section' );
        update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
        update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) );
        update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.5.0' );
        wp_set_object_terms( $post_id, 'section', 'elementor_library_type' );

        // Refresh CSS cache
        if ( class_exists( '\Elementor\Plugin' ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }

        self::redirect( $tpl['title'], '' );
    }

    private static function redirect( $imported, $error ) {
        $url = add_query_arg(
            array(
                'page'     => 'goecom-templates',
                'imported' => rawurlencode( $imported ),
                'error'    => rawurlencode( $error ),
            ),
            admin_url( 'tools.php' )
        );
        wp_safe_redirect( $url );
        exit;
    }
}

GoEcom_Template_Importer::init();
