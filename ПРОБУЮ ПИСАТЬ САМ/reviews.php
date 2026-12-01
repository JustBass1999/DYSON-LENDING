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