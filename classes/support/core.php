<?php

class Meow_DBCLNR_Support_Core {
  protected $theme_slug = null;

  public function __construct() {
    new Meow_DBCLNR_Support_Actions_Scheduler();
    new Meow_DBCLNR_Support_Litespeed();
    new Meow_DBCLNR_Support_MeowApps();

    add_filter( 'dbclnr_table_to_plugin', array( $this, 'core_table_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_table_to_plugin', array( $this, 'manual_table_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_table_to_plugin', array( $this, 'user_table_to_plugin' ), 10, 1 );

    add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'core_post_type_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'manual_post_type_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_post_type_to_plugin', array( $this, 'user_post_type_to_plugin' ), 10, 1 );

    add_filter( 'dbclnr_option_to_plugin', array( $this, 'core_option_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_option_to_plugin', array( $this, 'manual_option_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_option_to_plugin', array( $this, 'user_option_to_plugin' ), 10, 1 );

    add_filter( 'dbclnr_cron_to_plugin', array( $this, 'core_cron_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_cron_to_plugin', array( $this, 'manual_cron_to_plugin' ), 10, 1 );
    add_filter( 'dbclnr_cron_to_plugin', array( $this, 'user_cron_to_plugin' ), 10, 1 );

    add_filter( 'dbclnr_check_support_for_option', array( $this, 'check_support_for_option' ), 10, 3 );
	}

  function get_theme_slug() {
    if ( empty( $this->theme_slug ) ) {
      $this->theme_slug = get_option( 'stylesheet' );
    }
    return $this->theme_slug;
  }

  function user_item_to_plugin( $items, $itemType ) {
    $custom = get_option( "dbclnr_{$itemType}_usedby", [] );
    foreach ( $custom as $info ) {
      $item = $info['item'];
      $items[$item] = isset( $items[$item] ) ? $items[$item] : [];
      $items[$item][] = [ 'plugin' => $info['name'], 'slugs' => [ $info['slug'] ], 'native' => true, 'custom' => true ];
    }
    return $items;
  }

  function user_table_to_plugin( $tables ) {
    return $this->user_item_to_plugin( $tables, 'table' );
  }

  function user_post_type_to_plugin( $tables ) {
    return $this->user_item_to_plugin( $tables, 'post_type' );
  }

  function user_option_to_plugin( $tables ) {
    return $this->user_item_to_plugin( $tables, 'option' );
  }

  function user_cron_to_plugin( $tables ) {
    return $this->user_item_to_plugin( $tables, 'cron' );
  }

  function core_table_to_plugin( $tables ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/core_tables.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      $tables[$line] = "WP";
    }
    return $tables;
  }

  function manual_table_to_plugin( $tables ) {
    // That's not very optimized yet but for now that will be okay.

    $lines = file( dirname( __FILE__ ) . '/manual_tables.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      if ( !empty($line) && $line[0] !== '#' && strlen( $line ) > 8 ) {
        list( $plugin, $table, $slugs ) = explode( '|', $line, 3 );
        if ( isset( $tables[$table] ) && $tables[$table] === 'WP' ) { continue; }
        $slugs_arr = explode( ',', $slugs, 8 );
        foreach ( $slugs_arr as $slug ) {
          $tables[$table] = isset( $tables[$table] ) ? $tables[$table] : [];
          $tables[$table][] = [ 'plugin' => $plugin, 'slugs' => [ $slug ], 'native' => true ];
        }
      }
    }
    return $tables;
  }

  function core_post_type_to_plugin( $post_types ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/core_post_types.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      $post_types[$line] = "WP";
    }
    return $post_types;
  }

  function manual_post_type_to_plugin( $post_types ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/manual_post_types.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      if ( !empty($line) && $line[0] !== '#' && strlen( $line ) > 8 ) {
        list( $plugin, $post_type, $slugs ) = explode( '|', $line, 3 );
        if ( isset( $post_types[$post_type] ) && $post_types[$post_type] === 'WP' ) { continue; }
        $slugs_arr = explode( ',', $slugs, 8 );
        foreach ( $slugs_arr as $slug ) {
          $post_types[$post_type] = isset( $post_types[$post_type] ) ? $post_types[$post_type] : [];
          $post_types[$post_type][] = [ 'plugin' => $plugin, 'slugs' => [ $slug ], 'native' => true ];
        }
      }
    }
    return $post_types;
  }

  function core_option_to_plugin( $options ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/core_options.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      $options[$line] = "WP";
    }
    return $options;
  }

  function manual_option_to_plugin( $options ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/manual_options.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      if ( !empty($line) && $line[0] !== '#' && strlen( $line ) > 8 ) {
        list( $plugin, $option, $slugs ) = explode( '|', $line, 3 );
        if ( isset( $options[$option] ) && $options[$option] === 'WP' ) { continue; }
        $slugs_arr = explode( ',', $slugs, 8 );
        foreach ( $slugs_arr as $slug ) {
          $options[$option] = isset( $options[$option] ) ? $options[$option] : [];
          $options[$option][] = [ 'plugin' => $plugin, 'slugs' => [ $slug ], 'native' => true ];
        }
      }
    }
    return $options;
  }

  function core_cron_to_plugin( $crons ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/core_crons.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      $crons[$line] = "WP";
    }
    return $crons;
  }

  function manual_cron_to_plugin( $crons ) {
    // That's not very optimized yet but for now that will be okay.
    $lines = file( dirname( __FILE__ ) . '/manual_crons.csv', FILE_IGNORE_NEW_LINES );
    foreach ( $lines as $line ) {
      if ( !empty($line) && $line[0] !== '#' && strlen( $line ) > 8 ) {
        list( $plugin, $cron, $slugs ) = explode( '|', $line, 3 );
        if ( isset( $crons[$cron] ) && $crons[$cron] === 'WP' ) { continue; }
        $slugs_arr = explode( ',', $slugs, 8 );
        foreach ( $slugs_arr as $slug ) {
          $crons[$cron] = isset( $crons[$cron] ) ? $crons[$cron] : [];
          $crons[$cron][] = [ 'plugin' => $plugin, 'slugs' => [ $slug ], 'native' => true ];
        }
      }
    }
    return $crons;
  }

  function check_support_for_option( $status, $option, $active_plugins ) {
    // Theme Mods (Customizer Options)
    if ( substr( $option, 0, 11 ) !== "theme_mods_" ) {
      return $status;
    }
    $theme = str_replace( 'theme_mods_', '', $option );
    if ( $theme === $this->get_theme_slug() ) {
      return [ 'status' => 'ok', 'usedBy' => "Theme Customizer" ];
    }
    return [ 'status' => 'warn', 'usedBy' => "Theme Customizer" ];
  }

}