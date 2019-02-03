<?php
$wptf_style_file_selection_options = WPT_Product_Table::$style_form_options;
?>

<?php
    /**
     * To Get Category List of WooCommerce
     * @since 1.0.0 -10
     */
    $args = array(
        'hide_empty' => false, //False from 3.4 
        'orderby' => 'count',
        'order' => 'DESC',
    );

    //WooCommerce Product Category Object as Array
    $wptf_product_cat_object = get_terms('product_cat', $args);
    //var_dump($wptf_product_cat_object);
?>


<div class="wptf_column">
    <label class="wptf_label" for="wptf_product_slugs">Category Includes <small>(Click to choose Categories)</small></label>
    <select data-name="product_cat_ids" id="wptf_product_ids" class="wptf_fullwidth wptf_data_filed_atts" multiple>
        <?php
        foreach ($wptf_product_cat_object as $category) {
            echo "<option value='{$category->term_id}' " . ( is_array($wptf_product_ids) && in_array($category->term_id, $wptf_product_ids) ? 'selected' : false ) . ">{$category->name} - {$category->slug} ({$category->count})</option>";
        }
        ?>
    </select>
</div>


<div class="wptf_column wptf_disable_column">
    <label class="wptf_label">Product ID Exclude (Separate with comma)</label>
    <input data-name="post_exclude" class="" type="text" placeholder="Example: 1,2,3,4">
</div>
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_product_slugs">Category Exclude <small>(Click to choose Categories)</small></label>
    <select data-name="cat_explude" id="wptf_product_ids" class="wptf_fullwidth" multiple>
        <?php
        foreach ($wptf_product_cat_object as $category) {
            echo "<option value='{$category->term_id}' " . ( is_array($wptf_product_ids) && in_array($category->term_id, $wptf_product_ids) ? 'selected' : false ) . ">{$category->name} - {$category->slug} ({$category->count})</option>";
        }
        ?>
    </select>
</div>


<?php
    $wptf_product_ids_tag = false;
    /**
     * To Get Category List of WooCommerce
     * @since 1.0.0 -10
     */
    $args = array(
        'hide_empty' => true,
        'orderby' => 'count',
        'order' => 'DESC',
    );

    //WooCommerce Product Category Object as Array
    $wptf_product_tag_object = get_terms('product_tag', $args);
    //var_dump($wptf_product_tag_object);
?>


<div class="wptf_column">
    <label class="wptf_label" for="product_tag_ids">Tag Includes <small>(Click to choose Tags)</small></label>
    <select data-name="product_tag_ids" id="product_tag_ids" class="wptf_fullwidth wptf_data_filed_atts" multiple>
        <?php
        foreach ($wptf_product_tag_object as $tags) {
            echo "<option value='{$tags->term_id}' " . ( is_array($wptf_product_ids_tag) && in_array($tags->term_id, $wptf_product_ids_tag) ? 'selected' : false ) . ">{$tags->name} - {$tags->slug} ({$tags->count})</option>";
        }
        ?>
    </select>
</div>

<div class="wptf_column wptf_disable_column">
    <label class="wptf_table_ajax_action" for='wptf_table_minicart_position'>Ajax Action (Enable/Disable)</label>
    <select data-name='ajax_action' id="wptf_table_ajax_action" class="wptf_fullwidth" >
        <option value="" selected="selected">Active Ajax (Default)</option>
        <option value="no">Disable Ajax Action</option>
    </select>
</div>


<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for='wptf_table_minicart_position'>Mini Cart Position</label>
    <select data-name='minicart_position' id="wptf_table_minicart_position" class="wptf_fullwidth" >
        <option value="" selected="selected">Top (Default)</option>
        <option value="bottom">Bottom</option>
        <option value="none">None</option>
    </select>
</div>



<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_style_file_selection">Select Template</label>
    <select data-name="template" id="wptf_style_file_selection"  class="wptf_fullwidth" >
        <?php
        foreach ($wptf_style_file_selection_options as $key => $value) {
            echo "<option value='$key'>$value</option>";
        }
        ?>
    </select>
</div>


<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for='wptf_table_table_class'>Set a Class name for Table</label>
    <input class="" data-name="table_class" type="text" placeholder="Product's Table Class Name (Optional)" id='wptf_table_table_class'>
</div>
<div class="wptf_column">
    <label class="wptf_label" for='wptf_table_temp_number'>Temporary Number for Table</label>
    <input class="wptf_data_filed_atts" data-name="temp_number" type="text" placeholder="123" id='wptf_table_temp_number' value="<?php echo random_int(10, 300); ?>">
    <p>This is not very important, But should different number for different shortcode of your table. Mainly to identify each table.</p>
</div>


<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_add_to_cart_text">(Add to cart) Text</label>
    <input class="" data-name="add_to_cart_text" type="text" placeholder="Example: Buy" id="wptf_table_add_to_cart_text">
    <p style="color: #006799;padding: 0;margin: 0;">Put a Space (" ") for getting default <b>Add to Cart Text</b></p>
</div>
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_added_to_cart_text">Added_to_cart (Added) Text</label>
    <input class="" data-name="added_to_cart_text" type="text" placeholder="Example: Added" id="wptf_table_added_to_cart_text">
</div>
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_adding_to_cart_text">Added_to_cart (Adding..) Text</label>
    <input class="" data-name="adding_to_cart_text" type="text" placeholder="Example: Adding.." id="wptf_table_added_to_cart_text">
</div>

<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_add_to_cart_selected_text">(Add to cart[Selected]) Text</label>
    <input class="" data-name="add_to_cart_selected_text" type="text" placeholder="Example: Add to cart Selected" id="wptf_table_add_to_cart_selected_text">
</div>

<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_check_uncheck_text">(All Check/Uncheck) Text</label>
    <input class="" data-name="check_uncheck_text" type="text" placeholder="Example: All Check/Uncheck" id="wptf_table_check_uncheck_text">
</div>
<hr> 
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_author">AuthorID/UserID/VendorID<strong>(Optional)</strong></label>
    <input class="" data-name="author" type="number" placeholder="Author ID/Vendor ID" id="wptf_table_author">
    <p style="color: #006394;">Only AuthorID or AuthorName field for both [AuthorID/UserID/VendorID] or [author_name/username/VendorUserName]. Don't use both.</p>
</div>
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_author_name">author_name/username/VendorUserName<strong>(Optional)</strong></label>
    <input class="" data-name="author_name" type="text" placeholder="Author username/ Vendor username" id="wptf_table_author_name">
    <p style="color: #006394;">Only AuthorID or AuthorName field for both [AuthorID/UserID/VendorID] or [author_name/username/VendorUserName]. Don't use both.</p>
</div>

