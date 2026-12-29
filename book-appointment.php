<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Book a Consultation | The Skinstitute, Bhubaneswar';
$page['description'] = 'Book a consultation with Dr Kumar Abhishek at The Skinstitute, Nayapalli, Bhubaneswar. Share your details and pick a date.';
$page['path'] = 'book-appointment';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'Book a visit',
    'title' => 'Book your',
    'title_em' => 'consultation.',
    'lead' => 'Share your details and pick a date. The clinic will call you to confirm the time. Consultation fee ' . $site['consult_fee'] . '.',
    'crumbs' => [['Book a visit', 'book-appointment']],
];

$preset = trim((string) ($_GET['concern'] ?? ''));

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section">
  <div class="container booking">
    <div class="ct-form" data-reveal>
      <h2>Book your visit</h2>
      <form data-booking novalidate>
        <?php if ($preset): ?><input type="hidden" name="treatment" value="<?= e($preset) ?>"><?php endif; ?>
        <div class="form-grid">
          <div class="field">
            <label for="b-name">Full name</label>
            <input id="b-name" name="name" autocomplete="name" placeholder="Your full name" required>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="b-phone">Phone</label>
            <input id="b-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" pattern="[0-9+ ]{10,15}" data-pattern-msg="Please enter a valid phone number." required>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="b-email">Email <small>(optional)</small></label>
            <input id="b-email" name="email" type="email" autocomplete="email" placeholder="you@email.com">
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="b-date">Pick a date</label>
            <input id="b-date" name="date" type="date" min="<?= e(date('Y-m-d')) ?>" required>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field field--full">
            <label for="b-msg">Message</label>
            <textarea id="b-msg" name="message" placeholder="Tell us how we can help" required></textarea>
            <span class="field__error" aria-live="polite"></span>
          </div>
        </div>
        <button class="btn btn-dark ct-form__submit" type="submit"><span>Book appointment</span></button>
        <p class="ct-form__note">By booking, you agree to be contacted by the clinic to confirm your visit. Please do not share urgent medical problems here. You can also call <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a>.</p>
      </form>

      <div class="success" data-booking-done hidden tabindex="-1">
        <div class="success__icon"><?= icon('calendar') ?></div>
        <h2 class="display" style="font-size:2.4rem">Thank you, <span data-done-name>there</span>.</h2>
        <p class="muted">Your booking form works. Sending requests to the clinic will be connected in the next phase.</p>
        <div class="sg-row" style="justify-content:center;margin-top:20px"><?= button('Back to home', url(), 'dark') ?></div>
      </div>
    </div>

    <aside class="summary" data-summary aria-label="Your booking">
      <h2>Your booking</h2>
      <dl>
        <?php if ($preset): ?><div><dt>Treatment</dt><dd><?= e($preset) ?></dd></div><?php endif; ?>
        <div><dt>Name</dt><dd data-sum="name">Not added yet</dd></div>
        <div><dt>Phone</dt><dd data-sum="phone">Not added yet</dd></div>
        <div><dt>Email</dt><dd data-sum="email">Not added yet</dd></div>
        <div><dt>Date</dt><dd data-sum="date">Not added yet</dd></div>
        <div><dt>Message</dt><dd data-sum="message">Not added yet</dd></div>
        <div><dt>Consultation</dt><dd><?= e($site['consult_fee']) ?></dd></div>
      </dl>
      <p><?= icon('pin') ?> <?= e($site['name'] . ', ' . $site['address_line'] . ', ' . $site['city']) ?></p>
      <p>Prefer to talk? Call <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></p>
    </aside>
  </div>
</section>

<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
