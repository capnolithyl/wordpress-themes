<?php
/**
 * Plugin Name: Theme Gallery (staging only)
 * Description: Presents the theme collection at the root and the existing Meridian installation under /meridian/.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
function mb_gallery_staging(): bool {
    return (bool) preg_match('~^https?://wp\.marcusborger\.com/?$~i', (string)get_option('siteurl'));
}
function mb_gallery_prefixed_url($url) {
    if (!preg_match('~^(https?://wp\.marcusborger\.com)(?=/|[?#]|$)(.*)$~i', (string)$url, $m)) return $url;
    if (preg_match('~^/meridian(?:/|[?#]|$)~', $m[2])) return $url;
    return $m[1].'/meridian'.$m[2];
}
function mb_gallery_home_url($url, $path = '', $scheme = null, $blog_id = null) {
    if (!mb_gallery_staging() || ($blog_id && (int)$blog_id !== get_current_blog_id())) return $url;
    return mb_gallery_prefixed_url($url);
}
// Do not change stored siteurl/home, WP admin, plugin URLs, or database content.
add_filter('home_url','mb_gallery_home_url',90,4);
function mb_gallery_root_url(): string { return trailingslashit((string)get_option('siteurl')); }
function mb_gallery_catalog(): array {
    $file=__DIR__.'/theme-gallery/catalog.json';
    $raw=is_readable($file)?json_decode(file_get_contents($file),true):[];
    if(!is_array($raw))return [];
    $themes=[];
    foreach($raw as $entry){
        $slug=$entry['slug']??'';
        if(!is_string($slug)||!preg_match('/^[a-z0-9][a-z0-9-]*$/D',$slug))continue;
        $theme=wp_get_theme($slug);
        if(!$theme->exists()||$theme->parent())continue;
        $active=$slug==='meridian' && get_template()==='meridian';
        $independent=$slug!=='meridian' && is_file(ABSPATH.$slug.'/wp-load.php') && is_file(ABSPATH.$slug.'/index.php');
        $themes[]=[
            'slug'=>$slug,
            'name'=>$theme->get('Name'),
            'version'=>$theme->get('Version'),
            'description'=>$entry['description']??$theme->get('Description'),
            'category'=>$entry['category']??'WordPress theme',
            'image'=>$entry['image']??'',
            'accent'=>sanitize_hex_color($entry['accent']??'')?:'#53665c',
            'live'=>$active||$independent,
            'url'=>mb_gallery_root_url().$slug.'/',
        ];
    }
    return $themes;
}
function mb_gallery_legacy_path($path): bool {
    return (bool)preg_match('~^/(?:ministries|staff|category|tag|meridian-demo-[a-z0-9-]+)(?:/|$)~',$path);
}
// Native post/menu links are generated from home_url. Repair old custom menu URLs too.
add_filter('nav_menu_link_attributes',function($atts){
    if(!mb_gallery_staging()||empty($atts['href']))return $atts;
    $parts=wp_parse_url($atts['href']);
    if(!is_array($parts))return $atts;
    if(!empty($parts['host'])&&strtolower($parts['host'])!=='wp.marcusborger.com')return $atts;
    $path=$parts['path']??'';
    if(mb_gallery_legacy_path($path)||($path==='/'&&!isset($parts['query']))){
        $atts['href']=mb_gallery_prefixed_url(!empty($parts['host'])?$atts['href']:rtrim(mb_gallery_root_url(),'/').$atts['href']);
    }
    return $atts;
},20);
function mb_gallery_is_landing_request($path,$query): bool {
    if(!in_array($path,['/','/index.php'],true))return false;
    foreach(array_keys($query) as $key){
        if(!preg_match('/^(utm_[a-z0-9_]+|gclid|fbclid)$/i',(string)$key))return false;
    }
    return true;
}
add_action('template_redirect',function(){
    if(!mb_gallery_staging()||!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true))return;
    $request=wp_unslash($_SERVER['REQUEST_URI']??'/');
    $path=wp_parse_url($request,PHP_URL_PATH)?:'/';
    if(mb_gallery_is_landing_request($path,$_GET)){
        status_header(200);
        nocache_headers();
        header('Content-Type: text/html; charset=UTF-8');
        header('X-Robots-Tag: noindex, follow');
        $themes=mb_gallery_catalog();
        require __DIR__.'/theme-gallery/gallery.php';
        exit;
    }
    if(mb_gallery_legacy_path($path)){
        wp_safe_redirect(mb_gallery_prefixed_url(rtrim(mb_gallery_root_url(),'/').$request),302,'Theme Gallery');
        exit;
    }
},-1000);
