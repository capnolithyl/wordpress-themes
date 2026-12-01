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
function mb_gallery_shared_themes(): array { return ['meridian','vesper','aureum']; }
function mb_gallery_route_slug($path): string {
    return preg_match('~^/(vesper|aureum)(?:/|$)~',(string)$path,$m)?$m[1]:'meridian';
}
function mb_gallery_request_slug(): string {
    return mb_gallery_route_slug(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));
}
function mb_gallery_prefixed_url($url) {
    if (!preg_match('~^(https?://wp\.marcusborger\.com)(?=/|[?#]|$)(.*)$~i', (string)$url, $m)) return $url;
    $slug=mb_gallery_request_slug();
    $path=preg_replace('~^/(?:meridian|vesper|aureum)(?=/|[?#]|$)~','',$m[2]);
    return $m[1].'/'.$slug.$path;
}
function mb_gallery_home_url($url, $path = '', $scheme = null, $blog_id = null) {
    if (!mb_gallery_staging() || ($blog_id && (int)$blog_id !== get_current_blog_id())) return $url;
    return mb_gallery_prefixed_url($url);
}
// Do not change stored siteurl/home, WP admin, plugin URLs, or database content.
add_filter('home_url','mb_gallery_home_url',90,4);
// Public, request-scoped design comparison. Do not switch the stored active theme.
add_action('muplugins_loaded',function(){
    $slug=mb_gallery_request_slug();
    if(!mb_gallery_staging()||$slug==='meridian'||!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)||is_admin())return;
    if(get_option('template')!=='meridian'||!is_file(WP_CONTENT_DIR.'/themes/'.$slug.'/style.css'))return;
    $base_stylesheet=get_option('stylesheet');
    add_filter('pre_option_template',static fn()=> $slug);
    add_filter('pre_option_stylesheet',static fn()=> $slug);
    add_filter('pre_option_theme_mods_'.$slug,static fn()=>get_option('theme_mods_'.$base_stylesheet,[]));
    if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
    add_filter('wp_robots',static function($robots){$robots['noindex']=true;return $robots;});
});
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
        $shared=in_array(get_template(),mb_gallery_shared_themes(),true);
        $active=$slug==='meridian' && $shared;
        $independent=$slug!=='meridian' && is_file(ABSPATH.$slug.'/wp-load.php') && is_file(ABSPATH.$slug.'/index.php');
        $themes[]=[
            'slug'=>$slug,
            'name'=>$theme->get('Name'),
            'version'=>$theme->get('Version'),
            'description'=>$entry['description']??$theme->get('Description'),
            'category'=>$entry['category']??'WordPress theme',
            'image'=>$entry['image']??'',
            'accent'=>sanitize_hex_color($entry['accent']??'')?:'#53665c',
            'live'=>$active||$independent||($slug!=='meridian'&&in_array($slug,mb_gallery_shared_themes(),true)&&$shared&&is_file(ABSPATH.$slug.'/index.php')),
            'url'=>mb_gallery_root_url().$slug.'/',
        ];
    }
    return $themes;
}
// Switch between the shared-data previews on the corresponding content URL.
function mb_gallery_preview_path($request,$slug): string {
    if(!in_array($slug,mb_gallery_shared_themes(),true))return '/';
    $path=parse_url($request,PHP_URL_PATH);
    $suffix=is_string($path)?preg_replace('~^/(?:meridian|vesper|aureum)(?=/|$)~','',$path):'';
    if(!is_string($suffix)||($suffix!==''&&!str_starts_with($suffix,'/'))||str_starts_with($suffix,'//'))$suffix='';
    $query=parse_url($request,PHP_URL_QUERY);
    parse_str(is_string($query)?$query:'',$params);
    $params=array_filter(array_intersect_key($params,array_flip(['md_category','s','paged','page'])), 'is_scalar');
    return '/'.$slug.($suffix?:'/').($params?'?'.http_build_query($params,'','&',PHP_QUERY_RFC3986):'');
}
function mb_gallery_preview_links(): array {
    if(!mb_gallery_staging())return [];
    $request=wp_unslash($_SERVER['REQUEST_URI']??'/');
    $links=[];
    foreach(mb_gallery_catalog() as $entry){
        if(!$entry['live'])continue;
        $slug=$entry['slug'];
        $url=in_array($slug,mb_gallery_shared_themes(),true)?rtrim(mb_gallery_root_url(),'/').mb_gallery_preview_path($request,$slug):$entry['url'];
        $links[]=['slug'=>$slug,'name'=>$entry['name'],'url'=>$url];
    }
    return $links;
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
    if(mb_gallery_legacy_path($path)||preg_match('~^/(?:meridian|vesper|aureum)(?:/|$)~',$path)||($path==='/'&&!isset($parts['query']))){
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
