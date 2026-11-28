<section class="offers">
    <div class="offers__container container">
      <div class="offers__header">
        <h2 class="offers__title main__title">
          <?php echo esc_html('Спецпредложения '); ?><span><?php echo esc_html('14'); ?></span>
        </h2>
        <div class="offers__popular">
          <!-- Скрытый чекбокс для управления состоянием без JS -->
          <input type="checkbox" id="popular-toggle" class="offers__popular-checkbox visually-hidden"
            aria-label="Показать все популярные запросы" />
          <div class="popular__list">
            <div class="offers__popular-first--line">
              <?php $specials = array(
                'dyson стайлер для длинных волос',
                'dyson стайлер красный',
                'dyson hs01 airwrap complete',
                'фен щетка дайсон'
              );
              foreach ($specials as $special): ?>
                <div class="offers__popular-title"><?php echo esc_html($special); ?></div>
              <?php endforeach; ?>
            </div>
            <div class="offers__popular-extra--line">
              <?php $extra_specials = array(
                'dyson supersonic',
                'насадки для дайсона',
                'чехол для dyson',
                'чехол для dyson'
              );
              foreach ($extra_specials as $extra_special): ?>
                <div class="offers__popular-title offers__popular-title--extra">
                  <?php echo esc_html($extra_special); ?>
                </div>
              <?php endforeach; ?>
              <!-- Кнопка-лейбл, меняющая текст через CSS -->
            </div>
            <div class="offers__button-wrapper">
              <label for="popular-toggle" class="offers__button show-more__pink-button"></label>
            </div>
          </div>
        </div>
      </div>

      <div class="offers__filter" id="sortSelect">
        <!-- Шапка селекта -->
        <div class="offers__filter-button">
          <span class="offers__filter-text">Сначала популярные</span>
          <img src="<?php echo esc_url($theme_uri); ?>/icons/down-arrow.svg" class="offers__filter-arrow" width="10"
            height="17" alt="" />
        </div>
        <!-- Выпадающий список -->
        <ul class="offers__filter-list">
          <?php $sorted = array(
            array(
              'data' => 'popular',
              'title' => 'Сначала популярные',
              'selected' => true
            ),
            array(
              'data' => 'cheap',
              'title' => 'Сначала дешёвые'
            ),
            array(
              'data' => 'expensive',
              'title' => 'Сначала дорогие'
            ),
            array(
              'data' => 'new',
              'title' => 'Новинки'
            ),
            array(
              'data' => 'rating',
              'title' => 'Высокий рейтинг'
            ),
          ); ?>
          <?php foreach ($sorted as $sort): ?>
            <li
              class="offers__filter-option<?php if (!empty($sort['selected'])): ?> offers__filter-option--selected<?php endif; ?>"
              data-value="<?php echo esc_attr($sort['data']); ?>">
              <span><?php echo esc_html($sort['title']); ?></span>
              <span class="offers__filter-check">✓</span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="offers__main">
        <ul class="offers__list offers__list-first--page">
          <?php $items = array(
            array(
              'id' => 1,
              'rating' => 4.5,
              'img' => 'offer-1.png',
              'alt' => 'Синий фен Dyson с насадками',
              'title' => 'Фен Dyson Supersonic HD07 синий медный с 5 насадками в чехле и расческами',
              'price' => array(
                'available' => 'В наличии',
                'discount' => '-15%',
                'data_price' => 59990,
                'price_text' => '59 990Р',
                'old_data_price' => 69990,
                'old_price_text' => '69 990Р'
              ),
            ),
            array(
              'id' => 2,
              'rating' => 5,
              'img' => 'offer-2.png',
              'alt' => 'Серый фен DYSON с разными насадками',
              'title' => 'Фен Dyson Supersonic HD07 с 5 насадками и подставкой',
              'price' => array(
                'available' => 'В наличии',
                'discount' => '-15%',
                'data_price' => 47990,
                'price_text' => '47 990Р',
                'old_data_price' => 51990,
                'old_price_text' => '51 990 Р',
              ),
            ),
            array(
              'id' => 3,
              'rating' => 4.2,
              'img' => 'offer-3.png',
              'alt' => 'Фиолетовый фен DYSON с разными насадками',
              'title' => 'Фен Dyson Supersonic 4 насадки HD03 с чехлом для хранения цвет сирень',
              'price' => array(
                'available' => 'В наличии',
                'discount' => '-15%',
                'data_price' => 46990,
                'price_text' => '46 990Р',
                'old_data_price' => 51990,
                'old_price_text' => '51 990 Р'
              ),
            ),
          );
          foreach ($items as $item): ?>
            <li class="offers__list-item" data-id="<?php echo esc_attr($item['id']); ?>"
              data-rating="<?php echo esc_attr($item['rating']); ?>">
              <article class="offers__info">
                <div class="offers__image">
                  <img src="<?php echo esc_url($theme_uri . '/content/' . $item['img']); ?>" width="440" height="440"
                    alt="<?php echo esc_attr($item['alt']); ?>" />
                </div>
                <h3 class="offers__text">
                  <?php echo esc_html($item['title']); ?>
                </h3>
                <div class="offers__booking">
                  <span class="offers__availability"><?php echo esc_html($item['price']['available']); ?></span>
                  <span class="discount__discount-amount"><?php echo esc_html($item['price']['discount']); ?></span>
                  <span class="offers__last-price"
                    data-price="<?php echo esc_attr($item['price']['data_price']); ?>"><?php echo esc_html($item['price']['price_text']); ?></span>
                  <span class="offers__previous-price"
                    data-price="<?php echo esc_attr($item['price']['old_data_price']); ?>"><?php echo esc_html($item['price']['old_price_text']); ?></span>
                </div>
                <div class="offers__add-to-card">
                  <div class="offers__product-count">
                    <button class="count__btn count__btn--minus" type="button" aria-label="Уменьшить количество">
                      −
                    </button>
                    <div class="offers__total-count">0</div>
                    <button class="count__btn count__btn--plus" type="button" aria-label="Увеличить количество">
                      +
                    </button>
                  </div>
                  <button class="offers__card-filling" type="button">В корзину</button>
                </div>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="offers__select-button">
        <div class="offers__select-page">
          <button class="select-page__previous-page" type="button" aria-label="Предыдущая страница">
            <img src="<?php echo esc_url($theme_uri); ?>/icons/previous-page.svg" width="64" height="64" alt="" />
          </button>
          <button class="select-page__next-page" type="button" aria-label="Следующая страница">
            <img src="<?php echo esc_url($theme_uri); ?>/icons/next-page.svg" width="64" height="64" alt="" />
          </button>
          <div class="select-page__page-number"><?php echo esc_html('1 из 3'); ?></div>
        </div>
      </div>
    </div>
  </section>