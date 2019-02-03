<?php
$colums_disable_array = WPT_Product_Table::$colums_disable_array;
$columns_array = WPT_Product_Table::$columns_array;
?>
<ul id="wptf_column_sortable">
    <?php
    foreach( $columns_array as $keyword => $title ){
        $enabled_class = 'enabled';
        $checked_attribute = ' checked="checked"';
        if( in_array( $keyword, $colums_disable_array ) ){
            $enabled_class = $checked_attribute = '';
        }
        $readOnly = ( $keyword == 'check' ? 'readonly' : false);
    ?>
    <li class="wptf_sortable_peritem <?php echo $enabled_class; ?> column_keyword_<?php echo $keyword; ?>">
        <span title="Move Handle" class="handle"></span>
        <div class="wptf_shortable_data">
            <input  data-column_title="<?php echo $title; ?>" data-keyword="<?php echo $keyword; ?>" class="colum_data_input <?php echo $keyword; ?>" type="text" value="<?php echo $title; ?>" <?php echo $readOnly; ?>>
        </div>
        <span title="Move Handle" class="handle checkbox_handle">
            <input title="Active Inactive Column" class="checkbox_handle_input <?php echo $enabled_class; ?>" type="checkbox" data-column_keyword="<?php echo $keyword; ?>" <?php echo $checked_attribute; ?>>
        </span>
    </li>
    <?php

    }
    ?>

</ul>
