<?php
/** Shared "Ready for…" band shown above the footer. A page can set $cta to change its text and photo. @var array $site */
$cta = array_merge([
    'eyebrow' => 'Start with a consultation',
    'line1'   => 'Ready for healthy,',
    'pill'    => 'pill-step-consult.jpg',
    'line2'   => 'calmer skin?',
    'button'  => 'Request a call',
    'note'    => 'Consultation ' . $site['consult_fee'] . ' · ' . $site['address_line'] . ', ' . $site['city'] . ' · The clinic will call you back',
    'photo'   => 'cta-portrait.jpg',
    'alt'     => 'Woman with calm, healthy-looking skin',
], $cta ?? []);
?>
<section class="n-cta" aria-labelledby="cta-title">
  <svg class="n-cta__deco n-cta__deco--circle" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/></svg>
  <svg class="n-cta__deco n-cta__deco--arches" viewBox="0 0 520 560" aria-hidden="true" preserveAspectRatio="none"><path d="M1 560V260a259 259 0 0 1 518 0v300M61 560V270a199 199 0 0 1 398 0v290" fill="none" stroke="currentColor"/></svg>
  <div class="n-cta__body">
    <?= eyebrow($cta['eyebrow'], 'eyebrow--glass') ?>
    <h2 id="cta-title" class="display" data-split><span class="n-line"><?= e($cta['line1']) ?></span><span class="n-line"><?= heading_pill($cta['pill']) ?> <em><?= e($cta['line2']) ?></em></span></h2>
    <form class="n-cta__form<?= mb_strlen($cta['button']) > 14 ? ' n-cta__form--stack' : '' ?>" data-demo-form novalidate>
      <label class="sr-only" for="cta-phone">Phone number</label>
      <input id="cta-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Your phone number" required>
      <button class="btn btn-dark" type="submit"><span><?= e($cta['button']) ?></span><span class="btn-dot"><?= icon('arrow-ur') ?></span></button>
      <p class="form-msg" role="status" aria-live="polite"></p>
    </form>
    <p class="n-cta__note"><?= e($cta['note']) ?></p>
  </div>
  <figure class="n-cta__photo" data-parallax="0.05">
    <img src="<?= e(img($cta['photo'])) ?>" alt="<?= e($cta['alt']) ?>" loading="lazy" width="900" height="1200">
  </figure>
</section>
