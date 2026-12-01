<?php
if (!defined('ABSPATH')) exit;
function meridian_image_id($value): int { $id=absint(is_array($value)?($value['ID']??0):$value);return $id && wp_attachment_is_image($id)?$id:0; }
function meridian_type_setting($type,$name,$default=''){return meridian_option('meridian_type_'.$type,$name,$default);}
function meridian_thumbnail_id($id): int {
 $type=get_post_type($id);$own=meridian_image_id(get_post_thumbnail_id($id));if($own)return $own;
 $tax=meridian_taxonomy($type);if(taxonomy_exists($tax)){$terms=get_the_terms($id,$tax);if(is_array($terms)){usort($terms,static fn($a,$b)=>( (absint(get_term_meta($a->term_id,'md_term_order',true))?:PHP_INT_MAX) <=> (absint(get_term_meta($b->term_id,'md_term_order',true))?:PHP_INT_MAX) ) ?: strcasecmp($a->name,$b->name));}if(is_array($terms))foreach($terms as $term){$img=meridian_image_id(meridian_field('md_term_thumbnail',$term));if($img)return $img;}}
 return meridian_image_id(meridian_type_setting($type,'md_archive_featured')) ?: meridian_image_id(meridian_site('md_default_featured'));
}
function meridian_header_image_id(): int {
 $id=0;$type='';
 if(is_singular()){ $object=get_queried_object_id();$type=get_post_type($object);$id=meridian_image_id(meridian_field('md_header_image',$object));
   if(!$id && taxonomy_exists(meridian_taxonomy($type))){$terms=get_the_terms($object,meridian_taxonomy($type));if(is_array($terms)){usort($terms,static fn($a,$b)=>( (absint(get_term_meta($a->term_id,'md_term_order',true))?:PHP_INT_MAX) <=> (absint(get_term_meta($b->term_id,'md_term_order',true))?:PHP_INT_MAX) ) ?: strcasecmp($a->name,$b->name));foreach($terms as $term){$id=meridian_image_id(meridian_field('md_header_image',$term));if($id)break;}}}
 }
 elseif(is_category()||is_tax()){ $term=get_queried_object();$id=meridian_image_id(meridian_field('md_header_image',$term));$tax=get_taxonomy($term->taxonomy);$type=$tax->object_type[0]??'post'; }
 elseif(is_post_type_archive()){$obj=get_queried_object();$type=$obj->name??'';}
 elseif(is_home()){$type='post';$id=meridian_image_id(meridian_field('md_header_image',get_option('page_for_posts')));}
 return $id ?: meridian_image_id(meridian_type_setting($type,'md_archive_header')) ?: meridian_image_id(meridian_site('md_default_header')) ?: meridian_image_id(meridian_site('md_default_featured'));
}
function meridian_image($id,$size='meridian-card',$attrs=[],$fallback=true){
 if(meridian_image_id($id)){echo wp_get_attachment_image($id,$size,false,$attrs);return;}
 if($fallback)printf('<img src="%s" alt="" loading="%s" decoding="async" width="900" height="760">',esc_url(get_theme_file_uri('assets/images/sanctuary.svg')),esc_attr($attrs['loading']??'lazy'));
}
