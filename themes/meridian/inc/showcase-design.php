<?php
/** Native demo-only appearance controls; no premium plugins or theme switching required. */
if(!defined('ABSPATH'))exit;
function meridian_showcase_design_option($slug): string {
    return 'meridian_showcase_design_'.sanitize_key($slug);
}
function meridian_showcase_clean_design($input,array $manifest): array {
    if(!is_array($input))$input=[];
    $palettes=$manifest['palettes']??[];
    $default=$manifest['default_palette']??'heritage';
    $palette=is_string($input['palette']??null)?$input['palette']:'';
    $out=['palette'=>isset($palettes[$palette])?$palette:$default];
    foreach(['primary','secondary','accent','background','ink'] as $key){
        $out[$key]=is_string($input[$key]??null)?(sanitize_hex_color(trim($input[$key]))?:''):'';
    }
    $fonts=$manifest['fonts']??[];
    foreach(['heading'=>'classic','body'=>'humanist'] as $key=>$fallback){
        $value=is_string($input[$key]??null)?$input[$key]:'';
        $out[$key]=isset($fonts[$value])?$value:$fallback;
    }
    $size=$input['size']??18;
    $out['size']=is_numeric($size)?max(16,min(22,(int)$size)):18;
    foreach(['corners'=>['soft','square','round'],'spacing'=>['balanced','compact','airy']] as $key=>$allowed){
        $out[$key]=in_array($input[$key]??null,$allowed,true)?$input[$key]:$allowed[0];
    }
    return $out;
}
function meridian_showcase_design_values($slug,array $manifest): array {
    $saved=get_option(meridian_showcase_design_option($slug),null);
    if(!is_array($saved)){
        // Migrate lazily: the old shared palette only belongs to Meridian.
        $saved=$slug==='meridian'?['palette'=>get_option('meridian_showcase_palette',$manifest['default_palette']??'heritage')]:[];
    }
    return meridian_showcase_clean_design($saved,$manifest);
}
function meridian_showcase_design_themes(): array {
    $out=[];
    foreach(wp_get_themes() as $slug=>$theme){
        if(!preg_match('/^[a-z0-9][a-z0-9-]*$/D',$slug)||$theme->parent())continue;
        $manifest=meridian_design_manifest($theme->get_template_directory());
        if(!$manifest)continue;
        $out[$slug]=['name'=>$theme->get('Name'),'manifest'=>$manifest];
    }
    ksort($out);
    return $out;
}
add_action('admin_menu',function(){
    if(defined('ACF_PRO')&&ACF_PRO)return;
    foreach(meridian_showcase_design_themes() as $slug=>$theme){
        $title=$theme['name'].' Design';
        add_theme_page($title,$title,'manage_options','showcase-design-'.$slug,static function()use($slug,$theme){meridian_showcase_design_page($slug,$theme);});
    }
},25);
add_filter('pre_update_option',function($value,$name,$old){
    if(str_starts_with($name,'meridian_showcase_design_')&&!current_user_can('manage_options')&&!(defined('WP_CLI')&&WP_CLI))return $old;
    return $value;
},10,3);
function meridian_showcase_design_page($slug,array $theme){
    if(!current_user_can('manage_options'))return;
    $manifest=$theme['manifest'];
    $values=meridian_showcase_design_values($slug,$manifest);
    $palette=$manifest['palettes'][$values['palette']];
    $keys=['primary'=>'Primary','secondary'=>'Secondary','accent'=>'Accent','background'=>'Background','ink'=>'Text'];
    $preview=trailingslashit(get_option('siteurl')).$slug.'/';
    ?>
    <div class="wrap">
        <h1><?php echo esc_html($theme['name']); ?> Design</h1>
        <p>Appearance settings for this showcase only. Shared pages, menus, staff, ministries and schedules are managed separately.</p>
        <?php if(isset($_GET['saved'])){ ?><div class="notice notice-success is-dismissible"><p>Design settings saved.</p></div><?php } ?>
        <?php if(!meridian_showcase_active()){ ?><div class="notice notice-info"><p>These settings apply when the shared showcase is enabled. Production ACF settings are unchanged.</p></div><?php } ?>
        <p><a href="<?php echo esc_url($preview); ?>" class="button" target="_blank" rel="noopener">View showcase ↗</a> <a href="<?php echo esc_url(admin_url('themes.php?page=meridian-showcase')); ?>" class="button">Shared demo content</a></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('meridian_showcase_design_'.$slug); ?>
            <input type="hidden" name="action" value="meridian_save_showcase_design">
            <input type="hidden" name="theme" value="<?php echo esc_attr($slug); ?>">
            <h2>Color palette</h2>
            <fieldset style="display:grid;grid-template-columns:repeat(auto-fit,minmax(185px,1fr));gap:12px;max-width:960px">
                <legend class="screen-reader-text">Choose a palette</legend>
                <?php foreach($manifest['palettes'] as $key=>$p){ ?>
                <label style="display:block;padding:15px;border:1px solid #c3c4c7;border-radius:8px;background:#fff;cursor:pointer">
                    <input type="radio" name="design[palette]" value="<?php echo esc_attr($key); ?>" <?php checked($values['palette'],$key); ?>>
                    <strong><?php echo esc_html($p[0]); ?></strong>
                    <span aria-hidden="true" style="display:flex;height:30px;margin-top:12px;border:1px solid #ddd;border-radius:5px;overflow:hidden">
                        <?php foreach(array_slice($p,1) as $color){ ?><span style="flex:1;background:<?php echo esc_attr(sanitize_hex_color($color)); ?>"></span><?php } ?>
                    </span>
                </label>
                <?php } ?>
            </fieldset>
            <h2>Custom color overrides</h2>
            <p>Leave blank to follow the selected palette. Enter a hex color to override it.</p>
            <table class="form-table" role="presentation">
            <?php $i=0;foreach($keys as $key=>$label){$i++; ?>
                <tr><th scope="row"><label for="md-color-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th><td>
                    <input class="regular-text" id="md-color-<?php echo esc_attr($key); ?>" name="design[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($values[$key]); ?>" placeholder="<?php echo esc_attr($palette[$i]); ?>" maxlength="7" pattern="#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?">
                    <span aria-hidden="true" style="display:inline-block;width:28px;height:28px;vertical-align:middle;border:1px solid #c3c4c7;border-radius:4px;background:<?php echo esc_attr($values[$key]?:$palette[$i]); ?>"></span>
                </td></tr>
            <?php } ?>
            </table>
            <h2>Typography and layout</h2>
            <table class="form-table" role="presentation">
            <?php foreach(['heading'=>'Heading font','body'=>'Body font'] as $key=>$label){ ?>
                <tr><th scope="row"><label for="md-design-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th><td><select id="md-design-<?php echo esc_attr($key); ?>" name="design[<?php echo esc_attr($key); ?>]">
                    <?php foreach($manifest['fonts'] as $font=>$stack){ ?><option value="<?php echo esc_attr($font); ?>" <?php selected($values[$key],$font); ?>><?php echo esc_html($stack); ?></option><?php } ?>
                </select></td></tr>
            <?php } ?>
            <tr><th scope="row"><label for="md-design-size">Base font size</label></th><td><input type="number" min="16" max="22" id="md-design-size" name="design[size]" value="<?php echo esc_attr($values['size']); ?>"> px</td></tr>
            <?php foreach(['corners'=>['Corner style',['soft'=>'Theme default','square'=>'Square','round'=>'Rounded']],'spacing'=>['Section spacing',['balanced'=>'Balanced','compact'=>'Compact','airy'=>'Airy']]] as $key=>[$label,$choices]){ ?>
                <tr><th scope="row"><label for="md-design-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th><td><select id="md-design-<?php echo esc_attr($key); ?>" name="design[<?php echo esc_attr($key); ?>]">
                    <?php foreach($choices as $value=>$text){ ?><option value="<?php echo esc_attr($value); ?>" <?php selected($values[$key],$value); ?>><?php echo esc_html($text); ?></option><?php } ?>
                </select></td></tr>
            <?php } ?>
            </table>
            <?php submit_button('Save design'); ?>
            <button type="submit" name="reset" value="1" class="button">Reset this theme to defaults</button>
        </form>
    </div>
    <?php
}
add_action('admin_post_meridian_save_showcase_design',function(){
    if(!current_user_can('manage_options'))wp_die('Not permitted.','',['response'=>403]);
    if(defined('ACF_PRO')&&ACF_PRO)wp_die('Use production Theme Settings when ACF PRO is active.');
    $slug=isset($_POST['theme'])&&is_string($_POST['theme'])?sanitize_key(wp_unslash($_POST['theme'])):'';
    $themes=meridian_showcase_design_themes();
    if(!isset($themes[$slug]))wp_die('Unknown theme.','',['response'=>400]);
    check_admin_referer('meridian_showcase_design_'.$slug);
    $manifest=$themes[$slug]['manifest'];
    // Save explicit defaults on reset so the old Meridian palette cannot reappear.
    $input=empty($_POST['reset'])?wp_unslash($_POST['design']??[]):[];
    update_option(meridian_showcase_design_option($slug),meridian_showcase_clean_design($input,$manifest),false);
    wp_safe_redirect(add_query_arg('saved',1,admin_url('themes.php?page=showcase-design-'.$slug)));
    exit;
});
