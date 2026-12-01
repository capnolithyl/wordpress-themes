<?php
if (!defined('ABSPATH')) exit;
add_action('admin_menu',function(){foreach(meridian_orderable_types() as $type){$obj=get_post_type_object($type);if(!$obj)continue;$parent=$type==='post'?'edit.php':'edit.php?post_type='.$type;add_submenu_page($parent,'Reorder '.$obj->labels->name,'Reorder items & categories',$obj->cap->edit_others_posts,'meridian-order-'.$type,function()use($type){meridian_order_page($type);});}});
function meridian_order_page($type){
 $obj=get_post_type_object($type);$tax=meridian_taxonomy($type);$tx=get_taxonomy($tax);
 if(!current_user_can($obj->cap->edit_others_posts))wp_die('Not permitted.');
 $posts=get_posts(['post_type'=>$type,'post_status'=>['publish','draft','pending','private','future'],'numberposts'=>-1,'meridian_order'=>$type,'suppress_filters'=>false]); usort($posts,static fn($a,$b)=>(($a->menu_order?:PHP_INT_MAX)<=>($b->menu_order?:PHP_INT_MAX))?:strcasecmp($a->post_title,$b->post_title));
 $terms=get_terms(['taxonomy'=>$tax,'hide_empty'=>false,'orderby'=>'meridian_order']);
 echo '<div class="wrap md-order"><h1>Reorder '.esc_html($obj->labels->name).'</h1><p>Drag the items, or use the Up and Down buttons. Sticky items retain priority on the public site. New items appear after manually ordered items.</p>';
 $lists=['posts'=>array_values(array_filter($posts,fn($p)=>current_user_can('edit_post',$p->ID)))];
 if($tx&&current_user_can($tx->cap->manage_terms)&&!is_wp_error($terms))$lists['terms']=$terms;
 foreach($lists as $kind=>$items){echo '<section data-order-kind="'.esc_attr($kind).'" data-type="'.esc_attr($type).'"><h2>'.($kind==='posts'?'Items':'Categories').'</h2><ol class="md-sortable">';foreach($items as $item){$id=$kind==='posts'?$item->ID:$item->term_id;$title=$kind==='posts'?($item->post_title?:'(Untitled)'):$item->name;printf('<li data-id="%d"><span class="dashicons dashicons-menu" aria-hidden="true"></span><span class="md-order-title">%s</span><button type="button" class="button md-up" aria-label="Move %s up">↑</button><button type="button" class="button md-down" aria-label="Move %s down">↓</button></li>',$id,esc_html($title),esc_attr($title),esc_attr($title));}echo '</ol><button type="button" class="button button-primary md-save-order">Save order</button> <span class="md-status" role="status" aria-live="polite"></span></section>';}
 echo '</div>';
}
add_action('admin_enqueue_scripts',function(){if(!isset($_GET['page'])||!str_starts_with(sanitize_key(wp_unslash($_GET['page'])),'meridian-order-'))return;wp_enqueue_script('meridian-order',get_template_directory_uri().'/assets/js/order.js',['jquery','jquery-ui-sortable'],MERIDIAN_VERSION,true);wp_localize_script('meridian-order','MeridianOrder',['url'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('meridian_order')]);wp_enqueue_style('meridian-admin',get_template_directory_uri().'/assets/css/admin.css',[],MERIDIAN_VERSION);});
add_action('wp_ajax_meridian_save_order',function(){
 check_ajax_referer('meridian_order','nonce');$type=sanitize_key(wp_unslash($_POST['type']??''));$kind=sanitize_key(wp_unslash($_POST['kind']??''));$raw=json_decode(wp_unslash((string)($_POST['ids']??'[]')),true);if(!is_array($raw)||!array_is_list($raw))wp_send_json_error(['message'=>'Invalid order.'],400);$ids=array_values(array_unique(array_filter(array_map('absint',$raw))));if(count($raw)!==count($ids))wp_send_json_error(['message'=>'Invalid order.'],400);
 if(!in_array($type,meridian_orderable_types(),true)||!in_array($kind,['posts','terms'],true)||count($ids)>5000)wp_send_json_error(['message'=>'Invalid order.'],400);
 $tax=meridian_taxonomy($type);$obj=get_post_type_object($type);$tx=get_taxonomy($tax);
 if($kind==='posts'&&!current_user_can($obj->cap->edit_others_posts)||$kind==='terms'&&(!$tx||!current_user_can($tx->cap->manage_terms)))wp_send_json_error(['message'=>'Not permitted.'],403);
 foreach($ids as $id){if($kind==='posts'&&(get_post_type($id)!==$type||!current_user_can('edit_post',$id))||$kind==='terms'&&(!term_exists($id,$tax)||!current_user_can('edit_term',$id)))wp_send_json_error(['message'=>'Invalid or unauthorized item.'],403);}
 foreach($ids as $i=>$id){if($kind==='posts'){ $r=wp_update_post(['ID'=>$id,'menu_order'=>$i+1],true);if(is_wp_error($r))wp_send_json_error(['message'=>'Unable to update all items. Reload and try again.'],500);}else{ $r=update_term_meta($id,'md_term_order',$i+1);if(is_wp_error($r))wp_send_json_error(['message'=>'Unable to update category.'],500);}}
 wp_send_json_success(['message'=>'Order saved.']);
});
// Unordered records use menu_order 0; explicitly ordered items appear before them.
add_filter('posts_orderby',function($sql,$q){global $wpdb;if(in_array($q->get('meridian_order'),meridian_orderable_types(),true))$sql=str_replace("{$wpdb->posts}.menu_order ASC","CASE WHEN {$wpdb->posts}.menu_order = 0 THEN 2147483647 ELSE {$wpdb->posts}.menu_order END ASC",$sql);return $sql;},11,2);
