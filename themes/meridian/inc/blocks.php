<?php
if(!defined('ABSPATH'))exit;
function meridian_block_definitions(): array {
 $types=['post'=>'News'];foreach(meridian_types() as $type=>$cfg)$types[$type]=$cfg[1];
 $heading=[meridian_f('eyebrow','Eyebrow'),meridian_f('heading','Heading'),meridian_f('description','Introduction','textarea',['rows'=>3])];
 $link=meridian_link_f('link','Link');$image=meridian_image_f('image','Image');
 $cards=meridian_repeat('items','Cards',[meridian_f('title','Title'),meridian_f('description','Description','textarea',['rows'=>3]),$image,$link],12);
 $collection=[meridian_select('content_type','Content type',$types,'post'),meridian_select('category_id','Category filter (optional)',[0=>'All categories'],0),meridian_f('limit','Number of items','number',['min'=>1,'max'=>60,'default_value'=>6]),meridian_select('layout','Display',['grid'=>'Cards','list'=>'List','slider'=>'Carousel'],'grid'),$link];
 return apply_filters('meridian/block_definitions',[
  'hero'=>['Hero', 'cover-image', [meridian_f('eyebrow','Eyebrow'),meridian_f('heading','Headline'),meridian_f('description','Description','textarea',['rows'=>3]),$image,meridian_link_f('primary_link','Primary button'),meridian_link_f('secondary_link','Secondary button'),meridian_f('note','Small welcome note')]],
  'quick-links'=>['Quick Links','admin-links',[meridian_repeat('items','Links',[meridian_select('icon','Icon',meridian_icon_choices(),'arrow'),meridian_f('title','Title'),meridian_f('description','Subtitle'),$link],8)]],
  'welcome'=>['Welcome & Mass Times','clock',array_merge($heading,[$image,$link,meridian_f('schedule_title','Schedule title'),meridian_link_f('schedule_link','Schedule button')])],
  'mass-times'=>['Mass Times','clock',[meridian_f('heading','Title'),meridian_f('override','Use a custom schedule','true_false',['ui'=>1]),meridian_repeat('rows','Custom schedule',meridian_schedule_fields()),$link]],
  'contact'=>['Contact & Address','location-alt',array_merge($heading,[meridian_f('show_hours','Show office hours','true_false',['default_value'=>1,'ui'=>1]),meridian_f('show_directions','Show directions','true_false',['default_value'=>1,'ui'=>1])])],
  'cards'=>['Feature Cards','screenoptions',array_merge($heading,[$cards])],
  'collection'=>['Content Collection','grid-view',array_merge($heading,$collection)],
  'directory'=>['Searchable Directory','search',array_merge($heading,[meridian_select('content_type','Directory type',array_intersect_key($types,array_flip(['md_staff','md_ministry'])),'md_ministry'),meridian_f('limit','Maximum records','number',['min'=>1,'max'=>500,'default_value'=>100]),$link])],
  'split'=>['Image & Text','align-pull-left',array_merge($heading,[$image,meridian_f('body','Content','wysiwyg',['toolbar'=>'basic','media_upload'=>0]),meridian_f('reverse','Image on left','true_false',['ui'=>1]),$link])],
  'banner'=>['Giving / Call to Action','megaphone',array_merge($heading,[$image,$link])],
  'calendar'=>['Simple Calendar','calendar',array_merge($heading,[meridian_f('calendar_id','Calendar ID','number',['min'=>1,'instructions'=>'Create a calendar in Simple Calendar and enter its numeric ID.'])])],
  'form'=>['Gravity Form','feedback',array_merge($heading,[meridian_f('form_id','Gravity Form ID','number',['min'=>1]),meridian_f('show_title','Show form title','true_false',['ui'=>1]),meridian_f('ajax','Use AJAX submission','true_false',['ui'=>1,'default_value'=>1])])],
  'accordion'=>['Accordion / FAQ','editor-ul',array_merge($heading,[meridian_repeat('items','Questions',[meridian_f('title','Question'),meridian_f('body','Answer','wysiwyg',['toolbar'=>'basic','media_upload'=>0])],30)])],
  'slider'=>['Card Carousel','images-alt2',array_merge($heading,[$cards,meridian_f('slides','Cards per row','number',['min'=>1,'max'=>3,'default_value'=>3])])],
  'alert'=>['Announcement','warning',[meridian_f('heading','Title'),meridian_f('description','Message','textarea'),$link]],
  'livestream'=>['Livestream / Media','video-alt3',array_merge($heading,[$image,meridian_f('video_url','Video URL (supported oEmbed provider)','url'),$link])],
  'rss'=>['External News Feed','rss',array_merge($heading,[meridian_f('feed_url','RSS URL','url'),meridian_f('limit','Number of articles','number',['min'=>1,'max'=>12,'default_value'=>3]),$link])],
  'parish-finder'=>['Parish & School Finder','location',array_merge($heading,[meridian_link_f('parish_link','Find a parish link'),meridian_link_f('school_link','Find a school link'),meridian_link_f('job_link','Find a job link'),meridian_link_f('office_link','Find an office link')])],
 ]);
}
add_filter('block_categories_all',function($categories){$categories[]=['slug'=>'meridian','title'=>'Meridian'];return $categories;});
add_action('init',function(){
 if(!function_exists('acf_register_block_type'))return;
 foreach(meridian_block_definitions() as $slug=>$definition){$metadata=get_theme_file_path('blocks/'.$slug.'/block.json');if(file_exists($metadata))register_block_type($metadata);}
},20);
add_action('acf/init',function(){if(!function_exists('acf_add_local_field_group'))return;foreach(meridian_block_definitions() as $slug=>$definition)meridian_group('block_'.$slug,$definition[0],$definition[2],meridian_loc('block','acf/md-'.$slug));},30);
// Dynamic taxonomy picker follows the selected content type. The integer field fallback is replaced by a list of all allowed categories with scoped labels.
add_filter('acf/load_field/key=field_md_'.substr(md5('block_collection_category_id'),0,20),function($field){$field['type']='select';unset($field['taxonomy'],$field['field_type'],$field['add_term'],$field['save_terms'],$field['load_terms']);$field['choices']=[0=>'All categories'];$field['default_value']=0;if(!is_admin()&&!(defined('REST_REQUEST')&&REST_REQUEST))return $field;foreach(meridian_orderable_types() as $type){$tax=meridian_taxonomy($type);if(!taxonomy_exists($tax))continue;$terms=get_terms(['taxonomy'=>$tax,'hide_empty'=>false,'orderby'=>'meridian_order']);if(is_wp_error($terms))continue;$label=get_post_type_object($type)->labels->name;foreach($terms as $term)$field['choices'][$term->term_id]=$label.' / '.$term->name;}return $field;});
function meridian_block_value($name,$default=''){return meridian_field($name,false,$default);}
function meridian_block_empty($preview,$message){if($preview)echo '<p class="md-placeholder">'.esc_html($message).'</p>';}
function meridian_block_classes($block,$classes=''){$align=$block['align']??'full';if(!in_array($align,['wide','full'],true))$align='full';return 'meridian-block align'.$align.' '.$classes.' '.implode(' ',array_map('sanitize_html_class',preg_split('/\s+/',(string)($block['className']??''))));}
function meridian_block_attrs($block,$classes=''){echo 'class="'.esc_attr(meridian_block_classes($block,$classes)).'"';if(!empty($block['anchor']))echo ' id="'.esc_attr(sanitize_title($block['anchor'])).'"';}
function meridian_block_heading(){meridian_heading(meridian_block_value('heading'),meridian_block_value('eyebrow'),meridian_block_value('description'));}
function meridian_block_card($row){$title=$row['title']??'';$link=$row['link']??[];?><article class="content-card"><div class="photo"><?php meridian_image(meridian_image_id($row['image']??0)?:meridian_image_id(meridian_site('md_default_featured'))); ?></div><div class="card-body"><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($row['description']??''); ?></p><?php meridian_link($link,'text-link'); ?></div></article><?php }
function meridian_block_query($type,$limit,$term=0){if(!in_array($type,meridian_orderable_types(),true))return null;if($term&&!term_exists($term,meridian_taxonomy($type)))return null;return meridian_collection($type,$limit,$term);}
function meridian_safe_rss($url,$limit){
 // Use WordPress safe HTTP requests, including redirect validation, through the SimplePie integration.
 if(!wp_http_validate_url($url))return [];require_once ABSPATH.WPINC.'/feed.php';$feed=fetch_feed($url);if(is_wp_error($feed))return [];return $feed->get_items(0,min(12,max(1,(int)$limit)));
}
