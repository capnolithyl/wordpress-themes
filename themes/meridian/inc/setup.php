<?php
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function () {
    load_theme_textdomain('meridian', get_template_directory().'/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('editor-styles');
    add_theme_support('custom-logo', ['height'=>120,'width'=>360,'flex-width'=>true,'flex-height'=>true]);
    add_image_size('meridian-card', 720, 480, true);
    add_image_size('meridian-header', 1920, 720, true);
    add_image_size('meridian-portrait', 480, 600, true);
    register_nav_menus(['primary'=>__('Main navigation','meridian'),'utility'=>__('Utility navigation','meridian'),'footer'=>__('Footer navigation','meridian')]);
    foreach (['tokens','base','layout','components','blocks','integrations'] as $file) add_editor_style('assets/css/'.$file.'.css');
});
function meridian_can_design(): bool { return current_user_can('manage_options'); }
function meridian_site($name, $default = '') { return meridian_option('meridian_site', $name, $default); }
function meridian_option($scope, $name, $default = '') {
    $default = apply_filters('meridian/option_fallback', $default, $scope, $name);
    if (!function_exists('get_field')) return $default;
    $value = get_field($name, $scope);
    if ($value === false && get_option($scope.'_'.$name, null) !== null) return false;
    return ($value === null || $value === false || $value === '') ? $default : $value;
}
function meridian_field($name, $id = false, $default = '') {
    $default = apply_filters('meridian/field_fallback', $default, $name, $id);
    if (!function_exists('get_field')) return $default;
    $value = get_field($name, $id);
    if ($value === false && function_exists('get_field_object')) { $field = get_field_object($name, $id, false, false); if (($field['type'] ?? '') === 'true_false') return false; }
    return ($value === null || $value === false || $value === '') ? $default : $value;
}
function meridian_part($name, $args = []) { get_template_part('template-parts/'.$name, null, $args); }
function meridian_link($link, $class = 'button') {
    if (!is_array($link) || empty($link['url']) || empty($link['title'])) return;
    $blank = ($link['target'] ?? '') === '_blank';
    printf('<a class="%s" href="%s"%s>%s</a>', esc_attr($class), esc_url($link['url']), $blank ? ' target="_blank" rel="noopener noreferrer"' : '', esc_html($link['title']));
}
function meridian_heading($title, $eyebrow = '', $description = '') {
    if (!$title && !$eyebrow && !$description) return;
    echo '<div class="section-heading">';
    if ($eyebrow) echo '<div class="eyebrow">'.esc_html($eyebrow).'</div>';
    if ($title) echo '<h2>'.esc_html($title).'</h2>';
    if ($description) echo '<p>'.esc_html($description).'</p>';
    echo '</div>';
}
function meridian_icon($name) {
    $icons = ['clock'=>'fa-clock','book'=>'fa-book-open','calendar'=>'fa-calendar-days','video'=>'fa-video','pin'=>'fa-location-dot','school'=>'fa-school','briefcase'=>'fa-briefcase','shield'=>'fa-shield-halved','heart'=>'fa-heart','cross'=>'fa-cross','arrow'=>'fa-arrow-right','people'=>'fa-people-group','phone'=>'fa-phone','email'=>'fa-envelope'];
    return '<i aria-hidden="true" class="fa-solid '.esc_attr($icons[$name] ?? $icons['arrow']).'"></i>';
}

function meridian_page_menu(){echo '<ul class="menu-list">';wp_list_pages(['title_li'=>'','depth'=>2]);echo '</ul>';}

function meridian_nav($location,$fallback=false){
 if(!meridian_site('md_client_menus',false)){wp_nav_menu(['theme_location'=>$location,'container'=>false,'menu_class'=>'menu-list','fallback_cb'=>$fallback?'meridian_page_menu':false,'depth'=>$location==='utility'?1:0]);return;}
 $rows=meridian_site('md_'.$location.'_links',[]);if(!$rows)return;
 echo '<ul class="menu-list">';foreach($rows as $row){$link=$row['link']??[];if(empty($link['title'])||empty($link['url']))continue;$children=$location==='primary'?($row['children']??[]):[];echo '<li'.($children?' class="menu-item-has-children"':'').'>';meridian_link($link,'menu-link');if($children){echo '<ul class="sub-menu">';foreach($children as $child){echo '<li>';meridian_link($child['link']??[],'menu-link');echo '</li>';}echo '</ul>';}echo '</li>';}echo '</ul>';
}
