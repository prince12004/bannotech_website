<?php $groups = array(); foreach ($this->Data_model->published('tech_items') as $item) { $groups[$item->group_name][] = $item; } if ($groups): ?>
<section class="tech-stacks-container">
    <div class="section-title text-center sec-title-animation animation-style1">
        <h2 class="section-title__title title-animation">Tech <span>Stack</span>
        </h2>
    </div>

    <div class="tech-tabs-nav">
        <?php $n = 0; foreach ($groups as $group => $items): ?>
        <button type="button" class="tech-tab-btn <?= $n++ === 0 ? 'tech-active' : '' ?>" data-tab="tech-<?= slugify($group) ?>"><?= e($group) ?></button>
        <?php endforeach; ?>
    </div>
    <?php $n = 0; foreach ($groups as $group => $items): ?>
    <div id="tech-<?= slugify($group) ?>" class="tech-tab-content <?= $n++ === 0 ? 'tech-content-active' : 'tech-hidden' ?>">
        <div class="tech-grid">
            <?php foreach ($items as $item): ?>
            <div class="tech-card"><img src="<?= media($item->image) ?>" alt="<?= e($item->name) ?>" title="<?= e($item->name) ?>"></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</section>
<script>
    document.querySelectorAll('.tech-tab-btn').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.tech-tab-btn').forEach(function (b) { b.classList.remove('tech-active'); });
            document.querySelectorAll('.tech-tab-content').forEach(function (c) { c.classList.remove('tech-content-active'); c.classList.add('tech-hidden'); });
            tab.classList.add('tech-active');
            var target = document.getElementById(tab.getAttribute('data-tab'));
            target.classList.add('tech-content-active');
            target.classList.remove('tech-hidden');
        });
    });
</script>
<?php endif; ?>
