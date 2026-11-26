<!doctype html>
<html <?php language_attributes(); ?> class="page">

<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <?php wp_head(); ?>
</head>


<body <?php body_class(); ?>>
  <?php wp_body_open();
  $theme_uri = get_template_directory_uri(); ?>


  <header class="header">
    <div class="header__container">
      <div class="header__buttons">
        <button class="header__burger" aria-label="Открыть меню" aria-expanded="false">
          <svg class="burger__icon-menu" width="50" height="50">
            <use href="<?php echo esc_url($theme_uri); ?>/icons/sprite.svg#burger-icon"></use>
          </svg>
          <svg class="burger__icon-cross" width="48" height="48">
            <use href="<?php echo esc_url($theme_uri); ?>/icons/sprite.svg#burger-cross"></use>
          </svg>
        </button>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
          <img class="header__logo-icon" width="183" height="77"
            src="<?php echo esc_url($theme_uri); ?>/titles/logo.svg" alt="Логотип DYSON" />
        </a>
      </div>
      <nav class="header__menu menu" aria-label="Главное меню">
        <ul class="menu__list">
          <li class="menu__item">
            <a href="#about-us" class="menu__link">О нас</a>
          </li>
          <li class="menu__item">
            <a href="#delivery-pay" class="menu__link">Доставка и оплата</a>
          </li>
          <li class="menu__item">
            <a href="#registration" class="menu__link">Регистрация продукта</a>
          </li>
          <li class="menu__item">
            <a href="#service" class="menu__link">Сервис</a>
          </li>
          <li class="menu__item">
            <a href="#certificates" class="menu__link">Сертификаты и лицензии</a>
          </li>
        </ul>
      </nav>
      <div class="header__orders">
        <button class="header__orders-button" aria-label="Открыть корзину">
          <svg class="header__orders-icon" width="48" height="48" aria-hidden="true">
            <use href="<?php echo esc_url($theme_uri); ?>/icons/sprite.svg#shopping-cart"></use>
          </svg>
        </button>
      </div>
    </div>
  </header>