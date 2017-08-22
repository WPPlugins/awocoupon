<?php
/**
 * AwoCoupon
 *
 * @package WordPress AwoCoupon
 * @copyright Copyright (C) Seyi Awofadeju - All rights reserved.
 * @Website : http://awodev.com
 **/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<script>
jQuery( document ).ready(function() {
	jQuery('a.modal').live('click', function(e){
		e.preventDefault();
		url = jQuery(this).attr('href');
		tb_show("", url);
	});
});

</script>


<?php
/*<div class="wrap">
	<h1 class="wp-heading-inline"><?php echo AC()->lang->trx('Coupons'); ?></h1>
</div>
<hr class="wp-header-end">*/
?>

<?php echo $data->table_html; ?>
