<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101b35">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="CloudNest — на главную"><span class="brand-mark"><i class="fa-solid fa-cloud"></i></span><span>cloud<span class="brand-accent">nest</span></span></a>
      <button class="menu-toggle" aria-label="Открыть меню" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
      <nav class="main-nav" aria-label="Главная навигация">
        <a href="<?php echo esc_url(home_url('/')); ?>#features">Возможности</a><a href="<?php echo esc_url(home_url('/')); ?>#how">Как это работает</a><a href="<?php echo esc_url(home_url('/')); ?>#security">Безопасность</a><a href="<?php echo esc_url(home_url('/')); ?>#contacts">Контакты</a>
      </nav>
      <a class="nav-cta" href="<?php echo esc_url(home_url('/')); ?>#start">Начать работу <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </header>
