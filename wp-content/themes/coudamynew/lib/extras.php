<?php

namespace Roots\Sage\Extras;

use Roots\Sage\Config;

use WP_Query;

/**
 * Add <body> classes
 */
function body_class($classes) {
  // Add page slug if it doesn't exist
  if (is_single() || is_page() && !is_front_page()) {
    if (!in_array(basename(get_permalink()), $classes)) {
      $classes[] = basename(get_permalink());
    }
  }

  // Add class if sidebar is active
  if (Config\display_sidebar()) {
    $classes[] = 'sidebar-primary';
  }

  return $classes;
}
add_filter('body_class', __NAMESPACE__ . '\\body_class');

/**
 * Clean up the_excerpt()
 */
function excerpt_more() {
  return '';
}
add_filter('excerpt_more', __NAMESPACE__ . '\\excerpt_more');

add_action( 'init', function() {
  remove_action( 'admin_print_styles', 'print_emoji_styles' );
  remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
  remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
  remove_action( 'wp_print_styles', 'print_emoji_styles' );
  remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
  remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
  remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );

  add_filter('tiny_mce_plugins', function( $plugins ) {
    return is_array( $plugins ) ? array_diff( $plugins, ['wpemoji']) : [];
  });
});

function load_posts() {

  $query = false;

  $nb_posts = wp_count_posts('post')->publish;

  $offset = (isset($_GET['offset']) && !empty($_GET['offset']) ? sanitize_var($_GET['offset']) : die() );

  $category_id = (isset($_GET['category']) && !empty($_GET['category']) ? sanitize_var($_GET['category']) : false );

  $args = [];

  if($offset && $offset < $nb_posts) {
    $args = [
      'post_type' => 'post',
      'post_status' => 'publish',
      'order' => 'DESC',
      'orderby' => 'date',
      'posts_per_page' => 4,
      'posts_per_archive_page' => 4,
      'offset' => $offset,
      'cache_results' => true,
      'update_post_meta_cache' => true,
      'update_post_term_cache' => true,
    ];
  } else {
    die();
  }

  if($category_id) {
    array_push($args, [
      'cat' => $category_id
    ]);
  }

  $query = new WP_Query( $args );

  while($query->have_posts()): $query->the_post();
    get_template_part('templates/content', get_post_type() != 'post' ? get_post_type() : get_post_format());
  endwhile;

  die();
}
add_action( 'wp_ajax_load_posts', __NAMESPACE__ . '\\load_posts');
add_action( 'wp_ajax_nopriv_load_posts', __NAMESPACE__ . '\\load_posts');

function get_svg($name) {
  $file_path = TEMPLATEPATH.'/dist/images/'.$name.'.svg';

  return file_exists($file_path) ? file_get_contents($file_path) : false;
}

function sanitize_var($var) {
  $var = strip_tags($var);
  $var = htmlspecialchars($var);
  return $var;
}

function is_ajax_request(){
  if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && $_SERVER['HTTP_X_REQUESTED_WITH']== 'BAWXMLHttpRequest' ){
    return true;
  }
  return false;
}

function get_neighbor_permalink($direction) {
  $post = get_adjacent_post(false,'', $direction === 'prev' ? true : false);

  return $post ? get_permalink($post->ID) : get_permalink(get_option('page_on_front'));
}
