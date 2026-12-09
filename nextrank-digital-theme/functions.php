<?php
if (!defined('ABSPATH')) { exit; }
function nextrank_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array('height'=>80,'width'=>260,'flex-height'=>true,'flex-width'=>true));
  register_nav_menus(array('primary'=>'Primary Menu'));
}
add_action('after_setup_theme','nextrank_setup');
function nextrank_assets() {
  wp_enqueue_style('nextrank-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts','nextrank_assets');
