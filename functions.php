<?php
if (!defined('ABSPATH')) {
  exit;
}

add_action('after_setup_theme', 'dyson_theme_setup');

add_action('wp_enqueue_scripts', 'dyson_enqueue_assets');


function dyson_theme_setup()
{
  add_theme_support('title-tag');
}

function dyson_enqueue_assets()
{
  $theme_uri = get_template_directory_uri();

  wp_enqueue_style(
    'dyson-normalize',
    $theme_uri . '/css/base/normalize.css',
    array(),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-vars',
    $theme_uri . '/css/base/vars.css',
    array(),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-globals',
    $theme_uri . '/css/base/globals.css',
    array(),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-header',
    $theme_uri . '/css/blocks/header.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-burger',
    $theme_uri . '/css/blocks/burger.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-fonts',
    $theme_uri . '/css/base/fonts.css',
    array(),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-menu',
    $theme_uri . '/css/blocks/menu.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-hero',
    $theme_uri . '/css/blocks/hero.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-content',
    $theme_uri . '/css/blocks/content.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-expert',
    $theme_uri . '/css/blocks/expert-opinion.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-offers',
    $theme_uri . '/css/blocks/offers.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-advantages',
    $theme_uri . '/css/blocks/advantages.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-reviews',
    $theme_uri . '/css/blocks/reviews.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-faq',
    $theme_uri . '/css/blocks/faq-section.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-news',
    $theme_uri . '/css/blocks/news.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-form',
    $theme_uri . '/css/blocks/form.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_style(
    'dyson-footer',
    $theme_uri . '/css/blocks/footer.css',
    array('dyson-globals'),
    '1.0'
  );
  wp_enqueue_script(
    'dyson-burger-menu',
    $theme_uri . '/js/burger_menu.js',
    array(),
    '1.0',
    true
  );
  wp_enqueue_script(
    'dyson-news-js',
    $theme_uri . '/js/news.js',
    array(),
    '1.0',
    true
  );
  wp_enqueue_script(
    'dyson-offers__filter',
    $theme_uri . '/js/offers__filter.js',
    array(),
    '1.0',
    true
  );
  wp_enqueue_script(
    'dyson-reviews',
    $theme_uri . '/js/reviews.js',
    array(),
    '1.0',
    true
  );
}

function dyson_body_class ( $classes ) {
  $classes[] = 'page__body';
  return $classes;
}
add_filter ( 'body_class', 'dyson_body_class');