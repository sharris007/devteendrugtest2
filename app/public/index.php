<?php
/**
 * Front to the WordPress application. This file doesn't do anything, but loads
 * wp-blog-header.php which does and tells WordPress to load the theme.
 *
 * @package WordPress
 */

/**
 * Tells WordPress to load the WordPress theme and output it.
 *
 * @var bool
 */
define( 'WP_USE_THEMES', true );

/** Loads the WordPress Environment and Template */
require __DIR__ . '/wp-blog-header.php';
?>
<?php if ( function_exists('is_front_page') && ( is_front_page() || is_home() ) ) : ?>
  <button
    id="test-alert-button"
    onclick="alert('Test Alert!')"
    style="position:fixed;bottom:16px;left:50%;transform:translateX(-50%);padding:8px 12px;border-radius:4px;border:1px solid #ccc;background:#fff;cursor:pointer;z-index:9999;"
    aria-label="Test alert"
  >
    Test Alert
  </button>
<?php endif; ?>
