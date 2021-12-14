<?php

class Meow_DBCLNR_Support
{
	public $admin = null;
	public $is_rest = false;
	public $is_cli = false;
	public $site_url = null;
  public $prefix = "";
  public $active_plugins = null;

  // Tables

  static public $table_to_plugin = [
    'mclean_scan' => [ 
      'plugin' => "Media Cleaner",
      'slugs' => [ 'media_cleaner', 'media-cleaner-pro' ]
    ],
    'mclean_refs' => [ 
      'plugin' => "Media Cleaner",
      'slugs' => [ 'media_cleaner', 'media-cleaner-pro' ]
    ],
    'yoast_seo_links' => [ 
      'plugin' => "Yoast SEO",
      'slugs' => [ 'wordpress-seo' ]
    ],
    'yoast_seo_meta' => [ 
      'plugin' => "Yoast SEO",
      'slugs' => [ 'wordpress-seo' ]
    ]
  ];

  static public $core_tables = [ 'postmeta', 'posts',
    'terms', 'termmeta', 'term_relationships', 'term_taxonomy',
    'usermeta', 'users', 'commentmeta', 'comments', 'links', 'options'
  ];

  // Post Types

  static public $post_type_to_plugin = [
  ];

  static public $core_post_types = [ 'attachment', 'page', 'post', 'revision' ];

	public function __construct( $core ) {
    global $wpdb;
    $this->core = $core;
    $this->prefix = $wpdb->prefix;
    add_filter( 'check_table_info', array( $this, 'check_table_info' ), 10, 1 );
		add_filter( 'check_post_type_info', array( $this, 'check_post_type_info' ), 10, 1 );
	}

  function get_active_plugins_list() {
    if ( $this->active_plugins === null ) {
      $this->active_plugins = (array)get_option( 'active_plugins', [] );
      foreach ( $this->active_plugins as &$plugin ) {
        $plugin = dirname( $plugin );
      }
    }
    return $this->active_plugins;
  }

  function check_support( $item_name, $support_table ) {
    if ( array_key_exists( $item_name, $support_table ) ) {
      $plugin = $support_table[$item_name];
      foreach ( $plugin['slugs'] as $slug ) {
        if ( in_array( $slug, $this->get_active_plugins_list() ) ) {
          return [ 'status' => 'ok', 'message' => "{$plugin['plugin']}" ];
        }
      }
      return [ 'status' => 'warn', 'message' => "{$plugin['plugin']} (not active)" ];
    }
    return [ 'status' => 'info', 'message' => "No info. If you know by which plugin this is used, let me know through the WP forums. Click on the icon to access them. Thank you!" ];
  }

  function check_table_info( $table_name )
	{
    // Remove the prefix (to original the real table name)
    if ( strpos( $table_name, $this->prefix ) === 0 ) {
      $table_name = substr( $table_name, strlen( $this->prefix ) );
    }

    if ( in_array( $table_name, self::$core_tables ) ) {
      return [ 'status' => 'ok', 'message' => "WordPress" ];
    }

    return $this->check_support( $table_name, self::$table_to_plugin );
	}

	function check_post_type_info( $post_type ) {
		if ( in_array( $post_type, self::$core_post_types ) ) {
      return [ 'status' => 'ok', 'message' => "WordPress" ];
    }
    return $this->check_support( $post_type, self::$post_type_to_plugin );
	}
}