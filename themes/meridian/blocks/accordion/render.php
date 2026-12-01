<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/accordion/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $items=meridian_block_value('items',[]);if(!$items){meridian_block_empty($is_preview,'Add questions and answers.');return;} ?><section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_block_heading(); ?><div class="accordion"><?php foreach($items as $row){?><details><summary><?php echo esc_html($row['title']??''); ?></summary><div><?php echo wp_kses_post($row['body']??''); ?></div></details><?php } ?></div></div></section>
