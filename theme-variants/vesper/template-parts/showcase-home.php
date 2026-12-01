<?php if(!defined('ABSPATH'))exit;
$photo='https://cdn.diocesanweb.org/crossroads/celineshow/wp-content/uploads/2025/10/';
$arrow='<span class="v-arrow" aria-hidden="true">↗</span>';
$route=static fn($slug)=>esc_url(meridian_showcase_route($slug));
?>
<div class="vesper-showcase">
<section class="v-hero">
    <div class="v-hero-image"><img src="<?php echo esc_url($photo.'St.Isidore-118-7.jpg'); ?>" alt="" fetchpriority="high"><div class="v-image-caption"><span></span> Faith in every season.</div></div>
    <div class="v-hero-content"><div class="v-kicker"><span></span> A Catholic community · All are welcome</div>
        <h1><span class="v-title-line"><span>Faith for</span></span> <span class="v-title-line"><span>real <em>life.</em></span></span></h1>
        <p>Find your people. Discover your purpose. Encounter Christ in the everyday. There’s a place for you here.</p>
        <div class="v-actions"><a class="v-button v-lime" href="<?php echo $route('worship'); ?>">Come this Sunday <?php echo $arrow; ?></a><a class="v-button v-ghost" href="<?php echo $route('about'); ?>">Get to know us <?php echo $arrow; ?></a></div>
        <div class="v-hero-index"><span>01 / 03</span><span>Worship. Belong. Grow.</span></div>
    </div>
</section>
<div class="v-strip"><div class="wrap v-strip-inner"><span>Sunday changes everything.</span><a href="<?php echo $route('worship'); ?>">Find a Mass <span aria-hidden="true">→</span></a></div></div>
<section class="wrap v-section">
    <div class="v-section-top"><div><div class="v-label"><span></span> Make yourself at home</div><h2>Start where<br>you are.</h2></div><p>Whether you’re here every week or just curious, take the next step at your own pace.</p></div>
    <div class="v-bento">
        <div class="v-bento-photo"><img loading="lazy" src="<?php echo esc_url($photo.'St.Isidore-141-11.jpg'); ?>" alt=""><div class="v-bento-overlay"><span>01 / Worship</span><h3>Room for<br>your soul.</h3><a href="<?php echo $route('worship'); ?>" class="v-circle" aria-label="Explore worship">↗</a></div></div>
        <div class="v-bento-schedule"><div class="v-label"><span></span> This week at church</div><?php meridian_part('schedule',['title'=>'Mass & Confession','link'=>['url'=>meridian_showcase_route('worship'),'title'=>'Full schedule']]); ?></div>
        <a class="v-bento-link v-bento-lime" href="<?php echo $route('ministries'); ?>"><span class="v-label">02 / Community</span><h3>Better<br>together.</h3><span>Find a ministry <?php echo $arrow; ?></span></a>
        <a class="v-bento-link v-bento-light" href="<?php echo $route('calendar'); ?>"><span class="v-label">03 / Get involved</span><h3>Make time<br>for what matters.</h3><span>See what's happening <?php echo $arrow; ?></span></a>
    </div>
</section>
<section class="v-community">
    <div class="wrap v-section"><div class="v-section-top"><div><div class="v-label"><span></span> More than a Sunday</div><h2>Find your people.</h2></div><a class="v-button v-dark-outline" href="<?php echo $route('ministries'); ?>">All ministries <?php echo $arrow; ?></a></div>
        <div class="card-grid"><?php $q=meridian_collection('md_ministry',3);if($q){while($q->have_posts()){$q->the_post();meridian_part('card');}wp_reset_postdata();} ?></div>
    </div>
</section>
<section class="wrap v-section v-story">
    <div class="v-story-photo"><img loading="lazy" src="<?php echo esc_url($photo.'St.Isidore-129-12.jpg'); ?>" alt=""><span class="v-story-tag">A space to breathe.</span></div>
    <div class="v-story-copy"><div class="v-label"><span></span> Our parish</div><h2>Not perfect.<br>Just <em>present.</em></h2><p>We are a community of ordinary people learning to love God and our neighbors a little better each day. You don’t have to have it all figured out to belong.</p><a class="v-button v-solid" href="<?php echo $route('about'); ?>">Our story <?php echo $arrow; ?></a></div>
</section>
<section class="v-news"><div class="wrap v-section"><div class="v-section-top"><div><div class="v-label"><span></span> The latest</div><h2>Life at St. Anselm.</h2></div><a class="v-button v-dark-outline" href="<?php echo $route('news'); ?>">All news <?php echo $arrow; ?></a></div><div class="news-grid"><?php $q=meridian_collection('post',3);if($q){while($q->have_posts()){$q->the_post();meridian_part('card');}wp_reset_postdata();} ?></div>
<div class="v-events"><div><div class="v-label"><span></span> Coming up</div><h3>Save the date.</h3><a class="text-link" href="<?php echo $route('calendar'); ?>">Full calendar →</a></div><div class="v-event-list"><?php foreach([['06','Advent evening prayer','Sunday · 6 PM'],['09','Community food collection','Wednesday · 10 AM'],['12','Advent retreat','Saturday · 9 AM']] as [$day,$name,$time]){ ?><a href="<?php echo $route('calendar'); ?>" class="v-event"><span class="v-date"><small>DEC</small><strong><?php echo esc_html($day); ?></strong></span><span><strong><?php echo esc_html($name); ?></strong><small><?php echo esc_html($time); ?></small></span><?php echo $arrow; ?></a><?php } ?></div></div><p class="v-demo-note" id="showcase-integrations">Fictional showcase. Events, bulletins and livestream integrations are illustrative.</p>
</div></section>
<section class="wrap v-section"><div class="v-final"><div><div class="v-label"><span></span> Your next chapter</div><h2>Come as you are.<br>Leave with <em>hope.</em></h2><p>We’d love to see you.</p><a class="v-button v-lime" href="<?php echo $route('worship'); ?>">Plan your visit <?php echo $arrow; ?></a></div><div class="v-cross" aria-hidden="true"><svg viewBox="0 0 220 220"><circle cx="110" cy="110" r="91" fill="none" stroke="currentColor" stroke-width="1"/><circle cx="110" cy="110" r="74" fill="none" stroke="currentColor" stroke-width="1"/><path d="M110 25v170M50 85h120" stroke="currentColor" stroke-width="9" stroke-linecap="round"/><path d="M110 4v12m0 188v12M4 110h12m188 0h12" stroke="currentColor" stroke-width="2"/></svg></div></div></section>
</div>
