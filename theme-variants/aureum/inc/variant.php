<?php
if(!defined('ABSPATH'))exit;
add_action('wp_enqueue_scripts',function(){
    $version=wp_get_theme(get_template())->get('Version');
    wp_enqueue_style('aureum-design',get_theme_file_uri('assets/css/aureum.css'),['meridian-header'],$version);
    wp_dequeue_script('meridian-motion');
    wp_enqueue_script('aureum-motion',get_theme_file_uri('assets/js/aureum-motion.js'),[],$version,true);
},40);
add_action('after_setup_theme',function(){add_editor_style('assets/css/aureum.css');});
add_filter('body_class',function($classes){$classes[]='aureum-theme';return $classes;});
add_filter('meridian/theme_tokens',function($tokens){
    if(meridian_design('corners','soft')==='soft')$tokens['radius']='2px';
    return $tokens;
});
