<?php $theme_uri = get_template_directory_uri(); ?>
<main class="main">
  <!-- Секция hero -->
  <section class="hero">
    <div class="hero__inner">
      <picture class="hero__bg">
        <source media="(max-width: 540px)" srcset="<?php echo esc_url($theme_uri); ?>/images/main-banner.webp"
          type="image/webp" />
        <img width="997" height="850" src="<?php echo esc_url($theme_uri); ?>/images/main-banner.png" alt=""
          aria-hidden="true" fetchpriority="high" />
      </picture>
      <div class="hero__content">
        <h1 class="hero__title">Уникальные технологии для ухода за волосами</h1>
        <p class="hero__description">Идеальная укладка для всех типов волос вместе с Dyson</p>
        <button class="hero__button" type="button">Подробнее</button>
      </div>
    </div>
  </section>