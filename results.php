<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Before and After Results | The Skinstitute, Bhubaneswar';
$page['description'] = 'Before and after results from treatments at The Skinstitute, photographed the same way every time and shared with patient consent.';
$page['path'] = 'results';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'Results',
    'title' => 'Real skin,',
    'title_em' => 'real results.',
    'lead' => 'Every case shows the same area before and after treatment, in the same light, shared only with the patient\'s written consent.',
    'crumbs' => [['Results', 'results']],
];

// Placeholder case slots. Replace 'before'/'after' with image file names when real photos are ready.
$cases = [
    ['Acne and acne marks', 'dermatology', 'Acne treatment and peels'],
    ['Pigmentation', 'lasers', 'Laser toning'],
    ['Unwanted hair', 'lasers', 'Laser hair reduction'],
    ['Hair thinning', 'trichology', 'PRP for hair'],
    ['Dull, tired skin', 'aesthetics', 'Hydrafacial'],
    ['Acne scars', 'dermatosurgery', 'Acne scar surgery'],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section" aria-label="Before and after cases">
  <div class="container">
    <div class="filters" data-filter="case-list" role="group" aria-label="Filter results">
      <button class="filter-btn" type="button" data-filter-value="all" aria-pressed="true">All cases</button>
      <?php foreach ($categories as $slug => $c): ?>
        <button class="filter-btn" type="button" data-filter-value="<?= e($slug) ?>" aria-pressed="false"><?= e($c['short']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="cases" id="case-list">
      <?php foreach ($cases as $n => [$title, $cat, $treat]): ?>
        <article class="case-card" data-cat="<?= e($cat) ?>">
          <div class="ba" data-ba style="--pos:50%">
            <div class="ba__img ba__img--before"><div class="ph"><?= icon('image') ?><span>Before photo</span></div></div>
            <div class="ba__img ba__img--after"><div class="ph ph--after"><?= icon('image') ?><span>After photo</span></div></div>
            <span class="ba__tag ba__tag--l">Before</span><span class="ba__tag ba__tag--r">After</span>
            <span class="ba__handle" aria-hidden="true"><?= icon('drag') ?></span>
            <input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Compare before and after for <?= e($title) ?>">
          </div>
          <div class="case-card__body">
            <span class="chip"><?= e($categories[$cat]['short']) ?></span>
            <h3 style="margin-top:12px"><?= e($title) ?></h3>
            <p><?= e($treat) ?> · Add sessions and time</p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="empty-note" data-empty hidden>No cases in this group yet.</p>
    <p class="note-line"><?= icon('shield') ?>Placeholder slots. Add real before and after photos only with the patient's written consent.</p>
  </div>
</section>

<section class="section" style="background:var(--cream)">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('How we document') ?>
        <h2 class="display" data-split>Honest results, shown the <em>same way every time.</em></h2>
      </div>
    </div>
    <div class="principles" data-reveal-group>
      <?php foreach ([
          ['image', 'Same area', 'Before and after photos show exactly the same part of the face or body.'],
          ['sparkle', 'Same light', 'The same lighting, angle and distance, with no filters or editing.'],
          ['check', 'Full plan shown', 'Each case lists the treatment, number of sessions and time taken.'],
          ['shield', 'Patient consent', 'Photos are shared only with written permission from the patient.'],
      ] as [$ic, $t, $d]): ?>
        <div class="principle" data-reveal-item>
          <span class="point__icon"><?= icon($ic) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="disclaimer">Results vary from person to person and depend on skin type, the condition treated and following aftercare.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
