<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Book a Consultation | The Skinstitute, Bhubaneswar';
$page['description'] = 'Book a consultation with Dr Kumar Abhishek at The Skinstitute, Nayapalli, Bhubaneswar. Choose your concern, a day and a time.';
$page['path'] = 'book';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'Book a visit',
    'title' => 'Book your',
    'title_em' => 'consultation.',
    'lead' => 'Four quick steps. The clinic will call you to confirm the time. Consultation fee ' . $site['consult_fee'] . '.',
    'crumbs' => [['Book a visit', 'book']],
];

$preset = trim((string) ($_GET['concern'] ?? ''));
$concerns = [];
foreach ($categories as $slug => $c) {
    $concerns[] = ['value' => $c['name'], 'icon' => $c['icon'], 'note' => implode(', ', array_slice(array_map(fn ($t) => $t['name'], treatments_in($slug)), 0, 3))];
}
$concerns[] = ['value' => 'Not sure yet', 'icon' => 'sparkle', 'note' => 'The doctor will guide you'];
$presetCat = null;
if ($preset) {
    foreach ($treatments as $t) {
        if (strcasecmp($t['name'], $preset) === 0) {
            $presetCat = $categories[$t['cat']]['name'];
        }
    }
}
$times = ['10:00 am', '10:30 am', '11:00 am', '11:30 am', '12:00 pm', '4:00 pm', '4:30 pm', '5:00 pm', '5:30 pm', '6:00 pm'];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section">
  <div class="container booking">
    <div class="form-card">
      <ol class="stepper" aria-label="Booking steps">
        <li class="is-current" aria-current="step"><span>1</span>Concern</li>
        <li><span>2</span>Date and time</li>
        <li><span>3</span>Your details</li>
        <li><span>4</span>Confirm</li>
      </ol>

      <form data-booking novalidate>
        <div class="pane">
          <h2>What would you like help with?</h2>
          <p>Choose the closest match. You can explain more later.</p>
          <div class="opts">
            <?php foreach ($concerns as $i => $c):
                $checked = $presetCat ? $presetCat === $c['value'] : false; ?>
              <div class="opt">
                <input type="radio" name="concern" id="concern-<?= $i ?>" value="<?= e($c['value']) ?>" required<?= $checked ? ' checked' : '' ?>>
                <label for="concern-<?= $i ?>"><span class="point__icon"><?= icon($c['icon']) ?></span><span><strong><?= e($c['value']) ?></strong><small><?= e($c['note']) ?></small></span></label>
              </div>
            <?php endforeach; ?>
          </div>
          <p class="field__error" data-radio-error="concern" aria-live="polite"></p>
          <?php if ($preset): ?><input type="hidden" name="treatment" value="<?= e($preset) ?>"><p class="muted" style="margin-top:12px">Treatment you were looking at: <strong><?= e($preset) ?></strong></p><?php endif; ?>
          <div class="pane__nav"><span></span><button class="btn btn-dark" type="button" data-next><span>Continue</span><span class="btn-dot"><?= icon('arrow') ?></span></button></div>
        </div>

        <div class="pane" hidden>
          <h2>Pick a day and time</h2>
          <p>Choose what suits you. The clinic will confirm or suggest the nearest free slot.</p>
          <div class="form-grid">
            <div class="field field--full">
              <label for="b-date">Preferred date</label>
              <input id="b-date" name="date" type="date" required>
              <span class="field__error" aria-live="polite"></span>
            </div>
          </div>
          <p style="font-weight:600;margin:22px 0 10px">Preferred time</p>
          <div class="slots">
            <?php foreach ($times as $i => $tm): ?>
              <div class="opt"><input type="radio" name="time" id="time-<?= $i ?>" value="<?= e($tm) ?>" required><label for="time-<?= $i ?>"><?= e($tm) ?></label></div>
            <?php endforeach; ?>
          </div>
          <p class="field__error" data-radio-error="time" aria-live="polite"></p>
          <p class="muted" style="margin-top:12px;font-size:.88rem">Sample time slots. Update them in book.php to match clinic hours.</p>
          <div class="pane__nav"><button class="btn btn-outline" type="button" data-prev><span>Back</span></button><button class="btn btn-dark" type="button" data-next><span>Continue</span><span class="btn-dot"><?= icon('arrow') ?></span></button></div>
        </div>

        <div class="pane" hidden>
          <h2>Your details</h2>
          <p>We only use these to confirm your appointment.</p>
          <div class="form-grid">
            <div class="field"><label for="b-name">Full name</label><input id="b-name" name="name" autocomplete="name" required><span class="field__error" aria-live="polite"></span></div>
            <div class="field"><label for="b-phone">Phone</label><input id="b-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9+ ]{10,15}" data-pattern-msg="Please enter a valid phone number." required><span class="field__error" aria-live="polite"></span></div>
            <div class="field"><label for="b-email">Email <small>(optional)</small></label><input id="b-email" name="email" type="email" autocomplete="email"><span class="field__error" aria-live="polite"></span></div>
            <div class="field"><label for="b-visit">Have you visited before?</label><select id="b-visit" name="visited"><option>First visit</option><option>I have visited before</option></select></div>
            <div class="field field--full"><label for="b-note">Anything we should know? <small>(optional)</small></label><textarea id="b-note" name="note"></textarea></div>
          </div>
          <div class="pane__nav"><button class="btn btn-outline" type="button" data-prev><span>Back</span></button><button class="btn btn-dark" type="button" data-next><span>Review</span><span class="btn-dot"><?= icon('arrow') ?></span></button></div>
        </div>

        <div class="pane" hidden>
          <h2>Check and confirm</h2>
          <p>Please check your details before sending the request.</p>
          <dl class="facts" data-review></dl>
          <label class="check"><input type="checkbox" name="consent" required> I agree to be contacted by the clinic to confirm this appointment.</label>
          <div class="pane__nav"><button class="btn btn-outline" type="button" data-prev><span>Back</span></button><button class="btn btn-dark" type="submit"><span>Request appointment</span><span class="btn-dot"><?= icon('check') ?></span></button></div>
        </div>
      </form>

      <div class="success" data-booking-done hidden tabindex="-1">
        <div class="success__icon"><?= icon('calendar') ?></div>
        <h2 class="display" style="font-size:2.4rem">Thank you, <span data-done-name>there</span>.</h2>
        <p class="muted">The booking steps work. Saving and confirming requests will be connected in the next phase.</p>
        <div class="sg-row" style="justify-content:center;margin-top:20px"><?= button('Back to home', url(), 'dark') ?></div>
      </div>
    </div>

    <aside class="summary" data-summary aria-label="Your booking">
      <h2>Your booking</h2>
      <dl>
        <div><dt>Concern</dt><dd data-sum="concern">Not chosen yet</dd></div>
        <div><dt>Date</dt><dd data-sum="date">Not chosen yet</dd></div>
        <div><dt>Time</dt><dd data-sum="time">Not chosen yet</dd></div>
        <div><dt>Name</dt><dd data-sum="name">Not added yet</dd></div>
        <div><dt>Consultation</dt><dd><?= e($site['consult_fee']) ?></dd></div>
      </dl>
      <p><?= icon('pin') ?> <?= e($site['name'] . ', ' . $site['address_line'] . ', ' . $site['city']) ?></p>
      <p>Prefer to talk? Call <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></p>
    </aside>
  </div>
</section>

<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
