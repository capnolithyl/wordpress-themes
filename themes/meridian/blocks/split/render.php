<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/split/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<section <?php meridian_block_attrs($block,'section split-content '.(meridian_block_value('reverse')?'reverse':'')); ?>><div class="wrap welcome-grid"><div><?php meridian_block_heading();echo wp_kses_post(meridian_block_value('body'));meridian_link(meridian_block_value('link')); ?></div><div class="photo"><?php meridian_image(meridian_image_id(meridian_block_value('image'))?:meridian_image_id(meridian_site('md_default_featured'))); ?></div></div></section>
