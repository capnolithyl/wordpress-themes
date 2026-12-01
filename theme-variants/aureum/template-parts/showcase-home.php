<?php if(!defined('ABSPATH'))exit;
$photo='https://cdn.diocesanweb.org/crossroads/celineshow/wp-content/uploads/2025/10/';
$route=static fn($slug)=>esc_url(meridian_showcase_route($slug));
$rosette=get_theme_file_path('assets/images/rose-window.svg');
$ornament='<span class="au-ornament" aria-hidden="true"><i></i><svg viewBox="0 0 44 26" fill="none" stroke="currentColor"><path d="M22 2v22M12 9h20M2 13l6-4 6 4-6 4zM30 13l6-4 6 4-6 4z"/><circle cx="22" cy="13" r="10" stroke-width=".6"/></svg><i></i></span>';
?>
<div class="aureum-showcase">
<section class="au-hero">
    <div class="au-hero-photo"><img src="<?php echo esc_url($photo.'St.Isidore-118-7.jpg'); ?>" alt="" fetchpriority="high"></div>
    <div class="au-hero-frame" aria-hidden="true"></div>
    <div class="au-hero-copy">
        <div class="au-rose au-hero-rose" aria-hidden="true"><?php readfile($rosette); ?></div>
        <p class="au-kicker">St. Anselm Catholic Church</p>
        <h1>Beauty leads us<br><em>to the Divine.</em></h1>
        <?php echo $ornament; ?>
        <p class="au-hero-description">A place of prayer, sacred tradition and living faith. Enter in peace. Find your home in Christ.</p>
        <div class="au-actions"><a class="au-button au-gold" href="<?php echo $route('worship'); ?>">Mass & Confession <span aria-hidden="true">→</span></a><a class="au-button au-outline" href="<?php echo $route('about'); ?>">Discover our parish</a></div>
    </div>
    <a class="au-scroll" href="#worship" aria-label="Explore parish life"><span>Discover more</span><span aria-hidden="true">↓</span></a>
</section>
<div class="au-quick"><div class="wrap au-quick-grid">
<?php foreach([['cross','Worship','Mass & Confession','worship'],['book','Sacraments','The life of grace','sacraments'],['people','Parish life','Serve & belong','ministries'],['calendar','Calendar','Gather in faith','calendar']] as [$icon,$title,$subtitle,$slug]){ ?>
<a href="<?php echo $route($slug); ?>"><?php echo meridian_icon($icon); ?><span><strong><?php echo esc_html($title); ?></strong><small><?php echo esc_html($subtitle); ?></small></span><span class="au-arrow" aria-hidden="true">↗</span></a>
<?php } ?>
</div></div>
<section class="wrap au-section au-welcome" id="worship">
    <div class="au-welcome-photo">
        <div class="au-arch-frame"><img src="<?php echo esc_url($photo.'St.Isidore-141-11.jpg'); ?>" alt="" loading="lazy"></div>
        <div class="au-arch-seal" aria-hidden="true"><?php readfile($rosette); ?></div>
        <p class="au-image-label">A sanctuary for prayer and reflection</p>
    </div>
    <div class="au-welcome-copy"><p class="au-kicker">Welcome to our parish</p><h2>Faith handed down.<br>Faith <em>lived today.</em></h2><div class="au-small-rule"></div>
        <p class="au-drop">In the quiet of prayer, the beauty of the liturgy and the fellowship of our parish, we discover the presence of Christ. We invite you to share in the life of the Church, wherever your journey has brought you.</p>
        <p>Come and discover a community rooted in the Gospel, strengthened by the sacraments and called to love our neighbors.</p>
        <a class="au-text" href="<?php echo $route('about'); ?>">The story of our parish <span aria-hidden="true">→</span></a>
    </div>
</section>
<section class="au-worship">
<div class="au-worship-pattern" aria-hidden="true"><?php readfile($rosette); ?></div>
<div class="wrap au-section au-worship-grid">
    <div class="au-worship-copy"><p class="au-kicker">The heart of parish life</p><h2>Gathered<br>at the altar.</h2><?php echo $ornament; ?><p>Join us in the celebration of the Holy Eucharist, the source and summit of the Christian life.</p><a class="au-button au-outline" href="<?php echo $route('worship'); ?>">Plan your visit <span aria-hidden="true">→</span></a></div>
    <div class="au-schedule"><?php meridian_part('schedule',['link'=>['url'=>meridian_showcase_route('worship'),'title'=>'Full worship schedule']]); ?></div>
</div></section>
<section class="wrap au-section">
    <div class="au-heading"><p class="au-kicker">A living community</p><h2>Many gifts. One body.</h2><?php echo $ornament; ?><p>Discover the many ways to grow in faith and serve one another.</p></div>
    <div class="card-grid au-ministries"><?php $q=meridian_collection('md_ministry',3);if($q){while($q->have_posts()){$q->the_post();meridian_part('card');}wp_reset_postdata();} ?></div>
    <div class="au-centered"><a class="au-button au-solid" href="<?php echo $route('ministries'); ?>">Explore all ministries <span aria-hidden="true">→</span></a></div>
</section>
<section class="au-reflection">
    <img src="<?php echo esc_url($photo.'St.Isidore-129-12.jpg'); ?>" loading="lazy" alt="">
    <div class="au-reflection-copy"><p class="au-kicker">A moment of reflection</p><?php echo $ornament; ?><blockquote>“Be still, and know that I am God.”</blockquote><p>Psalm 46:10</p></div>
</section>
<section class="wrap au-section au-updates">
    <div class="au-heading"><p class="au-kicker">From our parish</p><h2>The life of the Church.</h2><?php echo $ornament; ?><p>Stories, invitations and moments of fellowship.</p></div>
    <div class="news-grid"><?php $q=meridian_collection('post',3);if($q){while($q->have_posts()){$q->the_post();meridian_part('card');}wp_reset_postdata();} ?></div>
    <div class="au-centered"><a class="au-text" href="<?php echo $route('news'); ?>">All parish news →</a></div>
    <div class="au-events"><div><p class="au-kicker">Parish calendar</p><h3>Dates to remember.</h3><a class="au-text" href="<?php echo $route('calendar'); ?>">View calendar →</a></div><div>
    <?php foreach([['06','Advent evening prayer','Sunday · 6 PM'],['09','Community food collection','Wednesday · 10 AM'],['12','Advent retreat','Saturday · 9 AM']] as [$day,$title,$time]){ ?><a class="au-event" href="<?php echo $route('calendar'); ?>"><span class="au-date"><small>Dec</small><strong><?php echo esc_html($day); ?></strong></span><span><strong><?php echo esc_html($title); ?></strong><small><?php echo esc_html($time); ?></small></span><span aria-hidden="true">→</span></a><?php } ?>
    </div></div>
    <p class="au-demo-note" id="showcase-integrations">Fictional showcase. Calendar, bulletin and livestream integrations are illustrative.</p>
</section>
<section class="au-invitation">
    <div class="au-invitation-rose" aria-hidden="true"><?php readfile($rosette); ?></div>
    <div class="wrap au-heading au-section"><p class="au-kicker">The doors are open</p><h2>Come in peace.<br><em>Belong in faith.</em></h2><?php echo $ornament; ?><p>We look forward to welcoming you into our parish family.</p><a class="au-button au-gold" href="<?php echo $route('worship'); ?>">Join us at Mass <span aria-hidden="true">→</span></a></div>
</section>
</div>
