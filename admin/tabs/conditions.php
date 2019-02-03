<div class="wptf_column">
    <label class="wptf_label" for="wptf_table_shorting">Sorting/Order</label>
    <select data-name='sort' id="wptf_table_shorting" class="wptf_fullwidth wptf_data_filed_atts" >
        
        <option value="">ASCENDING (Default)</option>
        <option value="DESC">DESCENDING</option>
        <option value="random">Random</option>
    </select>
</div>


<div class="wptf_column">
    <label class="wptf_label" for="wptf_table_sort_order_by">Order By</label>
    <select data-name='sort_order_by' id="wptf_table_sort_order_by" class="wptf_fullwidth wptf_data_filed_atts" >
        <option value="menu_order">Menu Order</option> <!-- default menu_order -->
        
        <option value="meta_value">Custom Meta Value</option>
        <option value="date">Date</option>
        
        <option value="ID">ID</option>
        <option value="author">Author</option>
        <option value="title">Product Title</option>
        <option value="name" selected="selected">Name (Default)</option>
        <option value="type">Type</option>
        
        <option value="modified">Modified</option>
        <option value="parent">Parent</option>
        <option value="rand">Rand</option>
        <option value="comment_count">Reviews/Comment Count</option>
        <option value="relevance">Relevance</option> 
        <option value="none">None</option>
    </select>
</div>
<div style="display: none;" class="wptf_column" id="wptf_meta_value_wrapper">
    <label class="wptf_label" for="wptf_product_meta_value_sort">Meta Value for [Custom Meta Value] of <b>Custom Meta Value</b></label>
    <input value="" data-name='meta_value_sort' id="wptf_product_meta_value_sort" class="wptf_fullwidth wptf_data_filed_atts" type="text"  name="wptf_form_array[meta_value_sort]">
    <p style="color: #00aef0;">Type your Right meta value here. EG: '_sku', there should now and space</p>
</div>



<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_product_min_price">Set Minimum Price</label>
    <input data-name='min_price' id="wptf_product_min_price" class="wptf_fullwidth" type="number"  name="wptf_form_array[wptf_product_min_price]" pattern="[0-9]*">
</div>
<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_product_max_price">Set Maximum Price</label>
    <input data-name='max_price' id="wptf_product_max_price" class="wptf_fullwidth" type="number"  name="wptf_form_array[wptf_product_max_price]" pattern="[0-9]*">
</div>
<div class="wptf_column">
    <label class="wptf_label" for="wptf_table_description_type">Description Type</label>
    <select data-name='description_type' id="wptf_table_description_type" class="wptf_fullwidth wptf_data_filed_atts" >
        <option value="">Short Description</option><!-- Default Value -->
        <option value="description">Long Description</option>
    </select>
    <p style="color: #0087be;">Here was <b>description_lenght</b>, But from 3.6, We have removed <b>description_lenght</b>.</p>
</div>

<div class="wptf_column wptf_disable_column">
    <label class="wptf_label" for="wptf_table_only_stock">Only Stock Product</label>
    <select data-name='only_stock' id="wptf_table_only_stock" class="wptf_fullwidth" >
        <option value="" selected="selected">All Product</option>
        <option value="yes">Yes (Default)</option>
    </select>
</div>


<div class="wptf_column">
    <label class="wptf_label" for="wptf_posts_per_page">Post Limit/Per Load Limit</label>
    <input data-name='posts_per_page' id="wptf_posts_per_page" class="wptf_fullwidth wptf_data_filed_atts" type="number"  name="" pattern="[0-9]*" placeholder="Eg: 50 (for display 20 products" value="20">
</div>

