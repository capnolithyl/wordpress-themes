<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/contact/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_block_heading(); ?><div class="details-panel"><div class="footer-contact"><?php meridian_part('contact',['scope'=>'site']); ?></div><?php if(meridian_block_value('show_hours',true)&&$hours=meridian_site('md_office_hours')){?><h3>Office hours</h3><p><?php echo nl2br(esc_html($hours)); ?></p><?php } if(meridian_block_value('show_directions',true))meridian_link(meridian_site('md_directions')); ?></div></div></section>
