<?php
/**
 * Awards Gallery Testimonials — render.
 *
 * @var array $attributes
 */

if (!defined('ABSPATH')) {
    exit;
}

$items    = $attributes['items'] ?? [];
$carousel = $attributes['carousel'] ?? true;
$autoplay = $carousel && !empty($attributes['autoplay']);
$seconds  = max(3, min(15, (int) ($attributes['autoplaySeconds'] ?? 5)));
$show_arrows = !isset($attributes['showArrows']) || !empty($attributes['showArrows']);
$show_dots = !isset($attributes['showDots']) || !empty($attributes['showDots']);

$card = function ($item, $class, $style = '') {
    $quote = trim((string) ($item['quote'] ?? ''));
    $is_long = str_word_count($quote) > 35;
    $short_quote = $is_long ? wp_trim_words($quote, 35, '…') : $quote;
    ?>
    <figure class="<?php echo esc_attr($class); ?>"<?php echo $style ? ' style="' . esc_attr($style) . '"' : ''; ?>>
      <span class="font-serif text-3xl leading-none text-gold/50" aria-hidden="true">&quot;</span>
      <blockquote class="mt-8 text-base italic leading-relaxed text-cream">
        <span<?php echo $is_long ? ' data-quote-short' : ''; ?>><?php echo esc_html($short_quote); ?></span>
        <?php if ($is_long) : ?>
          <span class="hidden" data-quote-full><?php echo esc_html($quote); ?></span>
          <button type="button" class="mt-3 block text-xs not-italic uppercase tracking-[0.2em] text-gold transition hover:text-cream focus-visible:outline focus-visible:outline-2 focus-visible:outline-gold" data-read-more aria-expanded="false" data-read-more-label="<?php esc_attr_e('Read more', 'awards-gallery-theme'); ?>" data-read-less-label="<?php esc_attr_e('Read less', 'awards-gallery-theme'); ?>"><?php esc_html_e('Read more', 'awards-gallery-theme'); ?></button>
        <?php endif; ?>
      </blockquote>
      <figcaption class="mt-8 border-t border-gold/70 pt-6">
        <p class="text-base text-gold"><?php echo esc_html($item['name'] ?? ''); ?></p>
        <?php if (!empty($item['role'])) : ?>
          <p class="mt-2 text-[13px] uppercase tracking-[0.3em] text-cream sm:text-[15px]"><?php echo esc_html($item['role']); ?></p>
        <?php endif; ?>
      </figcaption>
    </figure>
    <?php
};

$arrow = 'flex h-12 w-12 items-center justify-center rounded-full border border-gold/60 text-gold transition hover:bg-gold hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold disabled:pointer-events-none disabled:opacity-30';
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'bg-[#0B0A08] py-20 lg:py-28']); ?>>
  <div class="mx-auto max-w-shell px-5 sm:px-8 lg:px-20">
    <div class="reveal flex flex-col items-center text-center">
      <?php echo awards_gallery_eyebrow($attributes['eyebrow'] ?? ''); // phpcs:ignore ?>
      <h2 class="mt-8 text-4xl font-normal leading-tight sm:text-5xl lg:text-[56px]">
        <?php echo esc_html($attributes['heading'] ?? ''); ?>
        <?php if (!empty($attributes['headingScript'])) : ?>
          <span class="text-gold"><?php echo esc_html($attributes['headingScript']); ?></span>
        <?php endif; ?>
      </h2>
    </div>

    <?php if ($carousel) : ?>
      <div class="reveal relative mt-14 lg:mt-16" data-carousel data-show-arrows="<?php echo $show_arrows ? '1' : '0'; ?>" data-show-dots="<?php echo $show_dots ? '1' : '0'; ?>"<?php echo $autoplay ? ' data-autoplay="' . esc_attr($seconds * 1000) . '"' : ''; ?>>
        <div
          class="-mx-5 flex snap-x snap-mandatory scroll-px-5 gap-5 overflow-x-auto px-5 [scrollbar-width:none] sm:mx-0 sm:scroll-px-0 sm:px-0 [&::-webkit-scrollbar]:hidden"
          role="region"
          aria-label="<?php esc_attr_e('Testimonials', 'awards-gallery-theme'); ?>"
          tabindex="0"
          data-carousel-track>
          <?php foreach ($items as $item) {
              $card($item, 'flex h-full min-h-[390px] w-full shrink-0 snap-start flex-col border-t border-gold/70 bg-[#0D0C0A] p-8 sm:w-[calc((100%-1.25rem)/2)] lg:min-h-[430px] lg:w-[calc((100%-2.5rem)/3)] lg:px-9 lg:py-10');
          } ?>
        </div>

        <div class="pointer-events-none absolute inset-0 hidden" data-carousel-nav>
          <div class="pointer-events-none" aria-label="<?php esc_attr_e('Testimonial navigation', 'awards-gallery-theme'); ?>">
            <button type="button" class="pointer-events-auto <?php echo esc_attr($arrow); ?>" aria-label="<?php esc_attr_e('Previous testimonial', 'awards-gallery-theme'); ?>" data-carousel-prev>
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button type="button" class="pointer-events-auto <?php echo esc_attr($arrow); ?>" aria-label="<?php esc_attr_e('Next testimonial', 'awards-gallery-theme'); ?>" data-carousel-next>
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </button>
          </div>
          <div class="pointer-events-auto absolute -bottom-16 inset-x-0 flex min-h-12 items-center justify-center gap-2" data-carousel-dots data-label="<?php esc_attr_e('Go to testimonial %d', 'awards-gallery-theme'); ?>"></div>
        </div>
      </div>
    <?php else : ?>
      <div class="mt-14 grid grid-cols-1 divide-y divide-cream/10 border-t border-gold/70 bg-[#0D0C0A] md:grid-cols-3 md:divide-x md:divide-y-0 lg:mt-16">
        <?php foreach ($items as $i => $item) {
            $card($item, 'reveal flex min-h-[390px] flex-col p-8 lg:min-h-[430px] lg:px-9 lg:pb-10 lg:pt-10', '--d:' . (($i % 3) * 100) . 'ms');
        } ?>
      </div>
    <?php endif; ?>
  </div>
</section>
