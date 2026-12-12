<?php
$stats = array();
if ((int) setting('experience_years') > 0) {
    $stats[] = array('icon' => 'fas fa-award', 'value' => (int) setting('experience_years'), 'suffix' => '+', 'label' => setting('experience_label', 'Years of Experience'), 'text' => 'Building websites, mobile apps and custom software.');
}
if ((int) setting('clients_count') > 0) {
    $stats[] = array('icon' => 'fas fa-users', 'value' => (int) setting('clients_count'), 'suffix' => setting('clients_suffix', '+'), 'label' => setting('clients_label', 'Happy Clients'), 'text' => 'Businesses that have trusted us with their projects.');
}
if ($stats): ?>
<section class="bstats" aria-label="Our experience">
    <div class="container">
        <div class="bstats__grid">
            <?php foreach ($stats as $stat): ?>
            <article class="bstats__card">
                <span class="bstats__icon" aria-hidden="true"><i class="<?= $stat['icon'] ?>"></i></span>
                <p class="bstats__value"><span class="js-count" data-to="<?= $stat['value'] ?>"><?= $stat['value'] ?></span><span class="bstats__suffix"><?= e($stat['suffix']) ?></span></p>
                <h3 class="bstats__label"><?= e($stat['label']) ?></h3>
                <p class="bstats__text"><?= e($stat['text']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
