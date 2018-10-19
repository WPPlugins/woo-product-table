<?php

add_filter('plugin_action_links_' . WPT_Product_Table::getPath('PLUGIN_BASE_FILE'), 'wpt_free_add_action_links');
//add_filter('plugin_action_links_woo-product-table-pro/woo-product-table-pro.php', 'wpt_free_add_action_links');

function wpt_free_add_action_links($links) {
    $wpt_free_links[] = '<a href="' . admin_url('admin.php?page=woo-product-table-free') . '" title="Generate Shortocode">Generate Shortocode</a>';
    $wpt_free_links[] = '<a href="' . admin_url('admin.php?page=woo-product-table-free-config') . '" title="Configure for default">Configure</a>';
    //$wpt_free_links[] = '<a title="See FAQ - How to use." href="' . admin_url('admin.php?page=woo-product-table-faq') . '">FAQ - Shortcode</a>';
    //$links[] = '<a href="' . admin_url( 'options-general.php?page=myplugin' ) . '">Settings</a>';
    return array_merge($wpt_free_links, $links);
}
