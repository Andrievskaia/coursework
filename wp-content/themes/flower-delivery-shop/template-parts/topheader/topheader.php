<?php
/**
 * Displays top header
 *
 * @package Flower Delivery Shop
 */
?>

<div class="top-info py-2">
	<div class="container">
		<?php if ( get_theme_mod('flower_delivery_shop_topbar_text') != "" ) {?>
	        <div class=" text-center py-2">
	            <p class="topbar-text m-0"><?php echo esc_html(get_theme_mod('flower_delivery_shop_topbar_text')); ?></p>  
	        </div>
        <?php }?>
	</div>
</div>