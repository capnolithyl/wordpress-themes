<?php
if(!defined('ABSPATH'))exit;
function meridian_pattern_block($slug,$data=[]){
 $defs=meridian_block_definitions();$fields=$defs[$slug][2]??[];$fields=meridian_acf_keys($fields,'block_'.$slug);$acf=[];
 foreach($fields as $field){$name=$field['name'];if(!array_key_exists($name,$data))continue;$value=$data[$name];if($field['type']==='repeater'&&is_array($value)){$acf[$name]=count($value);$acf['_'.$name]=$field['key'];foreach($value as $i=>$row)foreach($field['sub_fields'] as $sub){$key=$name.'_'.$i.'_'.$sub['name'];if(array_key_exists($sub['name'],$row)){$acf[$key]=$row[$sub['name']];$acf['_'.$key]=$sub['key'];}}}else{$acf[$name]=$value;$acf['_'.$name]=$field['key'];}}
 return serialize_block(['blockName'=>'acf/md-'.$slug,'attrs'=>['name'=>'acf/md-'.$slug,'data'=>$acf,'mode'=>'preview','align'=>'full'],'innerBlocks'=>[],'innerHTML'=>'','innerContent'=>[]]);
}
function meridian_pattern_content($name){
 $b='meridian_pattern_block';
 $archive=static fn($type,$title)=>['url'=>get_post_type_archive_link($type),'title'=>$title];
 $site=meridian_site('md_site_name',get_bloginfo('name'));
 switch($name){
 case 'parish-home': return $b('hero',['eyebrow'=>'Welcome to '.$site,'heading'=>'Rooted in faith. Open to all.','description'=>'A community of faith, hope and love. Come worship, grow and serve with us.','note'=>'All are welcome here','primary_link'=>['url'=>home_url('/mass-times/'),'title'=>'Mass times'],'secondary_link'=>['url'=>home_url('/about/'),'title'=>'Plan your visit']]).$b('quick-links',['items'=>[['title'=>'Mass times','description'=>'Worship with us','icon'=>'clock','link'=>['url'=>home_url('/mass-times/'),'title'=>'Mass times']],['title'=>'Ministries','description'=>'Find your community','icon'=>'people','link'=>$archive('md_ministry','Ministries')],['title'=>'Staff','description'=>'Meet our team','icon'=>'heart','link'=>$archive('md_staff','Staff')]]]).$b('welcome',['eyebrow'=>'Worship with us','heading'=>'Come, as you are.','description'=>'Whether this is your first visit or you have been part of our parish for years, we look forward to welcoming you.']).$b('collection',['eyebrow'=>'Life at '.$site,'heading'=>'Grow in faith. Find your people.','content_type'=>'md_ministry','limit'=>3,'link'=>$archive('md_ministry','Explore ministries')]).$b('collection',['eyebrow'=>'Stay connected','heading'=>'What’s happening','content_type'=>'post','limit'=>3]).$b('calendar',['heading'=>'Upcoming events']).$b('banner',['heading'=>'Faith in action','description'=>'Share your gifts and help support the mission of our community.']);
 case 'diocese-home': return $b('hero',['eyebrow'=>'United in Christ','heading'=>'One Church. Many communities.','description'=>'Serving our communities in faith, formation and charity.','primary_link'=>['url'=>home_url('/about/'),'title'=>'About our diocese']]).$b('parish-finder',['heading'=>'Find your community']).$b('split',['eyebrow'=>'Our mission','heading'=>'Who we are','description'=>'Rooted in Christ, serving our neighbors.']).$b('collection',['heading'=>'Diocesan happenings','content_type'=>'post','limit'=>6,'layout'=>'slider']).$b('banner',['heading'=>'Support our mission']);
 case 'worship': return $b('mass-times',['heading'=>'Mass & Confession']).$b('contact',['heading'=>'Plan your visit']);
 case 'contact': return $b('contact',['heading'=>'Get in touch']).$b('form',['heading'=>'Send a message']);
 case 'ministries': return $b('directory',['heading'=>'Find where you belong','content_type'=>'md_ministry','limit'=>100]);
 case 'staff': return $b('collection',['heading'=>'Meet our team','content_type'=>'md_staff','limit'=>24]);
 case 'calendar': return $b('calendar',['heading'=>'Parish calendar']);
 case 'news': return $b('collection',['heading'=>'Latest news','content_type'=>'post','limit'=>12]);
 case 'media': return $b('livestream',['heading'=>'Watch with us']);
 case 'interior': return $b('split',['heading'=>'Welcome','description'=>'Introduce this ministry or page.']).$b('accordion',['heading'=>'Frequently asked questions']).$b('banner',['heading'=>'Get involved']);
 default:return '';
 }
}
add_action('init',function(){if(!function_exists('acf_register_block_type'))return;register_block_pattern_category('meridian',['label'=>'Meridian page layouts']);foreach(['parish-home'=>'Parish homepage','diocese-home'=>'Diocesan homepage','worship'=>'Mass & Confession','contact'=>'Contact page','ministries'=>'Ministry directory','staff'=>'Staff listing','calendar'=>'Calendar page','news'=>'News page','media'=>'Media center','interior'=>'General interior page'] as $slug=>$title){register_block_pattern('meridian/'.$slug,['title'=>$title,'description'=>'Editable Meridian layout; customize each block.','categories'=>['meridian'],'content'=>meridian_pattern_content($slug)]);}},30);
