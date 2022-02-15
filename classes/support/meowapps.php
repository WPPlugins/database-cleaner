<?php

class Meow_DBCLNR_Support_MeowApps {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    // Photo Engine
    $support_tables = ['lrsync', 'lrsync_meta', 'lrsync_relations', 'lrsync_collections'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Photo Engine", 'slugs' => [ 'wplr-sync' ] ];
    }

    // Media Cleaner
    $support_tables = ['mclean_scan', 'mclean_refs'];
    foreach ( $support_tables as $table ) {
      $tables[$table] = [ 'plugin' => "Media Cleaner", 'slugs' => [ 'media-cleaner', 'media-cleaner-pro' ] ];
    }

    return $tables;
  }

}