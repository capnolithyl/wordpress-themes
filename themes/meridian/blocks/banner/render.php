<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/banner/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<section <?php meridian_block_attrs($block,'feature'); ?>><div class="wrap feature-inner"><div><?php meridian_block_heading();meridian_link(meridian_block_value('link')?:meridian_site('md_give'),'button light'); ?></div><div class="photo feature-photo"><?php meridian_image(meridian_image_id(meridian_block_value('image'))?:meridian_image_id(meridian_site('md_default_featured'))); ?></div></div></section>
