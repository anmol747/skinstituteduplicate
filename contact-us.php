<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Contact The Skinstitute | Nayapalli, Bhubaneswar';
$page['description'] = 'Call, WhatsApp or email The Skinstitute in Nayapalli, Bhubaneswar, or send a message to book a consultation with Dr Kumar Abhishek.';
$page['header'] = 'dark';
$page['path'] = 'contact-us/';
$page['image'] = 'clinic-lounge.jpg';

$hero = [
    'eyebrow' => 'Contact',
    'title' => 'Talk to',
    'title_em' => 'the clinic.',
    'pill' => 'pill-step-consult.jpg',
    'lead' => 'Questions about a treatment, a booking or your aftercare? Send a message, call or chat on WhatsApp.',
    'crumbs' => [['Contact', 'contact-us']],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section ct">
  <div class="container">
    <div class="ct-cards" data-reveal-group>
      <a class="ct-card" href="tel:<?= e($site['phone_raw']) ?>" data-reveal-item>
        <span class="ct-card__icon"><?= icon('phone') ?></span>
        <span class="ct-card__label">Call us</span>
        <strong class="ct-card__title"><?= e($site['phone']) ?></strong>
        <span class="ct-card__meta">Call to book or ask a question</span>
      </a>
      <a class="ct-card" href="<?= e(whatsapp_link('Hello, I have a question.')) ?>" target="_blank" rel="noopener" data-reveal-item>
        <span class="ct-card__icon"><?= icon('whatsapp') ?></span>
        <span class="ct-card__label">WhatsApp</span>
        <strong class="ct-card__title">Message the clinic</strong>
        <span class="ct-card__meta">Replies during clinic hours</span>
      </a>
      <div class="ct-card" data-reveal-item>
        <span class="ct-card__icon"><?= icon('pin') ?></span>
        <span class="ct-card__label">Visit</span>
        <strong class="ct-card__title"><?= e($site['address_line']) ?>, <?= e($site['city']) ?></strong>
        <span class="ct-card__meta"><?= e($site['name']) ?>, Odisha <?= e($site['postcode']) ?></span>
      </div>
    </div>

    <div class="ct-split">
      <div class="ct-form" data-reveal>
        <h2>Send us a message</h2>
        <form data-form novalidate>
          <div class="form-grid">
            <div class="field">
              <label for="c-name">Full name</label>
              <input id="c-name" name="name" autocomplete="name" placeholder="Your full name" required>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="c-phone">Phone</label>
              <input id="c-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" pattern="[0-9+ ]{10,15}" data-pattern-msg="Please enter a valid phone number." required>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="c-email">Email <small>(optional)</small></label>
              <input id="c-email" name="email" type="email" autocomplete="email" placeholder="you@email.com">
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="c-topic">Topic</label>
              <select id="c-topic" name="topic" required>
                <option value="">Choose a topic</option>
                <option>Book a consultation</option>
                <option>Question about a treatment</option>
                <option>Aftercare question</option>
                <option>Something else</option>
              </select>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field field--full">
              <label for="c-msg">Message</label>
              <textarea id="c-msg" name="message" placeholder="Tell us how we can help" required></textarea>
              <span class="field__error" aria-live="polite"></span>
            </div>
          </div>
          <button class="btn btn-dark ct-form__submit" type="submit"><span>Send message</span></button>
          <p class="ct-form__note">By sending, you agree to be contacted by the clinic about your message. Please do not share urgent medical problems here. You can also email <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>.</p>
        </form>
        <div class="success" data-form-done hidden tabindex="-1">
          <div class="success__icon"><?= icon('check') ?></div>
          <h2 class="display" style="font-size:2.4rem">Thank you.</h2>
          <p class="muted">Your message form is working. Sending will be connected in the next phase.</p>
        </div>
      </div>

      <div class="ct-side">
        <div class="ct-map" data-reveal>
          <iframe title="Map to <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= e(rawurlencode($site['map_query'])) ?>&output=embed"></iframe>
          <div class="ct-map__tag">
            <span class="ct-map__mark"><?= icon('pin') ?></span>
            <span><strong><?= e($site['name']) ?></strong><small><?= e($site['address_line'] . ', ' . $site['city']) ?></small></span>
          </div>
        </div>
        <div class="ct-hours" data-reveal>
          <div class="ct-hours__head">
            <h2>Opening hours</h2>
            <a class="ct-hours__link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($site['map_query'])) ?>" target="_blank" rel="noopener">Get directions</a>
          </div>
          <div class="ct-hours__rows">
            <?php foreach ($site['hours'] as [$d, $h]): ?><div><span><?= e($d) ?></span><strong><?= e($h) ?></strong></div><?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
