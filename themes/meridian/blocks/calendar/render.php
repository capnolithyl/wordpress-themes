<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/calendar/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $id=absint(meridian_block_value('calendar_id'));if(!$id||!shortcode_exists('calendar')){meridian_block_empty($is_preview,'Activate Simple Calendar and enter a calendar ID.');return;} ?><section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_block_heading();if($is_preview)echo '<p class="md-placeholder">Simple Calendar #'.esc_html($id).' (shown on front end).</p>';else echo do_shortcode('[calendar id="'.$id.'"]'); ?></div></section>
