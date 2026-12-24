<?php
/** @var array $site @var array $categories */
if (empty($hide_cta)) {
    require __DIR__ . '/cta.php';
}
?>
</main>

<footer class="site-footer">
  <div class="site-footer__top">
    <div class="site-footer__brand">
      <a class="logo logo--light" href="<?= e(url()) ?>">
        <?php require __DIR__ . '/logo.php'; ?>
        <span class="logo__text">Skinstitute</span>
      </a>
      <p><?= e($site['tagline']) ?> Dermatology, aesthetics and laser care by <?= e($site['doctor']) ?>.</p>
      <form class="inline-form inline-form--footer" data-demo-form novalidate>
        <label class="sr-only" for="news-email">Email address</label>
        <input id="news-email" name="email" type="email" autocomplete="email" placeholder="Your email for skin tips" required>
        <button class="btn btn-rose" type="submit"><span>Subscribe</span></button>
        <p class="form-msg" role="status" aria-live="polite"></p>
      </form>
    </div>

    <div class="site-footer__cols">
      <div>
        <h3>Treatments</h3>
        <?php foreach ($categories as $slug => $c): ?>
          <a href="<?= e(url('treatments?cat=' . $slug)) ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h3>Clinic</h3>
        <a href="<?= e(url('about')) ?>">About the clinic</a>
        <a href="<?= e(url('about#doctor')) ?>">Meet the doctor</a>
        <a href="<?= e(url('results')) ?>">Results</a>
        <a href="<?= e(url('blog')) ?>">Blog</a>
      </div>
      <div>
        <h3>Help</h3>
        <a href="<?= e(url('book')) ?>">Book a visit</a>
        <a href="<?= e(url('contact')) ?>">Contact</a>
        <a href="<?= e(url('blog/skin-care-after-laser-48-hours')) ?>">Aftercare guide</a>
        <a href="<?= e(url('privacy-policy')) ?>">Privacy policy</a>
      </div>
      <div>
        <h3>Visit us</h3>
        <span><?= e($site['address_line'] . ', ' . $site['city']) ?></span>
        <span><?= e($site['region'] . ' ' . $site['postcode']) ?></span>
        <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a>
        <a href="mailto:<?= e($site['email']) ?>" class="break"><?= e($site['email']) ?></a>
        <div class="socials">
          <?php foreach ($site['social'] as $name => $link): ?>
            <a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($name) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="site-footer__bottom">
    <span>© <?= date('Y') ?> <?= e($site['name']) ?>. All rights reserved.</span>
    <span class="site-footer__legal">
      <a href="<?= e(url('privacy-policy')) ?>">Privacy</a>
      <a href="<?= e(url('terms')) ?>">Terms</a>
      <a href="<?= e(url('style-guide')) ?>">Style guide</a>
    </span>
  </div>
  <p class="site-footer__disclaimer">Information on this website is general and does not replace a consultation. Results vary from person to person.</p>
  <div class="site-footer__word" aria-hidden="true">Skinstitute</div>
</footer>

<a class="wa-float" href="<?= e(whatsapp_link('Hello, I would like to book a consultation.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a>
<button class="to-top" type="button" data-to-top aria-label="Back to top"><?= icon('up') ?></button>
<div class="toast" role="status" aria-live="polite" data-toast></div>

<script src="<?= e(asset('vendor/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/lenis.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
