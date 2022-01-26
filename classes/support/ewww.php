<?php

class Meow_DBCLNR_Support_EWWW {

  public function __construct() {
		add_filter( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ), 10, 1 );
	}

  function table_to_plugin( $tables ) {
    $tables['ewwwio_images'] = [ 
      'plugin' => "EWWW Image Optimizer",
      'slugs' => [ 'ewww-image-optimizer' ]
    ];
    return $tables;
  }

}