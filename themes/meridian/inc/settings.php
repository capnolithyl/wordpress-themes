<?php
if (!defined('ABSPATH')) exit;
function meridian_design_manifest($directory=null): array {
    static $cache=[];
    $directory=$directory??get_template_directory();
    if(isset($cache[$directory]))return $cache[$directory];
    $path=$directory.'/design.json';
    $data=is_readable($path)?json_decode(file_get_contents($path),true):null;
    if(!is_array($data)||empty($data['palettes'])||empty($data['fonts'])||!isset($data['palettes'][$data['default_palette']??'']))return [];
    return $cache[$directory]=$data;
}
function meridian_palettes(): array {
    return meridian_design_manifest()['palettes']??['heritage'=>['Heritage Green','#243f38','#e9eee8','#a47735','#faf8f3','#26352f']];
}
function meridian_default_palette(): string {return meridian_design_manifest()['default_palette']??'heritage';}
function meridian_fonts(): array {
    return meridian_design_manifest()['fonts']??['classic'=>"Georgia, serif",'humanist'=>"system-ui, sans-serif"];
}
add_action('acf/init', function () {
    if (!function_exists('acf_add_options_page')) return;
    acf_add_options_page(['page_title'=>'Site Information','menu_title'=>'Site Information','menu_slug'=>'meridian-site','capability'=>'edit_pages','post_id'=>'meridian_site','autoload'=>true,'redirect'=>false,'icon_url'=>'dashicons-admin-site-alt3']);
    acf_add_options_page(['page_title'=>'Theme Settings','menu_title'=>'Theme Settings','menu_slug'=>'meridian-theme','capability'=>'manage_options','post_id'=>'meridian_design','autoload'=>true,'redirect'=>false,'icon_url'=>'dashicons-admin-appearance']);
    acf_add_options_page(['page_title'=>'Dev Settings','menu_title'=>'Dev Settings','menu_slug'=>'meridian-dev','capability'=>'manage_options','post_id'=>'meridian_dev','autoload'=>true,'redirect'=>false,'icon_url'=>'dashicons-admin-tools']);
    foreach (meridian_orderable_types() as $type) {
        $obj=get_post_type_object($type); if (!$obj) continue;
        acf_add_options_sub_page(['page_title'=>$obj->labels->name.' Settings','menu_title'=>'Settings','menu_slug'=>'meridian-settings-'.$type,'parent_slug'=>$type==='post'?'edit.php':'edit.php?post_type='.$type,'capability'=>'edit_pages','post_id'=>'meridian_type_'.$type]);
    }
}, 10);
function meridian_protected_scope($post_id): bool { return in_array((string)$post_id,['meridian_design','meridian_dev'],true); }
// Explicit server-side enforcement, including crafted ACF updates and alternate admin entry points.
add_filter('acf/pre_update_value', function($check,$value,$post_id,$field){
    if ((meridian_protected_scope($post_id) || str_starts_with($field['name']??'','md_design_') || str_starts_with($field['name']??'','md_dev_')) && !meridian_can_design() && !(defined('WP_CLI')&&WP_CLI)) return false;
    return $check;
}, 10, 4);
add_filter('acf/validate_value', function($valid,$value,$field){
    if ((str_starts_with($field['name']??'','md_design_') || str_starts_with($field['name']??'','md_dev_')) && !meridian_can_design()) return __('Only administrators may change this setting.','meridian');
    return $valid;
},10,3);
add_filter('acf/settings/show_admin', function($show){ return $show && meridian_can_design(); });
function meridian_design($key,$default=''){
    if(meridian_showcase_active()){
        $values=meridian_showcase_design_values(get_template(),meridian_design_manifest());
        return $values[$key]??$default;
    }
    return meridian_option('meridian_design','md_design_'.$key,$default);
}
function meridian_dev($key,$default=''){return meridian_option('meridian_dev','md_dev_'.$key,$default);}
function meridian_contrast_text($hex) {
    $v = array_map(static function($c){$c=hexdec($c)/255;return $c<=0.04045?$c/12.92:pow(($c+0.055)/1.055,2.4);},str_split(substr($hex,1),2));
    $l=$v[0]*.2126+$v[1]*.7152+$v[2]*.0722;
    return (($l+.05)/.05) > (1.05/($l+.05)) ? '#111111' : '#ffffff';
}
function meridian_theme_tokens(): array {
    $palettes=meridian_palettes(); $preset=meridian_design('palette',meridian_default_palette()); $p=$palettes[$preset]??$palettes[meridian_default_palette()];
    $out=[]; foreach (['primary','secondary','accent','background','ink'] as $i=>$name) {
        $custom=meridian_design($name,''); $out[$name]=sanitize_hex_color($custom) ?: $p[$i+1];
        if (strlen($out[$name])===4) $out[$name]='#'.$out[$name][1].$out[$name][1].$out[$name][2].$out[$name][2].$out[$name][3].$out[$name][3];
    }
    foreach (['primary','secondary','accent'] as $name) $out['on-'.$name]=meridian_contrast_text($out[$name]);
    $out['surface']='#ffffff';
    $fonts=meridian_fonts(); $out['heading']=$fonts[meridian_design('heading','classic')]??$fonts['classic'];$out['body']=$fonts[meridian_design('body','humanist')]??$fonts['humanist'];
    $out['text-size']=max(16,min(22,(int)meridian_design('size',18))).'px';
    $out['radius']=['square'=>'0px','soft'=>'6px','round'=>'18px'][meridian_design('corners','soft')]??'6px';
    $out['space']=['compact'=>'52px','balanced'=>'80px','airy'=>'112px'][meridian_design('spacing','balanced')]??'80px';
    return apply_filters('meridian/theme_tokens',$out);
}
function meridian_token_css(){ $css=''; foreach(meridian_theme_tokens() as $key=>$value) $css.='--'.sanitize_key($key).':'.$value.';'; return ':root,.editor-styles-wrapper{'.$css.'}'; }
// Remove local color and typography controls from the editor for client roles.
add_filter('wp_theme_json_data_theme',function($data){
 if (meridian_can_design()) return $data;
 return $data->update_with(['version'=>3,'settings'=>['color'=>['custom'=>false,'customGradient'=>false,'defaultPalette'=>false,'defaultGradients'=>false,'palette'=>[],'gradients'=>[],'background'=>false,'text'=>false,'link'=>false,'duotone'=>[],'customDuotone'=>false,'defaultDuotone'=>false],'typography'=>['customFontSize'=>false,'defaultFontSizes'=>false,'fontSizes'=>[],'fontFamilies'=>[],'lineHeight'=>false,'fontStyle'=>false,'fontWeight'=>false,'letterSpacing'=>false,'textDecoration'=>false,'textTransform'=>false]]]);
});

add_filter('pre_update_option',function($value,$name,$old){if(preg_match('/^_?meridian_(?:design|dev)_/',$name)&&!meridian_can_design()&&!(defined('WP_CLI')&&WP_CLI))return $old;return $value;},10,3);
add_filter('map_meta_cap',function($caps,$cap,$user_id){if($cap==='unfiltered_html'&&!user_can($user_id,'manage_options'))return ['do_not_allow'];return $caps;},10,3);
