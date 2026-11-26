<?php
get_header();
?>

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
  <!-- Секция content -->
  <?php
  $cards = array(
    array(
      'img' => 'styler-info.png',
      'alt' => 'Акционные предложения от фирмы DYSON',
      'title' => 'Акции',
      'info' => 'Подробнее',
      'url' => '#'
    ),
    array(
      'img' => 'fan-info.png',
      'alt' => 'Фен фирмы Dyson',
      'title' => 'Фены',
      'info' => 'Подробнее',
      'url' => '#'
    ),
    array(
      'img' => 'styler-item.png',
      'alt' => 'Стайлер фирмы Dyson',
      'title' => 'Стайлеры',
      'info' => 'Подробнее',
      'url' => '#'
    ),
    array(
      'img' => 'hair-straightener.png',
      'alt' => 'Выпрямитель фирмы Dyson',
      'title' => 'Выпрямители',
      'info' => 'Подробнее',
      'url' => '#'
    )
  );
  ?>
  <section class="content">
    <div class="container content__container">
      <?php foreach ($cards as $card): ?>
        <a class="content__article" href="<?php echo esc_url($card['url']); ?>">
          <img width="325" height="325" class="content-img"
            src="<?php echo esc_url($theme_uri . '/images/content/' . $card['img']); ?>"
            alt="<?php echo esc_attr($card['alt']); ?>" />
          <div class="content__text">
            <h2 class="content__title"><?php echo esc_html($card['title']); ?></h2>
            <span class="content__info"><?php echo esc_html($card['info']); ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Секция expert -->

  <?php $expert_paragraphs = array(
    'Сегодня многие стилисты и салоны красоты в своей работе используют технику от Dyson.',
    'Несмотря на высокую стоимость, техника Dyson помогает экономить. Мастера тратят меньше
          времени на сушку и укладку волос, благодаря чему успевают обслужить большее количество
          клиентов. Также устройства от Dyson потребляют значительно меньше электроэнергии, не
          теряя свою мощность.',
    'Фены Dyson универсальны. Они подходят для сушки разных типов волос. Насадки из
          комплекта помогают создавать укладки на любой вкус. Функциональность девайсов
          впечатляет не меньше, чем их уникальный дизайн.',
    'Ведущие стилисты отмечают, что техника Dyson для ухода за волосами идеально подходит
          для длительной работы за счет своей эргономичности. А за счет бесшумности
          инновационного мотора использование устройств стало максимально комфортным.'
  ); ?>
  <section class="expert">
    <div class="expert__container container">
      <div class="expert__content">
        <h2 class="expert__title main__title"><?php echo esc_html('Мнение экспертов о технике Dyson'); ?></h2>
        <?php foreach ($expert_paragraphs as $paragraph): ?>
          <p class="expert__text">
            <?php echo esc_html($paragraph); ?>
          </p>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<!-- Секция advantages -->
<?php $advantages = array(
  array(
    'icon' => 'shoping-cart.svg',
    'title' => 'Широкий ассортимент',
    'text' => array(
      'Большой выбор техники',
      'и аксессуаров'
    )
  ),
  array(
    'icon' => 'delivery-track.svg',
    'title' => 'Быстрая доставка',
    'text' => array(
      'По Москве — 2-3 часа',
      'По России — 2-4 дня'
    )
  ),
  array(
    'icon' => 'special-offer.svg',
    'title' => 'Специальное предложение',
    'text' => array('Только для клиентов', 'нашего сайта')
  ),
  array(
    'icon' => 'safety-payment.svg',
    'title' => 'Гарантия производителя',
    'text' => array('Гарантия 2 года', 'на устройства и аксессуары')
  ),
  array(
    'icon' => 'varanty.svg',
    'title' => 'Безопасная оплата',
    'text' => 'Оплата после получения товара'
  ),
  array(
    'icon' => 'free-consultation.svg',
    'title' => 'Бесплатная консультация',
    'text' => array('В любом удобном для вас', 'формате, 7 дней в неделю')
  ),
); ?>
<section class="advantages">
  <div class="advantages__container container">
    <h2 class="advantages__title main__title">Почему выбирают нас</h2>
    <ul class="advantages__list">
      <?php foreach ($advantages as $advantage): ?>
        <li class="advantages__item">
          <img src="<?php echo esc_url($theme_uri . '/icons/advantages/' . $advantage['icon']); ?>" width="110" height="110"
            class="item__img" alt="" />
          <h3 class="item__title"><?php echo esc_html($advantage['title']); ?></h3>
          <p class="item__text">
            <?php if (is_array($advantage['text'])) {
              $lines = array_map('esc_html', $advantage['text']);
              echo implode('<br>', $lines);
            } else {
              echo esc_html($advantage['text']);
            } ?>
          </p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

</main>


<?php
get_footer();


