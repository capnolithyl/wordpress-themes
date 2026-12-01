<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/form/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $id=absint(meridian_block_value('form_id'));if(!$id||!function_exists('gravity_form')){meridian_block_empty($is_preview,'Activate Gravity Forms and enter a form ID.');return;} ?><section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_block_heading();if($is_preview)echo '<p class="md-placeholder">Gravity Form #'.esc_html($id).' (shown on front end).</p>';else gravity_form($id,(bool)meridian_block_value('show_title'),false,false,null,(bool)meridian_block_value('ajax',true),0,true); ?></div></section>
