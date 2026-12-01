<?php
get_header();
$type=meridian_query_type($GLOBALS['wp_query'])?:'post';
$terms=meridian_terms($type);
$layout=meridian_type_setting($type,'md_archive_layout','grid');
$custom=in_array($type,array_keys(meridian_types()),true);
$archive_url=$custom?get_post_type_archive_link($type):(get_option('page_for_posts')?get_permalink(get_option('page_for_posts')):home_url('/'));
$term_archive=is_category()||is_tax();
$active=$term_archive?(int)get_queried_object_id():meridian_archive_filter_id($type,get_query_var('md_category'));
$enhance=$custom && is_post_type_archive($type);
?>
<main id="main" class="content"<?php if($enhance)echo ' data-md-archive="'.esc_attr($type).'"'; ?>>
<?php meridian_part('page-header'); ?>
<section class="wrap archive-main">
    <?php if($term_archive&&term_description()){ ?><div class="archive-description"><?php echo wp_kses_post(term_description()); ?></div><?php } ?>
    <?php if(meridian_type_setting($type,'md_archive_terms',1)&&!is_wp_error($terms)&&$terms){ ?>
    <nav class="term-filters" aria-label="<?php esc_attr_e('Filter by category','meridian'); ?>" data-md-filters>
        <a href="<?php echo esc_url($archive_url); ?>"<?php if(!$active)echo ' aria-current="page"'; ?>><?php esc_html_e('All','meridian'); ?></a>
        <?php foreach($terms as $term){
            $url=$custom?add_query_arg('md_category',$term->term_id,$archive_url):get_term_link($term);
            if(is_wp_error($url))continue;
            ?>
            <a href="<?php echo esc_url($url); ?>"<?php if($active===(int)$term->term_id)echo ' aria-current="page"'; ?>><?php echo esc_html($term->name); ?></a>
        <?php } ?>
    </nav>
    <?php } ?>
    <div data-md-results>
        <p class="archive-count" role="status" aria-live="polite" aria-atomic="true"><?php
            $count=(int)$GLOBALS['wp_query']->found_posts;
            printf(esc_html(_n('%s listing','%s listings',$count,'meridian')),esc_html(number_format_i18n($count)));
        ?></p>
        <?php if(have_posts()){ ?>
        <div class="card-grid <?php echo $layout==='list'?'list':''; ?>">
        <?php while(have_posts()){the_post();meridian_part('card',['heading'=>'h2']);} ?>
        </div>
        <?php the_posts_pagination(['mid_size'=>2,'prev_text'=>__('Previous','meridian'),'next_text'=>__('Next','meridian')]); ?>
        <?php }else{ ?><p><?php esc_html_e('No items found. Try another category.','meridian'); ?></p><?php } ?>
    </div>
</section>
</main>
<?php get_footer(); ?>
