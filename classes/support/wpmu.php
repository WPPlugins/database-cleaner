<?php

class Meow_DBCLNR_Support_WPMU {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
    // add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'post_type_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {

    // Husle
    $support_tables = ['hustle_modules', 'hustle_modules_meta' ];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Hustle",  'slugs' => [ 'hustle', 'hustle-pro' ] ];
    }

    return $tables;
  }

  // function post_type_to_plugin( $post_types ) {
  //   $plugin_post_types = ['nf_sub'];
  //   foreach ( $plugin_post_types as $post_type ) {
  //     $post_types[$post_type] = [ 'plugin' => "Ninja Forms", 'slugs' => [ 'ninja-forms' ] ];
  //   }
  //   return $post_types;
  // }

}