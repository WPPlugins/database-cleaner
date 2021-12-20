<?php

class Meow_DBCLNR_Support_Actions_Scheduler {

  public function __construct() {
		add_action( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ) );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['actionscheduler_actions', 'actionscheduler_claims', 'actionscheduler_groups', 'actionscheduler_logs'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Actions Scheduler", 'slugs' => [ 'woocommerce', 'wpforms-lite', 'notes' => 'Used by the Action Scheduler Librairies implemented by various plugins.' ] ];
    }
    return $tables;
  }

}