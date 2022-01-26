<?php

class Meow_DBCLNR_Support_BlogVault {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['bv_activities_store', 'bv_fw_requests', 'bv_lp_requests', 'bv_ip_store'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "BlogVault", 'slugs' => [ 'blogvault-real-time-backup' ] ];
    }
    return $tables;
  }

}