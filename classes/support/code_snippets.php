<?php

class Meow_DBCLNR_Support_Code_Snippets {

  public function __construct() {
		add_action( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ) );
	}

  function table_to_plugin( $tables ) {
    $support_tables = ['snippets', 'ms_snippets'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Code Snippets", 'slugs' => [ 'code-snippets' ] ];
    }
    return $tables;
  }

}