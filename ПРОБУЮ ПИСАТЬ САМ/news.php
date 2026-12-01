  <section class="news">
    <div class="news__container container">
      <h2 class="news__title main__title"><?php echo esc_html('Новости'); ?></h2>
      <ul class="news__list">
        <?php $news_items = array(
          array(
            'img' => '64.png',
            'alt' => 'Изображение продукции Dyson',
            'datetime' => '2022-12-21',
            'date' => '21 декабря 2022',
            'title' => 'Есть ли безопасные выпрямители для волос',
            'text' => 'Добавьте объем и рельеф коротким волосам. Посмотрите, как создать мягкие, легкие локоны и волны на коротких волосах и волосах средней длины.',
            'url' => '#'
          ),
          array(
            'img' => '64.png',
            'alt' => 'Изображение продукции Dyson',
            'datetime' => '2022-12-21',
            'date' => '21 декабря 2022',
            'title' => 'Есть ли безопасные выпрямители для волос',
            'text' => 'Добавьте объем и рельеф коротким волосам. Посмотрите, как создать мягкие, легкие локоны и волны на коротких волосах и волосах средней длины.',
            'url' => '#'
          ),
          array(
            'img' => '64.png',
            'alt' => 'Изображение продукции Dyson',
            'datetime' => '2022-12-21',
            'date' => '21 декабря 2022',
            'title' => 'Есть ли безопасные выпрямители для волос',
            'text' => 'Добавьте объем и рельеф коротким волосам. Посмотрите, как создать мягкие, легкие локоны и волны на коротких волосах и волосах средней длины.',
            'url' => '#'
          ),
        ); ?>
        <?php foreach ($news_items as $item): ?>
          <li class="news__item">
            <article class="news__article">
              <img class="news__image" src="<?php echo esc_url($theme_uri . '/content/' . $item['img']); ?>" width="440" height="294"
                alt="<?php echo esc_attr($item['alt']); ?>" />
              <time class="news__date"
                datetime="<?php echo esc_attr($item['datetime']); ?>"><?php echo esc_html($item['date']) ?></time>
              <h3 class="news__article-title"><?php echo esc_html($item['title']) ?></h3>
              <p class="news__article-text">
                <?php echo esc_html($item['text']) ?>
              </p>
              <a class="news__article-link show-more__pink-button" href="<?php echo esc_url($item['url']); ?>"> Читать
                далее </a>
            </article>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="news__footer">
        <button class="news__more-btn show-more__big-button" type="button">
          <span><?php echo esc_html('Показать еще') ?></span>
          <img src="<?php echo esc_url($theme_uri); ?>/icons/show-more-arrow.svg" width="25" height="25" alt=""
            aria-hidden="true" />
        </button>
      </div>
    </div>
  </section>