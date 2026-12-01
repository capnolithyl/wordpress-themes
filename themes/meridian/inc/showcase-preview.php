<?php
/** Visitor-side previews: no option writes, cookies, or production-facing controls. */
if(!defined('ABSPATH'))exit;
add_action('wp_enqueue_scripts',function(){
    if(!meridian_showcase_active())return;
    wp_enqueue_style('meridian-preview',get_theme_file_uri('assets/css/preview.css'),['meridian-header'],MERIDIAN_VERSION);
    wp_enqueue_script('meridian-preview',get_theme_file_uri('assets/js/preview.js'),[],MERIDIAN_VERSION,true);
},60);
add_action('wp_footer',function(){
    if(!meridian_showcase_active())return;
    $manifest=meridian_design_manifest();
    if(!$manifest)return;
    $slug=get_template();
    $tokens=meridian_theme_tokens();
    $saved=meridian_showcase_design_values($slug,$manifest);
    $config=['slug'=>$slug,'palettes'=>$manifest['palettes'],'fonts'=>$manifest['fonts'],'saved'=>$saved,'tokens'=>$tokens];
    $links=function_exists('mb_gallery_preview_links')?mb_gallery_preview_links():[];
    ?>
    <aside class="md-preview" id="md-preview" aria-label="Showcase design preview" hidden>
        <details class="md-preview-details">
            <summary class="md-preview-toggle"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1.5a2 2 0 0 0 1.5-3.3 1.7 1.7 0 0 1 1.3-2.7H18a3 3 0 0 0 3-3 9 9 0 0 0-9-9Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7" r="1"/><circle cx="15" cy="7" r="1"/><circle cx="18" cy="11" r="1"/></svg><span>Design preview</span></summary>
            <div class="md-preview-panel">
                <div class="md-preview-top"><div><span class="md-preview-kicker">Theme Studio</span><h2>Try a new look.</h2></div><button type="button" data-preview-close aria-label="Close design preview">×</button></div>
                <p class="md-preview-help">Experiment freely. Changes are temporary and never saved to the site.</p>
                <?php if(count($links)>1){ ?>
                <section><h3>Theme</h3><div class="md-preview-themes">
                <?php foreach($links as $link){ ?>
                    <a href="<?php echo esc_url($link['url']); ?>" <?php if($link['slug']===$slug)echo 'aria-current="page"'; ?>><?php echo esc_html($link['name']); ?></a>
                <?php } ?>
                </div></section>
                <?php } ?>
                <section><h3>Color palette</h3><div class="md-preview-palettes">
                <?php foreach($manifest['palettes'] as $key=>$palette){ ?>
                    <button type="button" data-preview-palette="<?php echo esc_attr($key); ?>" aria-pressed="false"><span class="md-preview-swatches" aria-hidden="true"><?php foreach(array_slice($palette,1) as $color){ ?><i style="background:<?php echo esc_attr(sanitize_hex_color($color)); ?>"></i><?php } ?></span><?php echo esc_html($palette[0]); ?></button>
                <?php } ?>
                </div></section>
                <section><h3>Fine-tune colors</h3><div class="md-preview-colors">
                <?php foreach(['primary'=>'Primary','secondary'=>'Secondary','accent'=>'Accent','background'=>'Background','ink'=>'Text'] as $key=>$name){ ?>
                    <label><?php echo esc_html($name); ?><input type="color" data-preview-color="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($tokens[$key]); ?>"></label>
                <?php } ?>
                </div></section>
                <section><h3>Typography</h3>
                <?php foreach(['heading'=>'Headings','body'=>'Body text'] as $key=>$label){ ?>
                    <label class="md-preview-field"><?php echo esc_html($label); ?><select data-preview-font="<?php echo esc_attr($key); ?>"><?php foreach($manifest['fonts'] as $font=>$stack){ ?><option value="<?php echo esc_attr($font); ?>" <?php selected($saved[$key],$font); ?>><?php echo esc_html(explode(',', $stack)[0]); ?></option><?php } ?></select></label>
                <?php } ?>
                    <label class="md-preview-field">Text size <output data-preview-size-label><?php echo esc_html($saved['size']); ?>px</output><input type="range" min="16" max="22" step="1" value="<?php echo esc_attr($saved['size']); ?>" data-preview-size></label>
                </section>
                <p class="md-preview-status" role="status" aria-live="polite"></p>
                <button type="button" class="md-preview-reset" data-preview-reset>Restore saved design</button>
                <?php if(function_exists('mb_gallery_root_url')){ ?><a class="md-preview-gallery" href="<?php echo esc_url(mb_gallery_root_url()); ?>">← Back to theme gallery</a><?php } ?>
            </div>
        </details>
        <script type="application/json" id="md-preview-config"><?php echo wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?></script>
    </aside>
    <?php
},5);
