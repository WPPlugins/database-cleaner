<?php
class Meow_DBCLNR_Admin extends MeowCommon_Admin {

	public $core;

	public function __construct( $core ) {
		parent::__construct( DBCLNR_PREFIX, DBCLNR_ENTRY, DBCLNR_DOMAIN, class_exists( 'MeowPro_DBCLNR_Core' ) );
		$this->core = $core;
		if ( is_admin() ) {
			add_action( 'admin_menu', array( $this, 'app_menu' ) );

			// Load the scripts only if they are needed by the current screen
			$page = isset( $_GET["page"] ) ? sanitize_text_field( $_GET["page"] ) : null;
			$is_dbclnr_screen = in_array( $page, [ 'dbclnr_settings', 'dbclnr_dashboard' ] );
			$is_meowapps_dashboard = $page === 'meowapps-main-menu';
			if ( $is_meowapps_dashboard || $is_dbclnr_screen ) {
				add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ) );
			}
		}
	}

	function admin_enqueue_scripts() {

		// Load the scripts
		$physical_file = DBCLNR_PATH . '/app/index.js';
		$cache_buster = file_exists( $physical_file ) ? filemtime( $physical_file ) : DBCLNR_VERSION;
		wp_register_script( 'dbclnr_database_cleaner-vendor', DBCLNR_URL . 'app/vendor.js',
			['wp-element', 'wp-i18n'], $cache_buster
		);
		wp_register_script( 'dbclnr_database_cleaner', DBCLNR_URL . 'app/index.js',
			['dbclnr_database_cleaner-vendor', 'wp-i18n'], $cache_buster
		);
		wp_set_script_translations( 'dbclnr_database_cleaner', 'database-cleaner' );
		wp_enqueue_script('dbclnr_database_cleaner' );

		// Load the fonts
		wp_register_style( 'meow-neko-ui-lato-font', '//fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap');
		wp_enqueue_style( 'meow-neko-ui-lato-font' );

		// Localize and options
		wp_localize_script( 'dbclnr_database_cleaner', 'dbclnr_database_cleaner', array_merge( [
			'api_url' => rest_url( 'database-cleaner/v1' ),
			'rest_url' => rest_url(),
			'plugin_url' => DBCLNR_URL,
			'prefix' => DBCLNR_PREFIX,
			'domain' => DBCLNR_DOMAIN,
			'is_pro' => class_exists( 'MeowPro_DBCLNR_Core' ),
			'is_registered' => !!$this->is_registered(),
			'rest_nonce' => wp_create_nonce( 'wp_rest' )
		], $this->get_all_options() ) );
	}

	function is_registered() {
		return apply_filters( DBCLNR_PREFIX . '_meowapps_is_registered', false, DBCLNR_PREFIX );
	}

	function app_menu() {
		add_submenu_page( 'meowapps-main-menu', 'Database Cleaner', 'DB Cleaner', 'manage_options',
			'dbclnr_settings', array( $this, 'admin_settings' ) );
	}

	function admin_settings() {
		echo wp_kses_post( '<div id="dbclnr-admin-settings"></div>' );
	}

	function list_options() {

		$options = [
			'dbclnr_risk_threshold' => 'low',
			'dbclnr_aga_threshold' => '7 days',
			'dbclnr_high_risk' => false,
			'dbclnr_custom_queries' => [],
		];

		// Risks Options for All Items
		$all_items = [
			Meow_DBCLNR_Items::$POSTS,
			Meow_DBCLNR_Items::$POSTS_METADATA,
			Meow_DBCLNR_Items::$USERS,
			Meow_DBCLNR_Items::$COMMENTS,
			Meow_DBCLNR_Items::$OPTIONS
		];
		foreach ( $all_items as $grouped_items ) {
			foreach ( $grouped_items as $item ) {
				$options['dbclnr_' . $item['item'] . '_risk'] = $item['risk'];
			}
		}

		// Risks Options for Post Types
		$list_post_types = $this->core->get_post_types();
		foreach ( $list_post_types as $post_type ) {
			$options['dbclnr_list_post_types_' . $post_type . '_risk'] = 'high';
		}

		// Risks Options for Post Types
		$list_post_types = $this->core->get_post_types();
		foreach ( $list_post_types as $post_type ) {
			$options['dbclnr_list_post_types_' . $post_type . '_risk'] = 'high';
		}
		foreach ( Meow_DBCLNR_Support::$core_post_types as $post_type ) {
			$options['dbclnr_list_post_types_' . $post_type . '_risk'] = 'ignore';
		}

		return $options;
	}

	function get_all_options() {
		$options = $this->list_options();
		$current_options = array();
		foreach ( $options as $option => $default ) {
			$current_options[$option] = get_option( $option, $default );
		}
		return $current_options;
	}

	function get_db_sizes() {
		global $wpdb;
		$results = $wpdb->get_results( $wpdb->prepare( "
			SELECT TABLE_NAME 'table', ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) 'size'
			FROM information_schema.TABLES
			WHERE table_schema = %s
			ORDER BY size DESC
			",
			DB_NAME
		), ARRAY_A );

		$total = 0;
		foreach ( $results as $item ) {
			$total += $item['size'];
		}
		foreach ( $results as &$item ) {
			$item['percent'] = floor( ( $item['size'] * 100 / $total ) * 100 ) / 100;
		}
		return $results;
	}

	function get_db_tables() {
		global $wpdb;
		$results = $wpdb->get_results( $wpdb->prepare( "
			SELECT TABLE_NAME 'table'
			FROM information_schema.TABLES
			WHERE table_schema = %s
			",
			DB_NAME
		), ARRAY_A );

		return $results;
	}

	function get_risks_for_risk_threshold( $risk_threshold = '' ) {
		$risks = [
			'ignore' => [],
			'high' => [ 'high', 'medium', 'low' ],
			'medium' => [ 'medium', 'low' ],
			'low' => [ 'low' ],
		];
		return $risk_threshold ? $risks[$risk_threshold] : $risks;
	}

	function delete_table( $table_name ) {
		global $wpdb;
		$result = $wpdb->query( "DROP TABLE IF EXISTS `{$table_name}`;" );
		if ($result === false) {
			error_log('PHP Exception: ' . $wpdb->last_error);
		}
		return $result;
	}

	function valid_item_operation( $item, $is_auto_clean = false ) {
		$all_options = $this->get_all_options();
		$enable_high_risk = $all_options['dbclnr_high_risk'];
		$auto_clean_enable_risks = $this->get_risks_for_risk_threshold( $all_options['dbclnr_risk_threshold'] );
		$risk = $all_options['dbclnr_' . $item . '_risk'];

		if ($risk === 'ignore') {
			return false;
		}

		if ($is_auto_clean) {
			return in_array($risk, $auto_clean_enable_risks);
		}

		return $enable_high_risk || (!$enable_high_risk && $risk !== 'high');
	}

	function valid_custom_query_operation( $risk, $is_auto_clean = false ) {
		if ( !$risk ) {
			return false;
		}

		$all_options = $this->get_all_options();
		$enable_high_risk = $all_options['dbclnr_high_risk'];
		$auto_clean_enable_risks = $this->get_risks_for_risk_threshold( $all_options['dbclnr_risk_threshold'] );

		if ($risk === 'ignore') {
			return false;
		}

		if ($is_auto_clean) {
			return in_array($risk, $auto_clean_enable_risks);
		}

		return $enable_high_risk || (!$enable_high_risk && $risk !== 'high');
	}

	function valid_table_name( $table_name ) {
		$tables = array_column( $this->get_db_tables(), 'table' );
		return in_array( $table_name, $tables, true );
	}
}

?>