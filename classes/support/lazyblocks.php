<?php

class Meow_DBCLNR_Support_LazyBlocks {

  public function __construct() {
    add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'post_type_to_plugin' ), 10, 1 );
	}

  function post_type_to_plugin( $post_types ) {
    $plugin_post_types = ['lazyblocks'];
    foreach ( $plugin_post_types as $post_type ) {
      $post_types[$post_type] = [ 'plugin' => "Lazy Blocks", 'slugs' => [ 'lazy-blocks' ] ];
    }
    return $post_types;
  }

}