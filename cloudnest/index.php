<?php get_header(); ?>
<main class="container content">
  <?php if (is_archive()) the_archive_title('<h1>', '</h1>'); ?>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('entry'); ?>>
      <?php if (is_singular()) : ?>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
      <?php else : ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
      <?php endif; ?>
      <?php if (get_post_type() === 'post') : ?>
        <div class="entry-meta">Рубрика: <?php the_category(', '); ?></div>
      <?php endif; ?>
    </article>
  <?php endwhile; the_posts_pagination(); else : ?>
    <p>Записей пока нет.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
