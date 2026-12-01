<?php
if(!defined('ABSPATH'))exit;
// Vesper is assembled as a standalone theme from the common church foundation.
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('vesper-design',get_theme_file_uri('assets/css/vesper.css'),['meridian-header'],wp_get_theme(get_template())->get('Version'));

    // Replace the shared gentle scroll reveals, keeping all shared navigation and filtering.
    wp_dequeue_script('meridian-motion');
    wp_enqueue_style('vesper-motion',get_theme_file_uri('assets/css/vesper-motion.css'),['vesper-design'],wp_get_theme(get_template())->get('Version'));
    wp_enqueue_script('vesper-motion',get_theme_file_uri('assets/js/vesper-motion.js'),[],wp_get_theme(get_template())->get('Version'),true);
},40);
add_action('after_setup_theme',function(){add_editor_style('assets/css/vesper.css');});
add_filter('body_class',function($classes){$classes[]='vesper-theme';return $classes;});
add_filter('meridian/theme_tokens',function($tokens){
    if(meridian_design('corners','soft')==='soft')$tokens['radius']='22px';
    return $tokens;
});
