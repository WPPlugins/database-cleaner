<?php

class Meow_DBCLNR_Support_Ninja_Forms {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {

    // Ninja Forms
    $support_tables = ['nf3_field_meta', 'nf3_upgrades', 'nf3_forms', 'nf3_objects', 'nf3_object_meta',
      'nf3_actions', 'nf3_action_meta', 'nf3_relationships', 'nf3_chunks', 'nf3_fields', 'nf3_form_meta' ];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Ninja Forms",  'slugs' => [ 'ninja-forms' ] ];
    }

    return $tables;
  }

}