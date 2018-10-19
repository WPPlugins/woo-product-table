<div class="wpt_free_column">
    <label class="wpt_free_label" for="wpt_free_table_shorting">Sorting/Order</label>
    <select data-name='sort' id="wpt_free_table_shorting" class="wpt_free_fullwidth wpt_free_data_filed_atts" >
        
        <option value="">ASCENDING (Default)</option>
        <option value="DESC">DESCENDING</option>
        <option value="random">Random</option>
    </select>
</div>


<div class="wpt_free_column">
    <label class="wpt_free_label" for="wpt_free_table_sort_order_by">Order By</label>
    <select data-name='sort_order_by' id="wpt_free_table_sort_order_by" class="wpt_free_fullwidth wpt_free_data_filed_atts" >
        <option value="">Menu Order  (Default)</option> <!-- default menu_order -->
        
        <option value="meta_value">Custom Meta Value</option>
        <option value="date">Date</option>
        
        <option value="ID">ID</option>
        <option value="author">Author</option>
        <option value="title">Product Title</option>
        <option value="name">Name</option>
        <option value="type">Type</option>
        
        <option value="modified">Modified</option>
        <option value="parent">Parent</option>
        <option value="rand">Rand</option>
        <option value="comment_count">Reviews/Comment Count</option>
        <option value="relevance">Relevance</option> 
        <option value="none">None</option>
    </select>
</div>
<div style="display: none;" class="wpt_free_column" id="wpt_free_meta_value_wrapper">
    <label class="wpt_free_label" for="wpt_free_product_meta_value_sort">Meta Value for [Custom Meta Value] of <b>Custom Meta Value</b></label>
    <input value="" data-name='meta_value_sort' id="wpt_free_product_meta_value_sort" class="wpt_free_fullwidth wpt_free_data_filed_atts" type="text"  name="wpt_free_form_array[meta_value_sort]">
    <p style="color: #00aef0;">Type your Right meta value here. EG: '_sku', there should now and space</p>
</div>



<div class="wpt_free_column wpt_disable_column">
    <label class="wpt_free_label" for="wpt_free_product_min_price">Set Minimum Price</label>
    <input data-name='min_price' id="wpt_free_product_min_price" class="wpt_free_fullwidth wpt_disable_in_free" type="number"  name="wpt_free_form_array[wpt_free_product_min_price]" pattern="[0-9]*"disabled>
</div>
<div class="wpt_free_column">
    <label class="wpt_free_label" for="wpt_free_product_max_price">Set Maximum Price</label>
    <input data-name='max_price' id="wpt_free_product_max_price" class="wpt_free_fullwidth wpt_free_data_filed_atts" type="number"  name="wpt_free_form_array[wpt_free_product_max_price]" pattern="[0-9]*">
</div>
<div class="wpt_free_column">
    <label class="wpt_free_label" for="wpt_free_description_length">Set Description Length</label>
    <input data-name='description_length' id="wpt_free_description_length" class="wpt_free_fullwidth wpt_free_data_filed_atts" type="number" max="278" min="50"  name="wpt_free_form_array[wpt_free_description_length]"" pattern="[0-9]*">
    <p>Min: 50, Max: 278</p>
</div>

<div class="wpt_free_column wpt_disable_column">
    <label class="wpt_free_label" for="wpt_free_table_only_stock">Only Stock Product</label>
    <select data-name='only_stock' id="wpt_free_table_only_stock" class="wpt_free_fullwidth wpt_disable_in_free" >
        <option value="no">All Product</option>
        <option value=""  selected="">Yes (Default)</option>
    </select>
</div>


<div class="wpt_free_column">
    <label class="wpt_free_label" for="wpt_free_posts_per_page">Post Limit/Per Load Limit</label>
    <input data-name='posts_per_page' id="wpt_free_posts_per_page" class="wpt_free_fullwidth wpt_free_data_filed_atts" type="number"  name="" pattern="[0-9]*" placeholder="Eg: 50 (for display 20 products" value="20">
</div>

