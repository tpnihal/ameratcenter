<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="band phero"><div class="wrap"><div>
<ol class="crumbs"><li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li><li><?php echo esc_html(is_singular() ? get_the_title() : wp_get_document_title()); ?></li></ol>
<h1><?php echo esc_html(is_singular() ? get_the_title() : (is_search() ? 'Search results' : 'Latest updates')); ?></h1>
</div></div></section>
<section class="band"><div class="wrap prose" style="max-width:860px">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<?php if (!is_singular()) : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?>
<?php else : the_content(); endif; ?>
<?php endwhile; endif; ?>
</div></section>
<?php include get_template_directory() . '/parts/cta.php';
