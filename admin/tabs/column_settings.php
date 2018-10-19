<?php
$colums_disable_array = WPT_Product_Table::$colums_disable_array;
$columns_array = WPT_Product_Table::$columns_array;
//var_dump($colums_disable_array);
$inactivate_for_free = array(
    'check',
    'quick',
    'wishlist',
    'quoterequest',
    'Message',
);
?>

<ul id="wpt_free_column_sortable">
    <?php
    foreach( $columns_array as $keyword => $title ){
        $enabled_class = 'enabled';
        $extra_clas_disable_in_free = 'availabe_in_free';
        $checked_attribute = ' checked="checked"';
        if( in_array( $keyword, $colums_disable_array ) ){
            $enabled_class = $checked_attribute = '';
        }
        if( in_array( $keyword, $inactivate_for_free )){
            $extra_clas_disable_in_free = 'deactive_in_free';
        }
        $readOnly = ( $keyword == 'check' ? 'readonly' : false);
    ?>
    <li class="wpt_free_sortable_peritem <?php echo $extra_clas_disable_in_free; ?> <?php echo $enabled_class; ?> column_keyword_<?php echo $keyword; ?>">
        <span title="Move Handle" class="handle"></span>
        <div class="wpt_free_shortable_data">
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
