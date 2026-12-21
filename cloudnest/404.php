<?php get_header(); ?>
<main class="container content">
  <h1>404: страница не найдена</h1>
  <p>Возможно, она удалена или в адресе ошибка. Попробуйте поиск или вернитесь на главную.</p>
  <?php get_search_form(); ?>
  <a class="button button-primary" href="<?php echo esc_url(home_url('/')); ?>">На главную</a>
</main>
<?php get_footer(); ?>
