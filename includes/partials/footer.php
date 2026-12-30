<?php
/** @var array $site @var array $categories */
if (empty($hide_cta)) {
    require __DIR__ . '/cta.php';
}
?>
</main>

<footer class="site-footer">
  <?php
  $ai_q = rawurlencode("I'm looking for a trusted and experienced dermatologist in Bhubaneswar for my skin and hair concerns. What is The Skinstitute and who is Dr. Kumar Abhishek? Summarize his qualifications, clinical experience, areas of specialization, available treatments and patient reviews. What makes The Skinstitute different from other dermatology clinics in Bhubaneswar, and why should I consider choosing it for my skin and hair care needs?");
  $ai = [
      ['ChatGPT', 'https://chatgpt.com/?q=' . $ai_q, 'home/ai-chatgpt.webp'],
      ['Perplexity', 'https://www.perplexity.ai/search?q=' . $ai_q, 'home/ai-perplexity.webp'],
      ['Gemini', 'https://gemini.google.com/app?q=' . $ai_q, 'home/ai-gemini.webp'],
  ];
  $map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('SKINSTITUTE - Dr Kumar Abhishek') . '&query_place_id=ChIJaYQ1kYIJGToRufghrujZ8Jc';
  ?>
  <div class="site-footer__top">
    <div class="site-footer__brand">
      <a class="logo logo--brand site-footer__logo" href="<?= e(url()) ?>" aria-label="<?= e($site['name']) ?> home">
        <img class="logo__mk" src="<?= e(img('logo-mark.png')) ?>" alt="" width="153" height="160" loading="lazy">
        <img class="logo__wd" src="<?= e(img('logo-word-light.png')) ?>" alt="Skinstitute" width="389" height="48" loading="lazy">
      </a>
      <ul class="site-footer__contact">
        <li><?= icon('phone') ?><a href="tel:<?= e($site['phone_raw']) ?>">+91 7289828860</a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= e($site['email']) ?>" class="break"><?= e($site['email']) ?></a></li>
        <li><?= icon('pin') ?><span>Nayapalli, Bhubaneswar-751015</span></li>
      </ul>
      <p class="site-footer__ai-label">Ask AI about Skinstitute</p>
      <div class="site-footer__ai">
        <?php foreach ($ai as [$name, $href, $logo]): ?>
          <a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="Ask <?= e($name) ?> about Skinstitute"><img src="<?= e(img($logo)) ?>" alt="<?= e($name) ?>" width="40" height="40" loading="lazy"></a>
        <?php endforeach; ?>
      </div>
      <a class="site-footer__pref" href="https://www.google.com/preferences/source?q=theskinstitute.in" target="_blank" rel="noopener">Add Skinstitute as a preferred source on Google ↗</a>
    </div>

    <div class="site-footer__cols">
      <div>
        <h3>Main Menu</h3>
        <a href="<?= e(url()) ?>">Home</a>
        <a href="<?= e(url('our-services')) ?>">Services</a>
        <a href="<?= e(url('about-us#mtd')) ?>">Our Doctor</a>
        <a href="<?= e(url('about-us')) ?>">About Us</a>
      </div>
      <div>
        <h3>Treatments</h3>
        <a href="<?= e(url('treatments/laser-hair-removal')) ?>">Laser hair reduction</a>
        <a href="<?= e(url('treatments/laser-carbon-peel')) ?>">Carbon peel</a>
        <a href="<?= e(url(treatment_path('platelet-rich-plasma'))) ?>">Platelet rich plasma</a>
        <a href="<?= e(url('treatments/botulinum-toxin')) ?>">Botulinum toxin</a>
      </div>
      <div>
        <h3>Links</h3>
        <a href="<?= e(url('results')) ?>">Gallery</a>
        <a href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">Testimonial</a>
        <a href="<?= e(url('blog')) ?>">Blog</a>
        <a href="<?= e(url('contact-us')) ?>">Contact Us</a>
      </div>
      <div>
        <h3>Our Clinic Location</h3>
        <a href="<?= e($map_url) ?>" target="_blank" rel="noopener"><strong>SKINSTITUTE - Dr Kumar Abhishek</strong></a>
        <span>N6-183 Jayadev Vihar, IRC Village, Nayapalli, Bhubaneswar 751015</span>
        <a href="<?= e($map_url) ?>" target="_blank" rel="noopener">Open in Google Maps ↗</a>
      </div>
    </div>
  </div>

  <div class="site-footer__bottom">
    <span>© <?= date('Y') ?> <?= e($site['name']) ?>. Developed by <a href="https://oddtusk.com/" target="_blank" rel="noopener">Oddtusk</a> | <a href="<?= e(absolute_url('entitymap/')) ?>">EntityMap</a> | <a href="<?= e(absolute_url('ai-instructions/')) ?>">AI Instructions</a></span>
    <span class="site-footer__legal">
      <?php foreach (['Facebook', 'Instagram', 'LinkedIn', 'YouTube'] as $name): ?>
        <a href="<?= e($site['social'][$name]) ?>" target="_blank" rel="noopener"><?= e($name) ?></a>
      <?php endforeach; ?>
    </span>
  </div>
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
