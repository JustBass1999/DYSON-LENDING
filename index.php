<?php
get_header();
?>

<?php $theme_uri = get_template_directory_uri(); ?>

<main class="main">
  <!-- Секция hero -->
  <section class="hero">
    <?php
    $hero_banner_desktop = get_field('hero_banner_desktop') ?: ($theme_uri . '/images/main-banner.png');
    $hero_banner_mobile = get_field('hero_banner_mobile') ?: ($theme_uri . '/images/main-banner.webp');
    ?>
    <div class="hero__inner">
      <picture class="hero__bg">
        <source media="(max-width: 540px)" srcset="<?php echo esc_url($hero_banner_mobile); ?>" />
        <img width="997" height="850" src="<?php echo esc_url($hero_banner_desktop); ?>" alt="" aria-hidden="true"
          fetchpriority="high" />
      </picture>
      <?php
      $hero_title = get_field('hero_title') ?: 'Уникальные технологии для ухода за волосами';
      $hero_description = get_field('hero_description') ?: 'Идеальная укладка для всех типов волос вместе с Dyson';
      $hero_button_text = get_field('hero_button_text') ?: 'Подробнее';
      ?>
      <div class="hero__content">
        <h1 class="hero__title"><?php echo esc_html($hero_title); ?></h1>
        <p class="hero__description"><?php echo esc_html($hero_description); ?></p>
        <button class="hero__button" type="button"><?php echo esc_html($hero_button_text); ?></button>
      </div>
    </div>
  </section>
  <!-- Секция content -->
  <section class="content">
    <div class="container content__container">

      <?php $acf_cards = get_field('content_cards');
      if ($acf_cards): ?>
        <?php foreach ($acf_cards as $card): ?>
          <!-- СЮДА пойдёт цикл foreach для карточек из ACF -->
          <?php $img_url = !empty($card['img']['url']) ? $card['img']['url'] : ($theme_uri . '/images/content/styler-info.png');
          $img_alt = !empty($card['img']['alt']) ? $card['img']['alt'] : $card['title'] ?? '';
          $title = $card['title'] ?? '';
          $info = !empty($card['info']) ? $card['info'] : 'Подробнее';
          $url = !empty($card['url']) ? $card['url'] : '#';
          ?>
          <a class="content__article" href="<?php echo esc_url($url); ?>">
            <img width="325" height="325" class="content-img" src="<?php echo esc_url($img_url); ?>"
              alt="<?php echo esc_attr($img_alt); ?>" />
            <div class="content__text">
              <h2 class="content__title"><?php echo esc_html($title); ?></h2>
              <span class="content__info"><?php echo esc_html($info); ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- СЮДА пойдёт запасной массив и цикл foreach, как было раньше -->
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
        ); ?>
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
      <?php endif; ?>
    </div>
  </section>

  <!-- Секция expert -->
  <section class="expert">
    <?php 
    $expert_title = get_field('expert_title') ?: 'Мнение экспертов о технике Dyson';
    $expert_text_field = get_field('expert_text');
    $rows = !empty($expert_text_field) ? explode("\n", $expert_text_field) : $expert_paragraphs;
    foreach ($rows as $row): ?>
      <p class="expert__text">
        <?php echo esc_html($row); ?>
      </p>
    <?php endforeach; ?>

    <!--  можно разбить эту строку на массив абзацев с помощью explode() и почистить лишние пустые строки:
Забираем значение заголовка через get_field('expert_title') (с запасным вариантом 'Мнение экспертов о технике Dyson').
Забираем get_field('expert_text'). Если поле в ACF не пустое — разбиваем его на строки, убираем случайные пустые строки/пробелы по краям и получаем готовый массив строк, который выводим тем же циклом foreach.
Если в ACF поле expert_text пока пустое — используем твой готовый массив $expert_paragraphs из 4 абзацев. -->
    <?php $expert_paragraphs = array(
      'Сегодня многие стилисты и салоны красоты в своей работе используют технику от Dyson.',
      'Несмотря на высокую стоимость, техника Dyson помогает экономить. Мастера тратят меньше времени на сушку и укладку волос, благодаря чему успевают обслужить большее количество клиентов. Также устройства от Dyson потребляют значительно меньше электроэнергии, не теряя свою мощность.',
      'Фены Dyson универсальны. Они подходят для сушки разных типов волос. Насадки из комплекта помогают создавать укладки на любой вкус. Функциональность девайсов впечатляет не меньше, чем их уникальный дизайн.',
      'Ведущие стилисты отмечают, что техника Dyson для ухода за волосами идеально подходит для длительной работы за счет своей эргономичности. А за счет бесшумности инновационного мотора использование устройств стало максимально комфортным.'
    ); ?>
    <div class="expert__container container">
      <div class="expert__content">
        <h2 class="expert__title main__title"><?php echo esc_html($expert_title); ?></h2>
        <?php foreach ($expert_paragraphs as $paragraph): ?>
          <p class="expert__text">
            <?php echo esc_html($paragraph); ?>
          </p>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Секция advantages -->
  <section class="advantages">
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
    <div class="advantages__container container">
      <h2 class="advantages__title main__title">Почему выбирают нас</h2>
      <ul class="advantages__list">
        <?php foreach ($advantages as $advantage): ?>
          <li class="advantages__item">
            <img src="<?php echo esc_url($theme_uri . '/icons/advantages/' . $advantage['icon']); ?>" width="110"
              height="110" class="item__img" alt="" />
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

  <!-- Секция offers -->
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

  <!-- Секция reviews -->
  <section class="reviews">
    <div class="reviews__container container">
      <div class="reviews__header">
        <div class="reviews__top-row">
          <h2 class="reviews__title main__title">
            <?php echo esc_html('Отзывы' . ' '); ?><span
              class="reviews__total-count"><?php echo esc_html('151'); ?></span>
          </h2>

          <div class="reviews__rating-overview rating-overview">
            <div class="rating-overview__score">
              <?php echo esc_html('5' . ' '); ?><span><?php echo esc_html('/ 5'); ?></span>
            </div>
            <div class="rating-overview__stars stars">
              <?php for ($i = 0; $i < 5; $i++): ?>
                <img class="stars__item" width="25" height="24" src="<?php echo esc_url($theme_uri); ?>/icons/Star.svg"
                  alt="" />
              <?php endfor; ?>
            </div>
          </div>
        </div>

        <button class="reviews__add-review" type="button"><?php echo esc_html('Написать отзыв'); ?></button>
      </div>

      <div class="reviews__list">
        <?php $reviews = array(
          array(
            'author' => 'Ольга',
            'rating' => 'Оценка 5 из 5',
            'star' => 'Star.svg',
            'title' => 'Это лучший фен!',
            'date_iso' => '2022-05-21',
            'date_text' => '21/05/2022',
            'text' => 'Пользуюсь около месяца, хочу поделиться впечатлениями. Во-первых, фен очень
            легкий, удобно лежит в руке, не скользит. Кнопка включения и выключения
            расположена удобно, а не где-то сбоку. Мощность у фена хорошая, волосы сушит
            быстро',
            'show_more' => 'Смотреть все фото',
            'gallery' => array(
              array(
                'thumb' => 'review-1.png',
                'gallery_group' => 'review-1',
                'full' => 'review-1-BIG.jpeg',
                'alt' => 'Фото отзыва',
              ),
              array(
                'thumb' => 'review-2.webp',
                'gallery_group' => 'review-1',
                'full' => 'review-2-BIG.jpeg',
                'alt' => 'Фото отзыва',
              ),
              array(
                'thumb' => 'review-1.png',
                'gallery_group' => 'review-1',
                'full' => 'review-1-BIG.jpeg',
                'alt' => 'Фото отзыва',
              ),
            )
          ),
          array(
            'author' => 'Татьяна',
            'rating' => 'Оценка 5 из 5',
            'star' => 'Star.svg',
            'title' => 'Отличный фен',
            'date_iso' => '2022-05-21',
            'date_text' => '21/05/2022',
            'text' => 'Фен очень понравился. Качественный, стильный: свою цену полностью оправдывает!',
            'show_more' => 'Смотреть все фото',
            'gallery' => array()
          ),
          array(
            'author' => 'Виктор',
            'rating' => 'Оценка 5 из 5',
            'star' => 'Star.svg',
            'title' => 'Быстро пришел',
            'date_iso' => '2022-05-21',
            'date_text' => '21/05/2022',
            'text' => 'Фен очень понравился. Качественный, стильный: свою цену полностью оправдывает!',
            'show_more' => 'Смотреть все фото',
            'gallery' => array(
              array(
                'thumb' => 'review-2.webp',
                'gallery_group' => 'review-3',
                'full' => 'review-2-BIG.jpeg',
                'alt' => 'Фото отзыва',
              ),
            )
          ),
        ) ?>

        <?php foreach ($reviews as $review): ?>
          <article class="review-card">
            <!-- Левая колонка: Автор и рейтинг -->
            <div class="review-card__author">
              <span class="review-card__name"><?php echo esc_html($review['author']); ?></span>
              <div class="review-card__stars stars" aria-label="<?php echo esc_attr($review['rating']); ?>">
                <!-- Иконки звезд -->
                <?php for ($i = 0; $i < 5; $i++): ?>
                  <img class="stars__item" width="25" height="24"
                    src="<?php echo esc_url($theme_uri . '/icons/' . $review['star']); ?>" alt="" />
                <?php endfor; ?>
              </div>
            </div>
            <!-- Правая колонка: Основной контент -->
            <div class="review-card__content">
              <div class="review-card__header-info">
                <h3 class="review-card__title"><?php echo esc_html($review['title']); ?></h3>
                <time class="review-card__date"
                  datetime="<?php echo esc_attr($review['date_iso']); ?>"><?php echo esc_html($review['date_text']); ?></time>
              </div>
              <p class="review-card__text">
                <?php echo esc_html($review['text']); ?>
              </p>
              <?php if (!empty($review['gallery'])): ?>
                <div class="review-card__gallery">
                  <div class="review-card__photos">
                    <?php foreach ($review['gallery'] as $photo): ?>
                      <a href="<?php echo esc_url($theme_uri . '/content/' . $photo['full']); ?>"
                        data-fslightbox="<?php echo esc_attr($photo['gallery_group']); ?>"><img class="review-card__photo"
                          width="95" height="95" src="<?php echo esc_url($theme_uri . '/content/' . $photo['thumb']); ?>"
                          alt="<?php echo esc_attr($photo['alt']); ?>" /></a>
                    <?php endforeach; ?>
                  </div>
                  <a class="review-card__more-photos"><?php echo esc_html($review['show_more']); ?></a>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="reviews__footer">
        <button class="reviews__more-button show-more__big-button" type="button">
          <span><?php echo esc_html('Показать еще'); ?></span>
          <img class="reviews__more-arrow" width="25" height="25"
            src="<?php echo esc_url($theme_uri); ?>/icons/show-more-arrow.svg" alt="" />
        </button>
      </div>
    </div>
  </section>

  <!-- Секция FAQ -->
  <section class="faq">
    <?php $faq_items = array(
      array(
        'text' => 'Главное отличие фена Dyson в быстром и безопасном высушивании волос?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
      array(
        'text' => 'В рукоятку встроен датчик температуры, благодаря которому она не поднимается выше 100 градусов?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
      array(
        'text' => 'Главное отличие фена Dyson в быстром и безопасном высушивании волос?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
      array(
        'text' => 'В рукоятку встроен датчик температуры, благодаря которому она не поднимается выше 100 градусов?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
      array(
        'text' => 'Главное отличие фена Dyson в быстром и безопасном высушивании волос?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
      array(
        'text' => 'В рукоятку встроен датчик температуры, благодаря которому она не поднимается выше 100 градусов?',
        'img' => $theme_uri . '/icons/cross.svg',
        'answer' => 'Здесь располагается подробный ответ на данный вопрос...'
      ),
    ); ?>
    <div class="faq__container container">
      <h3 class="faq__title main__title"><?php echo esc_html('FAQ — Часто задаваемые вопросы'); ?></h3>
      <div class="faq__list">
        <?php foreach ($faq_items as $item): ?>
          <details class="faq__item">
            <summary class="faq__question">
              <span class="faq__question-text"><?php echo esc_html($item['text']); ?></span>
              <img class="faq__icon" src="<?php echo esc_url($item['img']); ?>" width="38" height="38" alt=""
                aria-hidden="true" />
            </summary>
            <div class="faq__answer">
              <p class="faq__answer-text">
                <?php echo esc_html($item['answer']); ?>
              </p>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Секция news -->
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
              <img class="news__image" src="<?php echo esc_url($theme_uri . '/content/' . $item['img']); ?>" width="440"
                height="294" alt="<?php echo esc_attr($item['alt']); ?>" />
              <time class="news__date"
                datetime="<?php echo esc_attr($item['datetime']); ?>"><?php echo esc_html($item['date']); ?></time>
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
          <span><?php echo esc_html('Показать еще'); ?></span>
          <img src="<?php echo esc_url($theme_uri); ?>/icons/show-more-arrow.svg" width="25" height="25" alt=""
            aria-hidden="true" />
        </button>
      </div>
    </div>
  </section>

  <!-- Секция form -->
  <section class="form">
    <div class="form__container container">
      <!-- Форма 1: Свяжитесь с нами -->
      <form class="form__contact-us" action="#" method="post">
        <h2 class="form__title"><?php echo esc_html('Свяжитесь с нами'); ?></h2>
        <div class="form__fields">
          <label for="user-name" class="visually-hidden"><?php echo esc_html('Ваше имя'); ?></label>
          <input class="form__input" type="text" id="user-name" name="name"
            placeholder="<?php echo esc_attr('Ваше имя'); ?>" required />
          <label for="user-phone" class="visually-hidden"><?php echo esc_html('Ваш номер телефона'); ?></label>
          <input class="form__input" type="tel" id="user-phone" name="phone"
            placeholder="<?php echo esc_attr('Ваш номер телефона'); ?>" required />
          <button type="submit" class="form__button"><?php echo esc_html('Оставить заявку'); ?></button>
        </div>
      </form>

      <!-- Форма 2: Подписка на новости -->
      <form class="form__subscribe" action="#" method="post">
        <h2 class="form__title"><?php echo esc_html('Подпишитесь на новости'); ?></h2>
        <div class="form__fields">
          <label for="user-mail" class="visually-hidden"><?php echo esc_html('Ваш e-mail'); ?></label>
          <input class="form__input" type="email" id="user-mail" name="email"
            placeholder="<?php echo esc_attr('Ваш e-mail'); ?>" required />
          <button type="submit" class="form__button"><?php echo esc_html('Подписаться'); ?></button>
        </div>
        <label class="form__checkbox-label">
          <input type="checkbox" class="form__checkbox" name="privacy_accepted" required />
          <span class="form__custom-checkbox">
            <svg class="form__checkbox-icon" width="11" height="7" viewBox="0 0 11 7" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M10.8047 0.186387C11.0651 0.434902 11.0651 0.837825 10.8047 1.08634L4.80474 6.81361C4.54439 7.06213 4.12228 7.06213 3.86193 6.81361L0.195262 3.31361C-0.0650874 3.0651 -0.0650874 2.66217 0.195262 2.41366C0.455612 2.16514 0.877722 2.16514 1.13807 2.41366L4.33333 5.46368L9.86193 0.186387C10.1223 -0.0621289 10.5444 -0.0621289 10.8047 0.186387Z"
                fill-rule="evenodd" clip-rule="evenodd" fill="#C5358C" />
            </svg>
          </span>
          <span class="form__rights">
            <?php echo esc_html('Я ознакомлен(а) с политикой конфиденциальности и согласен(а) с обработкой
            персональных данных'); ?>
          </span>
        </label>
      </form>
    </div>
  </section>



</main>


<?php
get_footer();


