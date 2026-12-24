<?php
/** Shared "Ready for…" band shown above the footer. @var array $site */
?>
<section class="n-cta" aria-labelledby="cta-title">
  <svg class="n-cta__deco n-cta__deco--circle" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/></svg>
  <svg class="n-cta__deco n-cta__deco--arches" viewBox="0 0 520 560" aria-hidden="true" preserveAspectRatio="none"><path d="M1 560V260a259 259 0 0 1 518 0v300M61 560V270a199 199 0 0 1 398 0v290" fill="none" stroke="currentColor"/></svg>
  <div class="n-cta__body">
    <?= eyebrow('Start with a consultation', 'eyebrow--glass') ?>
    <h2 id="cta-title" class="display" data-split><span class="n-line">Ready for healthy,</span><span class="n-line"><?= heading_pill('pill-step-consult.jpg') ?> <em>calmer skin?</em></span></h2>
    <form class="n-cta__form" data-demo-form novalidate>
      <label class="sr-only" for="cta-phone">Phone number</label>
      <input id="cta-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Your phone number" required>
      <button class="btn btn-dark" type="submit"><span>Request a call</span><span class="btn-dot"><?= icon('arrow-ur') ?></span></button>
      <p class="form-msg" role="status" aria-live="polite"></p>
    </form>
    <p class="n-cta__note">Consultation <?= e($site['consult_fee']) ?> · <?= e($site['address_line'] . ', ' . $site['city']) ?> · The clinic will call you back</p>
  </div>
  <figure class="n-cta__photo" data-parallax="0.05">
    <img src="<?= e(img('cta-portrait.jpg')) ?>" alt="Woman with calm, healthy-looking skin" loading="lazy" width="900" height="1200">
  </figure>
</section>
