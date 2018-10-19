<?php

/**
 * Executing selected item for options
 * 
 * @since 2.4 
 */
function wpt_free_selected( $keyword, $gotten_value ){
    $current_config_value = get_option('wpt_free_configure_options');
    echo ( isset( $current_config_value[$keyword] ) && $current_config_value[$keyword] == $gotten_value ? 'selected' : false );
}

/**
 * For Configuration Page
 * 
 * @since 2.4
 */
function wpt_free_configuration_page(){
    $default = get_option('wpt_free_configure_options');
    if( isset( $_POST['data'] ) && isset( $_POST['reset_button'] ) ){
        $value = WPT_Product_Table::$default;
        update_option( 'wpt_free_configure_options', $value );
       
    }else if( isset( $_POST['data'] ) && isset( $_POST['configure_submit'] ) ){
        //configure_submit
        $value = ( is_array( $_POST['data'] ) ? $_POST['data'] : false );
        
        //Update Maintenace for Free Version, So that always keep default value
        $default = get_option('wpt_free_configure_options');
        $value['thumbs_image_size'] = $default['thumbs_image_size'];
        $value['all_selected_direct_checkout'] = $default['all_selected_direct_checkout'];
        $value['all_selected_direct_checkout'] = $default['all_selected_direct_checkout'];
        $value['instant_search_filter'] = $default['instant_search_filter'];
        $value['instant_search_text'] = $default['instant_search_text'];
        $value['disable_cat_tag_link'] = $default['disable_cat_tag_link'];
        $value['disable_product_link'] = $default['disable_product_link'];
        $value['load_more_text'] = $default['load_more_text'];
        $value['search_keyword_text'] = $default['search_keyword_text'];
        $value['quick_view_btn_text'] = $default['quick_view_btn_text'];
        $value['search_button_text'] = $default['search_button_text'];
        $value['item'] = $default['item'];
        $value['items'] = $default['items'];
        $value['search_box_title'] = $default['search_box_title'];
        $value['search_box_searchkeyword'] = $default['search_box_searchkeyword'];
        $value['search_box_orderby'] = $default['search_box_orderby'];
        $value['search_box_order'] = $default['search_box_order'];
        $value['table_in_stock'] = $default['table_in_stock'];
        $value['default_quantity'] = $default['default_quantity'];
        $value['mcart_cart'] = $default['mcart_cart'];
        $value['mcart_view_cart'] = $default['mcart_view_cart'];
        $value['mcart_checkout'] = $default['mcart_checkout'];
        $value['mcart_price'] = $default['mcart_price'];
        $value['mcart_subtotla'] = $default['mcart_subtotla'];
        $value['mcart_view_title'] = $default['mcart_view_title'];
        $value['mcart_empty_now'] = $default['mcart_empty_now'];
        $value['right_combination_message'] = $default['right_combination_message'];
        $value['right_combination_message_alt'] = $default['right_combination_message_alt'];
        $value['select_all_items_message'] = $default['select_all_items_message'];
        $value['no_more_query_message'] = $default['no_more_query_message'];
        $value['adding_in_progress'] = $default['adding_in_progress'];
        $value['no_right_combination'] = $default['no_right_combination'];
        $value['type_your_message'] = $default['type_your_message'];
        $value['loading_more_text'] = $default['loading_more_text'];
        $value['yith_browse_list'] = $default['yith_browse_list'];
        $value['yith_add_to_quote_text'] = $default['yith_add_to_quote_text'];
        $value['yith_add_to_quote_adding'] = $default['yith_add_to_quote_adding'];
        $value['yith_add_to_quote_added'] = $default['yith_add_to_quote_added'];
        
        
        $value['table_out_of_stock'] = $default['table_out_of_stock'];
        $value['out_of_stock_message'] = $default['out_of_stock_message'];
        $value['sorry_out_of_stock'] = $default['sorry_out_of_stock'];
        
        
        update_option( 'wpt_free_configure_options', $value);
    }
    $current_config_value = get_option('wpt_free_configure_options');

    //var_dump($current_config_value);
    ?>
    <div class="wrap wpt_free_wrap wpt_free_configure_page">
        <h2 class="plugin_name"><?php echo WPT_Product_Table::getName(); ?> <span class="plugin_version">v <?php echo WPT_Product_Table::getVersion(); ?></span> <a href="<?php echo admin_url('admin.php?page=woo-product-table-free'); ?>" style="font-size: 15px;">Go to <b>Shortcode Generator Page</b></a></h2>
        <hr>
        <h1>Configuration Default Value</h1>
        <div id="wpt_free_configuration_form" class="wpt_free_leftside">
            <div style="padding-top: 15px;padding-bottom: 15px;" class="fieldwrap wpt_free_result_footer">
                <form action="" method="POST">
                    <input name="data[plugin_version]" type="hidden" value="<?php echo WPT_Product_Table::getVersion(); ?>" style="">
                    <input name="data[plugin_name]" type="hidden" value="<?php echo WPT_Product_Table::getName(); ?>" style="">
                    
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_custom_add_to_cart">Add to Cart Icon</label>
                        <select name="data[custom_add_to_cart]" id="wpt_free_table_custom_add_to_cart" class="wpt_free_fullwidth" >
                            <option value="add_cart_no_icon" <?php wpt_free_selected('custom_add_to_cart', 'add_cart_no_icon');?>>No Icon</option>
                            <option value="add_cart_only_icon" <?php wpt_free_selected('custom_add_to_cart', 'add_cart_only_icon');?>>Only Icon</option>
                            <option value="add_cart_left_icon" <?php wpt_free_selected('custom_add_to_cart', 'add_cart_left_icon');?>>Left Icon and Text</option>
                            <option value="add_cart_right_icon" <?php wpt_free_selected('custom_add_to_cart', 'add_cart_right_icon');?>>Text and Right Icon</option>
                        </select>
                    </div>
                    
                    
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_sort_mini_filter">Mini Filter Sorting</label>
                        <select name="data[sort_mini_filter]" id="wpt_free_table_sort_mini_filter" class="wpt_free_fullwidth" >
                            <option value="0" <?php wpt_free_selected('sort_mini_filter', '0');?>>None</option>
                            <option value="ASC" <?php wpt_free_selected('sort_mini_filter', 'ASC');?>>Ascending</option>
                            <option value="DESC" <?php wpt_free_selected('sort_mini_filter', 'DESC');?>>Descending</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_sort_searchbox_filter">Search Box Sorting</label>
                        <select name="data[sort_searchbox_filter]" id="wpt_free_table_sort_mini_filter" class="wpt_free_fullwidth" >
                            <option value="0" <?php wpt_free_selected('sort_searchbox_filter', '0');?>>None</option>
                            <option value="ASC" <?php wpt_free_selected('sort_searchbox_filter', 'ASC');?>>Ascending</option>
                            <option value="DESC" <?php wpt_free_selected('sort_searchbox_filter', 'DESC');?>>Descending</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_thumbs_image_size">Thumbs Image Size <small>[Only Int]</small></label>
                        <input name="data[thumbs_image_size]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['thumbs_image_size']; ?>" id="wpt_free_table_thumbs_image_size" type="number" placeholder="Thumbnail size. eg: 56" min="16" max="" pattern="[0-9]*" inputmode="numeric">
                        <!--
                        <select name="data[thumbs_image_size]" id="wpt_free_table_thumbs_image_size" class="wpt_free_fullwidth" >
                            <option value="30" <?php wpt_free_selected('thumbs_image_size', '30');?>>30 x 30 px</option>
                            <option value="56" <?php wpt_free_selected('thumbs_image_size', '56');?>>56 x 56 px</option>
                            <option value="100" <?php wpt_free_selected('thumbs_image_size', '100');?>>100 x 100 px</option>
                            <option value="200" <?php wpt_free_selected('thumbs_image_size', '200');?>>200 x 200 px</option>
                            <option value="400" <?php wpt_free_selected('thumbs_image_size', '400');?>>400 x 400 px</option>
                            <option value="500" <?php wpt_free_selected('thumbs_image_size', '500');?>>500 x 500 px</option>
                            <option value="800" <?php wpt_free_selected('thumbs_image_size', '800');?>>800 x 800 px</option>
                        </select>
                        -->
                    </div>
                    
                    <!-- New at Version: 3.1 -->
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_thumbs_lightbox">Thumbs Image LightBox</label>
                        <select name="data[thumbs_lightbox]" id="wpt_free_table_thumbs_lightbox" class="wpt_free_fullwidth" >
                            <option value="1" <?php wpt_free_selected('thumbs_lightbox', '1');?>>Enable</option>
                            <option value="0" <?php wpt_free_selected('thumbs_lightbox', '0');?>>Disable</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_disable_product_link">Disable Product Link</label>
                        <select name="data[disable_product_link]" id="wpt_free_table_disable_product_link" class="wpt_free_fullwidth" >
                            <option value="1" <?php wpt_free_selected('disable_product_link', '1');?>>Yes</option>
                            <option value="0" <?php wpt_free_selected('disable_product_link', '0');?>>No</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_product_link_target">Product Link Open Type</label>
                        <select name="data[product_link_target]" id="wpt_free_table_disable_product_link" class="wpt_free_fullwidth" >
                            <option value="_blank" <?php wpt_free_selected('product_link_target', '_blank');?>>New Tab</option>
                            <option value="_self" <?php wpt_free_selected('product_link_target', '_self');?>>Self Tab</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_all_selected_direct_checkout">Direct Checkout Page[for Add to cart Selected]</label>
                        <select name="data[all_selected_direct_checkout]" id="wpt_free_table_all_selected_direct_checkout" class="wpt_free_fullwidth" >
                            <option value="no" <?php wpt_free_selected('all_selected_direct_checkout', 'no');?>>No</option>
                            <option value="yes" <?php wpt_free_selected('all_selected_direct_checkout', 'yes');?>>Yes</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_product_direct_checkout">Enable Quick Buy Button [Direct Checkout Page just after Added to cart for each product]</label>
                        <select name="data[product_direct_checkout]" id="wpt_free_table_product_direct_checkout" class="wpt_free_fullwidth" >
                            <option value="no" <?php wpt_free_selected('product_direct_checkout', 'no');?>>No</option>
                            <option value="yes" <?php wpt_free_selected('product_direct_checkout', 'yes');?>>Yes</option>
                        </select>
                        <p style="color: #0071a1;padding: 0;margin: 0;">Direct going to Checkout Page just after Added to cart for each product</p>
                    </div>
                    
                    <hr/>
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_disable_cat_tag_link">Disable <strong>[Categories and Tags]</strong> Link</label>
                        <select name="data[disable_cat_tag_link]" id="wpt_free_table_disable_product_link" class="wpt_free_fullwidth" >
                            <option value="1" <?php wpt_free_selected('disable_cat_tag_link', '1');?>>Yes</option>
                            <option value="0" <?php wpt_free_selected('disable_cat_tag_link', '0');?>>No</option>
                        </select>
                    </div>
                    
                    <hr>
                    <h3>Others</h3>
                    
                    <!-- Quick View Button Text -->
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_quick_view_btn_text" class="wpt_free_label"><b>[Quick View]</b> - Button Text</label>
                        <input name="data[quick_view_btn_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['quick_view_btn_text']; ?>" id="wpt_free_table_quick_view_btn_text" type="text" placeholder="eg: Quick View" disabled>
                        <p style="color: #005082;padding: 0;margin: 0;">Only for <a target="_blank" href="https://wordpress.org/plugins/yith-woocommerce-quick-view/">YITH WooCommerce Quick View</a> Plugin</p>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_load_more_text" class="wpt_free_label"><b>[Load More]</b> - Button Text</label>
                        <input name="data[load_more_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['load_more_text']; ?>" id="wpt_free_table_load_more_text" type="text" placeholder="Load More text write here" disabled="disable">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_button_text" class="wpt_free_label"><b>[Search]</b> - Button Text</label>
                        <input name="data[search_button_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_button_text']; ?>" id="wpt_free_table_search_button_textt" type="text" placeholder="Search text write here" disabled="disable">
                    </div>
                    
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_keyword_text" class="wpt_free_label"><b>[Search Keyword]</b> - Text</label>
                        <input name="data[search_keyword_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_keyword_text']; ?>" id="wpt_free_table_search_button_textt" type="text" placeholder="Search Keyword">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_loading_more_text" class="wpt_free_label"><b>[Loading..]</b> - Button Text</label>
                        <input name="data[loading_more_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['loading_more_text']; ?>" id="wpt_free_table_loading_more_text" type="text" placeholder="Loading.. text write here">
                    </div>
                    
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_disable_loading_more">Disable <b>[Load More]</b> Button</label>
                        <select name="data[disable_loading_more]" id="wpt_free_table_disable_loading_more" class="wpt_free_fullwidth" >
                            <option value="load_more_hidden" <?php wpt_free_selected('disable_loading_more', 'load_more_hidden');?>>Yes</option>
                            <option value="normal" <?php wpt_free_selected('disable_loading_more', 'normal');?>>No</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label class="wpt_free_label" for="wpt_free_table_instant_search_filter">Instant Search Filter</label>
                        <select name="data[instant_search_filter]" id="wpt_free_table_instant_search_filter" class="wpt_free_fullwidth" >
                            <option value="1" <?php wpt_free_selected('instant_search_filter', '1');?>>Yes</option>
                            <option value="0" <?php wpt_free_selected('instant_search_filter', '0');?>>No</option>
                        </select>
                    </div>
                    
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_instant_search_textt" class="wpt_free_label"><b>[Instance Search]</b> - Text</label>
                        <input name="data[instant_search_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['instant_search_text']; ?>" id="wpt_free_table_instant_search_text" type="text" placeholder="Instance Search text write here">
                    </div>
                    <hr>
                    <div class="wpt_free_column">
                        <label class="wpt_free_label" for="wpt_free_table_yith_product_type">Quote Request Plugin's Type</label>
                        <select name="data[yith_product_type]" id="wpt_free_table_instant_search_filter" class="wpt_free_fullwidth" >
                            <option value="free" <?php wpt_free_selected('yith_product_type', 'free');?>>Free</option>
                            <option value="premium" <?php wpt_free_selected('yith_product_type', 'premium');?>>Premium</option>
                        </select>
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_yith_browse_list" class="wpt_free_label"><b>[Browse Quote list]</b> - text <span style="color: red;">Only for Premium YITH Quote Request Plugin</span></label>
                        <input name="data[yith_browse_list]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['yith_browse_list']; ?>" id="wpt_free_table_yith_add_to_quote_text" type="text" placeholder="Browse the list - text write here">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_yith_add_to_quote_text" class="wpt_free_label"><b>[Add to Quote]</b> - button text</label>
                        <input name="data[yith_add_to_quote_text]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['yith_add_to_quote_text']; ?>" id="wpt_free_table_yith_add_to_quote_text" type="text" placeholder="Add to Quote text write here">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_yith_add_to_quote_adding" class="wpt_free_label"><b>[Quote Adding]</b> - text</label>
                        <input name="data[yith_add_to_quote_adding]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['yith_add_to_quote_adding']; ?>" id="wpt_free_table_yith_add_to_quote_adding" type="text" placeholder="Adding text write here">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_yith_add_to_quote_added" class="wpt_free_label"><b>[Quote Added]</b> - text</label>
                        <input name="data[yith_add_to_quote_added]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['yith_add_to_quote_added']; ?>" id="wpt_free_table_yith_add_to_quote_added" type="text" placeholder="Quote Added text write here">
                    </div>
                    <hr>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_default_quantity" class="wpt_free_label">Default Quantity| Eg: 1</label>
                        <input name="data[default_quantity]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['default_quantity']; ?>" id="wpt_free_table_default_quantity" type="number" placeholder="Default Quantity Input here. eg: 1" min="0" max="" pattern="[0-9]*" inputmode="numeric" disabled="disable">
                    </div>
                    
                    <hr>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_item" class="wpt_free_label">Item [for Singular]</label>
                        <input name="data[item]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['item']; ?>" id="wpt_free_table_item" type="text" placeholder="Item | for All selected Button">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_item" class="wpt_free_label">Item [for Plural]</label>
                        <input name="data[items]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['items']; ?>" id="wpt_free_table_item" type="text" placeholder="Item | for All selected Button">
                    </div>
                    
                    
                    <h3>Search Box's Default Text <small style="color: orange; font-size: 12px;">Since 3.3</small></h3>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_box_title" class="wpt_free_label">Search Box title</label>
                        <input name="data[search_box_title]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_box_title']; ?>" id="wpt_free_table_search_box_title" type="text" placeholder="Search Box title">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_box_searchkeyword" class="wpt_free_label">Search Keyword text</label>
                        <input name="data[search_box_searchkeyword]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_box_searchkeyword']; ?>" id="wpt_free_table_search_box_searchkeyword" type="text" placeholder="Search Keyword text">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_box_orderby" class="wpt_free_label">SearchBox Order By text</label>
                        <input name="data[search_box_orderby]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_box_orderby']; ?>" id="wpt_free_table_search_box_orderby" type="text" placeholder="Order By text">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_search_box_order" class="wpt_free_label">SearchBox Order text</label>
                        <input name="data[search_box_order]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['search_box_order']; ?>" id="wpt_free_table_search_box_title" type="text" placeholder="Order text">
                    </div>
                    <!--
                    'search_box_searchkeyword' => __( 'Search Keyword', 'wpt_free_pro' ),
    'search_box_orderby' => __( 'Order By', 'wpt_free_pro' ),
    'search_box_order' => __( 'Order', 'wpt_free_pro' ),
                    -->
                    <h3>Table's Default Content <small style="color: orange; font-size: 12px;">Since 3.3</small></h3>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_table_in_stock" class="wpt_free_label">[In Stock] for Table Column</label>
                        <input name="data[table_in_stock]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['table_in_stock']; ?>" id="wpt_free_table_table_in_stock" type="text" placeholder="In Stock">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_table_out_of_stock" class="wpt_free_label">[Out of Stock] for Table Column</label>
                        <input name="data[table_out_of_stock]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['table_out_of_stock']; ?>" id="wpt_free_table_table_out_of_stock" type="text" placeholder="Out of Stock" disabled>
                    </div>
                    
                    
                    <h3>Mini Cart's Default Content <small style="color: orange; font-size: 12px;">Since 3.3</small></h3>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_cart" class="wpt_free_label">[Cart] text from Mini Cart</label>
                        <input name="data[mcart_cart]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_cart']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="Cart">
                    </div>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_view_cart" class="wpt_free_label">[View Cart] text from Mini Cart</label>
                        <input name="data[mcart_view_cart]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_view_cart']; ?>" id="wpt_free_table_mcart_view_cart" type="text" placeholder="View Cart">
                    </div>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_checkout" class="wpt_free_label">[Checkout] text from Mini Cart</label>
                        <input name="data[mcart_checkout]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_checkout']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="Checkout">
                    </div>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_checkout" class="wpt_free_label">[Price] text from Mini Cart</label>
                        <input name="data[mcart_price]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_price']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="eg: Price">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_checkout" class="wpt_free_label">[Subtotla] text from Mini Cart</label>
                        <input name="data[mcart_subtotla]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_subtotla']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="eg: Subtotal">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_checkout" class="wpt_free_label">[View your shopping cart] title attribute text from Mini Cart</label>
                        <input name="data[mcart_view_title]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_view_title']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="eg: View your shopping cart">
                    </div>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_mcart_checkout" class="wpt_free_label">[Your cart is empty.] text from Mini Cart</label>
                        <input name="data[mcart_empty_now]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['mcart_empty_now']; ?>" id="wpt_free_table_mcart_cart" type="text" placeholder="eg: Your cart is empty.">
                    </div>
                    
                    
                    
                    
                    <h3>Message</h3>
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_right_combination_message" class="wpt_free_label">Variations [Not available] Message</label>
                        <input name="data[right_combination_message]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['right_combination_message']; ?>" id="wpt_free_table_right_combination_message" type="text" placeholder="Not Available">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_right_combination_message_alt" class="wpt_free_label">[Product variations is not set Properly. May be: price is not inputted. may be: Out of Stock.] Message</label>
                        <input name="data[right_combination_message_alt]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['right_combination_message_alt']; ?>" id="wpt_free_table_right_combination_message_alt" type="text" placeholder="Product variations is not set Properly. May be: price is not inputted. may be: Out of Stock.">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_select_all_items_message" class="wpt_free_label">[Please select all items.] Message</label>
                        <input name="data[select_all_items_message]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['select_all_items_message']; ?>" id="wpt_free_table_select_all_items_message" type="text" placeholder="Please select all items.">
                    </div>
                    
                    
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_out_of_stock_message" class="wpt_free_label">[Out of Stock] Message</label>
                        <input name="data[out_of_stock_message]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['out_of_stock_message']; ?>" id="wpt_free_table_out_of_stock_message" type="text" placeholder="Out of Stock">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_no_more_query_message" class="wpt_free_label">[There is no more products based on current Query.] Message</label>
                        <input name="data[no_more_query_message]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['no_more_query_message']; ?>" id="wpt_free_table_out_of_stock_message" type="text" placeholder="There is no more products based on current Query.">
                    </div>
                  
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_out_of_stock_message" class="wpt_free_label">[ Adding in Progress ] Message</label>
                        <input name="data[adding_in_progress]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['adding_in_progress']; ?>" id="wpt_free_table_out_of_stock_message" type="text" placeholder="Adding in Progress">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_out_of_stock_message" class="wpt_free_label">[ No Right Combination ] Message</label>
                        <input name="data[no_right_combination]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['no_right_combination']; ?>" id="wpt_free_table_out_of_stock_message" type="text" placeholder="No Right Combination">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_out_of_stock_message" class="wpt_free_label">[ Sorry! Out of Stock! ] Message</label>
                        <input name="data[sorry_out_of_stock]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['sorry_out_of_stock']; ?>" id="wpt_free_table_out_of_stock_message" type="text" placeholder="Sorry! Out of Stock!">
                    </div>
                    
                    <div class="wpt_free_column only_for_premium">
                        <label for="wpt_free_table_type_your_message" class="wpt_free_label">[Type your Message.] Message</label>
                        <input name="data[type_your_message]" class="wpt_free_data_filed_atts" value="<?php echo $current_config_value['type_your_message']; ?>" id="wpt_free_table_type_your_message" type="text" placeholder="Type your Message.">
                    </div>
                    
                    
                    <hr>
                    <button type="submit" name="configure_submit" class="button-primary primary button btn-info">Submit</button>
                    <button type="submit" name="reset_button" class="button">Reset</button>
                    
                </form>
            </div>
            
            
            
        </div>
        <!-- Right Side start here -->
        <?php include __DIR__ . '/includes/right_side.php'; ?> 
    </div>  
<script>
/* 
 * Only for Fronend Section
 * @since 1.0.0
 */


(function($) {
    $(document).ready(function() {
        jQuery('.only_for_premium>label.wpt_free_label').append(' <small style="color:#d00;"> Premium</small>');
                        
        
    });
})(jQuery);

</script>
    <style>
        .tab-content{display: none;}
        .tab-content.tab-content-active{display: block;}
        .wpt_free_leftside,.wpt_free_rightside{float: left;}
        .wpt_free_leftside{
            width: 75%;
        }
        .break_space_large{display: block;visibility: hidden;height: 25px;background: transparent;}
        .break_space,.break_space_medium{display: block;visibility: hidden;height: 15px;background: transparent;}
        .break_space_small{display: block;visibility: hidden;height: 5px;background: transparent;}
        .wpt_free_rightside{width: 25%;}
        @media only screen and (max-width: 800px){
            .wpt_free_leftside{width: 100%;}
            .wpt_free_rightside{display: none !important;}
        }
        /*****For Column Moveable Item*******/
        ul#wpt_free_column_sortable li>span.handle{
            background-image: url('<?php echo WPT_FREE_BASE_URL . 'images/move.png'; ?>');
        }

    </style>
    <?php
}