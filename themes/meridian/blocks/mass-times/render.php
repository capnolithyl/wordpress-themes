<?php if(!defined('ABSPATH'))exit; $is_preview=$is_preview??false;
$override=get_stylesheet_directory().'/blocks/mass-times/render.php';
if(is_child_theme()&&is_readable($override)&&realpath($override)!==realpath(__FILE__)){include $override;return;} ?>
<?php $rows=meridian_block_value('override')?meridian_block_value('rows',[]):meridian_site('md_schedule',[]);if(!$rows){meridian_block_empty($is_preview,'Set the schedule in Site Information or enable a custom schedule.');return;} ?><section <?php meridian_block_attrs($block,'section'); ?>><div class="wrap"><?php meridian_part('schedule',['rows'=>$rows,'title'=>meridian_block_value('heading','Mass & Confession'),'link'=>meridian_block_value('link')]); ?></div></section>
