<?php

class Meow_DBCLNR_Support_Core {

  public function __construct() {
    new Meow_DBCLNR_Support_Actions_Scheduler();
    new Meow_DBCLNR_Support_BlogVault();
    new Meow_DBCLNR_Support_Code_Snippets();
    new Meow_DBCLNR_Support_EDD();
    new Meow_DBCLNR_Support_EWWW();
    new Meow_DBCLNR_Support_Instagram_Feed();
    new Meow_DBCLNR_Support_LazyBlocks();
    new Meow_DBCLNR_Support_MeowApps();
    new Meow_DBCLNR_Support_Ninja_Forms();
    new Meow_DBCLNR_Support_WordPress_SEO();
    new Meow_DBCLNR_Support_WooCommerce();
    new Meow_DBCLNR_Support_WP_Data_Access();
    new Meow_DBCLNR_Support_WPMU();
	}

}