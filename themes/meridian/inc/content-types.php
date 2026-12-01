<?php
if (!defined('ABSPATH')) exit;
/** Registry is the single source of truth for CPTs, archives, fields and ordering. */
function meridian_types(): array {
    return apply_filters('meridian/content_types', [
        'md_ministry'=>['Ministry','Ministries','ministries','dashicons-groups'],
        'md_staff'=>['Staff Member','Staff','staff','dashicons-id'],
    ]);
}
function meridian_taxonomy($type) { return $type === 'post' ? 'category' : $type.'_cat'; }
function meridian_orderable_types(): array { return array_merge(['post'], array_keys(meridian_types())); }
add_action('init', function () {
    foreach (meridian_types() as $type=>$cfg) {
        [$singular,$plural,$slug,$icon] = $cfg;
        register_post_type($type, apply_filters('meridian/post_type_args', [
            'labels'=>['name'=>$plural,'singular_name'=>$singular,'add_new_item'=>sprintf(__('Add %s','meridian'),$singular),'edit_item'=>sprintf(__('Edit %s','meridian'),$singular)],
            'public'=>true,'show_in_rest'=>true,'has_archive'=>$slug,'rewrite'=>['slug'=>$slug,'with_front'=>false],
            'menu_icon'=>$icon,'supports'=>['title','editor','excerpt','thumbnail','revisions','page-attributes','author'],
            'map_meta_cap'=>true,'capability_type'=>'post','show_in_nav_menus'=>true,
        ], $type));
        register_taxonomy(meridian_taxonomy($type), $type, [
            'labels'=>['name'=>$singular.' Categories','singular_name'=>$singular.' Category'],
            'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,'show_admin_column'=>true,
            'rewrite'=>['slug'=>$slug.'/category','with_front'=>false],
        ]);
        register_post_meta($type,'meridian_sticky',['single'=>true,'type'=>'boolean','show_in_rest'=>true,'sanitize_callback'=>'rest_sanitize_boolean','auth_callback'=>static function($allowed,$key,$id){return current_user_can('edit_post',$id);}]);
    }
    add_post_type_support('post','page-attributes');
}, 0);
add_action('after_switch_theme', function () { update_option('meridian_flush_rewrite',1,false); });
add_action('init', function () { if (get_option('meridian_flush_rewrite') || get_option('meridian_rewrite_version') !== MERIDIAN_VERSION) { flush_rewrite_rules(false); delete_option('meridian_flush_rewrite'); update_option('meridian_rewrite_version',MERIDIAN_VERSION,false); } }, 99);
