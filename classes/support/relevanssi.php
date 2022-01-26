<?php

class Meow_DBCLNR_Support_Relevanssi {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['relevanssi', 'relevanssi_log'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Relevanssi", 'slugs' => [ 'relevanssi' ] ];
    }
    return $tables;
  }

}