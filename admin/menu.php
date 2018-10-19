<?php
/**
 * Set Menu for WPT (Woo Product Table) Plugin
 * 
 * @since 1.0
 * 
 * @package Woo Product Table
 */
function wpt_free_admin_menu() {
    add_menu_page('WPT Product Table', 'WPT SHOP', 'edit_theme_options', 'woo-product-table-free', 'wpt_free_shortcode_generator_page', 'dashicons-list-view',40);
    
    add_submenu_page('woo-product-table-free', 'Configuration WPT SHOO', 'Configure', 'edit_theme_options', 'woo-product-table-free-config', 'wpt_free_configuration_page');
    add_submenu_page('woo-product-table-free', 'Configuration WPT SHOO', 'Pro Features', 'edit_theme_options', 'woo-product-table-free-features', 'wpt_free_features_page');
    //add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function);
    /************** Old Medu backup *************
    add_menu_page('WOO Product Table', 'Product Table', 'edit_theme_options', 'woo-product-table-free', 'wpt_free_faq_page', 'dashicons-list-view');
    add_submenu_page('woo-product-table-free', 'WOO Product Configuration', 'Configure', 'edit_theme_options', 'woo-product-table-free-setting', 'wpt_free_configure_page');
    //************* Old Menu Backup End *************/
 //add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function);
}
add_action('admin_menu', 'wpt_free_admin_menu');