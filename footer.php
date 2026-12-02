<?php
$theme_uri = get_template_directory_uri();
$footer_columns = array(
  array(
    'title' => 'Магазин',
    'item' => array(
      array(
        'title' => 'Фены Dyson Supersonic',
        'url' => '#',
      ),
      array(
        'title' => 'Стайлеры Dyson Airwrap',
        'url' => '#',
      ),
      array(
        'title' => 'Выпрямители Dyson Corrale',
        'url' => '#',
      ),
      array(
        'title' => 'Пылесосы',
        'url' => '#',
      ),
      array(
        'title' => 'Климатическая техника',
        'url' => '#',
      ),
      array(
        'title' => 'Освещение',
        'url' => '#',
      ),
      array(
        'title' => 'Аксессуары',
        'url' => '#',
      ),
    )
  ),
  array(
    'title' => 'Общая информация',
    'item' => array(
      array(
        'url' => '#',
        'title' => 'Новости'
      ),
      array(
        'url' => '#',
        'title' => 'Доставка'
      ),
      array(
        'url' => '#',
        'title' => 'Гарантия'
      ),
      array(
        'url' => '#',
        'title' => 'Оплата товара'
      ),
      array(
        'url' => '#',
        'title' => 'Свяжитесь с нами'
      ),
      array(
        'url' => '#',
        'title' => 'Политика конфиденциальности'
      ),
      array(
        'url' => '#',
        'title' => 'Договор оферты'
      ),
    )
  ),
  array(
    'title' => 'Акции',
    'item' => array(
      array(
        'url' => '#',
        'title' => 'Подарочная коллекция'
      ),
      array(
        'url' => '#',
        'title' => 'Эксклюзивные предложения'
      ),
    )
  )
);
$socials = array(
  array(
    'url' => '#',
    'aria' => 'Telegram Dyson',
    'img' => 'Telegram-icon.svg',
  ),
  array(
    'url' => '#',
    'aria' => 'VK Dyson',
    'img' => 'VK-icon.svg',
  ),
  array(
    'url' => '#',
    'aria' => 'YouTube Dyson',
    'img' => 'YouTube-icon.svg',
  ),
);
?>

<footer class="footer">
  <div class="footer__container">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo-link"
      aria-label="<?php echo esc_attr('На главную страницу Dyson'); ?>">
      <img class="footer__logo" src="<?php echo esc_url($theme_uri); ?>/titles/logo.svg" width="183" height="77"
        alt="<?php echo esc_attr('Dyson лого'); ?>" />
    </a>
    <p class="footer__company-info"><?php echo esc_html('О компании'); ?></p>
    <div class="footer__grid">


      <!-- Столбцы: Магазин, Общая информация, Акции -->
      <?php foreach ($footer_columns as $column): ?>
        <nav class="footer__column" aria-label="<?php echo esc_attr($column['title']); ?>">
          <h3 class="footer__title"><?php echo esc_html($column['title']); ?></h3>
          <ul class="footer__list">
            <?php foreach ($column['item'] as $item): ?>
              <li class="footer__item"><a href="<?php echo esc_url($item['url']); ?>"
                  class="footer__link"><?php echo esc_html($item['title']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endforeach; ?>

      <!-- Контакты и соцсети -->
      <div class="footer__column">
        <h3 class="footer__title"><?php echo esc_html('Отдел логистики:'); ?></h3>
        <a href="<?php echo esc_url('tel:+79998004554'); ?>"
          class="footer__phone"><?php echo esc_html('+7 (999) 800-45-54'); ?></a>
        <div class="footer__socials">
          <?php foreach ($socials as $social): ?>
            <a href="<?php echo esc_url($social['url']); ?>" class="footer__social-link"
              aria-label="<?php echo esc_attr($social['aria']); ?>"><img class="footer__social-icon"
                src="<?php echo esc_url($theme_uri . '/icons/footer/' . $social['img']); ?>" width="40" height="40" alt=""
                aria-hidden="true" /></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="footer__bottom">
        <p class="footer__copyright">
          <?php echo esc_html('Интернет-магазин dysmarket.ru, 2022 © Все права защищены.'); ?>
        </p>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>