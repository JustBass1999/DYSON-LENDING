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
              <img class="faq__icon" src="<?php echo esc_url($item['img']); ?>" width="38"
                height="38" alt="" aria-hidden="true" />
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