/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 *


Object style:
        Object
ajaxurl
:
"/?wc-ajax=%%endpoint%%"
block_loader
:
"http://temporal-13.d246.dinaserver.com/wp-content/plugins/yith-woocommerce-request-a-quote-premium/assets/images/ajax-loader.gif"
current_lang
:
""
current_user_id
:
"13"
go_to_the_list
:
"no"
hide_price
:
"0"
no_product_in_list
:
"<p class="ywraq_list_empty_message">Tu lista está vacía, añade productos a la lista para enviar una solicitud<p><p class="return-to-shop"><a class="button wc-backward" href="http://temporal-13.d246.dinaserver.com/tienda/">Volver a la tienda</a><p>"
rqa_url
:
"http://temporal-13.d246.dinaserver.com/request-quote/"
__proto__
:
Object



#########################Main change on URL################
url    : ywraq_frontend.ajaxurl.toString().replace( '%%endpoint%%', 'yith_ywraq_action' ),



//Full of Premium Version
//ywraq_frontend
        $('body').on('click','a.yith_add_to_quote_request.enabled',function(e){
            e.preventDefault();
			//console.log(ywraq_frontend);
            if ( typeof ywraq_frontend === 'undefined' ){
                alert("Quote Request plugin is not installed.");
                return false;
            }
            var msg = $(this).data('msg');
            var response_msg = $(this).attr('data-response_msg');
            //console.log(response_msg);
            if(response_msg !== ''){
                alert(response_msg);
                $('.' + selector).html(msg.added);
                return false;
            }
            var selector = $(this).data('selector');
            //console.log(selector);
            $('.' + selector).html(msg.adding);
            var add_to_cart_info;
            var wp_nonce = $(this).data('wp_nonce');
            var product_id = $(this).data('product_id');
            //var variation_id = $(this).attr('data-variation_id'); //Already available in queto_data, so no need
            var quantity = $(this).attr('data-quantity');
            var quote_data = $(this).attr('data-quote_data');

            add_to_cart_info = 'action=yith_ywraq_action&ywraq_action=add_item';
            add_to_cart_info += quote_data;
            add_to_cart_info += '&quantity=' + quantity;
            add_to_cart_info += '&product_id=' + product_id;
            add_to_cart_info += '&wp_nonce=' + wp_nonce;
            //add_to_cart_info += '&variation_id=' + variation_id;
            add_to_cart_info += '&yith-add-to-cart=' + product_id;
            
            //console.log(add_to_cart_info);
            //attribute_pa_color=red&attribute_logo=No&quantity=1&yith-add-to-cart=10&product_id=10&variation_id=26
            //&action=yith_ywraq_action&ywraq_action=add_item&product_id=10&wp_nonce=4135eea443
            //
            //?add-to-cart=10&attribute_pa_color=red&attribute_logo=No&variation_id=26
            //?add-to-cart=10&attribute_pa_color=red&attribute_logo=No&variation_id=26

            $.ajax({
            type   : 'POST',
            url    : ywraq_frontend.ajaxurl.toString().replace( '%%endpoint%%', 'yith_ywraq_action' ),
            dataType: 'json',
            data   : add_to_cart_info,
            beforeSend: function(){
                //$(this).html('...');
                //$t.siblings( '.ajax-loading' ).css( 'visibility', 'visible' );
            },
            complete: function(){
                
                //$t.siblings( '.ajax-loading' ).css( 'visibility', 'hidden' );
            },

            success: function (response) {
                
                //console.log(response);
                if( response.result === 'true' || response.result === 'exists'){
                    $('.' + selector).html(msg.added);
                    if(response.result === 'exists'){
                        
                        $('.' + selector).attr('data-response_msg',response.message);
                        alert(response.message);
                    }
                    $('.' + selector + '+.yith_ywraq_add_item_browse_message').remove();
                    $('.' + selector + '+.yith_ywraq_add_item_response_message').remove();
                    $('.' + selector).after( '<div class="yith_ywraq_add_item_response_message">' + response.message + '</div>');//Vistazo
                    $('.' + selector).after( '<div class="yith_ywraq_add_item_browse-list yith_ywraq_add_item_browse_message"><a href="'+response.rqa_url+'" target="_blank">Vistazo</a></div>');//' + response.label_browse + '
                   
                }else if( response.result === 'false' ){
                    $('.' + selector).html(msg.text);
                    $('.' + selector).after( '<div class="yith_ywraq_add_item_response">' + response.message + '</div>');
                }
                
                
            }
        });
        });
*/