<?php

class Meow_DBCLNR_Support_WP_Data_Access {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['wpda_project_table', 'wpda_csv_uploads', 'wpda_table_design', 'wpda_logging', 
      'wpda_table_settings', 'wpda_media', 'wpda_menus', 'wpda_project', 'wpda_project_page', 'wpda_publisher'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "WP Data Access", 'slugs' => [ 'wp-data-access' ] ];
    }
    return $tables;
  }

}