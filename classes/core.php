<?php

class Meow_DBCLNR_Core
{
	public $admin = null;
	public $is_rest = false;
	public $is_cli = false;
	public $site_url = null;

	public function __construct() {
		$this->site_url = get_site_url();
		$this->is_rest = MeowCommon_Helpers::is_rest();
		$this->is_cli = defined( 'WP_CLI' ) && WP_CLI;
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		new Meow_DBCLNR_Support( $this );
	}

	function init() {
		// Part of the core, settings and stuff
		$this->admin = new Meow_DBCLNR_Admin( $this );

		// Only for REST
		if ( $this->is_rest ) {
			new Meow_DBCLNR_Rest( $this, $this->admin );
		}

		// Dashboard
		if ( is_admin() ) {
			new Meow_DBCLNR_UI( $this, $this->admin );
		}
	}

	/**
	 *
	 * Roles & Access Rights
	 *
	 */
	function can_access_settings() {
		return apply_filters( 'dbclnr_allow_setup', current_user_can( 'manage_options' ) );
	}

	function can_access_features() {
		return apply_filters( 'dbclnr_allow_usage', current_user_can( 'administrator' ) );
	}

	/**
	 *
	 * Actions for Settings
	 *
	 */
	function get_post_types() {
		global $wpdb;
		return $wpdb->get_col( "SELECT DISTINCT post_type FROM $wpdb->posts" );
	}

	function get_entry_count( $post_type, $post_status ) {
		$week_ago = new DateTime('-1 week');
		global $wpdb;
		$post_type_where_caluse = "";
		$post_status_where_caluse = "";
		if ($post_type) {
			$post_type_where_caluse = $wpdb->prepare( " AND post_type = %s ", $post_type );
		}
		if ($post_status) {
			$post_status_where_caluse = $wpdb->prepare( " AND post_status = %s ", $post_status );
		}
		return $wpdb->get_var( $wpdb->prepare( "
			SELECT COUNT(ID) 
			FROM   $wpdb->posts 
			WHERE  post_modified < %s 
			$post_type_where_caluse
			$post_status_where_caluse
			",
			$week_ago->format('Y-m-d H:i:s')
		) );
	}

	function do_custom_query( $query ) {
		global $wpdb;
		return $wpdb->get_var( $query );
	}

	function delete_entries( $post_type, $post_status ) {
		$week_ago = new DateTime('-1 week');
		global $wpdb;
		$post_type_where_caluse = "";
		$post_status_where_caluse = "";
		if ($post_type) {
			$post_type_where_caluse = $wpdb->prepare( " AND post_type = %s ", $post_type );
		}
		if ($post_status) {
			$post_status_where_caluse = $wpdb->prepare( " AND post_status = %s ", $post_status );
		}
		$ids = $wpdb->get_col( $wpdb->prepare( "
			SELECT ID 
			FROM   $wpdb->posts 
			WHERE  post_modified < %s 
			$post_type_where_caluse
			$post_status_where_caluse
			",
			$week_ago->format('Y-m-d H:i:s')
		) );
		foreach ( $ids as $id ) {
			$result = wp_delete_post( $id, true );
			if (!$result) {
				throw new Error('Failed to delete the post.');
			}
		}
	}
}

?>