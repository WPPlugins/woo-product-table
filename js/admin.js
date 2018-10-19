/* 
 * For any important
 * As jQuery already included to Admin Section of WordPress, So jQuery is not added again
 * Already Checked, jQuery working here properly
 * 
 * onclick="document.getElementById('wpt_free_form_submition_status').value = '0';
 document.getElementById('wpt_free_configuration_form').submit();"
 * 
 *  onclick="document.getElementById('wpt_free_form_submition_status').value = '1';
 document.getElementById('wpt_free_configuration_form').submit();"
 * @since 1.0.0
 * @update 1.0.3
 */


(function($) {
    $(document).ready(function() {
        //For select, used select2 addons of jquery
        $('.wpt_free_wrap select,select#wpt_free_product_ids').select2();
        
        //code for Sortable
        $( "#wpt_free_column_sortable" ).sortable({handle:'.handle'});
        $( "#wpt_free_column_sortable" ).disableSelection();

    });
})(jQuery);