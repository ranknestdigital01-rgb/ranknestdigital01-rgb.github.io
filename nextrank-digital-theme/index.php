<?php get_header(); ?>
<main>
<?php if (is_front_page() || is_home()) : ?>
<section class="nr-hero"><div class="nr-wrap nr-hero-grid"><div><div class="nr-kicker">Build • Optimize • Grow</div><h1>Build smarter.<br><span style="color:var(--nr-blue)">Rank higher.</span></h1><p>One workspace for website building and practical SEO workflows. Start with the tools you need and grow your online presence with confidence.</p><a class="nr-button" href="#nr-tools">Explore SEO Tools</a></div><div class="nr-visual"><div class="nr-kicker">Your growth workspace</div><div class="nr-score">01 <span style="font-size:18px;color:var(--nr-muted)">platform</span></div><h3>Everything starts with a clear plan.</h3><p style="color:var(--nr-muted)">Research keywords, review pages, plan links and create your website from one simple dashboard.</p><div style="height:10px;background:#eaf2fc;border-radius:20px;overflow:hidden"><div style="height:10px;width:78%;background:var(--nr-blue);border-radius:20px"></div></div></div></div></section>
<section class="nr-section" id="nr-tools"><div class="nr-wrap"><div class="nr-kicker">Explore the platform</div><h2>Tools to move your website forward</h2><p class="nr-section-intro">Choose a workspace to get started. Some advanced metrics require an external data provider and API connection.</p><div class="nr-grid">
<article class="nr-card"><div class="nr-icon">D</div><h3>Domain Checker</h3><p>Review domain registration information and basic domain details.</p><a href="<?php echo esc_url(home_url('/domain-checker/')); ?>">Open Domain Checker →</a></article>
<article class="nr-card"><div class="nr-icon">DA</div><h3>DA / PA Checker</h3><p>Prepare domain and page authority checks. Live scores require an authorized SEO data API.</p><a href="<?php echo esc_url(home_url('/da-pa-checker/')); ?>">Open DA / PA →</a></article>
<article class="nr-card"><div class="nr-icon">SEO</div><h3>SEO Tools</h3><p>Organize keyword research and on-page optimization tasks.</p><a href="<?php echo esc_url(home_url('/seo-tools/')); ?>">Explore SEO Tools →</a></article>
<article class="nr-card"><div class="nr-icon">WEB</div><h3>Website Builder</h3><p>Plan your website pages and customize your brand experience.</p><a href="<?php echo esc_url(home_url('/website-builder/')); ?>">Open Website Builder →</a></article>
<article class="nr-card"><div class="nr-icon">LINK</div><h3>Link Building</h3><p>Plan outreach opportunities and organize backlink activities.</p><a href="<?php echo esc_url(home_url('/link-building/')); ?>">Open Link Building →</a></article>
<article class="nr-card"><div class="nr-icon">W</div><h3>My Workspace</h3><p>Keep your project pages and SEO work organized in one place.</p><a href="<?php echo esc_url(home_url('/my-workspace/')); ?>">Open Workspace →</a></article>
</div></div></section>
<section class="nr-section"><div class="nr-wrap"><div class="nr-cta"><div><h2>Ready to improve your online presence?</h2><p>Create your WordPress pages and connect the tools you need.</p></div><a class="nr-button" style="background:#fff;color:var(--nr-deep)!important" href="<?php echo esc_url(home_url('/about/')); ?>">About NextRank</a></div></div></section>
<?php else : ?>
<div class="nr-wrap nr-content"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article <?php post_class(); ?>><h1><?php the_title(); ?></h1><div class="entry-content"><?php the_content(); ?></div></article><?php endwhile; else : ?><h1><?php esc_html_e('Nothing found','nextrank-digital'); ?></h1><?php endif; ?></div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
