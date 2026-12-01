<?php
/**
 * Partial: Homepage Feed
 * ACF-Felder: heading (text), intro (wysiwyg), cards (repeater)
 */

$heading = get_sub_field('heading');
$intro   = get_sub_field('intro');
$cards   = get_sub_field('cards') ?: [];

if (empty($cards) && !$heading && !$intro) {
  return;
}
?>
<div class="projecttheme-homepage-feed">
  <div class="container-lg">
    <?php if ($heading || $intro): ?>
      <div class="projecttheme-homepage-feed__header mb-4">
        <?php if ($heading): ?>
          <h2 class="projecttheme-homepage-feed__title mb-3"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>

        <?php if ($intro): ?>
          <div class="projecttheme-homepage-feed__intro rte"><?php echo wp_kses_post($intro); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($cards)): ?>
      <div class="row g-4 align-items-stretch">
        <?php foreach ($cards as $card): ?>
          <?php
          $card_title = $card['title'] ?? '';
          $card_text  = $card['text'] ?? '';
          $card_image = $card['image'] ?? 0;
          $card_link  = $card['link'] ?? [];
          $link_url   = is_array($card_link) && !empty($card_link['url']) ? $card_link['url'] : '';
          $link_title = is_array($card_link) && !empty($card_link['title']) ? $card_link['title'] : __('Mehr erfahren', 'projecttheme');
          $link_target = is_array($card_link) && !empty($card_link['target']) ? $card_link['target'] : '_self';
          $rel_attr    = $link_target === '_blank' ? ' rel="noopener noreferrer"' : '';
          ?>

          <div class="col-12 col-md-6 col-xl-4 d-flex">
            <article class="projecttheme-homepage-feed__card h-100 w-100">
              <?php if ($card_image): ?>
                <div class="projecttheme-homepage-feed__image-wrap">
                  <?php
                  echo wp_get_attachment_image($card_image, 'medium', false, [
                    'class'    => 'projecttheme-homepage-feed__image img-fluid w-100',
                    'loading'  => 'lazy',
                    'decoding' => 'async',
                  ]);
                  ?>
                </div>
              <?php endif; ?>

              <div class="projecttheme-homepage-feed__body d-flex flex-column h-100">
                <?php if ($card_title): ?>
                  <h3 class="projecttheme-homepage-feed__card-title mb-3"><?php echo esc_html($card_title); ?></h3>
                <?php endif; ?>

                <?php if ($card_text): ?>
                  <p class="projecttheme-homepage-feed__card-text mb-3"><?php echo esc_html($card_text); ?></p>
                <?php endif; ?>

                <?php if ($link_url): ?>
                  <a class="projecttheme-homepage-feed__link mt-auto" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"<?php echo $rel_attr; ?>>
                    <?php echo esc_html($link_title); ?>
                  </a>
                <?php endif; ?>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
