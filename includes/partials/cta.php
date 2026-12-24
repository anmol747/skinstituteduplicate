<?php
/** Shared "Ready for…" band shown above the footer. @var array $site */
?>
<section class="cta-band" aria-labelledby="cta-title">
  <div class="cta-band__inner">
    <svg class="deco deco--circle" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="98" fill="none" stroke="currentColor"/></svg>
    <svg class="deco deco--arches" viewBox="0 0 220 160" aria-hidden="true"><path d="M10 160V90a60 60 0 0 1 120 0v70M50 160V90a20 20 0 0 1 40 0v70M150 160v-50a30 30 0 0 1 60 0v50" fill="none" stroke="currentColor"/></svg>
    <figure class="cta-band__media" data-parallax="0.08">
      <img src="<?= e(img('cta-portrait.jpg')) ?>" alt="Woman with calm, healthy-looking skin" loading="lazy" width="900" height="1200">
    </figure>
    <div class="cta-band__body">
      <?= eyebrow('Start with a consultation', 'eyebrow--light') ?>
      <h2 id="cta-title" class="display" data-split>Ready for healthier, <em>calmer skin?</em></h2>
      <p>Tell us your number and the clinic will call you back to book a time with <?= e($site['doctor']) ?>.</p>
      <form class="inline-form" data-demo-form novalidate>
        <label class="sr-only" for="cta-phone">Phone number</label>
        <input id="cta-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Your phone number" required>
        <button class="btn btn-light" type="submit"><span>Request a call</span><span class="btn-dot"><?= icon('arrow-ur') ?></span></button>
        <p class="form-msg" role="status" aria-live="polite"></p>
      </form>
      <p class="cta-band__note">Consultation <?= e($site['consult_fee']) ?> · <?= e($site['address_line'] . ', ' . $site['city']) ?></p>
    </div>
  </div>
</section>
