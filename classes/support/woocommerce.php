<?php

class Meow_DBCLNR_Support_WooCommerce {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'post_type_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $woo_tables = ['woocommerce_sessions', 'woocommerce_api_keys', 'woocommerce_attribute_taxonomies', 
      'woocommerce_downloadable_product_permissions', 'woocommerce_order_items', 'woocommerce_order_itemmeta',
      'woocommerce_tax_rates', 'woocommerce_tax_rate_locations', 'woocommerce_shipping_zones',
      'woocommerce_shipping_zone_locations', 'woocommerce_shipping_zone_methods', 'woocommerce_payment_tokens',
      'woocommerce_payment_tokenmeta', 'woocommerce_log', 'wc_webhooks', 'wc_download_log', 'wc_product_meta_lookup',
      'wc_tax_rate_classes', 'wc_order_product_lookup', 'wc_order_stats', 'wc_customer_lookup', 'wc_order_coupon_lookup',
      'wc_order_tax_lookup', 'wc_admin_notes', 'wc_admin_note_actions', 'wc_category_lookup', 'wc_reserved_stock'];
    foreach ( $woo_tables as $table ) {
      $tables[$table] = [ 'plugin' => "WooCommerce", 'slugs' => [ 'woocommerce' ] ];
    }
    return $tables;
  }

  function post_type_to_plugin( $post_types ) {
    $woo_post_types = ['product', 'shop_coupon', 'shop_order', 'shop_order_refund'];
    foreach ( $woo_post_types as $post_type ) {
      $post_types[$post_type] = [ 'plugin' => "WooCommerce", 'slugs' => [ 'woocommerce' ] ];
    }
    return $post_types;
  }

}