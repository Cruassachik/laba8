<?php get_header(); ?>
<section class="section-pad hero error-page"><div class="container narrow">
  <div class="cloud-core"><i class="fa-solid fa-cloud"></i><span>404</span></div>
  <h1>Страница <span>не найдена</span></h1>
  <p class="hero-lead">Возможно, она удалена или в адресе есть ошибка.</p>
  <?php get_search_form(); ?>
  <a class="button button-primary" href="<?php echo esc_url(home_url('/')); ?>">Вернуться на главную</a>
</div></section>
<?php get_footer(); ?>
