<?php

class Meow_DBCLNR_Support_Actions_Scheduler {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_option_to_plugin', array( $this, 'option_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['actionscheduler_actions', 'actionscheduler_claims', 'actionscheduler_groups', 'actionscheduler_logs'];
    foreach ( $support_tables as $table ) {
      $tables[$table][] = [
        'plugin' => "Various Plugins", 
        'slugs' => [ 'woocommerce', 'wpforms-lite' ],
        'notes' => 'Used by the Action Scheduler Librairies implemented by various plugins.'
      ];
    }
    return $tables;
  }

  function option_to_plugin( $options ) {
    $support_options = ['schema-ActionScheduler_StoreSchema', 'schema-ActionScheduler_LoggerSchema'];
    foreach ( $support_options as $option ) {
      $options[$option][] = [
        'plugin' => "Various Plugins", 
        'slugs' => [ 'woocommerce', 'wpforms-lite' ],
        'notes' => 'Used by the Action Scheduler Librairies implemented by various plugins.'
      ];
    }
    return $options;
  }

}