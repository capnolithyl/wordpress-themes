<?php
if (!defined('ABSPATH')) exit;
function meridian_library_url($name,$default,$version){return apply_filters('meridian/library_url',$default,$name,$version);}
function meridian_version($key,$default){$v=meridian_dev($key,$default);return preg_match('/^\d+\.\d+\.\d+$/D',(string)$v)?$v:$default;}
add_action('wp_enqueue_scripts',function(){
 $last=[];foreach(['tokens','base','layout','components','blocks','integrations','responsive','motion','header'] as $file){$h='meridian-'.$file;wp_enqueue_style($h,get_theme_file_uri('assets/css/'.$file.'.css'),$last,MERIDIAN_VERSION);$last=[$h];}
 wp_add_inline_style('meridian-tokens',meridian_token_css());
 if(is_child_theme())wp_enqueue_style('meridian-child',get_stylesheet_uri(),$last,wp_get_theme()->get('Version'));
 wp_enqueue_script('meridian-site',get_theme_file_uri('assets/js/site.js'),[],MERIDIAN_VERSION,true);
 wp_enqueue_script('meridian-header',get_theme_file_uri('assets/js/header.js'),[],MERIDIAN_VERSION,true);
 wp_enqueue_script('meridian-motion',get_theme_file_uri('assets/js/motion.js'),[],MERIDIAN_VERSION,true);
 if(is_post_type_archive(array_keys(meridian_types())))wp_enqueue_script('meridian-archive',get_theme_file_uri('assets/js/archive.js'),[],MERIDIAN_VERSION,true);
 if(!meridian_dev('disable_fa',false)){$v=meridian_version('fa_version','6.7.2');wp_enqueue_style('meridian-fa',meridian_library_url('fontawesome-css','https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@'.$v.'/css/all.min.css',$v),[],$v);}
 if(!meridian_dev('disable_slick',false)){$v=meridian_version('slick_version','1.8.1');wp_enqueue_style('meridian-slick',meridian_library_url('slick-css','https://cdn.jsdelivr.net/npm/slick-carousel@'.$v.'/slick/slick.css',$v),[],$v);wp_enqueue_script('meridian-slick',meridian_library_url('slick-js','https://cdn.jsdelivr.net/npm/slick-carousel@'.$v.'/slick/slick.min.js',$v),['jquery'],$v,true);wp_enqueue_script('meridian-slider',get_theme_file_uri('assets/js/slider.js'),['meridian-slick'],MERIDIAN_VERSION,true);}
},20);
add_action('wp_enqueue_scripts',function(){
 $mode=meridian_dev('ui_mode','core');$v=meridian_version('ui_version','1.13.3');
 // Never deregister WordPress or plugin-owned jQuery UI modules. If a plugin needs them, core wins.
 $scripts=wp_scripts();$seen=[];$walk=function($handles)use(&$walk,&$seen,$scripts){foreach($handles as $h){if(isset($seen[$h]))continue;$seen[$h]=true;if(str_starts_with($h,'jquery-ui-'))return true;if(isset($scripts->registered[$h])&&$walk($scripts->registered[$h]->deps))return true;}return false;};$using_core=$walk($scripts->queue);
 if($mode==='cdn'&&!$using_core){wp_enqueue_script('meridian-jquery-ui',meridian_library_url('jquery-ui-js','https://cdn.jsdelivr.net/npm/jquery-ui-dist@'.$v.'/jquery-ui.min.js',$v),['jquery'],$v,true);$css='https://cdn.jsdelivr.net/npm/jquery-ui-dist@'.$v.'/jquery-ui.min.css';}
 else{wp_enqueue_script('jquery-ui-core');wp_enqueue_script('jquery-ui-accordion');wp_enqueue_script('jquery-ui-tabs');$v=wp_scripts()->registered['jquery-ui-core']->ver??'1.13.3';$theme=meridian_dev('ui_theme','base');if(!in_array($theme,['base','smoothness','ui-lightness','ui-darkness'],true))$theme='base';$css='https://code.jquery.com/ui/'.$v.'/themes/'.$theme.'/jquery-ui.css';}
 if(!meridian_dev('disable_ui_css',false))wp_enqueue_style('meridian-jquery-ui',meridian_library_url('jquery-ui-css',$css,$v),[],$v);
},99);
add_action('enqueue_block_assets',function(){if(!is_admin())return;wp_register_style('meridian-editor-tokens',false,[],MERIDIAN_VERSION);wp_enqueue_style('meridian-editor-tokens');wp_add_inline_style('meridian-editor-tokens',meridian_token_css());});

add_action('wp_enqueue_scripts',function(){if(!is_singular()||!function_exists('gravity_form_enqueue_scripts'))return;$post=get_queried_object();if(!$post||empty($post->post_content))return;$walk=function($blocks)use(&$walk){foreach($blocks as $block){if(($block['blockName']??'')==='acf/md-form'){$data=$block['attrs']['data']??[];$id=absint($data['form_id']??0);if($id)gravity_form_enqueue_scripts($id,!empty($data['ajax']));}if(!empty($block['innerBlocks']))$walk($block['innerBlocks']);}};$walk(parse_blocks($post->post_content));},10);
