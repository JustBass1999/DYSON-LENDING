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