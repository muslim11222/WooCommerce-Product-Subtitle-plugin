<?php
/**
 * Plugin Name: WooCommerce Product Subtitle
 * Plugin URI: https://woocommerce.com/products/woocommerce-product-subtitle/
 * Description: Adds a subtitle field to products in WooCommerce.
 * Version: 1.6.0
 * 
 */

 if( !defined('ABSPATH') ) {
     exit; // Exit if accessed directly
 }

 //Define plugin path
 define('WPS_PLUGIN_PATH', plugin_dir_path(__FILE__));

 //include main class file
 require_once WPS_PLUGIN_PATH . 'includes/class-wps.php';
 
 //initialize the plugin
 function wcps_init_plugin() {
     if( class_exists('WooCommerce') ) {
         new WC_Product_Subtitle();
     }
 }

 add_action('plugins_loaded', 'wcps_init_plugin');
?>