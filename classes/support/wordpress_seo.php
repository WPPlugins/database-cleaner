<?php

class Meow_DBCLNR_Support_WordPress_SEO {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['yoast_seo_links', 'yoast_seo_meta'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Yoast SEO", 'slugs' => [ 'wordpress-seo' ] ];
    }
    return $tables;
  }

}