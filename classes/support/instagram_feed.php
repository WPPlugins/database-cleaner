<?php

class Meow_DBCLNR_Support_Instagram_Feed {

  public function __construct() {
		add_action( 'dbclnr_table_to_plugin', array( $this, 'table_to_plugin' ) );
	}

  function table_to_plugin( $tables ) {
    $tables['sbi_instagram_posts'] = [ 
      'plugin' => "Instagram Feed",
      'slugs' => [ 'instagram-feed', 'instagram-feed-pro' ]
    ];
    return $tables;
  }

}