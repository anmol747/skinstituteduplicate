<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Contact The Skinstitute | Nayapalli, Bhubaneswar';
$page['description'] = 'Call, WhatsApp or email The Skinstitute in Nayapalli, Bhubaneswar, or send a message to book a consultation with Dr Kumar Abhishek.';
$page['header'] = 'dark';
$page['path'] = 'contact';
$page['image'] = 'clinic-lounge.jpg';

$hero = [
    'eyebrow' => 'Contact',
    'title' => 'Talk to',
    'title_em' => 'the clinic.',
    'pill' => 'pill-step-consult.jpg',
    'lead' => 'Questions about a treatment, a booking or your aftercare? Send a message, call or chat on WhatsApp.',
    'crumbs' => [['Contact', 'contact']],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="c-info" data-reveal-group>
      <a class="c-info__card" href="tel:<?= e($site['phone_raw']) ?>" data-reveal-item><span class="c-info__icon"><?= icon('phone') ?></span><h3>Call us</h3><strong><?= e($site['phone']) ?></strong><small>Call to book or ask a question</small></a>
      <a class="c-info__card" href="<?= e(whatsapp_link('Hello, I have a question.')) ?>" target="_blank" rel="noopener" data-reveal-item><span class="c-info__icon"><?= icon('whatsapp') ?></span><h3>WhatsApp</h3><strong>Message the clinic</strong><small>Replies during clinic hours</small></a>
      <a class="c-info__card" href="mailto:<?= e($site['email']) ?>" data-reveal-item><span class="c-info__icon"><?= icon('mail') ?></span><h3>Email</h3><strong class="break"><?= e($site['email']) ?></strong><small>We usually reply within one working day</small></a>
    </div>
    <div class="contact-grid">
      <div class="form-card" data-reveal>
        <h2>Send us a message</h2>
        <p>We usually reply within one working day.</p>
        <form data-form novalidate>
          <div class="form-grid">
            <div class="field">
              <label for="c-name">Full name</label>
              <input id="c-name" name="name" autocomplete="name" required>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="c-phone">Phone</label>
              <input id="c-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9+ ]{10,15}" data-pattern-msg="Please enter a valid phone number." required>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="c-email">Email <small>(optional)</small></label>
              <input id="c-email" name="email" type="email" autocomplete="email">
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
              <textarea id="c-msg" name="message" required></textarea>
              <span class="field__error" aria-live="polite"></span>
            </div>
            <label class="check field--full"><input type="checkbox" name="consent" required> I agree to be contacted by the clinic about my message.</label>
          </div>
          <div class="form-actions">
            <span class="muted">Please do not share urgent medical problems here.</span>
            <button class="btn btn-dark" type="submit"><span>Send message</span><span class="btn-dot"><?= icon('arrow-ur') ?></span></button>
          </div>
        </form>
        <div class="success" data-form-done hidden tabindex="-1">
          <div class="success__icon"><?= icon('check') ?></div>
          <h2 class="display" style="font-size:2.4rem">Thank you.</h2>
          <p class="muted">Your message form is working. Sending will be connected in the next phase.</p>
        </div>
      </div>

      <aside class="info-card" data-reveal>
        <h2>Visit the clinic</h2>
        <div class="info-row"><?= icon('pin') ?><div><small>Address</small><?= e($site['name']) ?>, <?= e($site['address_line'] . ', ' . $site['city'] . ' ' . $site['postcode']) ?></div></div>
        <div class="info-row"><?= icon('phone') ?><div><small>Phone</small><a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></div></div>
        <div class="info-row"><?= icon('whatsapp') ?><div><small>WhatsApp</small><a href="<?= e(whatsapp_link('Hello, I would like to book a consultation.')) ?>" target="_blank" rel="noopener">Chat with the clinic</a></div></div>
        <div class="info-row"><?= icon('mail') ?><div><small>Email</small><a class="break" href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></div></div>
        <div class="hours">
          <div><strong><?= icon('clock') ?> Opening hours</strong></div>
          <?php foreach ($site['hours'] as [$d, $h]): ?><div><span><?= e($d) ?></span><span><?= e($h) ?></span></div><?php endforeach; ?>
        </div>
        <?= button('Book a visit', url('book'), 'light') ?>
      </aside>
    </div>

    <div class="map" data-reveal>
      <iframe title="Map to <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= e(rawurlencode($site['map_query'])) ?>&output=embed"></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
