<?php
if (!defined('ABSPATH')) exit;
// Native sticky posts stay sticky; CPT stickiness is stored as a boolean meta field.
function meridian_query_type($query){
 $t=$query->get('post_type');if(is_string($t)&&in_array($t,meridian_orderable_types(),true))return $t;
 if($query->is_category()||$query->is_home())return 'post';
 if($query->is_tax()){ $term=$query->get_queried_object();if($term){$tax=get_taxonomy($term->taxonomy);$types=$tax->object_type??[];if(count($types)===1&&in_array($types[0],meridian_orderable_types(),true))return $types[0];}}
 return '';
}
// A category selection on the CPT archive is independent of taxonomy rewrite rules.
add_filter('query_vars',function($vars){$vars[]='md_category';return $vars;});
function meridian_archive_filter_id($type,$value): int {
    if(!in_array($type,array_keys(meridian_types()),true)||!is_scalar($value)||!preg_match('/^[1-9][0-9]*$/D',(string)$value))return 0;
    $term=get_term((int)$value,meridian_taxonomy($type));
    return $term && !is_wp_error($term) ? (int)$term->term_id : 0;
}
add_action('pre_get_posts',function($q){
 if(is_admin()||!$q->is_main_query()||$q->is_feed()||$q->is_search()||$q->is_singular())return;
 $type=meridian_query_type($q);if(!$type)return;
 if($q->is_post_type_archive($type) && ($term=meridian_archive_filter_id($type,$q->get('md_category')))){
    $existing=$q->get('tax_query');
    $filter=['taxonomy'=>meridian_taxonomy($type),'field'=>'term_id','terms'=>[$term],'include_children'=>true];
    $q->set('tax_query', $existing ? ['relation'=>'AND',$existing,$filter] : [$filter]);
 }
 $q->set('meridian_order',$type);$q->set('ignore_sticky_posts',true);
 $q->set('posts_per_page',max(1,min(60,(int)meridian_type_setting($type,'md_archive_count',12))));
});
add_filter('posts_orderby',function($orderby,$q){
 global $wpdb;$type=$q->get('meridian_order');if(!in_array($type,meridian_orderable_types(),true))return $orderby;
 if($type==='post'){$sticky=array_filter(array_map('absint',(array)get_option('sticky_posts',[])));$priority=$sticky?'CASE WHEN '.$wpdb->posts.'.ID IN ('.implode(',',$sticky).') THEN 0 ELSE 1 END, ':'';}
 else{$priority="CASE WHEN EXISTS (SELECT 1 FROM {$wpdb->postmeta} mdpm WHERE mdpm.post_id = {$wpdb->posts}.ID AND mdpm.meta_key = 'meridian_sticky' AND mdpm.meta_value = '1') THEN 0 ELSE 1 END, ";}
 $fallback=$type==='post'?"{$wpdb->posts}.post_date DESC":"{$wpdb->posts}.post_title ASC";
 return $priority."{$wpdb->posts}.menu_order ASC, ".$fallback.", {$wpdb->posts}.ID ASC";
},10,2);
function meridian_collection($type,$limit=6,$term=0){
 if(!in_array($type,meridian_orderable_types(),true))return null;
 $args=['post_type'=>$type,'post_status'=>'publish','posts_per_page'=>max(1,min(60,(int)$limit)),'ignore_sticky_posts'=>true,'no_found_rows'=>true,'meridian_order'=>$type];
 if($term)$args['tax_query']=[['taxonomy'=>meridian_taxonomy($type),'field'=>'term_id','terms'=>absint($term)]];
 return new WP_Query($args);
}
function meridian_terms($type){$tax=meridian_taxonomy($type);return taxonomy_exists($tax)?get_terms(['taxonomy'=>$tax,'hide_empty'=>true,'orderby'=>'meridian_order']):[];}
add_filter('terms_clauses',function($clauses,$taxonomies,$args){
 global $wpdb;$supported=array_map('meridian_taxonomy',meridian_orderable_types());
 if(empty($taxonomies)||array_diff($taxonomies,$supported)||(($args['orderby']??'')!=='meridian_order'&&(is_admin()||($args['orderby']??'')!=='name'||strtoupper($args['order']??'ASC')!=='ASC')))return $clauses;
 $clauses['join'].=" LEFT JOIN (SELECT term_id, MIN(CAST(meta_value AS SIGNED)) AS md_order FROM {$wpdb->termmeta} WHERE meta_key = 'md_term_order' GROUP BY term_id) mdto ON mdto.term_id = t.term_id ";
 $clauses['orderby']='ORDER BY COALESCE(mdto.md_order, 2147483647) ASC, t.name';$clauses['order']='ASC';return $clauses;
},10,3);
