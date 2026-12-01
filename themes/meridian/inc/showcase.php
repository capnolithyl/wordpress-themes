<?php
/**
 * Opt-in, fictional demonstration content. Never enabled automatically.
 * Production settings and ACF blocks remain independent of this module.
 */
if (!defined('ABSPATH')) exit;
function meridian_showcase_active(): bool {
    return (bool) get_option('meridian_showcase_enabled') && !(defined('ACF_PRO') && ACF_PRO);
}

function meridian_showcase_is_home(): bool {
    return meridian_showcase_active() && is_front_page() && is_page() &&
        get_post_meta(get_queried_object_id(),'_meridian_showcase',true) &&
        get_post_field('post_name',get_queried_object_id())==='meridian-demo-home';
}
function meridian_showcase_route($slug){
    if($slug==='ministries') return get_post_type_archive_link('md_ministry');
    if($slug==='staff') return get_post_type_archive_link('md_staff');
    $slug=['worship'=>'mass-times','give'=>'giving'][$slug]??$slug;
    $page=get_page_by_path('meridian-demo-'.$slug);
    if($page && get_post_meta($page->ID,'_meridian_showcase',true)) return get_permalink($page);
    if(in_array($slug,['bulletins','livestream'],true))return home_url('/').'#showcase-integrations';
    return meridian_showcase_page_url('about');
}
add_action('wp_enqueue_scripts',function(){
    if(meridian_showcase_active()) wp_enqueue_style('meridian-showcase',get_theme_file_uri('assets/css/showcase.css'),['meridian-responsive'],MERIDIAN_VERSION);
},30);
add_filter('meridian/card_placeholder_url',function($url,$id){
    if(!meridian_showcase_active()||!get_post_meta($id,'_meridian_showcase',true))return $url;
    if(get_post_type($id)==='md_staff')return get_theme_file_uri('assets/images/showcase-person.svg');
    $images=['St.Isidore-141-11.jpg','St.Isidore-158-7.jpg','St.Isidore-126-10.jpg','St.Isidore-129-12.jpg'];
    $slug=get_post_field('post_name',$id);
    $index=['meridian-demo-advent'=>0,'meridian-demo-volunteers'=>1,'meridian-demo-welcome'=>2,'meridian-demo-faith-formation'=>0,'meridian-demo-outreach'=>1,'meridian-demo-music'=>2,'meridian-demo-youth'=>3][$slug]??0;
    return 'https://cdn.diocesanweb.org/crossroads/celineshow/wp-content/uploads/2025/10/'.$images[$index];
},10,2);

function meridian_showcase_page_url($slug) {
    $page = get_page_by_path('meridian-demo-'.$slug);
    return $page && get_post_meta($page->ID,'_meridian_showcase',true) ? get_permalink($page) : home_url('/');
}
add_filter('meridian/option_fallback', function($default,$scope,$name) {
    if (!meridian_showcase_active()) return $default;
    if ($scope === 'meridian_design' && $name === 'md_design_palette') return get_option('meridian_showcase_palette','heritage');
    if ($scope !== 'meridian_site') return $default;
    $data = [
        'md_site_name'=>'St. Anselm','md_site_subtitle'=>'Catholic Church',
        'md_welcome'=>'Welcome to our parish family · Fictional showcase',
        'md_footer_text'=>'A fictional Catholic parish created to demonstrate the Meridian theme. All people, schedules and details are illustrative.',
        'md_address'=>"100 Example Lane\nSample City, MI",'md_phone'=>'(989) 555-0100',
        'md_email'=>'office@example.invalid','md_office_hours'=>"Monday–Thursday\n9:00 am–4:00 pm",
        'md_schedule'=>[
            ['heading'=>'Weekend Mass','day'=>'Saturday','time'=>'4:00 PM'],
            ['heading'=>'Weekend Mass','day'=>'Sunday','time'=>'8:30 & 11:00 AM'],
            ['heading'=>'Daily Mass','day'=>'Monday – Friday','time'=>'8:30 AM'],
            ['heading'=>'Confession','day'=>'Saturday','time'=>'3:00 – 3:45 PM'],
        ],
        'md_give'=>['url'=>meridian_showcase_page_url('giving'),'title'=>'Give'],
    ];
    return $data[$name] ?? $default;
},10,3);
add_filter('meridian/field_fallback', function($default,$name,$id) {
    if (!meridian_showcase_active()) return $default;
    $id = $id ?: get_the_ID();
    if (!is_numeric($id) || !get_post_meta($id,'_meridian_showcase',true)) return $default;
    if (!in_array($name,['md_hide_header','md_role','md_header_subtitle'],true)) return $default;
    $value = get_post_meta($id,'_meridian_demo_'.$name,true);
    return $value === '' ? $default : $value;
},10,3);
add_action('admin_menu',function(){
    add_theme_page('Meridian Showcase','Meridian Showcase','manage_options','meridian-showcase','meridian_showcase_admin');
});
function meridian_showcase_admin(){
    if (!current_user_can('manage_options')) return;
    ?>
    <div class="wrap"><h1>Meridian Showcase</h1>
    <p>Optional fictional parish data for a development site without ACF PRO. Existing content is never overwritten. While showcase mode is active, the imported demo homepage uses the Astro-inspired presentation template rather than the saved page body. The regular Meridian Starter and production ACF fields are unchanged.</p>
    <?php if (isset($_GET['ready'])) { ?><div class="notice notice-success"><p>Showcase content is ready. <a href="<?php echo esc_url(home_url('/')); ?>">View site</a>.</p></div><?php } ?>
    <?php if (defined('ACF_PRO') && ACF_PRO) { ?><p>ACF PRO is active. Use the regular Meridian Starter instead; showcase fallback settings are disabled.</p></div><?php return; } ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('meridian_showcase'); ?>
    <input type="hidden" name="action" value="meridian_showcase">
    <p><label for="md-demo-palette">Demo palette</label> <select id="md-demo-palette" name="palette"><?php foreach(meridian_palettes() as $key=>$p){ ?><option value="<?php echo esc_attr($key); ?>" <?php selected(get_option('meridian_showcase_palette','heritage'),$key); ?>><?php echo esc_html($p[0]); ?></option><?php } ?></select></p>
    <p><label><input type="checkbox" name="set_home" value="1" checked> Set the demo homepage and news page as the front page and posts page.</label></p>
    <p><label><input type="checkbox" name="set_menu" value="1" checked> Assign the demo navigation to the primary and footer menus.</label></p>
    <?php submit_button('Install / update showcase settings'); ?>
    </form>
    <p>Re-running imports only missing demo entries; it preserves edits. Demo posts/pages are marked internally and have meridian-demo- slugs. Uncheck the options above to preserve existing homepage or menu assignments.</p>
    <?php if(get_option('meridian_showcase_enabled')) { ?><hr><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><?php wp_nonce_field('meridian_showcase'); ?><input type="hidden" name="action" value="meridian_showcase_disable"><?php submit_button('Disable fictional fallback settings','secondary'); ?></form><p>This disables the fictional identity and schedules; imported content and menu assignments remain for manual editing or removal.</p><?php } ?>
    </div>
    <?php
}
add_action('admin_post_meridian_showcase_disable',function(){
    if (!current_user_can('manage_options')) wp_die('Not permitted.');
    check_admin_referer('meridian_showcase');
    delete_option('meridian_showcase_enabled');
    wp_safe_redirect(admin_url('themes.php?page=meridian-showcase')); exit;
});
function meridian_showcase_insert($type,$slug,$title,$content,$excerpt='',$role='',$order=0){
    $slug='meridian-demo-'.$slug;
    $existing=get_page_by_path($slug,OBJECT,$type);
    if($existing){
        if(!get_post_meta($existing->ID,'_meridian_showcase',true)) wp_die('A non-demo item already uses a reserved showcase slug. No existing content was overwritten.');
        return $existing->ID;
    }
    $id=wp_insert_post(['post_type'=>$type,'post_name'=>$slug,'post_title'=>$title,'post_content'=>$content,'post_excerpt'=>$excerpt,'post_status'=>'publish','menu_order'=>$order,'meta_input'=>['_meridian_showcase'=>1,'_meridian_demo_md_role'=>$role]],true);
    if(is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
    return $id;
}
function meridian_showcase_html($html){return '<!-- wp:html -->'.$html.'<!-- /wp:html -->';}
function meridian_showcase_section($title,$content){
    return '<!-- wp:heading --><h2 class="wp-block-heading">'.esc_html($title).'</h2><!-- /wp:heading -->'.'<!-- wp:paragraph --><p>'.esc_html($content).'</p><!-- /wp:paragraph -->';
}
function meridian_showcase_term($type,$name,$id){
    $tax=meridian_taxonomy($type);
    $term=term_exists($name,$tax);
    if(!$term) $term=wp_insert_term($name,$tax);
    if(!is_wp_error($term) && !has_term('', $tax, $id)) wp_set_object_terms($id,[(int)(is_array($term)?$term['term_id']:$term)],$tax);
}
add_shortcode('meridian_showcase',function($atts){
    if (!meridian_showcase_active()) return '';
    $kind=$atts['kind']??'';
    ob_start();
    if($kind==='schedule'){
        meridian_part('schedule');
    } elseif(in_array($kind,['md_ministry','md_staff','post'],true)){
        $query=meridian_collection($kind,3);
        echo '<section class="section meridian-block alignfull"><div class="wrap">';
        $heading=['md_ministry'=>'Find your place in our parish','md_staff'=>'Meet our parish team','post'=>'Latest parish news'][$kind];
        meridian_heading($heading,'Life at St. Anselm');
        echo '<div class="card-grid">';
        if($query)while($query->have_posts()){ $query->the_post();meridian_part('card'); }
        echo '</div>';
        $url=$kind==='post'?meridian_showcase_page_url('news'):get_post_type_archive_link($kind);
        meridian_link(['url'=>$url,'title'=>'View all'],'button outline');
        echo '</div></section>';wp_reset_postdata();
    }
    return ob_get_clean();
});
function meridian_showcase_shortcode($kind){
    return '<!-- wp:shortcode -->[meridian_showcase kind="'.esc_attr($kind).'"]<!-- /wp:shortcode -->';
}
function meridian_showcase_home(){
    $image=esc_url(get_template_directory_uri().'/assets/images/sanctuary.svg');
    $mass=esc_url(meridian_showcase_page_url('mass-times'));$about=esc_url(meridian_showcase_page_url('about'));
    $hero='<section class="hero meridian-block alignfull"><div class="hero-content"><div class="hero-copy"><div class="eyebrow">Welcome to St. Anselm</div><h1>Rooted in faith.<br>Open to all.</h1><p>A place to worship, grow and belong. Wherever you are on your journey, there is a place for you here.</p><div class="hero-actions"><a class="button" href="'.$mass.'">Mass times</a><a class="button outline" href="'.$about.'">Plan your visit</a></div><div class="hero-note">All are welcome here · Demonstration parish</div></div></div><div class="hero-photo photo"><img src="'.$image.'" alt="" width="900" height="760"></div></section>';
    $quick='<section class="quick-section meridian-block alignfull"><div class="wrap quick-grid">';
    foreach([['Mass times','Worship with us','clock',$mass],['Ministries','Find your community','people',get_post_type_archive_link('md_ministry')],['Our staff','Meet the team','heart',get_post_type_archive_link('md_staff')],['Calendar','See what is coming up','calendar',meridian_showcase_page_url('calendar')]] as [$title,$desc,$icon,$url]){
        $quick.='<a class="quick-card" href="'.esc_url($url).'"><span class="quick-icon">'.meridian_icon($icon).'</span><span><strong>'.esc_html($title).'</strong><small>'.esc_html($desc).'</small></span></a>';
    }
    $quick.='</div></section>';
    $welcome='<section class="section meridian-block alignfull"><div class="wrap welcome-grid"><div><div class="eyebrow">Come as you are</div><h2>Faith, fellowship and a place to call home.</h2><p>From quiet prayer to joyful celebrations, our parish is a community of people learning to live the Gospel together. We look forward to meeting you.</p><a class="text-link" href="'.$about.'">Discover our parish</a></div><div class="welcome-photo photo"><img src="'.$image.'" alt="" loading="lazy" width="900" height="760"></div></div></section>';
    $banner='<section class="feature meridian-block alignfull"><div class="wrap"><div class="eyebrow">Faith in action</div><h2>There is a place for your gifts here.</h2><p>Discover ways to serve our neighbors and support the mission of our parish.</p><a class="button light" href="'.esc_url(get_post_type_archive_link('md_ministry')).'">Explore ministries</a></div></section>';
    return meridian_showcase_html($hero).meridian_showcase_html($quick).meridian_showcase_html($welcome).meridian_showcase_shortcode('schedule').meridian_showcase_shortcode('md_ministry').meridian_showcase_shortcode('post').meridian_showcase_html($banner);
}
add_action('admin_post_meridian_showcase',function(){
    if(!current_user_can('manage_options')) wp_die('Not permitted.');
    check_admin_referer('meridian_showcase');
    if(defined('ACF_PRO') && ACF_PRO) wp_die('Use Meridian Starter with ACF PRO.');
    $palette=sanitize_key(wp_unslash($_POST['palette']??'heritage'));
    update_option('meridian_showcase_palette',isset(meridian_palettes()[$palette])?$palette:'heritage',false);
    $pages=[
        'about'=>['About our parish','A community of faith','St. Anselm is a fictional parish for demonstrating the Meridian theme. Explore a welcoming community of prayer, service and fellowship.'],
        'mass-times'=>['Mass Times','Worship with us','All schedules shown here are illustrative, not real service times.'],
        'contact'=>['Contact','Get in touch','This is a demonstration website. No real messages are collected.'],
        'calendar'=>['Calendar','Life at our parish','Example events: Advent prayer evening, community breakfast and choir rehearsal. The production site will use its calendar plugin.'],
        'giving'=>['Giving','Support the mission','This page demonstrates giving content only. No donations are accepted.'],
        'news'=>['News','Parish news','Sample announcements from our fictional community.'],
        'sacraments'=>['Sacraments','Journey in faith','Discover Baptism, Eucharist, Confirmation, Reconciliation and the sacramental life of the Church. Demonstration content only.'],
        'bulletins'=>['Bulletins','Weekly bulletins','Bulletin archive placeholder. The production site will use the existing bulletin plugin.'],
        'livestream'=>['Livestream','Worship with us online','Livestream placeholder. No real broadcast is available on this fictional showcase.'],
    ];
    $ids=[];
    foreach($pages as $slug=>[$title,$heading,$copy]){
        $content=meridian_showcase_section($heading,$copy);
        if($slug==='mass-times')$content.=meridian_showcase_shortcode('schedule');
        if($slug==='contact')$content.=meridian_showcase_html('<div class="plain-card"><h3>Parish office</h3><p>100 Example Lane · Sample City, MI</p><p>(989) 555-0100</p><p>office@example.invalid</p><p>Contact form placeholder · No submission functionality</p></div>');
        $ids[$slug]=meridian_showcase_insert('page',$slug,$title,$content);
    }
    foreach([
        ['faith-formation','Faith Formation','Discover the richness of our Catholic faith through learning, prayer and fellowship.','Formation'],
        ['outreach','Community Outreach','Serve our neighbors through practical acts of charity and care.','Service'],
        ['music','Music Ministry','Share your musical gifts and help lead our community in worship.','Liturgy'],
        ['youth','Youth Ministry','A welcoming space for young people to grow in faith and friendship.','Formation'],
    ] as $i=>[$slug,$title,$copy,$category]){
        $id=meridian_showcase_insert('md_ministry',$slug,$title,meridian_showcase_section($title,$copy),$copy,'',$i+1);
        meridian_showcase_term('md_ministry',$category,$id);
    }
    foreach([
        ['pastor','Fr. Thomas Bennett','Pastor','Guides our fictional parish in worship, prayer and pastoral care.','Clergy'],
        ['office-manager','Anna Keller','Parish Administrator','Supports the parish office and helps coordinate parish life.','Administration'],
        ['formation-director','Daniel Hart','Director of Faith Formation','Helps families and individuals grow in their understanding of the faith.','Ministry'],
    ] as $i=>[$slug,$title,$role,$copy,$category]){
        $id=meridian_showcase_insert('md_staff',$slug,$title,meridian_showcase_section($role,$copy),$copy,$role,$i+1);
        meridian_showcase_term('md_staff',$category,$id);
    }
    foreach([
        ['advent','A season of hope','Join our community in preparing for Christmas with prayer and reflection.'],
        ['volunteers','Serving our neighbors','Discover ways to help our parish care for those in need.'],
        ['welcome','Welcome to St. Anselm','Explore the many ways to get involved in parish life.'],
    ] as [$slug,$title,$copy]) meridian_showcase_insert('post',$slug,$title,meridian_showcase_section($title,$copy),$copy);
    $ids['home']=meridian_showcase_insert('page','home','Welcome to St. Anselm',meridian_showcase_home());
    update_post_meta($ids['home'],'_meridian_demo_md_hide_header',1);
    if(!empty($_POST['set_home'])){
        update_option('show_on_front','page');update_option('page_on_front',$ids['home']);update_option('page_for_posts',$ids['news']);
    }
    if(!empty($_POST['set_menu'])){
        $menu=wp_get_nav_menu_object('Meridian Showcase');
        $mid=$menu?$menu->term_id:wp_create_nav_menu('Meridian Showcase');
        if(is_wp_error($mid))wp_die(esc_html($mid->get_error_message()));
        if(!wp_get_nav_menu_items($mid)){
            foreach(['home','about','mass-times','calendar','news','contact'] as $slug) {
                wp_update_nav_menu_item($mid,0,['menu-item-object-id'=>$ids[$slug],'menu-item-object'=>'page','menu-item-type'=>'post_type','menu-item-title'=>$slug==='home'?'Home':'','menu-item-status'=>'publish']);
            }
            foreach(['md_ministry','md_staff'] as $type)wp_update_nav_menu_item($mid,0,['menu-item-title'=>get_post_type_object($type)->labels->name,'menu-item-url'=>get_post_type_archive_link($type),'menu-item-type'=>'custom','menu-item-status'=>'publish']);
        }
        $locations=get_theme_mod('nav_menu_locations',[]);$locations['primary']=$mid;$locations['footer']=$mid;set_theme_mod('nav_menu_locations',$locations);
    }
    update_option('meridian_showcase_enabled',1,false);
    flush_rewrite_rules(false);
    wp_safe_redirect(add_query_arg('ready',1,admin_url('themes.php?page=meridian-showcase')));exit;
});
