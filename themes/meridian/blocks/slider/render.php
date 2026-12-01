<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/slider/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $items=meridian_block_value('items',[]);if(!$items){meridian_block_empty($is_preview,'Add slides.');return;} ?><section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_block_heading(); ?><div class="md-slider" data-slides="<?php echo esc_attr(max(1,min(3,(int)meridian_block_value('slides',3)))); ?>"><?php foreach($items as $row)meridian_block_card($row); ?></div></div></section>
