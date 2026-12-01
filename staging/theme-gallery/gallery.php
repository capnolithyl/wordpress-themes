<?php if(!defined('ABSPATH'))exit; ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,follow"><title>Theme Studio | Marcus Borger</title>
<style><?php readfile(__DIR__.'/gallery.css'); ?></style></head>
<body id="theme-gallery">
<a class="skip" href="#main">Skip to themes</a>
<header class="top"><div class="wrap top-inner"><a class="studio" href="<?php echo esc_url(mb_gallery_root_url()); ?>"><span class="mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M3 5h26v22H3zM3 11h26M11 11v16" stroke="currentColor" stroke-width="1.4"/><path d="m15 17 3 3-3 3m5 0h5" stroke="currentColor" stroke-width="1.4"/></svg></span><span>Theme Studio<small>by Marcus Borger</small></span></a><a class="portfolio" href="https://marcusborger.com/">Portfolio <span aria-hidden="true">↗</span></a></div></header>
<main id="main" class="wrap">
<section class="intro"><div class="eyebrow"><span></span> Design & development lab</div><h1>Thoughtful design.<br><em>Built for the real world.</em></h1><div class="intro-row"><p>A growing collection of reusable WordPress themes. Explore fully interactive design concepts, responsive layouts and the details that make each theme its own.</p><div class="counter"><strong><?php echo esc_html(str_pad((string)count($themes),2,'0',STR_PAD_LEFT)); ?></strong><span><?php echo count($themes)===1?'Theme in the collection':'Themes in the collection'; ?></span></div></div></section>
<section aria-labelledby="collection-heading" class="collection"><div class="section-heading"><div><div class="eyebrow"><span></span> The collection</div><h2 id="collection-heading">Explore the themes</h2></div><span class="note">Live WordPress showcases</span></div>
<div class="themes">
<?php foreach($themes as $theme){ ?>
<article class="theme-card" style="--theme-accent:<?php echo esc_attr($theme['accent']); ?>">
<?php if($theme['live']){ ?><a class="preview" href="<?php echo esc_url($theme['url']); ?>" aria-label="<?php echo esc_attr('Preview '.$theme['name']); ?>"><?php }else{ ?><div class="preview"><?php } ?>
<div class="browser"><div class="browser-bar"><i></i><i></i><i></i><span><?php echo esc_html('wp.marcusborger.com/'.$theme['slug']); ?></span></div>
<?php if($theme['image']){ ?><div class="preview-image" style="background-image:url('<?php echo esc_url($theme['image']); ?>')"><span><?php echo esc_html($theme['name']); ?></span></div><?php }else{ ?><div class="preview-image abstract"><span><?php echo esc_html($theme['name']); ?></span></div><?php } ?>
</div><?php if($theme['live']){ ?></a><?php }else{ ?></div><?php } ?>
<div class="card-body"><div class="meta"><span class="category"><?php echo esc_html($theme['category']); ?></span><span class="state <?php echo $theme['live']?'live':''; ?>"><i></i><?php echo $theme['live']?'Live demo':'In development'; ?></span></div><h3><?php echo esc_html($theme['name']); ?></h3><p><?php echo esc_html($theme['description']); ?></p><div class="card-bottom"><span class="version">WordPress · v<?php echo esc_html($theme['version']); ?></span><?php if($theme['live']){ ?><a class="button" href="<?php echo esc_url($theme['url']); ?>">Explore theme <span aria-hidden="true">↗</span></a><?php }else{ ?><span class="pending">Showcase coming soon</span><?php } ?></div></div>
</article>
<?php } ?>
<?php if(!$themes){ ?><p>New theme concepts will appear here as they are deployed.</p><?php } ?>
</div></section>
<section class="principles" aria-label="Design principles"><div><span>01</span><h3>Distinctive design</h3><p>Each theme has its own visual identity.</p></div><div><span>02</span><h3>Responsive by nature</h3><p>Thoughtful layouts for every screen size.</p></div><div><span>03</span><h3>Built to evolve</h3><p>Reusable foundations, adaptable to real websites.</p></div></section>
</main><footer class="wrap"><span>Theme Studio · A WordPress design collection</span><a href="https://marcusborger.com/">marcusborger.com ↗</a></footer>
</body></html>
