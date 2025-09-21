<?php
if( !defined('ABSPATH') ) {
    exit; // Exit if accessed directly
}

class WC_Product_Subtitle {

    public function __construct() {
        // Admin product edit page a field add
        add_action('woocommerce_product_options_general_product_data', [ $this, 'wcps_add_subtitle_field' ]);

        // Save subtitle field
        add_action('woocommerce_process_product_meta', [ $this, 'wcps_save_subtitle_field' ]);

        // Frontend display subtitle
        add_action('woocommerce_single_product_summary', [ $this, 'wcps_display_subtitle' ], 6 );
    }

    // Frontend display
    public function wcps_display_subtitle() {
        global $product;
        $subtitle = get_post_meta( $product->get_id(), '_wcps_product_subtitle', true );
        if( $subtitle ) {
            echo '<h4 class="product-subtitle" style="margin:5px 0;color:#666;">' . esc_html( $subtitle ) . '</h4>';
        }
    }

    // Save field
    public function wcps_save_subtitle_field( $post_id ) {
        if( isset($_POST['_wcps_product_subtitle']) ) {
            $subtitle = sanitize_text_field($_POST['_wcps_product_subtitle']);
            update_post_meta($post_id, '_wcps_product_subtitle', $subtitle);
        }
    }

    // Add admin field
    public function wcps_add_subtitle_field() {
        global $post;
        woocommerce_wp_text_input( [
            'id' => '_wcps_product_subtitle',
            'label' => __('Product Subtitle', 'woocommerce-product-subtitle'),
            'placeholder' => 'Enter product subtitle here',
            'desc_tip' => true,
            'description' => __('Enter the product subtitle here.', 'woocommerce-product-subtitle'),
            'value' => get_post_meta($post->ID, '_wcps_product_subtitle', true),
        ] );
    }
}
?>
