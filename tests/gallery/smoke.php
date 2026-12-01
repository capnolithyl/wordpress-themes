<?php
define('ABSPATH', dirname(__DIR__,2).'/');
function add_filter(...$args){}
function add_action(...$args){}
function get_option($name){return 'https://wp.marcusborger.com';}
function get_current_blog_id(){return 1;}
require ABSPATH.'staging/theme-gallery.php';
function check($actual,$expected){if($actual!==$expected)throw new RuntimeException(var_export([$actual,$expected],true));}
check(mb_gallery_staging(),true);
check(mb_gallery_home_url('https://wp.marcusborger.com/'),'https://wp.marcusborger.com/meridian/');
check(mb_gallery_home_url('https://wp.marcusborger.com/ministries/?md_category=7'),'https://wp.marcusborger.com/meridian/ministries/?md_category=7');
check(mb_gallery_home_url('https://wp.marcusborger.com/meridian/staff/'),'https://wp.marcusborger.com/meridian/staff/');
check(mb_gallery_home_url('https://wp.marcusborger.com.evil.test/'),'https://wp.marcusborger.com.evil.test/');
check(mb_gallery_home_url('https://other.example/'),'https://other.example/');
check(mb_gallery_is_landing_request('/',['utm_source'=>'demo']),true);
check(mb_gallery_is_landing_request('/',['rest_route'=>'/wp/v2/posts']),false);
check(mb_gallery_is_landing_request('/meridian/',[]),false);
check(mb_gallery_legacy_path('/ministries/category/service/'),true);
check(mb_gallery_legacy_path('/wp-admin/'),false);
$_SERVER['REQUEST_URI']='/vesper/ministries/?md_category=7';
check(mb_gallery_request_slug(),'vesper');
check(mb_gallery_home_url('https://wp.marcusborger.com/'),'https://wp.marcusborger.com/vesper/');
check(mb_gallery_home_url('https://wp.marcusborger.com/meridian/staff/'),'https://wp.marcusborger.com/vesper/staff/');
unset($_SERVER['REQUEST_URI']);
check(mb_gallery_preview_path('/meridian/ministries/?md_category=7&utm_source=test','vesper'),'/vesper/ministries/?md_category=7');
check(mb_gallery_preview_path('/vesper/','meridian'),'/meridian/');
check(mb_gallery_preview_path('/vesper/?s=Mass+times','meridian'),'/meridian/?s=Mass%20times');
check(mb_gallery_preview_path('/vesper/','unknown'),'/');
$_SERVER['REQUEST_URI']='/aureum/ministries/?md_category=7';
check(mb_gallery_request_slug(),'aureum');
check(mb_gallery_home_url('https://wp.marcusborger.com/'),'https://wp.marcusborger.com/aureum/');
check(mb_gallery_home_url('https://wp.marcusborger.com/vesper/staff/'),'https://wp.marcusborger.com/aureum/staff/');
check(mb_gallery_preview_path('/aureum/ministries/?md_category=7','vesper'),'/vesper/ministries/?md_category=7');
check(mb_gallery_preview_path('/meridian/staff/','aureum'),'/aureum/staff/');
unset($_SERVER['REQUEST_URI']);
echo "PASS: gallery URL scoping, legacy redirects and landing route isolation\n";
