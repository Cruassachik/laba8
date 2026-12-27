<?php get_header(); ?>
<section class="section-pad blog"><div class="container narrow">
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <?php if (is_single()) : ?><p class="meta"><?php echo esc_html(get_the_date()); ?> · <?php the_category(', '); ?></p><?php endif; ?>
      <?php the_post_thumbnail('large'); ?>
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</div></section>
<?php get_footer(); ?>
