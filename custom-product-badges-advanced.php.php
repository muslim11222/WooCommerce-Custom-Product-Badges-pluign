<?php
/**
 * Plugin Name: Custom Product Badges Advanced
 * Plugin URI: https://example.com/custom-product-badges-advanced
 * Description: A plugin to add custom badges to WooCommerce products.
 * Version: 1.0.1
 * Author: Your Name
 * Author URI: https://example.com
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if ( ! class_exists( 'CPB_Badges_Advanced' ) ) :

class CPB_Badges_Advanced {

    private $badge_settings = array(
        'sale' => array('text' => 'Sale'),
        'new'  => array('text' => 'New'),
        'hot'  => array('text' => 'Hot'),
        'position' => array('top' => '10px', 'left' => '10px')
    );

    public function __construct() {
        add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'display_badges' ), 10 );
        add_action( 'woocommerce_before_single_product_summary', array( $this, 'display_badges' ), 10 );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    public function display_badges() {
    global $product;

    $badges = array();

    // Sale badge
    if ( $product->is_on_sale() ) {
        $badges[] = '<span class="cpb-badge sale-badge">' . esc_html( $this->badge_settings['sale']['text'] ) . '</span>';
    }

    // New badge (last 30 days)
    $date_created = $product->get_date_created(); // WC_DateTime object
    if ( $date_created ) {
        $post_date = $date_created->getTimestamp(); // convert to timestamp
        if ( time() - $post_date <= 30 * DAY_IN_SECONDS ) {
            $badges[] = '<span class="cpb-badge new-badge">' . esc_html( $this->badge_settings['new']['text'] ) . '</span>';
        }
    }

    // Hot badge (sales > 10)
    $total_sales = $product->get_total_sales();
    if ( $total_sales > 10 ) {
        $badges[] = '<span class="cpb-badge hot-badge">' . esc_html( $this->badge_settings['hot']['text'] ) . '</span>';
    }

    if ( ! empty( $badges ) ) {
        echo '<div class="cpb-badge-wrapper">' . implode( ' ', $badges ) . '</div>';
    }
}


    public function enqueue_styles() {
        wp_enqueue_style( 'cpb-badges-advanced', plugin_dir_url( __FILE__ ) . 'style.css' );
    }

}

// Initialize plugin
new CPB_Badges_Advanced();

endif;
