<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/alert/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $title=meridian_block_value('heading');$text=meridian_block_value('description');$link=meridian_block_value('link');if(!$title&&!$text){meridian_block_empty($is_preview,'Add an announcement message.');return;} ?><section <?php meridian_block_attrs($block,'md-alert'); ?>><div class="wrap"><?php if($title){?><strong><?php echo esc_html($title); ?></strong><?php } ?><p><?php echo esc_html($text); ?> <?php meridian_link($link,'text-link'); ?></p></div></section>
