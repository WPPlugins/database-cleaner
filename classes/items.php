<?php

class Meow_DBCLNR_Items {

  public static $POSTS = [
    [ 'item' => 'posts_revision', 'name' => 'Revisions', 'risk' => 'low' ],
    [ 'item' => 'posts_auto_drafts', 'name' => 'Auto Drafts', 'risk' => 'low' ],
    [ 'item' => 'posts_deleted_posts', 'name' => 'Deleted Posts', 'risk' => 'low' ],
  ];

  public static $POSTS_METADATA = [
    [ 'item' => 'posts_metadata_orphaned_post_meta', 'name' => 'Orphaned Post Meta', 'risk' => 'low' ],
    [ 'item' => 'posts_metadata_oembed_caches_in_post_meta', 'name' => 'oEmbed Caches in Post Meta', 'risk' => 'low' ],
    [ 'item' => 'posts_metadata_orphaned_term_meta', 'name' => 'Orphaned Term Meta', 'risk' => 'low' ],
    [ 'item' => 'posts_metadata_orphaned_term_relationship', 'name' => 'Orphaned Term Relationship', 'risk' => 'low' ],
    [ 'item' => 'posts_metadata_unused_terms', 'name' => 'Unused Terms', 'risk' => 'low' ],
    [ 'item' => 'posts_metadata_duplicated_term_meta', 'name' => 'Duplicated Term Meta', 'risk' => 'medium' ],
    [ 'item' => 'posts_metadata_duplicated_post_meta', 'name' => 'Duplicated Post Meta', 'risk' => 'medium' ],
  ];

  public static $USERS = [
    [ 'item' => 'users_orphaned_user_meta', 'name' => 'Orphaned User Meta', 'risk' => 'low' ],
		[ 'item' => 'users_duplicated_user_meta', 'name' => 'Duplicated User Meta', 'risk' => 'low' ],
  ];

  public static $COMMENTS = [
    [ 'item' => 'comments_unapproved_comments', 'name' => 'Unapproved Comments', 'risk' => 'low' ],
    [ 'item' => 'comments_spammed_comments', 'name' => 'Spammed Comments', 'risk' => 'low' ],
    [ 'item' => 'comments_deleted_comments', 'name' => 'Deleted Comments', 'risk' => 'low' ],
    [ 'item' => 'comments_orphaned_comments_meta', 'name' => 'Orphaned Comments Meta', 'risk' => 'low' ],
    [ 'item' => 'comments_duplicated_comments_meta', 'name' => 'Duplicated Comments Meta', 'risk' => 'low' ],
  ];

  public static $OPTIONS = [
    [ 'item' => 'options_transient_options', 'name' => 'Transient Options', 'risk' => 'medium' ],
  ];
}

?>