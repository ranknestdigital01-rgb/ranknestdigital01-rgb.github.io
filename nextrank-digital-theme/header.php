<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="nr-header"><div class="nr-wrap nr-head-inner">
<a class="nr-brand" href="<?php echo esc_url(home_url('/')); ?>">
<?php if (has_custom_logo()) { the_custom_logo(); } else { ?><span style="display:inline-grid;place-items:center;width:40px;height:40px;border-radius:12px;background:#176fd0;color:#fff">N</span><?php } ?>
<span>NextRank <span>Digital</span></span></a>
<nav class="nr-nav" aria-label="Primary navigation"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>false,'depth'=>1)); ?></nav>
<a class="nr-button nr-head-cta" href="<?php echo esc_url(home_url('/my-workspace/')); ?>">My Workspace</a>
</div></header>
