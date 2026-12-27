<?php get_header(); ?>
<section class="section-pad blog"><div class="container narrow">
  <?php if (is_archive()) { the_archive_title('<h1>', '</h1>'); } elseif (is_search()) { ?>
    <h1>Поиск: <?php echo esc_html(get_search_query()); ?></h1>
  <?php } else { ?><h1>Блог</h1><?php } ?>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('entry'); ?>>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <?php the_post_thumbnail('large'); ?>
      <?php the_excerpt(); ?>
    </article>
  <?php endwhile; the_posts_pagination(); else : ?>
    <p>Записей пока нет.</p>
  <?php endif; ?>
</div></section>
<?php get_footer(); ?>
