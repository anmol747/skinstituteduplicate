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
    'actions' => button('Book a consultation', url('book'), 'dark'),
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


    <div class="n-case-feature" data-reveal style="margin-bottom:20px">
      <div class="ba n-ba" data-ba style="--pos:50%">
        <div class="ba__img ba__img--before"><div class="ph"><?= icon('image') ?><span>Add a "before" photo</span></div></div>
        <div class="ba__img ba__img--after"><div class="ph ph--after"><?= icon('image') ?><span>Add an "after" photo</span></div></div>
        <span class="n-ba__chip">Before</span><span class="n-ba__chip n-ba__chip--after">After</span>
        <span class="n-ba__caption">Featured case · add details</span>
        <span class="ba__handle" aria-hidden="true"><?= icon('drag') ?></span>
        <input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Compare before and after for the featured case">
      </div>
      <div class="n-case-feature__info">
        <div>
          <div class="n-case-feature__top"><span class="glass-pill glass-pill--icon"><?= icon('sparkle') ?>Case 01</span><span class="n-counter">Featured case</span></div>
          <h3>Acne and acne marks</h3>
          <p>Describe the patient's concern, the plan and how the skin changed. Use only real cases with written consent.</p>
        </div>
        <dl class="n-facts">
          <div><dt>Treatment</dt><dd>Add treatment</dd></div>
          <div><dt>Sessions</dt><dd>Add number</dd></div>
          <div><dt>Downtime</dt><dd>Add details</dd></div>
          <div><dt>Result at</dt><dd>Add weeks</dd></div>
        </dl>
        <div class="n-case-feature__foot"><?= button('See acne treatment', url('treatments/acne-treatment'), 'light') ?></div>
      </div>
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

<section class="i-method" aria-labelledby="method-title" data-reveal>
  <?= eyebrow('How we document') ?>
  <h2 id="method-title">Honest results, photographed the same way each time.</h2>
  <div class="i-method__grid">
    <?php foreach ([
        ['Same area', 'Before and after photos show exactly the same part of the face or body.'],
        ['Same light', 'The same lighting, angle and distance, with no filters or editing.'],
        ['Full plan shown', 'Each case lists the treatment, number of sessions and time taken.'],
        ['Patient consent', 'Photos are shared only with written permission from the patient.'],
    ] as $n => [$t, $d]): ?>
      <div class="i-method__card"><b><?= sprintf('%02d', $n + 1) ?></b><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
    <?php endforeach; ?>
  </div>
  <p class="disclaimer">Results vary from person to person and depend on skin type, the condition treated and following aftercare.</p>
</section>
<div style="height:clamp(48px,6vw,80px)"></div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
