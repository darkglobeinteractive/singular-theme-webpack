<?php
/* INCLUDES ----------------------------------------------------- */
/* Un-comment the ones you'd like to use, each contains examples */
include( 'admin-support/index.php' );
// include( 'inc/remove-comments.php' );
// include( 'inc/wysiwyg-customizations.php' );
// include( 'inc/shortcodes.php' );
// include( 'inc/custom-post-columns.php' );
include( 'inc/singular-functions.php' );
include( 'block-patterns/block-patterns.php' );
include( 'blocks/blocks.php' );


/* ENABLE THEME SUPPORT ----------------------------------------- */
/* https://developer.wordpress.org/reference/functions/add_theme_support/ */
function singular_setup_theme_supported_features() {
  add_theme_support( 'menus' );
  
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'responsive-embeds' );
  add_theme_support( 'wp-block-styles' );
  add_image_size( 'banner-bg', 2560, 0, false );

  // Add block editor styles
  add_theme_support( 'editor-styles' );
  add_theme_support( 'appearance-tools' );
  add_editor_style( 'assets/blockeditor.css' );

  // Register navigation menus
  register_nav_menus( array(
    'main-menu-nav' => 'Main Menu Navigation'
  ) );

  // https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#block-color-palettes
  add_theme_support( 'editor-color-palette', array(
    array(
      'name'  => 'Primary',
      'slug'  => 'primary',
      'color' => '#0000ff'
    ),
    array(
      'name'  => 'Secondary',
      'slug'  => 'secondary',
      'color' => '#ff0000'
    ),
    array(
      'name'  => 'Black',
      'slug'  => 'black',
      'color' => '#000000'
    ),
    array(
      'name'  => 'Grey',
      'slug'  => 'grey',
      'color' => '#cccccc'
    ),
    array(
      'name'  => 'White',
      'slug'  => 'white',
      'color' => '#ffffff'
    )
  ) );

  // https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#block-gradient-presets
  add_theme_support( 'editor-gradient-presets', array(
    array(
      'name'      => 'Left-to-Right: Light Green to Dark Green',
      'gradient'  => 'linear-gradient(90deg, rgba(104,189,73,1) 0%, rgba(0,111,81,1) 100%)',
      'slug'      => 'left-to-right-light-to-dark-green'
    ),
    array(
      'name'      => 'Angled: Light Green to Dark Green',
      'gradient'  => 'linear-gradient(132deg, rgba(104,189,73,1) 0%, rgba(0,111,81,1) 100%)',
      'slug'      => 'angled-light-to-dark-green'
    )
  ) );

}
add_action( 'after_setup_theme', 'singular_setup_theme_supported_features' );


/* FIX TO ALLOW DRAG-AND-DROP IN EDITOR ------------------------- */
function singular_fix_block_editor( $settings ) {
  $settings['disableContentOnlyForUnsyncedPatterns'] = true;
  return $settings;
}
add_filter( 'block_editor_settings_all', 'singular_fix_block_editor' );


/* 404 AUTHOR + DATE ARCHIVES ----------------------------------- */
function singular_disable_unused_archives() {
  if ( is_author() || is_date() ) {
    global $wp_query;
    $wp_query->set_404();
    status_header( 404 );
    nocache_headers();
  }
}
add_action( 'template_redirect', 'singular_disable_unused_archives', 1 );


/* ADD BANNER BG TO SRCSET -------------------------------------- */
function singular_banner_bg_max( $max_width, $size_array ) {
  return 2560;
}
add_filter( 'max_srcset_image_width', 'singular_banner_bg_max', 10, 2 );


/* FIX HEADER BUMP ---------------------------------------------- */
/* WordPress core adds top margin to html element by default -- incompatible with mmenu mobile menu library */
function singular_remove_admin_login_header() {
  remove_action( 'wp_head', '_admin_bar_bump_cb' );
}
add_action( 'get_header', 'singular_remove_admin_login_header' );


/* PUBLIC STYLES + SCRIPTS -------------------------------------- */
function singular_public_styles_scripts() {
  
  /* styles */
  wp_enqueue_style( 'public-css', get_template_directory_uri().'/assets/public.css', array(), singular_theme_filemtime('/assets/public.css' ) );

  /* scripts */
  wp_enqueue_script( 'public-js', get_template_directory_uri().'/assets/public.min.js', array( 'jquery' ), singular_theme_filemtime( '/assets/public.min.js' ) );
  // Deferring Enqueued Files: https://make.wordpress.org/core/2023/07/14/registering-scripts-with-async-and-defer-attributes-in-wordpress-6-3/
  wp_enqueue_script( 'defer-js', get_template_directory_uri().'/assets/defer.min.js', array( 'jquery' ), singular_theme_filemtime( '/assets/defer.min.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

}
add_action( 'wp_enqueue_scripts', 'singular_public_styles_scripts' );


/* ADMIN STYLES + SCRIPTS --------------------------------------- */

// Global admin-based styles and scripting
function singular_admin_styles() {
  wp_enqueue_style( 'admin-css', get_template_directory_uri().'/assets/admin.css', array(), singular_theme_filemtime( '/assets/admin.css' ) );
}
add_action( 'admin_enqueue_scripts', 'singular_admin_styles' );

// Adding script to the admin block editor
function singular_admin_block_editor_styles() {
  if ( is_admin() ) {
    wp_enqueue_script( 'admin-js', get_template_directory_uri().'/assets/admin.min.js', array( 'jquery', 'wp-blocks', 'wp-dom', 'wp-element' ), singular_theme_filemtime( '/assets/admin.min.js' ), true );
  }
}
add_action( 'enqueue_block_assets', 'singular_admin_block_editor_styles' );

// Custom block sidebar controls (e.g. Max Width) -- editor UI only, so it loads outside the editor iframe
function singular_block_editor_controls() {
  wp_enqueue_script( 'editor-controls-js', get_template_directory_uri().'/assets/editorcontrols.min.js', array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components' ), singular_theme_filemtime( '/assets/editorcontrols.min.js' ), true );
}
add_action( 'enqueue_block_editor_assets', 'singular_block_editor_controls' );


/* LOGIN PAGE UPDATES ------------------------------------------- */
function singular_login_css() {
  wp_enqueue_style( 'login-css', get_template_directory_uri() . '/css/login.css', array(), singular_theme_filemtime('/css/login.css' ) );
}
add_action( 'login_enqueue_scripts', 'singular_login_css' );

function singular_login_url() {
  return '/';
}
add_filter( 'login_headerurl', 'singular_login_url' );


/* GLOBALLY SHARED VARIABLES ------------------------------------ */
function singular_global_vars() {
  static $global_vars = NULL;
  if ( empty( $global_vars ) ) {
    $global_vars = array( 'queried_object' => get_queried_object(), 'home_url' => esc_url( home_url( '/' ) ) );
    $global_vars['qoc'] = ( is_object( $global_vars['queried_object'] ) ? true : false );
    $global_vars['qid'] = ( isset( $global_vars['queried_object']->ID ) ? $global_vars['queried_object']->ID : false );
  }
  return $global_vars;
}
add_action( 'template_redirect', 'singular_global_vars' );


/* SHORTCODE TO DISPLAY SEARCH FORM ----------------------------- */
function singular_display_search_form() {
	return get_search_form(false);
}
add_shortcode( 'display_search_form', 'singular_display_search_form' );


/* SLICK SLIDER ENHANCEMENT ------------------------------------- */
function singular_prefetch() {

  // If JavaScript is not enabled, this forces items intended for Slick Sliders to be visible
  echo '<noscript><style>.slick-loading { overflow: visible !important; } .slick-loading > * { display: block !important; }</style></noscript>';

}
add_action( 'wp_head', 'singular_prefetch' );


/* WP CORE CUSTOM FIELDS ---------------------------------------- */
/* Un-comment the following line if you need to use WordPress core "Custom Fields" */
/* The "Advanced Custom Themes" plugin hides the option by default */
// add_filter('acf/settings/remove_wp_meta_box', '__return_false');

?>
