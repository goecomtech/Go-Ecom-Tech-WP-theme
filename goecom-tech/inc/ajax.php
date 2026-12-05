<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Format price as plain text (no sr-only spans, no HTML) */
function goecom_fmt_price( $amount ) {
    return html_entity_decode( wp_strip_all_tags( wc_price( (float) $amount ) ) );
}

/**
 * Bootstrap WooCommerce cart/session for custom AJAX endpoints.
 * Some API/automation plugins load admin-ajax without a ready cart object; this
 * keeps the quick checkout, cart page, and native checkout using the same WC session.
 */
function goecom_ensure_wc_cart_context() {
    if ( ! function_exists( 'WC' ) ) {
        return new WP_Error( 'goecom_wc_missing', __( 'WooCommerce missing', 'goecom-tech' ) );
    }

    if ( ! defined( 'WOOCOMMERCE_CART' ) ) {
        define( 'WOOCOMMERCE_CART', true );
    }

    if ( function_exists( 'wc_load_cart' ) && ( ! WC()->session || ! WC()->customer || ! WC()->cart ) ) {
        wc_load_cart();
    }

    if ( ! WC()->cart ) {
        return new WP_Error( 'goecom_cart_unavailable', __( 'Cart unavailable. Please refresh the page and try again.', 'goecom-tech' ) );
    }

    if ( WC()->session && ! WC()->session->has_session() ) {
        WC()->session->set_customer_session_cookie( true );
    }

    return true;
}

/** Non-fatal nonce check so AJAX always returns JSON (never raw -1). */
function goecom_verify_ajax_nonce_or_error() {
    if ( check_ajax_referer( 'goecom-cart', 'nonce', false ) ) {
        return true;
    }

    wp_send_json_error( array(
        'code'    => 'bad_nonce',
        'message' => __( 'Your checkout session expired. Please try again.', 'goecom-tech' ),
        'nonce'   => wp_create_nonce( 'goecom-cart' ),
    ), 403 );
}

/** Convert current WooCommerce notices into one readable message. */
function goecom_wc_notice_message( $fallback ) {
    $notices = function_exists( 'wc_get_notices' ) ? wc_get_notices( 'error' ) : array();
    if ( function_exists( 'wc_clear_notices' ) ) {
        wc_clear_notices();
    }
    return ! empty( $notices ) && ! empty( $notices[0]['notice'] ) ? wp_strip_all_tags( $notices[0]['notice'] ) : $fallback;
}

/** Temporarily remove third-party BizMotion add-to-cart validation callbacks that break AJAX cart context. */
function goecom_suspend_bizmotion_add_to_cart_filters() {
    global $wp_filter;
    $hook = 'woocommerce_add_to_cart_validation';
    if ( empty( $wp_filter[ $hook ] ) || ! $wp_filter[ $hook ] instanceof WP_Hook ) {
        return array();
    }

    $removed = array();
    foreach ( $wp_filter[ $hook ]->callbacks as $priority => $callbacks ) {
        foreach ( $callbacks as $callback ) {
            $fn     = $callback['function'];
            $finger = '';
            if ( is_string( $fn ) ) {
                $finger = $fn;
            } elseif ( is_array( $fn ) ) {
                $finger = ( is_object( $fn[0] ) ? get_class( $fn[0] ) : (string) $fn[0] ) . '::' . (string) $fn[1];
            } elseif ( $fn instanceof Closure ) {
                try {
                    $ref    = new ReflectionFunction( $fn );
                    $finger = (string) $ref->getFileName();
                } catch ( Throwable $e ) {
                    $finger = '';
                }
            }
            if ( $finger && false !== stripos( $finger, 'bizmotion' ) ) {
                remove_filter( $hook, $fn, $priority );
                $removed[] = array( $fn, $priority, (int) $callback['accepted_args'] );
            }
        }
    }
    return $removed;
}

function goecom_restore_bizmotion_add_to_cart_filters( $removed ) {
    foreach ( (array) $removed as $item ) {
        add_filter( 'woocommerce_add_to_cart_validation', $item[0], $item[1], $item[2] );
    }
}

/** Apply posted billing fields to WC()->customer so shipping packages calculate per address. */
function goecom_apply_customer_from_post() {
    if ( ! function_exists( 'WC' ) || ! WC()->customer ) return;
    $map = array(
        'billing_country'   => 'set_billing_country',
        'billing_state'     => 'set_billing_state',
        'billing_postcode'  => 'set_billing_postcode',
        'billing_city'      => 'set_billing_city',
        'billing_address_1' => 'set_billing_address_1',
        'billing_address_2' => 'set_billing_address_2',
    );
    $shipping_map = array(
        'billing_country'   => 'set_shipping_country',
        'billing_state'     => 'set_shipping_state',
        'billing_postcode'  => 'set_shipping_postcode',
        'billing_city'      => 'set_shipping_city',
        'billing_address_1' => 'set_shipping_address_1',
        'billing_address_2' => 'set_shipping_address_2',
    );
    foreach ( $map as $key => $setter ) {
        if ( isset( $_POST[ $key ] ) ) {
            $val = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
            WC()->customer->{$setter}( $val );
            if ( isset( $shipping_map[ $key ] ) ) {
                WC()->customer->{$shipping_map[ $key ]}( $val );
            }
        }
    }
    WC()->customer->save();
}

/** Return available shipping methods for the cart (after customer location is set). */
function goecom_quick_shipping_methods() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->cart->needs_shipping() ) return array();
    WC()->cart->calculate_shipping();
    $packages = WC()->shipping()->get_packages();
    $chosen = WC()->session ? (array) WC()->session->get( 'chosen_shipping_methods' ) : array();
    $methods = array();
    foreach ( $packages as $idx => $package ) {
        if ( empty( $package['rates'] ) ) continue;
        foreach ( $package['rates'] as $rate_id => $rate ) {
            $methods[] = array(
                'id'     => $rate_id,
                'label'  => $rate->get_label(),
                'cost'   => goecom_fmt_price( (float) $rate->get_cost() ),
                'chosen' => isset( $chosen[ $idx ] ) && $chosen[ $idx ] === $rate_id,
            );
        }
        break; // popup uses single primary package
    }
    return $methods;
}

/** Build cart totals payload for the quick checkout modal */
function goecom_quick_cart_payload() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) return array( 'items' => array(), 'totals' => array(), 'shipping_methods' => array() );
    WC()->cart->calculate_totals();

    $items = array();
    $primary = null;
    $tracking_items = array();
    foreach ( WC()->cart->get_cart() as $key => $item ) {
        $product = $item['data'];
        if ( ! $product ) continue;
        $line_total    = (float) $item['line_subtotal'];
        $regular_total = (float) $product->get_regular_price() * (int) $item['quantity'];
        $unit_price    = (int) $item['quantity'] > 0 ? $line_total / (int) $item['quantity'] : (float) $product->get_price();
        $cat_terms     = get_the_terms( $product->get_id(), 'product_cat' );
        $category      = ( is_array( $cat_terms ) && ! empty( $cat_terms ) ) ? $cat_terms[0]->name : '';
        $entry = array(
            'key'      => $key,
            'title'    => $product->get_name(),
            'qty'      => (int) $item['quantity'],
            'price'    => goecom_fmt_price( $line_total ),
            'regular'  => $regular_total > $line_total ? goecom_fmt_price( $regular_total ) : '',
            'image'    => wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ),
            'product_id' => $product->get_id(),
            'sku'        => $product->get_sku(),
            'price_num'  => round( (float) $unit_price, 2 ),
            'category'   => $category,
        );
        $items[] = $entry;
        if ( $primary === null ) $primary = $entry;
        $tracking_items[] = array(
            'item_id'    => (string) $product->get_id(),
            'item_name'  => $product->get_name(),
            'item_sku'   => $product->get_sku(),
            'item_category' => $category,
            'price'      => round( (float) $unit_price, 2 ),
            'quantity'   => (int) $item['quantity'],
        );
    }

    $cart      = WC()->cart;
    $subtotal  = (float) $cart->get_subtotal();
    $discount  = (float) $cart->get_discount_total();
    $shipping  = $cart->needs_shipping() ? (float) $cart->get_shipping_total() : 0;
    $tax       = wc_tax_enabled() ? (float) $cart->get_total_tax() : 0;
    $total     = (float) $cart->get_total( 'edit' );

    $totals = array(
        array( 'label' => __( 'Subtotal', 'goecom-tech' ), 'value' => goecom_fmt_price( $subtotal ) ),
    );
    if ( $discount > 0 ) {
        $totals[] = array( 'label' => __( 'Discount', 'goecom-tech' ), 'value' => '− ' . goecom_fmt_price( $discount ), 'is_discount' => true );
    }
    if ( $cart->needs_shipping() ) {
        $totals[] = array( 'label' => __( 'Delivery', 'goecom-tech' ), 'value' => $shipping > 0 ? goecom_fmt_price( $shipping ) : __( 'Free', 'goecom-tech' ) );
    }
    if ( $tax > 0 ) {
        $totals[] = array( 'label' => __( 'Tax', 'goecom-tech' ), 'value' => goecom_fmt_price( $tax ) );
    }
    $totals[] = array( 'label' => __( 'Total', 'goecom-tech' ), 'value' => goecom_fmt_price( $total ), 'is_total' => true );

    return array(
        'items'            => $items,
        'primary'          => $primary,
        'totals'           => $totals,
        'shipping_methods' => goecom_quick_shipping_methods(),
        'needs_shipping'   => $cart->needs_shipping(),
        'tracking'         => array(
            'currency'      => get_woocommerce_currency(),
            'value'         => round( (float) $total, 2 ),
            'subtotal'      => round( (float) $subtotal, 2 ),
            'shipping'      => round( (float) $shipping, 2 ),
            'tax'           => round( (float) $tax, 2 ),
            'discount'      => round( (float) $discount, 2 ),
            'items'         => $tracking_items,
            'num_items'     => array_sum( wp_list_pluck( $tracking_items, 'quantity' ) ),
        ),
    );
}

/** AJAX: recalculate shipping based on posted billing fields + chosen rate */
function goecom_ajax_calc_shipping() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) || WC()->cart->is_empty() ) {
        wp_send_json_error( array( 'message' => is_wp_error( $cart_ready ) ? $cart_ready->get_error_message() : __( 'Cart unavailable', 'goecom-tech' ) ) );
    }
    goecom_apply_customer_from_post();
    if ( isset( $_POST['shipping_method'] ) && WC()->session ) {
        $rate_id = sanitize_text_field( wp_unslash( $_POST['shipping_method'] ) );
        WC()->session->set( 'chosen_shipping_methods', array( $rate_id ) );
    }
    WC()->cart->calculate_shipping();
    WC()->cart->calculate_totals();
    wp_send_json_success( goecom_quick_cart_payload() );
}
add_action( 'wp_ajax_goecom_calc_shipping',        'goecom_ajax_calc_shipping' );
add_action( 'wp_ajax_nopriv_goecom_calc_shipping', 'goecom_ajax_calc_shipping' );

/** AJAX: add to cart */
function goecom_ajax_add_to_cart() {
    // Public cart additions must keep working on cached product/home pages.
    // WooCommerce's own add-to-cart endpoint is nonce-less; keeping a hard
    // nonce check here caused cached/expired pages to return "-1", which the
    // frontend showed as the generic "Could not add to cart" message.
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) ) {
        wp_send_json_error( array( 'message' => $cart_ready->get_error_message() ) );
    }

    $product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $quantity     = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
    $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
    $variation    = array();
    $is_order_now = ! empty( $_POST['order_now'] );

    if ( ! $product_id ) {
        wp_send_json_error( array( 'message' => __( 'Invalid product. Please refresh the page and try again.', 'goecom-tech' ) ) );
    }

    foreach ( $_POST as $key => $value ) {
        if ( 0 === strpos( $key, 'attribute_' ) ) {
            $variation[ wc_clean( wp_unslash( $key ) ) ] = wc_clean( wp_unslash( $value ) );
        }
    }

    $product = wc_get_product( $product_id );
    if ( $product && $product->is_type( 'variation' ) ) {
        $variation_id = $product_id;
        $product_id   = $product->get_parent_id();
        $product      = wc_get_product( $product_id );
    }

    if ( ! $product ) {
        wp_send_json_error( array( 'message' => __( 'Product not found. Please refresh the page and try again.', 'goecom-tech' ) ) );
    }
    if ( ! $product->is_purchasable() ) {
        wp_send_json_error( array( 'message' => __( 'This product cannot be purchased right now.', 'goecom-tech' ) ) );
    }
    if ( ! $product->is_in_stock() ) {
        wp_send_json_error( array( 'message' => __( 'This product is currently out of stock.', 'goecom-tech' ) ) );
    }
    if ( $product->is_type( 'variable' ) && ! $variation_id ) {
        wp_send_json_error( array( 'message' => __( 'Please choose product options before ordering.', 'goecom-tech' ) ) );
    }

    // For Order Now, clear cart so summary contains ONLY this product
    if ( $is_order_now ) {
        WC()->cart->empty_cart();
    }

    $_REQUEST['add-to-cart'] = $variation_id ? $variation_id : $product_id;
    $_POST['add-to-cart']    = $variation_id ? $variation_id : $product_id;

    // Clear any pre-existing notices so we can capture only this add_to_cart's error
    wc_clear_notices();
    $added = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation );
    $first_error_msg = '';
    if ( ! $added && has_filter( 'woocommerce_add_to_cart_validation' ) ) {
        $first_error_msg = goecom_wc_notice_message( '' );
        if ( ! $first_error_msg || false !== stripos( $first_error_msg, 'could not add' ) || false !== stripos( $first_error_msg, 'cart' ) ) {
            $removed = goecom_suspend_bizmotion_add_to_cart_filters();
            if ( ! empty( $removed ) ) {
                wc_clear_notices();
                $added = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation );
                goecom_restore_bizmotion_add_to_cart_filters( $removed );
                $first_error_msg = '';
            }
        }
    }
    if ( ! $added ) {
        $msg = $first_error_msg ? $first_error_msg : goecom_wc_notice_message( __( 'Could not add to cart', 'goecom-tech' ) );
        wp_send_json_error( array( 'message' => $msg ) );
    }
    wc_clear_notices();
    wp_send_json_success( array_merge( array(
        'count'        => WC()->cart->get_cart_contents_count(),
        'message'      => __( 'Added to cart', 'goecom-tech' ),
        'cart_url'     => wc_get_cart_url(),
        'checkout_url' => wc_get_checkout_url(),
        'fragments'    => apply_filters( 'woocommerce_add_to_cart_fragments', array() ),
        'cart_hash'    => WC()->cart->get_cart_hash(),
        'nonce'        => wp_create_nonce( 'goecom-cart' ),
    ), goecom_quick_cart_payload() ) );
}
add_action( 'wp_ajax_goecom_add_to_cart', 'goecom_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_goecom_add_to_cart', 'goecom_ajax_add_to_cart' );

/** AJAX: get current cart payload */
function goecom_ajax_get_cart() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) ) {
        wp_send_json_error( array( 'message' => $cart_ready->get_error_message() ) );
    }
    wp_send_json_success( goecom_quick_cart_payload() );
}
add_action( 'wp_ajax_goecom_get_cart', 'goecom_ajax_get_cart' );
add_action( 'wp_ajax_nopriv_goecom_get_cart', 'goecom_ajax_get_cart' );

/** AJAX: apply coupon */
function goecom_ajax_apply_coupon() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) ) {
        wp_send_json_error( array( 'message' => $cart_ready->get_error_message() ) );
    }
    $code = isset( $_POST['coupon'] ) ? wc_clean( wp_unslash( $_POST['coupon'] ) ) : '';
    if ( ! $code ) wp_send_json_error( array( 'message' => __( 'Enter a coupon code.', 'goecom-tech' ) ) );
    $applied = WC()->cart->apply_coupon( $code );
    if ( ! $applied ) {
        $msg = goecom_wc_notice_message( __( 'Coupon could not be applied.', 'goecom-tech' ) );
        wp_send_json_error( array_merge( array( 'message' => $msg ), goecom_quick_cart_payload() ) );
    }
    wc_clear_notices();
    wp_send_json_success( array_merge( array( 'message' => __( 'Coupon applied!', 'goecom-tech' ) ), goecom_quick_cart_payload() ) );
}
add_action( 'wp_ajax_goecom_apply_coupon', 'goecom_ajax_apply_coupon' );
add_action( 'wp_ajax_nopriv_goecom_apply_coupon', 'goecom_ajax_apply_coupon' );

/** AJAX: place order from quick checkout modal */
function goecom_ajax_place_order() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) ) {
        wp_send_json_error( array( 'message' => $cart_ready->get_error_message() ) );
    }
    if ( WC()->cart->is_empty() ) {
        wp_send_json_error( array( 'message' => __( 'Your cart is empty', 'goecom-tech' ) ) );
    }

    // Collect every billing_*/shipping_* field that was posted (works with Checkout Field Editor).
    $billing  = array();
    $shipping = array();
    foreach ( $_POST as $key => $val ) {
        if ( ! is_string( $key ) ) continue;
        if ( strpos( $key, 'billing_' ) === 0 ) {
            $billing[ substr( $key, 8 ) ] = is_array( $val ) ? array_map( 'sanitize_text_field', wp_unslash( $val ) ) : sanitize_text_field( wp_unslash( $val ) );
        } elseif ( strpos( $key, 'shipping_' ) === 0 && $key !== 'shipping_method' ) {
            $shipping[ substr( $key, 9 ) ] = is_array( $val ) ? array_map( 'sanitize_text_field', wp_unslash( $val ) ) : sanitize_text_field( wp_unslash( $val ) );
        }
    }
    $notes           = isset( $_POST['order_comments'] ) ? sanitize_textarea_field( wp_unslash( $_POST['order_comments'] ) ) : '';
    $payment         = isset( $_POST['payment_method'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method'] ) ) : '';
    $shipping_method = isset( $_POST['shipping_method'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_method'] ) ) : '';

    // Validate WC's required billing fields, dynamically.
    $required = WC()->checkout()->get_checkout_fields( 'billing' );
    foreach ( $required as $key => $field ) {
        if ( empty( $field['required'] ) ) continue;
        $short = substr( $key, 8 ); // strip "billing_"
        if ( empty( $billing[ $short ] ) ) {
            wp_send_json_error( array(
                'message' => sprintf( __( '%s is required.', 'goecom-tech' ), wp_strip_all_tags( $field['label'] ?? $key ) ),
            ) );
        }
    }
    if ( empty( $billing['email'] ) ) {
        $billing['email'] = 'guest+' . wp_generate_password( 6, false ) . '@' . wp_parse_url( home_url(), PHP_URL_HOST );
        $_POST['billing_email'] = $billing['email'];
    }
    if ( ! isset( $billing['country'] ) || ! $billing['country'] ) {
        $billing['country'] = WC()->countries ? WC()->countries->get_base_country() : 'BD';
        $_POST['billing_country'] = $billing['country'];
    }

    // Quick checkout does not show a separate shipping address by default.
    // Populate shipping fields from billing so shipping/API plugins receive
    // the same shape they expect from the native WooCommerce checkout.
    if ( empty( $shipping ) ) {
        $shipping = $billing;
        foreach ( $billing as $short_key => $value ) {
            if ( ! isset( $_POST[ 'shipping_' . $short_key ] ) ) {
                $_POST[ 'shipping_' . $short_key ] = $value;
            }
        }
    }

    // Apply customer location & chosen shipping method to session before calculating.
    goecom_apply_customer_from_post();
    if ( $shipping_method && WC()->session ) {
        WC()->session->set( 'chosen_shipping_methods', array( $shipping_method ) );
    }

    $available_gateways = WC()->payment_gateways ? WC()->payment_gateways->get_available_payment_gateways() : array();
    if ( ! $payment || ! isset( $available_gateways[ $payment ] ) ) {
        $payment = $available_gateways ? array_key_first( $available_gateways ) : '';
    }

    try {
        WC()->cart->calculate_shipping();
        WC()->cart->calculate_totals();

        // Validate shipping selection if cart needs shipping.
        if ( WC()->cart->needs_shipping() ) {
            $packages = WC()->shipping()->get_packages();
            $valid_ids = array();
            foreach ( $packages as $pkg ) {
                if ( ! empty( $pkg['rates'] ) ) {
                    foreach ( $pkg['rates'] as $rid => $r ) $valid_ids[] = $rid;
                }
            }
            if ( ! $valid_ids ) {
                wp_send_json_error( array( 'message' => __( 'No shipping methods available for this address.', 'goecom-tech' ) ) );
            }
            if ( ! $shipping_method || ! in_array( $shipping_method, $valid_ids, true ) ) {
                wp_send_json_error( array( 'message' => __( 'Please select a shipping method.', 'goecom-tech' ) ) );
            }
        }

        if ( $payment ) {
            $_POST['payment_method'] = $payment;
        }

        $checkout    = WC()->checkout();
        $posted_data = method_exists( $checkout, 'get_posted_data' ) ? $checkout->get_posted_data() : array();
        if ( $notes ) {
            $posted_data['order_comments'] = $notes;
        }

        $order_id = $checkout->create_order( $posted_data );
        if ( is_wp_error( $order_id ) ) {
            wp_send_json_error( array( 'message' => $order_id->get_error_message() ) );
        }

        $order = wc_get_order( $order_id );
        if ( ! $order ) {
            wp_send_json_error( array( 'message' => __( 'Order could not be created. Please try again.', 'goecom-tech' ) ) );
        }

        // Save extra checkout-field-editor / custom fields posted as billing_*/shipping_* but
        // not part of WC's address arrays (e.g. plugin-added fields). They were already
        // included in $billing via the loop above, but WC ignores unknown keys in set_address.
        // Persist them as order meta so admin still sees them.
        $known_billing_keys  = array( 'first_name','last_name','company','address_1','address_2','city','state','postcode','country','email','phone' );
        foreach ( $billing as $k => $v ) {
            if ( ! in_array( $k, $known_billing_keys, true ) && $v !== '' ) {
                $order->update_meta_data( '_billing_' . $k, $v );
            }
        }

        $order->save();

        /** Fire the same hook native WooCommerce checkout fires for API/courier plugins. */
        do_action( 'woocommerce_checkout_order_processed', $order->get_id(), $posted_data, $order );

        // Default redirect: order-received (thank-you) page
        $redirect = $order->get_checkout_order_received_url();

        // Let the gateway override (e.g. bKash redirect to payment page)
        if ( $payment && isset( $available_gateways[ $payment ] ) ) {
            $process = $available_gateways[ $payment ]->process_payment( $order->get_id() );
            if ( is_array( $process ) && ! empty( $process['redirect'] ) && 'success' === ( $process['result'] ?? '' ) ) {
                $redirect = $process['redirect'];
            } elseif ( is_array( $process ) && isset( $process['result'] ) && 'failure' === $process['result'] ) {
                wp_send_json_error( array( 'message' => goecom_wc_notice_message( __( 'Payment could not be processed. Please try again.', 'goecom-tech' ) ) ) );
            }
        } else {
            $order->update_status( 'pending', __( 'Order placed via Quick Checkout.', 'goecom-tech' ) );
        }

        WC()->cart->empty_cart();

        wp_send_json_success( array(
            'redirect' => $redirect,
            'order_id' => $order->get_id(),
            'message'  => __( 'Order placed successfully!', 'goecom-tech' ),
        ) );
    } catch ( Throwable $e ) {
        wp_send_json_error( array( 'message' => $e->getMessage() ) );
    }
}
add_action( 'wp_ajax_goecom_place_order', 'goecom_ajax_place_order' );
add_action( 'wp_ajax_nopriv_goecom_place_order', 'goecom_ajax_place_order' );

/** AJAX: cart fragments (count) */
function goecom_cart_fragments( $fragments ) {
    if ( ! function_exists( 'WC' ) ) return $fragments;
    ob_start();
    ?>
    <span class="ge-cart-count" data-ge-cart-count><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
    <?php
    $fragments['span.ge-cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'goecom_cart_fragments' );

/* === v1.6.3 — Wishlist AJAX renderer === */
add_action( 'wp_ajax_goecom_get_wishlist',        'goecom_ajax_get_wishlist' );
add_action( 'wp_ajax_nopriv_goecom_get_wishlist', 'goecom_ajax_get_wishlist' );
function goecom_ajax_get_wishlist() {
    check_ajax_referer( 'goecom_cart', 'nonce' );
    if ( ! function_exists( 'wc_get_products' ) ) wp_send_json_error( array( 'message' => 'WooCommerce required' ) );

    $raw = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ids'] ) ) : '';
    $ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
    if ( empty( $ids ) ) wp_send_json_success( array( 'html' => '' ) );

    $args = array( 'include' => $ids, 'limit' => 50, 'status' => 'publish' );
    $products = wc_get_products( $args );
    if ( empty( $products ) ) wp_send_json_success( array( 'html' => '' ) );

    ob_start();
    echo '<ul class="products columns-4">';
    foreach ( $products as $product ) {
        $GLOBALS['product'] = $product;
        wc_get_template_part( 'content', 'product' );
    }
    echo '</ul>';
    wp_send_json_success( array( 'html' => ob_get_clean() ) );
}

/* === v1.7.3 — Update quantity of primary cart item from quick checkout === */
function goecom_ajax_update_qty() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) || WC()->cart->is_empty() ) {
        wp_send_json_error( array( 'message' => is_wp_error( $cart_ready ) ? $cart_ready->get_error_message() : __( 'Cart unavailable', 'goecom-tech' ) ) );
    }
    $qty = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
    $cart_items = WC()->cart->get_cart();
    if ( empty( $cart_items ) ) {
        wp_send_json_error( array( 'message' => __( 'Empty cart', 'goecom-tech' ) ) );
    }
    // Update the most recent item (top of summary)
    $keys = array_keys( $cart_items );
    $primary_key = end( $keys );
    WC()->cart->set_quantity( $primary_key, $qty, true );
    WC()->cart->calculate_totals();
    wp_send_json_success( array_merge(
        array( 'count' => WC()->cart->get_cart_contents_count() ),
        goecom_quick_cart_payload()
    ) );
}
add_action( 'wp_ajax_goecom_update_qty',        'goecom_ajax_update_qty' );
add_action( 'wp_ajax_nopriv_goecom_update_qty', 'goecom_ajax_update_qty' );

/* === v1.14.0 — Capture partially entered quick-checkout details as an abandoned lead
 * when the popup is closed without placing an order. Populates WC customer/session with
 * billing data and fires the standard WooCommerce checkout update hooks so third-party
 * abandoned-cart / lead-capture plugins (Tyche Abandoned Cart, CartFlows, BizMotion,
 * FunnelKit etc.) pick up the entry exactly like on the native checkout page. */
function goecom_ajax_capture_abandoned() {
    goecom_verify_ajax_nonce_or_error();
    $cart_ready = goecom_ensure_wc_cart_context();
    if ( is_wp_error( $cart_ready ) ) {
        wp_send_json_error( array( 'message' => $cart_ready->get_error_message() ) );
    }
    if ( WC()->cart->is_empty() ) {
        wp_send_json_success( array( 'skipped' => 'empty_cart' ) );
    }

    if ( isset( $_POST['post_data'] ) && is_string( $_POST['post_data'] ) ) {
        parse_str( wp_unslash( $_POST['post_data'] ), $posted_checkout_data );
        foreach ( (array) $posted_checkout_data as $key => $value ) {
            if ( ! isset( $_POST[ $key ] ) ) {
                $_POST[ $key ] = $value;
            }
        }
    }

    $data = array();
    foreach ( $_POST as $key => $value ) {
        if ( ! is_string( $key ) ) continue;
        if (
            0 === strpos( $key, 'billing_' ) ||
            0 === strpos( $key, 'shipping_' ) ||
            in_array( $key, array( 'order_comments', 'payment_method', 'ship_to_different_address', 'shipping_method', 'terms', 'terms-field' ), true )
        ) {
            if ( is_array( $value ) ) {
                $data[ $key ] = array_map( 'wc_clean', wp_unslash( $value ) );
            } else {
                $data[ $key ] = wc_clean( wp_unslash( $value ) );
            }
        }
    }

    // Require at least one identifiable piece so we don't spam empty rows.
    $has_identity = false;
    foreach ( array( 'billing_email', 'billing_phone', 'billing_first_name', 'billing_last_name' ) as $k ) {
        if ( ! empty( $data[ $k ] ) ) { $has_identity = true; break; }
    }
    if ( ! $has_identity ) {
        wp_send_json_success( array( 'skipped' => 'no_identity' ) );
    }

    // Populate WC customer object (session-backed). Abandoned cart plugins usually read from here first.
    $customer = WC()->customer;
    if ( $customer ) {
        $setters = array(
            'billing_first_name'  => 'set_billing_first_name',
            'billing_last_name'   => 'set_billing_last_name',
            'billing_company'     => 'set_billing_company',
            'billing_email'       => 'set_billing_email',
            'billing_phone'       => 'set_billing_phone',
            'billing_country'     => 'set_billing_country',
            'billing_state'       => 'set_billing_state',
            'billing_city'        => 'set_billing_city',
            'billing_address_1'   => 'set_billing_address_1',
            'billing_address_2'   => 'set_billing_address_2',
            'billing_postcode'    => 'set_billing_postcode',
            'shipping_first_name' => 'set_shipping_first_name',
            'shipping_last_name'  => 'set_shipping_last_name',
            'shipping_company'    => 'set_shipping_company',
            'shipping_country'    => 'set_shipping_country',
            'shipping_state'      => 'set_shipping_state',
            'shipping_city'       => 'set_shipping_city',
            'shipping_address_1'  => 'set_shipping_address_1',
            'shipping_address_2'  => 'set_shipping_address_2',
            'shipping_postcode'   => 'set_shipping_postcode',
        );
        foreach ( $setters as $key => $method ) {
            if ( isset( $data[ $key ] ) && $data[ $key ] !== '' && method_exists( $customer, $method ) ) {
                $customer->{$method}( $data[ $key ] );
            }
        }
        // Mirror billing to shipping when quick modal has no separate shipping address.
        if ( empty( $data['ship_to_different_address'] ) ) {
            $mirror = array(
                'billing_first_name' => 'set_shipping_first_name',
                'billing_last_name'  => 'set_shipping_last_name',
                'billing_company'    => 'set_shipping_company',
                'billing_country'    => 'set_shipping_country',
                'billing_state'      => 'set_shipping_state',
                'billing_city'       => 'set_shipping_city',
                'billing_address_1'  => 'set_shipping_address_1',
                'billing_address_2'  => 'set_shipping_address_2',
                'billing_postcode'   => 'set_shipping_postcode',
            );
            foreach ( $mirror as $key => $method ) {
                if ( ! empty( $data[ $key ] ) && method_exists( $customer, $method ) ) {
                    $customer->{$method}( $data[ $key ] );
                }
            }
        }
        $customer->save();
    }

    // Recalculate so cart-based trackers see accurate totals.
    WC()->cart->calculate_totals();

    // Reproduce the $post_data payload WC posts on every checkout keypress so plugins hooked
    // into woocommerce_checkout_update_order_review receive the expected shape.
    $post_data = http_build_query( $data );
    $_POST['post_data'] = $post_data;
    parse_str( $post_data, $parsed );
    foreach ( (array) $parsed as $k => $v ) {
        if ( ! isset( $_POST[ $k ] ) ) {
            $_POST[ $k ] = $v;
        }
    }

    do_action( 'woocommerce_checkout_update_order_review', $post_data );

    /**
     * Fires when the GoEcom quick checkout popup is closed with partial data.
     * Custom plugins can hook here to log an abandoned order/lead.
     *
     * @param array $data Sanitized billing/shipping fields entered by the user.
     */
    do_action( 'goecom_quick_checkout_abandoned', $data );

    wp_send_json_success( array( 'captured' => true ) );
}
add_action( 'wp_ajax_goecom_capture_abandoned',        'goecom_ajax_capture_abandoned' );
add_action( 'wp_ajax_nopriv_goecom_capture_abandoned', 'goecom_ajax_capture_abandoned' );
