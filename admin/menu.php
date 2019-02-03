<?php
/**
 * Set Menu for WPT (Woo Product Table) Plugin
 * 
 * @since 1.0
 * 
 * @package Woo Product Table
 */
function wptf_admin_menu() {
    add_menu_page('WPT SHOP Shortcode', 'WPT SHOP', 'edit_theme_options', 'wpt-shop', 'wptf_shortcode_generator_page', 'dashicons-list-view',40);
    add_submenu_page('wpt-shop', 'Configuration WPT SHOP', 'Configure', 'edit_theme_options', 'wpt-shop-config', 'wptf_configuration_page');
    add_submenu_page('wpt-shop', 'Feature WPT SHOP', 'Pro Features', 'edit_theme_options', 'wpt-shop-features', 'wptf_features_page');
    //add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function);
    //add_menu_page($page_title, $menu_title, $capability, $menu_slug, $function)
    /************** Old Medu backup *************
    add_menu_page('WOO Product Table', 'Product Table', 'edit_theme_options', 'wpt-shop', 'wptf_faq_page', 'dashicons-list-view');
    add_submenu_page('wpt-shop', 'WOO Product Configuration', 'Configure', 'edit_theme_options', 'wpt-shop-setting', 'wptf_configure_page');
    //************* Old Menu Backup End *************/
}
add_action('admin_menu', 'wptf_admin_menu');